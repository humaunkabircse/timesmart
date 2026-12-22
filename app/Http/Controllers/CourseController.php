<?php
namespace App\Http\Controllers;

use App\Models\Course;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Inertia\Inertia;

class CourseController extends Controller
{
    /**
     * Display a listing of all active courses
     */
    public function index()
    {
        // Get all active courses
        $courses = Course::where('is_active', true)
            ->with(['batches.subjects.materials'])
            ->orderBy('order', 'asc')
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function (\App\Models\Course $course) {
                // Get course type
                $courseType = $course->type ?: 'without_subjects';

                // Format batches (subjects are now within batches)
                $formattedBatches = [];
                $allSubjects = []; // Will store subject data with materials for price calculation
                $batches = $course->batches()
                    ->where('is_active', true)
                    ->where(function ($query) {
                        $query->whereNull('admin_closing_date')
                            ->orWhereDate('admin_closing_date', '>=', Carbon::today());
                    })
                    ->get();
                foreach ($batches as $batch) {
                    // Format subjects for this batch (if course type is 'with_subjects')
                    $formattedSubjects = [];
                    if ($courseType === 'with_subjects') {
                        foreach ($batch->activeSubjects as $subject) {
                            $subjectPrice = (float) ($subject->pivot->price ?? $subject->price);

                            // Collect materials and their prices for THIS batch and subject
                            $materialPrices = [];
                            $materials_data = [];
                            $materials_records = \App\Models\BatchSubjectMaterial::where('batch_id', $batch->id)
                                ->where('subject_id', $subject->id)
                                ->where('is_active', true)
                                ->get();

                            foreach ($materials_records as $material) {
                                $materialPrice = (float) $material->price;
                                if ($materialPrice > 0) {
                                    $materialPrices[] = $materialPrice;
                                }

                                $materials_data[] = [
                                    'book_version' => $material->book_version,
                                    'title' => $material->title,
                                    'price' => $material->price,
                                    'file_path' => $material->file_path ? Storage::url($material->file_path) : null,
                                ];
                            }

                            // Store subject data for price calculation
                            if ($subjectPrice > 0) {
                                $allSubjects[] = [
                                    'subject_price' => $subjectPrice,
                                    'max_book_price' => !empty($materialPrices) ? max($materialPrices) : 0,
                                ];
                            }

                            $formattedSubjects[] = [
                                'name' => "{$subject->code} - {$subject->name}",
                                'description' => $subject->description,
                                'price' => $subjectPrice,
                                'materials' => $materials_data,
                            ];
                        }
                    }

                    $formattedBatches[] = [
                        'id' => $batch->id,
                        'name' => $batch->name,
                        'description' => $batch->description,
                        'admin_open_date' => $batch->admin_open_date ? $batch->admin_open_date->format('Y-m-d') : null,
                        'admin_closing_date' => $batch->admin_closing_date ? $batch->admin_closing_date->format('Y-m-d') : null,
                        'class_start_date' => $batch->class_start_date ? $batch->class_start_date->format('Y-m-d') : null,
                        'class_end_date' => $batch->class_end_date ? $batch->class_end_date->format('Y-m-d') : null,
                        'max_students' => $batch->max_students,
                        'current_students' => $batch->current_students,
                        'is_active' => $batch->is_active,
                        'subjects' => $formattedSubjects,
                    ];
                }

                // Calculate price range
                // Minimum: Cheapest single subject price (no book)
                // Maximum: Sum of all subject prices + Sum of most expensive book for each subject (all subjects with all books)
                $minPrice = 0;
                $maxPrice = 0;

                if (!empty($allSubjects)) {
                    // Find the minimum subject price (cheapest single subject)
                    $subjectPrices = array_column($allSubjects, 'subject_price');
                    $subjectPrices = array_filter($subjectPrices, function ($price) {
                        return $price > 0;
                    });
                    $minPrice = !empty($subjectPrices) ? min($subjectPrices) : 0;

                    // Calculate maximum: all subjects + most expensive book for each subject
                    foreach ($allSubjects as $subjectData) {
                        $subjectPrice = (float) $subjectData['subject_price'];
                        $maxBookPrice = (float) $subjectData['max_book_price'];
                        $maxPrice += $subjectPrice + $maxBookPrice;
                    }

                    // Ensure maxPrice is at least minPrice if we have any pricing
                    if ($minPrice > 0 && $maxPrice < $minPrice) {
                        $maxPrice = $minPrice;
                    }
                }

                // Get student count from course students field
                $studentCount = $course->students ?? 0;
                $studentsDisplay = $studentCount > 0 ? number_format($studentCount) . '+' : '0+';

                return [
                    'id' => $course->id,
                    'title' => $course->title,
                    'slug' => $course->slug,
                    'tag' => $course->tag ?? 'Course',
                    'tagColor' => $course->tag_color ?? 'bg-primary-500',
                    'image' => $course->image ? Storage::url($course->image) : 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
                    'description' => $course->description,
                    'shortDescription' => Str::limit($course->description, 100),
                    'course_curriculum' => $course->course_curriculum,
                    'duration' => $course->duration ?? 'N/A',
                    'type' => $courseType,
                    'features' => $course->features ?? [],
                    'what_you_will_learn' => $course->what_you_will_learn ?? [],
                    'price' => $minPrice, // Minimum price
                    'minPrice' => $minPrice,
                    'maxPrice' => $maxPrice,
                    'originalPrice' => null,
                    'students' => $studentsDisplay,
                    'button_text' => $course->button_text ?? 'Enroll Now',
                    'show_price' => $course->show_price ?? true,
                    'batches' => $formattedBatches,
                    'order' => $course->order ?? 0, // Include order field for sorting
                ];
            });

        return Inertia::render('Courses', [
            'courses' => $courses->toArray(),
        ]);
    }

    /**
     * Display the specified course details
     */
    public function show($id)
    {
        $course = Course::where('id', $id)
            ->where('is_active', true)
            ->with(['batches.subjects.materials'])
            ->firstOrFail();

        $courseType = $course->type ?: 'without_subjects';

        // Transform course_curriculum to modules format
        $modules = [];
        if ($course->course_curriculum && is_array($course->course_curriculum)) {
            foreach ($course->course_curriculum as $module) {
                $modules[] = [
                    'title' => $module['title'] ?? '',
                    'description' => '', // Not used in frontend but keeping for compatibility
                    'duration' => $module['duration'] ?? null,
                    'lessons' => $module['items'] ?? [], // Transform items to lessons
                ];
            }
        }

        // For courses with subjects, extract subjects from all batches
        $formattedBatches = [];
        $minPrice = 0;
        $maxPrice = 0;
        $allSubjectsData = []; // For overall price calculation

        if ($courseType === 'with_subjects') {
            $batches = $course->batches()
                ->where('is_active', true)
                ->where(function ($query) {
                    $query->whereNull('admin_closing_date')
                        ->orWhereDate('admin_closing_date', '>=', Carbon::today());
                })
                ->get();

            foreach ($batches as $batch) {
                $batchSubjects = [];
                foreach ($batch->activeSubjects as $subject) {
                    $subjectPrice = (float) ($subject->pivot->price ?? $subject->price);

                    // Collect materials and their prices for THIS batch and subject
                    $materialPrices = [];
                    $books = [];
                    $materials = \App\Models\BatchSubjectMaterial::where('batch_id', $batch->id)
                        ->where('subject_id', $subject->id)
                        ->where('is_active', true)
                        ->get();

                    foreach ($materials as $material) {
                        $materialPrice = (float) $material->price;
                        if ($materialPrice > 0) {
                            $materialPrices[] = $materialPrice;
                        }

                        // Transform book_version to version and language
                        $version = ucfirst(str_replace('_', ' ', $material->book_version));
                        $language = 'English';
                        if ($material->book_version === 'bangla_book') {
                            $language = 'বাংলা';
                        } elseif ($material->book_version === 'english_book') {
                            $language = 'English';
                        } elseif ($material->book_version === 'no_book') {
                            continue; // Skip no_book option
                        }

                        $books[] = [
                            'id' => $material->id,
                            'version' => $version,
                            'language' => $language,
                            'price' => $materialPrice,
                        ];
                    }

                    // Store subject data for overall price calculation
                    if ($subjectPrice > 0) {
                        $allSubjectsData[] = [
                            'subject_price' => $subjectPrice,
                            'max_book_price' => !empty($materialPrices) ? max($materialPrices) : 0,
                        ];
                    }

                    $batchSubjects[] = [
                        'id' => $subject->id,
                        'name' => "{$subject->code} - {$subject->name}",
                        'price' => $subjectPrice,
                        'image' => ($subject->pivot->image ?? $subject->image) ? Storage::url($subject->pivot->image ?? $subject->image) : null,
                        'books' => $books,
                    ];
                }

                $formattedBatches[] = [
                    'id' => $batch->id,
                    'name' => $batch->name,
                    'description' => $batch->description,
                    'subjects' => $batchSubjects,
                ];
            }

            // Calculate overall price range for the course display
            if (!empty($allSubjectsData)) {
                $subjectPrices = array_column($allSubjectsData, 'subject_price');
                $subjectPrices = array_filter($subjectPrices, function ($price) {
                    return $price > 0;
                });
                $minPrice = !empty($subjectPrices) ? min($subjectPrices) : 0;

                foreach ($allSubjectsData as $subjectData) {
                    $maxPrice += (float) $subjectData['subject_price'] + (float) $subjectData['max_book_price'];
                }

                if ($minPrice > 0 && $maxPrice < $minPrice) {
                    $maxPrice = $minPrice;
                }
            }
        }

        // Get student count from course students field
        $studentCount = $course->students ?? 0;
        $studentsDisplay = $studentCount > 0 ? number_format($studentCount) . '+' : '0+';

        // Transform what_you_will_learn to learnings
        $learnings = $course->what_you_will_learn ?? [];

        $formattedCourse = [
            'id' => $course->id,
            'type' => $courseType === 'with_subjects' ? 'with_subjects' : 'simple',
            'title' => $course->title,
            'description' => $course->description,
            'fullDescription' => $course->description,
            'tag' => $course->tag,
            'tagColor' => $course->tag_color ? str_replace('bg-', 'bg-', $course->tag_color) : 'bg-primary-500',
            'image' => $course->image ? Storage::url($course->image) : null,
            'duration' => $course->duration,
            'price' => $minPrice,
            'minPrice' => $minPrice,
            'maxPrice' => $maxPrice,
            'originalPrice' => null,
            'students' => $studentsDisplay,
            'button_text' => $course->button_text ?? 'Enroll Now',
            'show_price' => $course->show_price ?? true,
            'modules' => $modules,
            'learnings' => $learnings,
            'features' => $course->features ?? [],
            'batches' => $formattedBatches,
            'show_hero_section' => $course->show_hero_section ?? true,
        ];

        return Inertia::render('CourseDetails', [
            'course' => $formattedCourse,
        ]);
    }
}
