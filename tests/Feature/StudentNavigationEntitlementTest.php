<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Purchase;
use App\Models\User;
use App\Support\StudentNavigation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Inertia\Testing\AssertableInertia as Assert;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class StudentNavigationEntitlementTest extends TestCase
{
    use RefreshDatabase;

    private function student(): User
    {
        return User::factory()->student()->active()->create();
    }

    private function completedPurchase(User $user, string $itemType, array $items): Purchase
    {
        return Purchase::create([
            'user_id' => $user->id,
            'item_type' => $itemType,
            'item_id' => 1,
            'item_title' => 'Test item',
            'items' => $items,
            'subtotal' => 200,
            'discount' => 0,
            'tax' => 0,
            'total' => 200,
            'payment_status' => 'completed',
            'status' => 'completed',
            'purchased_at' => now(),
        ]);
    }

    private function enrollStudent(User $user): Enrollment
    {
        $course = Course::create([
            'title' => 'Test Course',
            'slug' => 'test-course-' . $user->id,
            'description' => 'Test Description',
            'type' => 'with_subjects',
            'is_active' => true,
        ]);

        $batch = $course->batches()->create([
            'name' => 'Test Batch',
            'class_start_date' => now()->addDays(7),
            'class_end_date' => now()->addDays(90),
            'is_active' => true,
        ]);

        return Enrollment::create([
            'user_id' => $user->id,
            'course_id' => $course->id,
            'batch_id' => $batch->id,
            'total_price' => 1000,
            'status' => 'active',
            'admission_status' => 'active',
            'payment_status' => 'completed',
            'enrolled_at' => now(),
        ]);
    }

    #[Test]
    public function student_without_purchases_only_sees_core_nav_flags(): void
    {
        $student = $this->student();

        $this->assertSame([
            'has_classes' => false,
            'has_handnotes' => false,
            'has_video_lectures' => false,
        ], StudentNavigation::for($student));

        $this->actingAs($student)
            ->get(route('student.dashboard'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->where('studentNav.has_classes', false)
                ->where('studentNav.has_handnotes', false)
                ->where('studentNav.has_video_lectures', false)
            );
    }

    #[Test]
    public function student_without_entitlements_cannot_open_product_pages(): void
    {
        $student = $this->student();

        $this->actingAs($student)->get(route('student.courses.index'))
            ->assertRedirect(route('student.dashboard'));

        $this->actingAs($student)->get(route('student.handnotes.index'))
            ->assertRedirect(route('student.dashboard'));

        $this->actingAs($student)->get(route('student.video-lectures.index'))
            ->assertRedirect(route('student.dashboard'));

        $this->actingAs($student)->get(route('student.upcoming-classes'))
            ->assertRedirect(route('student.dashboard'));
    }

    #[Test]
    public function enrolled_student_can_open_classes_and_sees_class_nav(): void
    {
        $student = $this->student();
        $this->enrollStudent($student);

        $this->assertTrue(StudentNavigation::allows($student, 'classes'));
        $this->assertFalse(StudentNavigation::allows($student, 'handnotes'));
        $this->assertFalse(StudentNavigation::allows($student, 'video-lectures'));

        $this->actingAs($student)
            ->get(route('student.courses.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Student/MyCourses')
                ->where('studentNav.has_classes', true)
                ->where('studentNav.has_handnotes', false)
                ->where('studentNav.has_video_lectures', false)
            );
    }

    #[Test]
    public function pending_enrollment_does_not_unlock_classes(): void
    {
        $student = $this->student();
        $enrollment = $this->enrollStudent($student);
        $enrollment->update(['admission_status' => 'payment_pending']);

        $this->assertFalse(StudentNavigation::allows($student, 'classes'));

        $this->actingAs($student)->get(route('student.courses.index'))
            ->assertRedirect(route('student.dashboard'));
    }

    #[Test]
    public function handnote_purchase_unlocks_handnotes_menu_only(): void
    {
        $student = $this->student();

        $this->completedPurchase($student, 'handnote', [
            [
                'item_type' => 'handnote-book',
                'item_id' => 1,
                'item_title' => 'Physics Handnote',
                'metadata' => [
                    'handnote_id' => 1,
                    'book_type' => 'soft_copy',
                ],
            ],
        ]);

        $this->assertTrue(StudentNavigation::allows($student, 'handnotes'));
        $this->assertFalse(StudentNavigation::allows($student, 'classes'));
        $this->assertFalse(StudentNavigation::allows($student, 'video-lectures'));

        $this->actingAs($student)
            ->get(route('student.handnotes.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Student/Handnotes')
                ->where('studentNav.has_handnotes', true)
                ->where('studentNav.has_classes', false)
                ->where('studentNav.has_video_lectures', false)
            );

        $this->actingAs($student)->get(route('student.video-lectures.index'))
            ->assertRedirect(route('student.dashboard'));
    }

    #[Test]
    public function video_lecture_purchase_unlocks_video_lecture_menu_only(): void
    {
        $student = $this->student();

        $this->completedPurchase($student, 'video_lecture', [
            [
                'item_type' => 'video-lecture-version',
                'item_id' => 10,
                'item_title' => 'Math Lecture',
                'metadata' => [
                    'video_lecture_id' => 5,
                    'version_id' => 10,
                ],
            ],
        ]);

        $this->assertTrue(StudentNavigation::allows($student, 'video-lectures'));
        $this->assertFalse(StudentNavigation::allows($student, 'handnotes'));
        $this->assertFalse(StudentNavigation::allows($student, 'classes'));

        $this->actingAs($student)
            ->get(route('student.video-lectures.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Student/VideoLectures')
                ->where('studentNav.has_video_lectures', true)
                ->where('studentNav.has_handnotes', false)
                ->where('studentNav.has_classes', false)
            );
    }

    #[Test]
    public function pending_purchases_do_not_unlock_menus(): void
    {
        $student = $this->student();

        $purchase = $this->completedPurchase($student, 'handnote', [
            [
                'type' => 'handnote-book',
                'id' => 1,
                'name' => 'Physics Handnote',
            ],
        ]);
        $purchase->update(['payment_status' => 'pending']);

        $this->assertFalse(StudentNavigation::allows($student, 'handnotes'));

        $this->actingAs($student)->get(route('student.handnotes.index'))
            ->assertRedirect(route('student.dashboard'));
    }

    #[Test]
    public function mixed_cart_unlocks_each_purchased_product_type(): void
    {
        $student = $this->student();
        $this->enrollStudent($student);

        $this->completedPurchase($student, 'mixed', [
            [
                'type' => 'handnote-book',
                'id' => 1,
                'name' => 'Physics Handnote',
            ],
            [
                'type' => 'video-lecture-version',
                'id' => 10,
                'name' => 'Math Lecture',
            ],
        ]);

        $nav = StudentNavigation::for($student);

        $this->assertTrue($nav['has_classes']);
        $this->assertTrue($nav['has_handnotes']);
        $this->assertTrue($nav['has_video_lectures']);
    }

    #[Test]
    public function navigation_uses_two_queries_and_is_memoized_for_the_request(): void
    {
        $student = $this->student();
        $this->enrollStudent($student);

        for ($i = 0; $i < 15; $i++) {
            $this->completedPurchase($student, 'course', [
                ['type' => 'course', 'id' => $i + 1, 'name' => 'Course '.$i],
            ]);
        }

        $this->completedPurchase($student, 'mixed', [
            ['type' => 'handnote-book', 'id' => 1, 'name' => 'Physics Handnote'],
            ['type' => 'video-lecture-version', 'id' => 10, 'name' => 'Math Lecture'],
        ]);

        DB::flushQueryLog();
        DB::enableQueryLog();

        $nav = StudentNavigation::for($student);
        $this->assertTrue($nav['has_classes']);
        $this->assertTrue($nav['has_handnotes']);
        $this->assertTrue($nav['has_video_lectures']);
        $this->assertCount(2, DB::getQueryLog());

        StudentNavigation::for($student);
        StudentNavigation::allows($student, 'classes');
        $this->assertCount(2, DB::getQueryLog());
    }
}
