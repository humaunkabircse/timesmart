<?php

namespace Tests\Feature;

use App\Models\Handnote;
use App\Models\HandnoteBook;
use App\Models\HandnoteBookVersion;
use App\Models\Purchase;
use App\Models\Subject;
use App\Models\User;
use App\Support\HandnotePurchase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;
use PHPUnit\Framework\Attributes\Test;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class HandnoteDownloadToggleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        Storage::fake('local');
    }

    private function adminWithHandnotePermissions(): User
    {
        $admin = User::factory()->admin()->create();

        foreach (['view handnote', 'create handnote', 'edit handnote', 'delete handnote'] as $permission) {
            Permission::findOrCreate($permission);
            $admin->givePermissionTo($permission);
        }

        return $admin;
    }

    /**
     * @return array{handnote: Handnote, book: HandnoteBook, version: HandnoteBookVersion, subject: Subject}
     */
    private function createSoftCopyVersion(bool $isDownloadable = false): array
    {
        $handnote = Handnote::create([
            'title' => 'Test Soft Copy Handnote',
            'slug' => 'test-soft-copy-' . uniqid(),
            'type' => 'soft_copy',
            'is_active' => true,
        ]);

        $subject = Subject::create([
            'name' => 'Banking',
            'code' => 101,
            'is_active' => true,
        ]);

        $book = HandnoteBook::create([
            'handnote_id' => $handnote->id,
            'subject_id' => $subject->id,
            'name' => 'Banking',
            'is_active' => true,
        ]);

        $pdfPath = 'handnotes/books/english/test.pdf';
        Storage::disk('public')->put($pdfPath, 'fake-pdf-content');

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
    ): Purchase {
        return Purchase::create([
            'user_id' => $user->id,
            'item_type' => 'handnote',
            'item_id' => $version->id,
            'item_title' => $handnote->title,
            'items' => [[
                'item_type' => 'soft-copy-handnote',
                'item_id' => $version->id,
                'item_title' => $handnote->title,
                'quantity' => 1,
                'price' => 100,
                'metadata' => [
                    'handnote_id' => $handnote->id,
                    'handnote_title' => $handnote->title,
                    'book_name' => $book->name,
                    'book_type' => 'soft_copy',
                    'book_version' => 'english',
                    'version_id' => $version->id,
                    'pdf_path' => $version->pdf_path,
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
    }

    #[Test]
    public function soft_copy_version_defaults_to_not_downloadable(): void
    {
        ['version' => $version] = $this->createSoftCopyVersion();

        $this->assertFalse($version->fresh()->is_downloadable);
    }

    #[Test]
    public function admin_handnote_edit_form_shows_download_toggle_for_soft_copy(): void
    {
        $admin = $this->adminWithHandnotePermissions();
        ['handnote' => $handnote] = $this->createSoftCopyVersion();

        $this->actingAs($admin)
            ->get(route('admin.handnotes.edit', $handnote))
            ->assertOk()
            ->assertSee('Allow PDF Download', false);
    }

    #[Test]
    public function admin_handnote_book_edit_form_shows_download_toggle_for_soft_copy(): void
    {
        $admin = $this->adminWithHandnotePermissions();
        ['book' => $book] = $this->createSoftCopyVersion();

        $this->actingAs($admin)
            ->get(route('admin.books.edit', $book))
            ->assertOk()
            ->assertSee('Allow PDF Download', false);
    }

    #[Test]
    public function admin_can_enable_download_on_handnote_book_version(): void
    {
        $admin = $this->adminWithHandnotePermissions();
        ['handnote' => $handnote, 'book' => $book, 'subject' => $subject] = $this->createSoftCopyVersion(false);

        $this->actingAs($admin)
            ->put(route('admin.books.update', $book), [
                'subject_id' => $subject->id,
                'version' => 'english',
                'price' => 100,
                'is_active' => '1',
                'is_downloadable' => '1',
            ])
            ->assertRedirect(route('admin.handnotes.books.index', $handnote));

        $this->assertTrue(
            HandnoteBookVersion::where('handnote_book_id', $book->id)
                ->where('version', 'english')
                ->value('is_downloadable')
        );
    }

    #[Test]
    public function admin_can_disable_download_on_handnote_book_version(): void
    {
        $admin = $this->adminWithHandnotePermissions();
        ['handnote' => $handnote, 'book' => $book, 'subject' => $subject] = $this->createSoftCopyVersion(true);

        $this->actingAs($admin)
            ->put(route('admin.books.update', $book), [
                'subject_id' => $subject->id,
                'version' => 'english',
                'price' => 100,
                'is_active' => '1',
                'is_downloadable' => '0',
            ])
            ->assertRedirect(route('admin.handnotes.books.index', $handnote));

        $this->assertFalse(
            HandnoteBookVersion::where('handnote_book_id', $book->id)
                ->where('version', 'english')
                ->value('is_downloadable')
        );
    }

    #[Test]
    public function student_handnotes_index_exposes_download_flag_when_enabled(): void
    {
        $student = User::factory()->student()->active()->create();
        ['handnote' => $handnote, 'book' => $book, 'version' => $version] = $this->createSoftCopyVersion(true);
        $this->purchaseForVersion($student, $version, $handnote, $book);

        $this->actingAs($student)
            ->get(route('student.handnotes.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Student/Handnotes')
                ->has('handnotes', 1)
                ->where('handnotes.0.is_downloadable', true)
                ->where('handnotes.0.book_id', $version->id)
            );
    }

    #[Test]
    public function student_handnotes_index_hides_download_flag_when_disabled(): void
    {
        $student = User::factory()->student()->active()->create();
        ['handnote' => $handnote, 'book' => $book, 'version' => $version] = $this->createSoftCopyVersion(false);
        $this->purchaseForVersion($student, $version, $handnote, $book);

        $this->actingAs($student)
            ->get(route('student.handnotes.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->where('handnotes.0.is_downloadable', false)
            );
    }

    #[Test]
    public function student_can_download_pdf_when_download_is_enabled(): void
    {
        $student = User::factory()->student()->active()->create();
        ['handnote' => $handnote, 'book' => $book, 'version' => $version] = $this->createSoftCopyVersion(true);
        $purchase = $this->purchaseForVersion($student, $version, $handnote, $book);

        $this->actingAs($student)
            ->get(route('student.billing.handnote.download-pdf', $purchase->id) . '?item_id=' . $version->id)
            ->assertOk()
            ->assertDownload();
    }

    #[Test]
    public function student_cannot_download_pdf_when_download_is_disabled(): void
    {
        $student = User::factory()->student()->active()->create();
        ['handnote' => $handnote, 'book' => $book, 'version' => $version] = $this->createSoftCopyVersion(false);
        $purchase = $this->purchaseForVersion($student, $version, $handnote, $book);

        $this->actingAs($student)
            ->get(route('student.billing.handnote.download-pdf', $purchase->id) . '?item_id=' . $version->id)
            ->assertForbidden();
    }

    #[Test]
    public function admin_can_enable_download_when_form_posts_duplicate_is_downloadable_values(): void
    {
        $admin = $this->adminWithHandnotePermissions();
        ['handnote' => $handnote, 'book' => $book, 'subject' => $subject] = $this->createSoftCopyVersion(false);

        $this->actingAs($admin)
            ->put(route('admin.books.update', $book), [
                'subject_id' => $subject->id,
                'version' => 'english',
                'price' => 100,
                'is_active' => '1',
                'is_downloadable' => ['0', '1'],
            ])
            ->assertRedirect(route('admin.handnotes.books.index', $handnote));

        $this->assertTrue(
            HandnoteBookVersion::where('handnote_book_id', $book->id)
                ->where('version', 'english')
                ->value('is_downloadable')
        );
    }

    #[Test]
    public function student_sees_download_restored_after_admin_re_enables_toggle(): void
    {
        $admin = $this->adminWithHandnotePermissions();
        $student = User::factory()->student()->active()->create();
        ['handnote' => $handnote, 'book' => $book, 'version' => $version] = $this->createSoftCopyVersion(true);
        $this->purchaseForVersion($student, $version, $handnote, $book);

        $this->actingAs($admin)
            ->patch(route('admin.books.versions.downloadable', ['book' => $book, 'version' => 'english']), [])
            ->assertRedirect();

        $this->actingAs($student)
            ->get(route('student.handnotes.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->where('handnotes.0.is_downloadable', false));

        $this->actingAs($admin)
            ->patch(route('admin.books.versions.downloadable', ['book' => $book, 'version' => 'english']), [
                'is_downloadable' => '1',
            ])
            ->assertRedirect();

        $this->actingAs($student)
            ->get(route('student.handnotes.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->where('handnotes.0.is_downloadable', true));
    }

    #[Test]
    public function student_download_flag_resolves_after_handnote_books_are_recreated(): void
    {
        $student = User::factory()->student()->active()->create();
        ['handnote' => $handnote, 'book' => $book, 'version' => $oldVersion, 'subject' => $subject] = $this->createSoftCopyVersion(false);

        $oldVersionId = $oldVersion->id;
        $oldBookId = $book->id;

        Purchase::create([
            'user_id' => $student->id,
            'item_type' => 'handnote',
            'item_id' => $oldVersionId,
            'item_title' => $handnote->title,
            'items' => [[
                'item_type' => 'handnote-book',
                'item_id' => $oldVersionId,
                'item_title' => $book->name,
                'quantity' => 1,
                'price' => 100,
                'metadata' => [
                    'handnote_id' => $handnote->id,
                    'handnote_title' => $handnote->title,
                    'book_id' => $oldBookId,
                    'book_name' => $book->name,
                    'book_type' => 'soft_copy',
                    'book_version' => 'english',
                    'version_id' => $oldVersionId,
                    'pdf_path' => $oldVersion->pdf_path,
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

        // Simulate admin handnote save that deletes and recreates books/versions.
        $handnote->books()->delete();

        $newBook = HandnoteBook::create([
            'handnote_id' => $handnote->id,
            'subject_id' => $subject->id,
            'name' => 'Banking',
            'is_active' => true,
        ]);

        $newVersion = HandnoteBookVersion::create([
            'handnote_book_id' => $newBook->id,
            'version' => 'english',
            'price' => 100,
            'pdf_path' => 'handnotes/books/english/recreated.pdf',
            'is_active' => true,
            'is_downloadable' => true,
        ]);

        $this->assertNotSame($oldVersionId, $newVersion->id);
        $this->assertNotSame($oldBookId, $newBook->id);

        $this->actingAs($student)
            ->get(route('student.handnotes.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->where('handnotes.0.is_downloadable', true)
                ->where('handnotes.0.book_id', $oldVersionId)
            );
    }

    #[Test]
    public function student_download_flag_resolves_via_book_id_and_version_when_item_id_is_stale(): void
    {
        $student = User::factory()->student()->active()->create();
        ['handnote' => $handnote, 'book' => $book, 'version' => $version] = $this->createSoftCopyVersion(true);

        $staleVersionId = $version->id + 99999;

        Purchase::create([
            'user_id' => $student->id,
            'item_type' => 'handnote',
            'item_id' => $staleVersionId,
            'item_title' => $handnote->title,
            'items' => [[
                'item_type' => 'soft-copy-handnote',
                'item_id' => $staleVersionId,
                'item_title' => $handnote->title,
                'quantity' => 1,
                'price' => 100,
                'metadata' => [
                    'handnote_id' => $handnote->id,
                    'handnote_title' => $handnote->title,
                    'book_id' => $book->id,
                    'book_name' => $book->name,
                    'book_type' => 'soft_copy',
                    'book_version' => 'english',
                    'version_id' => $staleVersionId,
                    'pdf_path' => $version->pdf_path,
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

        $this->actingAs($student)
            ->get(route('student.handnotes.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->where('handnotes.0.is_downloadable', true));
    }

    #[Test]
    public function admin_can_save_purchase_instruction_on_book_version(): void
    {
        $admin = $this->adminWithHandnotePermissions();
        ['handnote' => $handnote, 'book' => $book, 'subject' => $subject] = $this->createSoftCopyVersion(false);

        $this->actingAs($admin)
            ->put(route('admin.books.update', $book), [
                'subject_id' => $subject->id,
                'version' => 'english',
                'price' => 100,
                'is_active' => '1',
                'purchase_instruction' => 'PDF password: secret123',
            ])
            ->assertRedirect(route('admin.handnotes.books.index', $handnote));

        $this->assertSame(
            'PDF password: secret123',
            HandnoteBookVersion::where('handnote_book_id', $book->id)
                ->where('version', 'english')
                ->value('purchase_instruction')
        );
    }

    #[Test]
    public function enrich_metadata_snapshots_purchase_instruction(): void
    {
        ['version' => $version] = $this->createSoftCopyVersion(false);
        $version->update(['purchase_instruction' => 'Use password: abc']);

        $metadata = HandnotePurchase::enrichMetadata($version->id, [
            'book_type' => 'soft_copy',
        ]);

        $this->assertSame($version->id, $metadata['version_id']);
        $this->assertSame('Use password: abc', $metadata['purchase_instruction']);
    }

    #[Test]
    public function student_handnotes_show_snapshotted_purchase_instruction_not_live_admin_value(): void
    {
        $student = User::factory()->student()->active()->create();
        ['handnote' => $handnote, 'book' => $book, 'version' => $version] = $this->createSoftCopyVersion(false);
        $version->update(['purchase_instruction' => 'New admin instruction']);

        Purchase::create([
            'user_id' => $student->id,
            'item_type' => 'handnote',
            'item_id' => $version->id,
            'item_title' => $handnote->title,
            'items' => [[
                'item_type' => 'soft-copy-handnote',
                'item_id' => $version->id,
                'item_title' => $handnote->title,
                'quantity' => 1,
                'price' => 100,
                'metadata' => [
                    'handnote_id' => $handnote->id,
                    'handnote_title' => $handnote->title,
                    'book_name' => $book->name,
                    'book_type' => 'soft_copy',
                    'book_version' => 'english',
                    'version_id' => $version->id,
                    'purchase_instruction' => 'Original purchase instruction',
                    'pdf_path' => $version->pdf_path,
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

        $this->actingAs($student)
            ->get(route('student.handnotes.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->where('handnotes.0.purchase_instruction', 'Original purchase instruction')
            );
    }

    #[Test]
    public function admin_can_toggle_download_from_books_index_quick_switch(): void
    {
        $admin = $this->adminWithHandnotePermissions();
        ['book' => $book] = $this->createSoftCopyVersion(false);

        $this->actingAs($admin)
            ->patch(route('admin.books.versions.downloadable', ['book' => $book, 'version' => 'english']), [
                'is_downloadable' => '1',
            ])
            ->assertRedirect();

        $this->assertTrue(
            HandnoteBookVersion::where('handnote_book_id', $book->id)
                ->where('version', 'english')
                ->value('is_downloadable')
        );
    }
}
