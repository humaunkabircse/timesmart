<?php

namespace Tests\Feature;

use App\Models\District;
use App\Models\Division;
use App\Models\Purchase;
use App\Models\Subject;
use App\Models\Thana;
use App\Models\User;
use App\Models\VideoLecture;
use App\Models\VideoLectureSubject;
use App\Models\VideoLectureVersion;
use App\Support\StudentNavigation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class CustomVideoLectureOrderTest extends TestCase
{
    use RefreshDatabase;

    private function adminWithCreatePermission(): User
    {
        $admin = User::factory()->admin()->create();
        Permission::findOrCreate('create video lecture order');
        $admin->givePermissionTo('create video lecture order');

        return $admin;
    }

    /**
     * @return array{
     *     division: Division,
     *     district: District,
     *     thana: Thana,
     *     lecture: VideoLecture,
     *     lectureSubject: VideoLectureSubject,
     *     version: VideoLectureVersion,
     *     subject: Subject
     * }
     */
    private function createCatalog(): array
    {
        $division = Division::create([
            'name' => 'Dhaka',
            'is_active' => true,
        ]);

        $district = District::create([
            'division_id' => $division->id,
            'name' => 'Dhaka',
            'is_active' => true,
        ]);

        $thana = Thana::create([
            'district_id' => $district->id,
            'name' => 'Gulshan',
            'is_active' => true,
        ]);

        $subject = Subject::create([
            'name' => 'Math',
            'code' => 101,
            'is_active' => true,
        ]);

        $lecture = VideoLecture::create([
            'title' => 'Banking Video Pack',
            'slug' => 'banking-video-pack-' . uniqid(),
            'is_active' => true,
            'order' => 1,
        ]);

        $lectureSubject = VideoLectureSubject::create([
            'video_lecture_id' => $lecture->id,
            'subject_id' => $subject->id,
            'is_active' => true,
            'order' => 1,
        ]);

        $version = VideoLectureVersion::create([
            'video_lecture_subject_id' => $lectureSubject->id,
            'version_type' => 'completed',
            'drive_link' => 'https://drive.google.com/test-folder',
            'price' => 500,
            'is_active' => true,
        ]);

        return compact('division', 'district', 'thana', 'lecture', 'lectureSubject', 'version', 'subject');
    }

    #[Test]
    public function authorized_admin_can_create_custom_video_lecture_order(): void
    {
        $admin = $this->adminWithCreatePermission();
        $catalog = $this->createCatalog();

        $response = $this->actingAs($admin)->postJson(route('admin.custom-video-lecture-order.store'), [
            'billing_name' => 'Rahim Student',
            'billing_phone' => '01712345678',
            'billing_email' => 'rahim@example.com',
            'billing_street' => '12 Test Road',
            'billing_division_id' => $catalog['division']->id,
            'billing_district_id' => $catalog['district']->id,
            'billing_thana_id' => $catalog['thana']->id,
            'billing_post' => '1212',
            'video_lecture_id' => $catalog['lecture']->id,
            'selected_versions' => [
                [
                    'version_id' => $catalog['version']->id,
                    'price' => 450,
                ],
            ],
            'discount_amount' => 50,
            'payment_amount' => 450,
        ]);

        $response->assertOk()
            ->assertJson([
                'success' => true,
            ]);

        $this->assertDatabaseHas('users', [
            'phone' => '01712345678',
            'name' => 'Rahim Student',
            'role' => 'student',
        ]);

        $user = User::where('phone', '01712345678')->first();
        $this->assertNotNull($user);

        $purchase = Purchase::where('user_id', $user->id)->first();
        $this->assertNotNull($purchase);
        $this->assertSame('video_lecture', $purchase->item_type);
        $this->assertSame((int) $catalog['lecture']->id, (int) $purchase->item_id);
        $this->assertSame('completed', $purchase->payment_status);
        $this->assertSame('manual', $purchase->payment_method);
        $this->assertFalse((bool) $purchase->has_physical_product);
        $this->assertEquals(450.0, (float) $purchase->total);
        $this->assertEquals(450.0, (float) $purchase->subtotal);
        $this->assertEquals(50.0, (float) $purchase->discount);

        $items = $purchase->items;
        $this->assertCount(1, $items);
        $this->assertSame('video-lecture-version', $items[0]['item_type'] ?? $items[0]['type'] ?? null);
        $this->assertSame($catalog['version']->id, $items[0]['item_id'] ?? $items[0]['id'] ?? null);
        $this->assertSame('https://drive.google.com/test-folder', $items[0]['metadata']['drive_link'] ?? null);
        $this->assertSame($catalog['lecture']->id, $items[0]['metadata']['video_lecture_id'] ?? null);
        $this->assertEquals(450.0, (float) ($items[0]['price'] ?? 0));

        $this->assertTrue(StudentNavigation::allows($user, 'video-lectures'));
    }

    #[Test]
    public function unauthorized_user_cannot_create_custom_video_lecture_order(): void
    {
        $admin = User::factory()->admin()->create();
        Permission::findOrCreate('create video lecture order');
        $catalog = $this->createCatalog();

        $response = $this->actingAs($admin)->postJson(route('admin.custom-video-lecture-order.store'), [
            'billing_name' => 'Unauthorized Order',
            'billing_phone' => '01712345679',
            'billing_street' => '12 Test Road',
            'billing_division_id' => $catalog['division']->id,
            'billing_district_id' => $catalog['district']->id,
            'billing_thana_id' => $catalog['thana']->id,
            'video_lecture_id' => $catalog['lecture']->id,
            'selected_versions' => [
                [
                    'version_id' => $catalog['version']->id,
                    'price' => 500,
                ],
            ],
            'discount_amount' => 0,
            'payment_amount' => 500,
        ]);

        $response->assertForbidden();
        $this->assertDatabaseMissing('purchases', [
            'billing_phone' => '01712345679',
        ]);
    }

    #[Test]
    public function authorized_admin_can_view_create_form(): void
    {
        $admin = $this->adminWithCreatePermission();
        $this->createCatalog();

        $this->actingAs($admin)
            ->get(route('admin.custom-video-lecture-order.create'))
            ->assertOk()
            ->assertSee('Custom Video Lecture Order')
            ->assertSee('Banking Video Pack');
    }
}
