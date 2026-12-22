<?php

namespace Tests\Feature;

use App\Http\Controllers\PaymentController;
use App\Models\Purchase;
use App\Models\PurchaseSms;
use App\Models\SiteSetting;
use App\Models\User;
use App\Services\SmsService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class PurchaseSmsKindTest extends TestCase
{
    use RefreshDatabase;

    private function softBook(string $title, string $version = 'english'): array
    {
        return [
            'type' => 'handnote-book',
            'item_type' => 'handnote-book',
            'name' => $title,
            'item_title' => $title,
            'price' => 100,
            'quantity' => 1,
            'metadata' => [
                'book_type' => 'soft_copy',
                'book_version' => $version,
                'book_name' => $title,
            ],
        ];
    }

    private function printBook(string $title, string $version = 'bangla'): array
    {
        return [
            'type' => 'handnote-book',
            'item_type' => 'handnote-book',
            'name' => $title,
            'item_title' => $title,
            'price' => 150,
            'quantity' => 1,
            'metadata' => [
                'book_type' => 'print_copy',
                'book_version' => $version,
                'book_name' => $title,
            ],
        ];
    }

    private function videoItem(string $title, string $link): array
    {
        return [
            'type' => 'video-lecture-version',
            'item_type' => 'video-lecture-version',
            'name' => $title,
            'item_title' => $title,
            'price' => 200,
            'quantity' => 1,
            'metadata' => [
                'version_type' => 'completed',
                'drive_link' => $link,
                'video_lecture_title' => $title,
            ],
        ];
    }

    private function courseItem(string $title): array
    {
        return [
            'type' => 'course',
            'item_type' => 'course',
            'name' => $title,
            'item_title' => $title,
            'price' => 1000,
            'quantity' => 1,
            'metadata' => [],
        ];
    }

    #[Test]
    public function two_soft_non_downloadable_books_classify_into_one_bucket_with_both_items(): void
    {
        $items = [
            $this->softBook('Banking Job Solution', 'english'),
            $this->softBook('Math Guide', 'bangla'),
        ];

        $buckets = SmsService::classifyPurchaseItems($items);

        $this->assertArrayHasKey(SmsService::KIND_SOFT_NON_DOWNLOADABLE, $buckets);
        $this->assertCount(1, $buckets);
        $this->assertCount(2, $buckets[SmsService::KIND_SOFT_NON_DOWNLOADABLE]);

        $short = SmsService::buildItemsShort($buckets[SmsService::KIND_SOFT_NON_DOWNLOADABLE]);
        $this->assertStringContainsString('(english)', $short);
        $this->assertStringContainsString('(bangla)', $short);
    }

    #[Test]
    public function two_print_books_classify_into_one_print_bucket(): void
    {
        $items = [
            $this->printBook('Print Alpha', 'english'),
            $this->printBook('Print Beta', 'bangla'),
        ];

        $buckets = SmsService::classifyPurchaseItems($items);

        $this->assertArrayHasKey(SmsService::KIND_PRINT, $buckets);
        $this->assertCount(1, $buckets);
        $this->assertCount(2, $buckets[SmsService::KIND_PRINT]);

        $short = SmsService::buildItemsShort($buckets[SmsService::KIND_PRINT]);
        $this->assertNotSame('', $short);
        $this->assertStringContainsString(',', $short);
    }

    #[Test]
    public function two_video_items_classify_into_one_video_bucket_with_both_links(): void
    {
        $items = [
            $this->videoItem('101 - English', 'https://drive.google.com/a'),
            $this->videoItem('102 - Math', 'https://drive.google.com/b'),
        ];

        $buckets = SmsService::classifyPurchaseItems($items);

        $this->assertArrayHasKey(SmsService::KIND_VIDEO, $buckets);
        $this->assertCount(1, $buckets);
        $this->assertCount(2, $buckets[SmsService::KIND_VIDEO]);

        $links = SmsService::buildVideoLinks($buckets[SmsService::KIND_VIDEO]);
        $this->assertStringContainsString('https://drive.google.com/a', $links);
        $this->assertStringContainsString('https://drive.google.com/b', $links);
    }

    #[Test]
    public function mixed_course_and_soft_books_produce_two_kinds_with_all_soft_books_together(): void
    {
        $items = [
            $this->courseItem('Banking Full Course'),
            $this->softBook('Soft One', 'english'),
            $this->softBook('Soft Two', 'bangla'),
        ];

        $buckets = SmsService::classifyPurchaseItems($items);

        $this->assertArrayHasKey(SmsService::KIND_COURSE, $buckets);
        $this->assertArrayHasKey(SmsService::KIND_SOFT_NON_DOWNLOADABLE, $buckets);
        $this->assertCount(2, $buckets);
        $this->assertCount(1, $buckets[SmsService::KIND_COURSE]);
        $this->assertCount(2, $buckets[SmsService::KIND_SOFT_NON_DOWNLOADABLE]);
    }

    #[Test]
    public function send_purchase_sms_sends_one_message_per_kind_and_blocks_duplicate_without_force(): void
    {
        SiteSetting::setValue('sms_enabled', '0');
        SiteSetting::setValue('sms_gateway', 'log');

        $user = User::factory()->create([
            'phone' => '01712345678',
            'name' => 'SMS Tester',
        ]);

        $items = [
            $this->softBook('Soft Book A', 'english'),
            $this->softBook('Soft Book B', 'bangla'),
        ];
        $items[0]['metadata']['_user_temp_password'] = 'temp-pass';

        $purchase = Purchase::create([
            'user_id' => $user->id,
            'item_type' => 'handnote',
            'item_title' => 'Soft books',
            'items' => $items,
            'subtotal' => 200,
            'discount' => 0,
            'tax' => 0,
            'payment_processing_fee' => 0,
            'courier_charge' => 0,
            'total' => 200,
            'payment_method' => 'sslcommerz',
            'payment_status' => 'completed',
            'status' => 'completed',
            'purchased_at' => now(),
            'billing_name' => $user->name,
            'billing_phone' => $user->phone,
        ]);

        $controller = app(PaymentController::class);
        $controller->sendPurchaseSms($purchase);

        $this->assertNotNull($purchase->fresh()->sms_sent_at);
        $this->assertSame(1, PurchaseSms::where('purchase_id', $purchase->id)->count());

        $sms = PurchaseSms::where('purchase_id', $purchase->id)->first();
        $this->assertNotNull($sms);
        $this->assertStringContainsString('(english)', $sms->sms);
        $this->assertStringContainsString('(bangla)', $sms->sms);

        // Second call without force must not send again
        $controller->sendPurchaseSms($purchase->fresh());
        $this->assertSame(1, PurchaseSms::where('purchase_id', $purchase->id)->count());

        // Force resend allowed
        $controller->sendPurchaseSms($purchase->fresh(), true);
        $this->assertSame(2, PurchaseSms::where('purchase_id', $purchase->id)->count());
    }

    #[Test]
    public function mixed_course_and_soft_send_two_sms_records_once(): void
    {
        SiteSetting::setValue('sms_enabled', '0');
        SiteSetting::setValue('sms_gateway', 'log');

        $user = User::factory()->create([
            'phone' => '01812345678',
            'name' => 'Mixed Tester',
        ]);

        $items = [
            $this->courseItem('Admission Course'),
            $this->softBook('Soft Pack A', 'english'),
            $this->softBook('Soft Pack B', 'bangla'),
        ];
        $items[0]['metadata']['_user_temp_password'] = 'course-pass';

        $purchase = Purchase::create([
            'user_id' => $user->id,
            'item_type' => 'mixed',
            'item_title' => 'Course + soft',
            'items' => $items,
            'subtotal' => 1200,
            'discount' => 0,
            'tax' => 0,
            'payment_processing_fee' => 0,
            'courier_charge' => 0,
            'total' => 1200,
            'payment_method' => 'sslcommerz',
            'payment_status' => 'completed',
            'status' => 'completed',
            'purchased_at' => now(),
            'billing_name' => $user->name,
            'billing_phone' => $user->phone,
        ]);

        app(PaymentController::class)->sendPurchaseSms($purchase);

        $this->assertSame(2, PurchaseSms::where('purchase_id', $purchase->id)->count());

        app(PaymentController::class)->sendPurchaseSms($purchase->fresh());
        $this->assertSame(2, PurchaseSms::where('purchase_id', $purchase->id)->count());
    }
}
