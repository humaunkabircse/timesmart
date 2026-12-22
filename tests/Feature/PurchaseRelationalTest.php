<?php

namespace Tests\Feature;

use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\PurchaseItemBook;
use App\Models\User;
use App\Models\Service;
use App\Models\ServiceRequest;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

class PurchaseRelationalTest extends TestCase
{
    use RefreshDatabase;

    public function test_automatic_hierarchical_item_creation()
    {
        $user = User::factory()->create();

        // Mock a service request for the service check
        $service = Service::create([
            'name' => 'Sample Service',
            'price' => 500,
            'slug' => 'sample-service',
        ]);

        $itemsJson = [
            [
                'type' => 'course',
                'id' => 1,
                'name' => 'Full Course',
                'price' => 1000,
                'quantity' => 1,
                'metadata' => [
                    'selectedItems' => [
                        [
                            'subject_id' => 10,
                            'subjectName' => 'Logic 101',
                            'price' => 200,
                            'bookVersion' => 'Bangla',
                            'bookPrice' => 50
                        ],
                        [
                            'subject_id' => 11,
                            'subjectName' => 'Logic 102',
                            'price' => 200,
                            'bookVersion' => 'No Book',
                            'bookPrice' => 0
                        ]
                    ]
                ]
            ],
            [
                'type' => 'print-copy-handnote',
                'id' => 20,
                'name' => 'Physics Handnote',
                'price' => 150,
                'quantity' => 1,
                'metadata' => [
                    'version' => 'English',
                    'subject_id' => 15
                ]
            ],
            [
                'type' => 'service',
                'id' => $service->id,
                'name' => 'Sample Service',
                'price' => 500,
                'quantity' => 1,
                'metadata' => [
                    'service_id' => $service->id
                ]
            ]
        ];

        $purchase = Purchase::create([
            'user_id' => $user->id,
            'invoice_number' => 'INV-TEST-001',
            'items' => $itemsJson,
            'subtotal' => 1850,
            'total' => 1850,
            'payment_status' => 'paid',
            'purchased_at' => now(),
        ]);

        // Create the ServiceRequest manually since we're testing the link
        ServiceRequest::create([
            'service_id' => $service->id,
            'purchase_id' => $purchase->id,
            'user_id' => $user->id,
            'request_number' => 'REQ-001',
            'status' => 'pending'
        ]);

        // Trigger the item creation (or it happened on created event)
        // Since we created it, it should have already happened.
        // Let's re-run it just in case clear and run
        $purchase->purchaseItems()->delete();
        $purchase->createPurchaseItemsFromJson();

        // 1. Verify Course Hierarchy
        /** @var PurchaseItem $courseItem */
        $courseItem = $purchase->purchaseItems()->where('item_type', 'course')->first();
        $this->assertNotNull($courseItem);
        $this->assertEquals(1000, $courseItem->price);

        // Subject with book
        /** @var PurchaseItem $subject10 */
        $subject10 = $courseItem->children()->where('item_id', 10)->first();
        $this->assertNotNull($subject10);
        $this->assertEquals('course_subject', $subject10->item_type);

        $book10 = $subject10->children()->where('item_type', 'course_book')->first();
        $this->assertNotNull($book10);
        $this->assertEquals(50, $book10->price);
        $this->assertEquals('Logic 101 Book (Bangla)', $book10->item_title);

        $bookRecord10 = PurchaseItemBook::where('purchase_item_id', $book10->id)->first();
        $this->assertNotNull($bookRecord10);
        $this->assertEquals('Bangla', $bookRecord10->book_version);

        // Subject without book
        /** @var PurchaseItem $subject11 */
        $subject11 = $courseItem->children()->where('item_id', 11)->first();
        $this->assertNotNull($subject11);
        $this->assertEquals(0, $subject11->children()->count());

        // 2. Verify Handnote Hierarchy
        /** @var PurchaseItem $handnoteItem */
        $handnoteItem = $purchase->purchaseItems()->where('item_type', 'print-copy-handnote')->first();
        $this->assertNotNull($handnoteItem);
        $this->assertEquals(150, $handnoteItem->price);

        // Subject child
        /** @var PurchaseItem $handnoteSubject */
        $handnoteSubject = $handnoteItem->children()->where('item_type', 'handnote_subject')->first();
        $this->assertNotNull($handnoteSubject);
        $this->assertEquals(15, $handnoteSubject->item_id);

        /** @var PurchaseItemBook $handnoteBook */
        $handnoteBook = PurchaseItemBook::where('purchase_item_id', $handnoteSubject->id)->first();
        $this->assertNotNull($handnoteBook);
        $this->assertEquals('English', $handnoteBook->book_version);
        $this->assertEquals(15, $handnoteBook->subject_id);

        // 3. Verify Service
        /** @var PurchaseItem $serviceItem */
        $serviceItem = $purchase->purchaseItems()->where('item_type', 'service')->first();
        $this->assertNotNull($serviceItem);

        $requestItem = $serviceItem->children()->where('item_type', 'service_request')->first();
        $this->assertNotNull($requestItem);
        $this->assertEquals('Request: REQ-001', $requestItem->item_title);
    }

    public function test_migration_command_rebuilds_hierarchy()
    {
        $user = User::factory()->create();

        $itemsJson = [
            [
                'type' => 'course',
                'id' => 1,
                'name' => 'Full Course',
                'price' => 1000,
                'quantity' => 1,
                'metadata' => [
                    'selectedItems' => [
                        [
                            'subject_id' => 10,
                            'subjectName' => 'Logic 101',
                            'price' => 200,
                            'bookVersion' => 'Bangla',
                            'bookPrice' => 50
                        ]
                    ]
                ]
            ]
        ];

        $purchase = Purchase::create([
            'user_id' => $user->id,
            'invoice_number' => 'INV-TEST-002',
            'items' => $itemsJson,
            'subtotal' => 1050,
            'total' => 1050,
            'purchased_at' => now(),
        ]);

        // Manually clear items created by observer
        PurchaseItem::truncate();
        PurchaseItemBook::truncate();

        // Run the command
        Artisan::call('migrate:purchase-items', ['--force' => true]);

        // Verify hierarchy was rebuilt
        $this->assertEquals(3, PurchaseItem::count()); // course, subject, book
        /** @var PurchaseItem $course */
        $course = PurchaseItem::where('item_type', 'course')->first();
        /** @var PurchaseItem $subject */
        $subject = $course->children()->first();
        /** @var PurchaseItem $book */
        $book = $subject->children()->first();

        $this->assertNotNull($book);
        $this->assertEquals('course_book', $book->item_type);
        $this->assertEquals($subject->id, $book->parent_id);
    }
}
