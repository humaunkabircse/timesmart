<?php

namespace App\Console\Commands;

use App\Models\HandnoteBookVersion;
use App\Models\Purchase;
use App\Support\HandnotePdfStore;
use App\Support\HandnotePurchase;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class MigrateHandnotePdfsToPrivateDiskCommand extends Command
{
    protected $signature = 'handnotes:migrate-private-pdfs
                            {--dedupe : Retarget per-user purchase copies to the shared master and delete duplicates}
                            {--dry-run : Show what would change without writing}';

    protected $description = 'Move paid soft-copy PDFs to the private disk and optionally collapse per-user duplicates';

    public function handle(): int
    {
        $dryRun = (bool) $this->option('dry-run');
        $dedupe = (bool) $this->option('dedupe');

        if ($dryRun) {
            $this->warn('Dry run — no files or records will be changed.');
        }

        $movedMasters = $this->moveMasterPdfs($dryRun);
        $updatedPurchases = $this->retargetPurchases($dryRun, $dedupe);

        $this->info("Master PDFs moved to private disk: {$movedMasters}");
        $this->info("Purchases updated: {$updatedPurchases}");

        return self::SUCCESS;
    }

    private function moveMasterPdfs(bool $dryRun): int
    {
        $moved = 0;
        $paths = collect();

        HandnoteBookVersion::query()
            ->whereNotNull('pdf_path')
            ->pluck('pdf_path')
            ->filter()
            ->each(fn ($path) => $paths->push($path));

        foreach (Storage::disk('public')->allFiles('handnotes/books') as $path) {
            if (HandnotePdfStore::isMasterPaidPdf($path)) {
                $paths->push($path);
            }
        }

        foreach ($paths->unique()->values() as $path) {
            if (!Storage::disk('public')->exists($path)) {
                continue;
            }

            if ($dryRun) {
                $this->line("Would move master: {$path}");
                $moved++;
                continue;
            }

            if (HandnotePdfStore::movePublicToPrivate($path)) {
                $moved++;
            }
        }

        return $moved;
    }

    private function retargetPurchases(bool $dryRun, bool $dedupe): int
    {
        $updated = 0;

        Purchase::query()
            ->whereNotNull('items')
            ->orderBy('id')
            ->chunkById(100, function ($purchases) use ($dryRun, $dedupe, &$updated) {
                foreach ($purchases as $purchase) {
                    $items = $purchase->items;
                    if (!is_array($items) || $items === []) {
                        continue;
                    }

                    $changed = false;
                    $copiesToDelete = [];

                    foreach ($items as &$item) {
                        if (!HandnotePurchase::isSoftCopyItem($item)) {
                            continue;
                        }

                        $metadata = $item['metadata'] ?? [];
                        $currentPath = $metadata['pdf_path']
                            ?? HandnotePdfStore::parsePathFromUrl($metadata['pdf_url'] ?? null);
                        $originalPath = $metadata['original_pdf_path'] ?? null;

                        if ($currentPath && HandnotePdfStore::isMasterPaidPdf($currentPath)) {
                            if (Storage::disk('public')->exists($currentPath) && !Storage::disk('local')->exists($currentPath)) {
                                if (!$dryRun) {
                                    HandnotePdfStore::movePublicToPrivate($currentPath);
                                }
                            }
                        }

                        if ($dedupe && $currentPath && HandnotePdfStore::isPerUserPurchaseCopy($currentPath)) {
                            $sharedPath = null;
                            if ($originalPath && HandnotePdfStore::exists($originalPath)) {
                                $sharedPath = $originalPath;
                            } elseif ($originalPath && Storage::disk('public')->exists($originalPath)) {
                                $sharedPath = $originalPath;
                            }

                            if ($sharedPath) {
                                if (!$dryRun && Storage::disk('public')->exists($sharedPath)) {
                                    HandnotePdfStore::movePublicToPrivate($sharedPath);
                                }
                                $metadata['pdf_path'] = $sharedPath;
                                $metadata['original_pdf_path'] = $sharedPath;
                                $copiesToDelete[] = $currentPath;
                                $changed = true;
                            } elseif (!$dryRun && Storage::disk('public')->exists($currentPath)) {
                                HandnotePdfStore::movePublicToPrivate($currentPath);
                            }
                        } elseif ($currentPath && Storage::disk('public')->exists($currentPath) && !Storage::disk('local')->exists($currentPath)) {
                            if (!$dryRun) {
                                HandnotePdfStore::movePublicToPrivate($currentPath);
                            }
                        }

                        if (isset($metadata['pdf_url'])) {
                            unset($metadata['pdf_url']);
                            $changed = true;
                        }

                        if ($currentPath && empty($metadata['pdf_path'])) {
                            $metadata['pdf_path'] = $currentPath;
                            $changed = true;
                        }

                        $item['metadata'] = $metadata;
                    }
                    unset($item);

                    if ($changed) {
                        $updated++;
                        if (!$dryRun) {
                            $purchase->items = $items;
                            $purchase->save();
                        } else {
                            $this->line("Would update purchase #{$purchase->id}");
                        }
                    }

                    if ($dedupe && !$dryRun) {
                        foreach (array_unique($copiesToDelete) as $copyPath) {
                            if (HandnotePdfStore::isPerUserPurchaseCopy($copyPath)) {
                                $disk = HandnotePdfStore::diskFor($copyPath);
                                if ($disk) {
                                    Storage::disk($disk)->delete($copyPath);
                                }
                            }
                        }
                    }
                }
            });

        return $updated;
    }
}
