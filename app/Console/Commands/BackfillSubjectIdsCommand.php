<?php

namespace App\Console\Commands;

use App\Models\PurchaseItem;
use App\Models\PurchaseItemBook;
use App\Models\Subject;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class BackfillSubjectIdsCommand extends Command
{
    protected $signature = 'backfill:subject-ids';
    protected $description = 'Backfill subject_id in purchase_items and purchase_item_books by matching subject names';

    public function handle()
    {
        $this->info('Starting to backfill subject IDs...');
        
        // Get all course_subject items without item_id
        $items = PurchaseItem::where('item_type', 'course_subject')
            ->whereNull('item_id')
            ->get();
        
        if ($items->isEmpty()) {
            $this->info('No items found to backfill.');
            return 0;
        }
        
        $this->info("Found {$items->count()} items to process.");
        $bar = $this->output->createProgressBar($items->count());
        $bar->start();
        
        $updated = 0;
        $notFound = 0;
        
        foreach ($items as $item) {
            try {
                // Try to find subject by exact name match first
                $subject = Subject::where('name', $item->item_title)->first();
                
                // If not found, try partial match
                if (!$subject) {
                    // Extract subject code and name pattern (e.g., "203 Trade Finance")
                    if (preg_match('/^(\d+)\s+(.+?)(?:\s+Class Subscription)?$/i', $item->item_title, $matches)) {
                        $code = $matches[1];
                        $namePart = $matches[2];
                        
                        $subject = Subject::where(function($query) use ($code, $namePart, $item) {
                            $query->where('name', 'like', "%{$code}%")
                                  ->where('name', 'like', "%{$namePart}%");
                        })->first();
                    }
                }
                
                if ($subject) {
                    // Update purchase_item
                    $item->update(['item_id' => $subject->id]);
                    
                    // Update purchase_item_book if exists
                    if ($item->book) {
                        $item->book->update(['subject_id' => $subject->id]);
                    }
                    
                    $updated++;
                } else {
                    $notFound++;
                    $this->newLine();
                    $this->warn("Could not find subject for: {$item->item_title}");
                }
            } catch (\Exception $e) {
                $this->newLine();
                $this->error("Error processing item {$item->id}: {$e->getMessage()}");
            }
            
            $bar->advance();
        }
        
        $bar->finish();
        $this->newLine(2);
        
        $this->info("Backfill completed!");
        $this->info("Updated: {$updated} items");
        if ($notFound > 0) {
            $this->warn("Not found: {$notFound} items");
        }
        
        return 0;
    }
}





