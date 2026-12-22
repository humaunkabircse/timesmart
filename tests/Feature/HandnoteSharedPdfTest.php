<?php

namespace Tests\Feature;

use App\Models\Handnote;
use App\Models\HandnoteBook;
use App\Models\HandnoteBookVersion;
use App\Models\Purchase;
use App\Models\Subject;
use App\Models\User;
use App\Support\HandnotePdfStore;
use App\Support\HandnotePurchase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class HandnoteSharedPdfTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        Storage::fake('local');
    }

    /**
     * @return array{handnote: Handnote, book: HandnoteBook, version: HandnoteBookVersion, subject: Subject}
     */
    private function createSoftCopyVersion(string $pdfContents = 'pdf-v1', bool $isDownloadable = false): array
    {
        $handnote = Handnote::create([
            'title' => 'Shared PDF Handnote',
            'slug' => 'shared-pdf-' . uniqid(),
            'type' => 'soft_copy',
            'is_active' => true,
        ]);

        $subject = Subject::create([
            'name' => 'Banking',
            'code' => 201,
            'is_active' => true,
        ]);

        $book = HandnoteBook::create([
            'handnote_id' => $handnote->id,
            'subject_id' => $subject->id,
            'name' => 'Banking',
            'is_active' => true,
        ]);

        $pdfPath = 'handnotes/books/pdfs/' . uniqid() . '.pdf';
        Storage::disk('local')->put($pdfPath, $pdfContents);

        $version = HandnoteBookVersion::create([
            'handnote_book_id' => $book->id,
            'version' => 'english',
            'price' => 100,
            'pdf_path' => $pdfPath,
            'is_active' => true,
            'is_downloadable' => $isDownloadable,
        ]);

        return compact('handnote', 'book', 'version', 'subject');
    }

    private function purchaseForVersion(
        User $user,
        HandnoteBookVersion $version,
        Handnote $handnote,
        HandnoteBook $book,
        ?string $pdfPath = null,
        string $paymentStatus = 'completed',
    ): Purchase {
        $path = $pdfPath ?? $version->pdf_path;

        $items = [[
            'item_type' => 'handnote-book',
            'item_id' => $version->id,
            'item_title' => $book->name,
            'quantity' => 1,
            'price' => 100,
            'metadata' => [
                'handnote_id' => $handnote->id,
                'handnote_title' => $handnote->title,
                'book_id' => $book->id,
                'book_name' => $book->name,
                'book_type' => 'soft_copy',
                'book_version' => 'english',
                'version_id' => $version->id,
                'pdf_path' => $path,
                'original_pdf_path' => $path,
            ],
        ]];

        $items = HandnotePurchase::snapshotItemsPdfs($items);

        return Purchase::create([
            'user_id' => $user->id,
            'item_type' => 'handnote',
            'item_id' => $version->id,
            'item_title' => $handnote->title,
            'items' => $items,
            'subtotal' => 100,
            'discount' => 0,
            'tax' => 0,
            'total' => 100,
            'payment_status' => $paymentStatus,
            'status' => $paymentStatus === 'completed' ? 'completed' : 'pending',
            'purchased_at' => now(),
        ]);
    }

    #[Test]
    public function snapshot_does_not_copy_the_pdf_per_purchaser(): void
    {
        ['version' => $version] = $this->createSoftCopyVersion();

        $items = [[
            'item_type' => 'handnote-book',
            'item_id' => $version->id,
            'metadata' => [
                'book_type' => 'soft_copy',
                'version_id' => $version->id,
            ],
        ]];

        $first = HandnotePurchase::snapshotItemsPdfs($items);
        $second = HandnotePurchase::snapshotItemsPdfs($items);

        $this->assertSame($version->pdf_path, $first[0]['metadata']['pdf_path']);
        $this->assertSame($version->pdf_path, $second[0]['metadata']['pdf_path']);
        $this->assertArrayNotHasKey('pdf_url', $first[0]['metadata']);
        $this->assertSame([], Storage::disk('public')->allFiles('purchases/handnotes'));
        $this->assertSame([], Storage::disk('local')->allFiles('purchases/handnotes'));
        $this->assertTrue(HandnotePdfStore::exists($version->pdf_path));
    }

    #[Test]
    public function two_buyers_of_the_same_version_share_one_file_and_can_both_view(): void
    {
        $alice = User::factory()->student()->active()->create();
        $bob = User::factory()->student()->active()->create();
        ['handnote' => $handnote, 'book' => $book, 'version' => $version] = $this->createSoftCopyVersion('shared-bytes');

        $alicePurchase = $this->purchaseForVersion($alice, $version, $handnote, $book);
        $bobPurchase = $this->purchaseForVersion($bob, $version, $handnote, $book);

        $this->assertSame(
            $alicePurchase->items[0]['metadata']['pdf_path'],
            $bobPurchase->items[0]['metadata']['pdf_path']
        );
        $this->assertSame([], Storage::disk('local')->allFiles('purchases/handnotes'));

        $this->assertSame(
            'shared-bytes',
            $this->pdfResponseBody(
                $this->actingAs($alice)
                    ->get(route('student.billing.handnote.view-pdf', $alicePurchase->id) . '?item_id=' . $version->id)
                    ->assertOk()
            )
        );

        $this->assertSame(
            'shared-bytes',
            $this->pdfResponseBody(
                $this->actingAs($bob)
                    ->get(route('student.billing.handnote.view-pdf', $bobPurchase->id) . '?item_id=' . $version->id)
                    ->assertOk()
            )
        );
    }

    #[Test]
    public function replacing_the_live_pdf_keeps_the_old_file_for_previous_buyers(): void
    {
        $oldBuyer = User::factory()->student()->active()->create();
        $newBuyer = User::factory()->student()->active()->create();
        ['handnote' => $handnote, 'book' => $book, 'version' => $version] = $this->createSoftCopyVersion('old-copy');

        $oldPath = $version->pdf_path;
        $oldPurchase = $this->purchaseForVersion($oldBuyer, $version, $handnote, $book, $oldPath);

        $newPath = 'handnotes/books/pdfs/' . uniqid() . '-v2.pdf';
        Storage::disk('local')->put($newPath, 'new-copy');
        $version->update(['pdf_path' => $newPath]);

        $this->assertTrue(HandnotePdfStore::exists($oldPath));
        $this->assertTrue(HandnotePdfStore::exists($newPath));

        $newPurchase = $this->purchaseForVersion($newBuyer, $version->fresh(), $handnote, $book);

        $this->assertSame($oldPath, $oldPurchase->fresh()->items[0]['metadata']['pdf_path']);
        $this->assertSame($newPath, $newPurchase->items[0]['metadata']['pdf_path']);

        $this->assertSame(
            'old-copy',
            $this->pdfResponseBody(
                $this->actingAs($oldBuyer)
                    ->get(route('student.billing.handnote.view-pdf', $oldPurchase->id) . '?item_id=' . $version->id)
                    ->assertOk()
            )
        );

        $this->assertSame(
            'new-copy',
            $this->pdfResponseBody(
                $this->actingAs($newBuyer)
                    ->get(route('student.billing.handnote.view-pdf', $newPurchase->id) . '?item_id=' . $version->id)
                    ->assertOk()
            )
        );
    }

    #[Test]
    public function repeat_buyer_of_a_new_upload_sees_both_library_rows(): void
    {
        $student = User::factory()->student()->active()->create();
        ['handnote' => $handnote, 'book' => $book, 'version' => $version] = $this->createSoftCopyVersion('old-copy');

        $oldPath = $version->pdf_path;
        $this->purchaseForVersion($student, $version, $handnote, $book, $oldPath);

        $newPath = 'handnotes/books/pdfs/' . uniqid() . '-v2.pdf';
        Storage::disk('local')->put($newPath, 'new-copy');
        $version->update(['pdf_path' => $newPath]);

        $this->purchaseForVersion($student, $version->fresh(), $handnote, $book, $newPath);

        $this->actingAs($student)
            ->get(route('student.handnotes.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Student/Handnotes')
                ->has('handnotes', 2)
            );
    }

    #[Test]
    public function buying_the_same_file_twice_shows_separate_library_rows_per_purchase(): void
    {
        $student = User::factory()->student()->active()->create();
        ['handnote' => $handnote, 'book' => $book, 'version' => $version] = $this->createSoftCopyVersion();

        $this->purchaseForVersion($student, $version, $handnote, $book);
        $this->purchaseForVersion($student, $version, $handnote, $book);

        $this->actingAs($student)
            ->get(route('student.handnotes.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->has('handnotes', 2));
    }

    #[Test]
    public function stale_version_id_after_book_recreate_still_opens_snapshotted_pdf(): void
    {
        $student = User::factory()->student()->active()->create();
        ['handnote' => $handnote, 'book' => $book, 'version' => $oldVersion, 'subject' => $subject] = $this->createSoftCopyVersion('snapshotted-old-bytes');

        $oldVersionId = $oldVersion->id;
        $oldPdfPath = $oldVersion->pdf_path;

        $purchase = $this->purchaseForVersion($student, $oldVersion, $handnote, $book, $oldPdfPath);

        // Simulate admin handnote save that deletes and recreates books/versions.
        $handnote->books()->delete();

        $newBook = HandnoteBook::create([
            'handnote_id' => $handnote->id,
            'subject_id' => $subject->id,
            'name' => 'Banking',
            'is_active' => true,
        ]);

        $newPath = 'handnotes/books/pdfs/' . uniqid() . '-recreated.pdf';
        Storage::disk('local')->put($newPath, 'live-new-bytes');

        $newVersion = HandnoteBookVersion::create([
            'handnote_book_id' => $newBook->id,
            'version' => 'english',
            'price' => 100,
            'pdf_path' => $newPath,
            'is_active' => true,
            'is_downloadable' => true,
        ]);

        $this->assertNotSame($oldVersionId, $newVersion->id);
        $this->assertTrue(HandnotePdfStore::exists($oldPdfPath));

        $this->actingAs($student)
            ->get(route('student.handnotes.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Student/Handnotes')
                ->has('handnotes', 1)
                ->where('handnotes.0.book_id', $oldVersionId)
                ->where('handnotes.0.is_downloadable', true)
            );

        $this->assertSame(
            'snapshotted-old-bytes',
            $this->pdfResponseBody(
                $this->actingAs($student)
                    ->get(route('student.billing.handnote.view-pdf', $purchase->id) . '?item_id=' . $oldVersionId)
                    ->assertOk()
            )
        );

        // Fallback: live version id still resolves when purchase has a single matching line.
        $this->assertSame(
            'snapshotted-old-bytes',
            $this->pdfResponseBody(
                $this->actingAs($student)
                    ->get(route('student.billing.handnote.view-pdf', $purchase->id) . '?item_id=' . $newVersion->id)
                    ->assertOk()
            )
        );
    }

    #[Test]
    public function other_students_cannot_view_someone_elses_purchase(): void
    {
        $owner = User::factory()->student()->active()->create();
        $stranger = User::factory()->student()->active()->create();
        ['handnote' => $handnote, 'book' => $book, 'version' => $version] = $this->createSoftCopyVersion();
        $purchase = $this->purchaseForVersion($owner, $version, $handnote, $book);

        $this->actingAs($stranger)
            ->get(route('student.billing.handnote.view-pdf', $purchase->id) . '?item_id=' . $version->id)
            ->assertNotFound();
    }

    #[Test]
    public function pending_payment_cannot_view_the_pdf(): void
    {
        $student = User::factory()->student()->active()->create();
        ['handnote' => $handnote, 'book' => $book, 'version' => $version] = $this->createSoftCopyVersion();
        $purchase = $this->purchaseForVersion($student, $version, $handnote, $book, null, 'pending');

        $this->actingAs($student)
            ->get(route('student.billing.handnote.view-pdf', $purchase->id) . '?item_id=' . $version->id)
            ->assertForbidden();
    }

    #[Test]
    public function mismatched_item_id_cannot_view_the_pdf(): void
    {
        $student = User::factory()->student()->active()->create();
        ['handnote' => $handnote, 'book' => $book, 'version' => $version] = $this->createSoftCopyVersion();
        $purchase = $this->purchaseForVersion($student, $version, $handnote, $book);

        $this->actingAs($student)
            ->get(route('student.billing.handnote.view-pdf', $purchase->id) . '?item_id=999999')
            ->assertNotFound();
    }

    #[Test]
    public function catalog_does_not_expose_a_paid_pdf_url(): void
    {
        ['handnote' => $handnote] = $this->createSoftCopyVersion();

        $this->get(route('handnotes.show', $handnote))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('HandnoteDetails')
                ->has('handnote.books.soft_copy.0.versions.english', fn (Assert $version) => $version
                    ->missing('pdf_url')
                    ->has('id')
                    ->has('price')
                    ->has('sample_copy_url')
                    ->etc()
                )
            );
    }

    #[Test]
    public function public_storage_url_does_not_serve_private_pdfs(): void
    {
        ['version' => $version] = $this->createSoftCopyVersion('secret-bytes');

        $this->get('/storage/' . $version->pdf_path)->assertClientError();
        $this->assertFalse(Storage::disk('public')->exists($version->pdf_path));
        $this->assertTrue(Storage::disk('local')->exists($version->pdf_path));
    }

    #[Test]
    public function view_still_works_when_download_is_disabled(): void
    {
        $student = User::factory()->student()->active()->create();
        ['handnote' => $handnote, 'book' => $book, 'version' => $version] = $this->createSoftCopyVersion('readable', false);
        $purchase = $this->purchaseForVersion($student, $version, $handnote, $book);

        $this->assertSame(
            'readable',
            $this->pdfResponseBody(
                $this->actingAs($student)
                    ->get(route('student.billing.handnote.view-pdf', $purchase->id) . '?item_id=' . $version->id)
                    ->assertOk()
            )
        );

        $this->actingAs($student)
            ->get(route('student.billing.handnote.download-pdf', $purchase->id) . '?item_id=' . $version->id)
            ->assertForbidden();
    }

    #[Test]
    public function admin_upload_stores_paid_pdf_on_the_private_disk(): void
    {
        $file = UploadedFile::fake()->create('notes.pdf', 100, 'application/pdf');
        $path = HandnotePdfStore::storeUploaded($file);

        $this->assertTrue(Storage::disk('local')->exists($path));
        $this->assertFalse(Storage::disk('public')->exists($path));
        $this->assertStringStartsWith('handnotes/books/pdfs/', $path);
    }

    #[Test]
    public function enrich_metadata_does_not_set_a_public_pdf_url(): void
    {
        ['version' => $version] = $this->createSoftCopyVersion();

        $metadata = HandnotePurchase::enrichMetadata($version->id, [
            'book_type' => 'soft_copy',
        ]);

        $this->assertArrayNotHasKey('pdf_url', $metadata);
        $this->assertSame($version->id, $metadata['version_id']);
    }

    #[Test]
    public function migrate_command_moves_public_masters_and_dedupes_purchase_copies(): void
    {
        $student = User::factory()->student()->active()->create();
        ['handnote' => $handnote, 'book' => $book, 'version' => $version] = $this->createSoftCopyVersion('master-bytes');

        Storage::disk('public')->put($version->pdf_path, 'master-bytes');
        Storage::disk('local')->delete($version->pdf_path);

        $copyPath = 'purchases/handnotes/' . $student->id . '/copy.pdf';
        Storage::disk('public')->put($copyPath, 'master-bytes');

        Purchase::create([
            'user_id' => $student->id,
            'item_type' => 'handnote',
            'item_id' => $version->id,
            'item_title' => $handnote->title,
            'items' => [[
                'item_type' => 'handnote-book',
                'item_id' => $version->id,
                'item_title' => $book->name,
                'quantity' => 1,
                'price' => 100,
                'metadata' => [
                    'handnote_id' => $handnote->id,
                    'handnote_title' => $handnote->title,
                    'book_id' => $book->id,
                    'book_name' => $book->name,
                    'book_type' => 'soft_copy',
                    'book_version' => 'english',
                    'version_id' => $version->id,
                    'pdf_path' => $copyPath,
                    'original_pdf_path' => $version->pdf_path,
                    'pdf_url' => '/storage/' . $copyPath,
                ],
            ]],
            'subtotal' => 100,
            'discount' => 0,
            'tax' => 0,
            'total' => 100,
            'payment_status' => 'completed',
            'status' => 'completed',
            'purchased_at' => now(),
        ]);

        $this->artisan('handnotes:migrate-private-pdfs', ['--dedupe' => true])
            ->assertSuccessful();

        $this->assertTrue(Storage::disk('local')->exists($version->pdf_path));
        $this->assertFalse(Storage::disk('public')->exists($version->pdf_path));
        $this->assertFalse(Storage::disk('public')->exists($copyPath));
        $this->assertFalse(Storage::disk('local')->exists($copyPath));

        $purchase = Purchase::first();
        $this->assertSame($version->pdf_path, $purchase->items[0]['metadata']['pdf_path']);
        $this->assertArrayNotHasKey('pdf_url', $purchase->items[0]['metadata']);
    }

    private function pdfResponseBody($response): string
    {
        $base = $response->baseResponse;

        if (method_exists($base, 'getFile')) {
            return $base->getFile()->getContent();
        }

        return $response->streamedContent();
    }
}
