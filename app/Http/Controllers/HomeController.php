<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\FreeResource;
use App\Models\Handnote;
use App\Models\Library;
use App\Models\ResourcePerson;
use App\Models\SiteSetting;
use App\Models\VideoLecture;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Inertia\Inertia;

class HomeController extends Controller
{
    public function index()
    {
        // Prioritize course ID 7 first (as mentioned by user)
        $courseWithBooks = Course::where('id', 7)
            ->where('is_active', true)
            ->with(['batches.subjects.materials'])
            ->first();

        // If course 7 not found, try to find course with type 'with_subjects' that has subjects in batches
        if (!$courseWithBooks) {
            $courseWithBooks = Course::where('is_active', true)
                ->where('type', 'with_subjects')
                ->whereHas('batches.subjects')
                ->with(['batches.subjects.materials'])
                ->first();
        }

        // If still not found, try to find any course with subjects in batches
        if (!$courseWithBooks) {
            $courseWithBooks = Course::where('is_active', true)
                ->whereHas('batches.subjects')
                ->with(['batches.subjects.materials'])
                ->first();
        }

        // Get all active courses for the courses section
        $allCourses = Course::where('is_active', true)
            ->with(['batches.subjects.materials'])
            ->orderBy('order', 'asc')
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function (\App\Models\Course $course) {
                // Get course type
                $courseType = $course->type ?: 'without_subjects';

                // Format batches (subjects are now within batches)
                $formattedBatches = [];
                $batches = $course->batches()->where('is_active', true)->get();

                // For price range calculation: collect all subjects and their materials
                $allSubjects = []; // Will store subject data with materials for price calculation
    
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

                return [
                    'id' => $course->id,
                    'title' => $course->title,
                    'slug' => $course->slug,
                    'tag' => $course->tag,
                    'tagColor' => $course->tag_color,
                    'image' => $course->image ? Storage::url($course->image) : null,
                    'description' => $course->description,
                    'shortDescription' => Str::limit($course->description, 100), // For CoursesSection component
                    'course_curriculum' => $course->course_curriculum,
                    'duration' => $course->duration,
                    'type' => $courseType,
                    'features' => $course->features,
                    'what_you_will_learn' => $course->what_you_will_learn,
                    'price' => $minPrice, // Minimum price
                    'minPrice' => $minPrice,
                    'maxPrice' => $maxPrice,
                    'originalPrice' => null,
                    'students' => ($course->students ?? 0) > 0 ? number_format($course->students) . '+' : '0+',
                    'button_text' => $course->button_text ?? 'Enroll Now',
                    'show_price' => $course->show_price ?? true,
                    'batches' => $formattedBatches,
                    'order' => $course->order ?? 0, // Include order field for sorting
                ];
            });

        // Format the featured course for display
        $featuredCourse = null;
        if ($courseWithBooks) {
            $courseType = $courseWithBooks->type ?: 'without_subjects';

            // Format batches (subjects are now within batches)
            $formattedBatches = [];
            $allSubjects = []; // For price calculation
            $batches = $courseWithBooks->batches()->where('is_active', true)->get();
            foreach ($batches as $batch) {
                // Format subjects for this batch (if course type is 'with_subjects')
                $formattedSubjects = [];
                if ($courseType === 'with_subjects') {
                    foreach ($batch->activeSubjects as $subject) { // Changed to activeSubjects
                        $subjectPrice = (float) ($subject->pivot->price ?? $subject->price); // Changed to use pivot price

                        // Collect materials and their prices for THIS batch and subject
                        $materialPrices = [];
                        $materials_data = [];
                        $materials_records = \App\Models\BatchSubjectMaterial::where('batch_id', $batch->id) // Filter by batch ID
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
                            'price' => $subjectPrice, // Changed to use subjectPrice
                            'materials' => $materials_data, // Changed to materials_data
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

            // Calculate price range for featured course
            $minPrice = 0;
            $maxPrice = 0;

            if (!empty($allSubjects)) {
                $subjectPrices = array_column($allSubjects, 'subject_price');
                $subjectPrices = array_filter($subjectPrices, function ($price) {
                    return $price > 0;
                });
                $minPrice = !empty($subjectPrices) ? min($subjectPrices) : 0;

                foreach ($allSubjects as $subjectData) {
                    $subjectPrice = (float) $subjectData['subject_price'];
                    $maxBookPrice = (float) $subjectData['max_book_price'];
                    $maxPrice += $subjectPrice + $maxBookPrice;
                }

                if ($minPrice > 0 && $maxPrice < $minPrice) {
                    $maxPrice = $minPrice;
                }
            }

            $featuredCourse = [
                'id' => $courseWithBooks->id,
                'title' => $courseWithBooks->title,
                'slug' => $courseWithBooks->slug,
                'tag' => $courseWithBooks->tag,
                'tagColor' => $courseWithBooks->tag_color,
                'image' => $courseWithBooks->image ? Storage::url($courseWithBooks->image) : null,
                'description' => $courseWithBooks->description,
                'shortDescription' => Str::limit($courseWithBooks->description, 100),
                'course_curriculum' => $courseWithBooks->course_curriculum,
                'duration' => $courseWithBooks->duration,
                'type' => $courseType,
                'features' => $courseWithBooks->features,
                'what_you_will_learn' => $courseWithBooks->what_you_will_learn,
                'price' => $minPrice,
                'minPrice' => $minPrice,
                'maxPrice' => $maxPrice,
                'originalPrice' => null,
                'students' => ($courseWithBooks->students ?? 0) > 0 ? number_format($courseWithBooks->students) . '+' : '0+',
                'button_text' => $courseWithBooks->button_text ?? 'Enroll Now',
                'show_price' => $courseWithBooks->show_price ?? true,
                'batches' => $formattedBatches,
                'order' => $courseWithBooks->order ?? 0, // Include order field for sorting
            ];
        }

        // Reorder courses to put featured course first
        $courses = $allCourses->toArray();
        if ($featuredCourse) {
            // Remove featured course from the list if it exists (to avoid duplicates)
            $courses = array_filter($courses, function ($course) use ($featuredCourse) {
                return isset($course['id']) && $course['id'] != $featuredCourse['id'];
            });
            // Add featured course at the beginning
            array_unshift($courses, $featuredCourse);
            // Re-index array
            $courses = array_values($courses);
        } else {
            // If no featured course, just use all courses
            $courses = $allCourses->toArray();
        }

        // Sort courses by order field to ensure proper ordering
        usort($courses, function ($a, $b) {
            $orderA = $a['order'] ?? 0;
            $orderB = $b['order'] ?? 0;
            if ($orderA == $orderB) {
                // If order is the same, maintain current order (or sort by created_at if available)
                return 0;
            }
            return ($orderA < $orderB) ? -1 : 1;
        });


        // Get free resources for the homepage (all active resources, no limit)
        $freeResources = FreeResource::where('is_active', true)
            ->orderBy('order', 'asc')
            ->get()
            ->map(function ($resource) {
                // Get short description for homepage card (first 150 characters)
                $shortDescription = $resource->description ? Str::limit(strip_tags($resource->description), 150) : null;

                $data = [
                    'id' => $resource->id,
                    'title' => $resource->title,
                    'description' => $resource->description,
                    'short_description' => $shortDescription,
                    'is_downloadable' => $resource->is_downloadable ?? true,
                    'items' => [],
                ];

                // Load items using the relationship
                try {
                    $items = $resource->activeItems;
                    $data['items'] = $items->map(function ($item) {
                        return [
                            'id' => $item->id,
                            'item_type' => $item->item_type,
                            'title' => $item->title,
                            'description' => $item->description,
                            'file_url' => $item->file_url ?? null,
                            'resource_link' => $item->resource_link ?? null,
                            'thumbnail_url' => $item->thumbnail_url ?? null,
                        ];
                    })->toArray();
                } catch (\Exception $e) {
                    // If error loading items, just use empty array
                    $data['items'] = [];
                }

                // Add thumbnail URL if available
                if ($resource->thumbnail_url) {
                    $data['thumbnail_url'] = $resource->thumbnail_url;
                }

                return $data;
            });

        // Get active handnotes for homepage display
        $handnotes = Handnote::where('is_active', true)
            ->with(['activeBooks.activeVersions'])
            ->orderBy('order', 'asc')
            ->orderBy('created_at', 'desc')
            ->limit(6) // Limit to 6 for homepage
            ->get()
            ->map(function ($handnote) {
                // Calculate price range from book versions
                $prices = collect();
                foreach ($handnote->activeBooks as $book) {
                    foreach ($book->activeVersions as $version) {
                        if ($version->price > 0) {
                            $prices->push($version->price);
                        }
                    }
                }

                $minPrice = $prices->isNotEmpty() ? $prices->min() : 0;
                $maxPrice = $prices->isNotEmpty() ? $prices->max() : 0;

                return [
                    'id' => $handnote->id,
                    'title' => $handnote->title,
                    'slug' => $handnote->slug,
                    'description' => $handnote->description,
                    'thumbnail' => $handnote->thumbnail ? Storage::url($handnote->thumbnail) : null,
                    'minPrice' => $minPrice,
                    'maxPrice' => $maxPrice,
                    'booksCount' => $handnote->activeBooks->count(),
                    'order' => $handnote->order ?? 0,
                    'show_price_on_homepage' => $handnote->show_price_on_homepage ?? true,
                ];
            });

        // Get active video lectures for homepage (2-column course-style section)
        $videoLectures = VideoLecture::where('is_active', true)
            ->with(['activeLectureSubjects.activeVersions'])
            ->orderBy('order', 'asc')
            ->orderBy('created_at', 'desc')
            ->limit(6)
            ->get()
            ->map(function (VideoLecture $lecture) {
                $prices = collect();
                foreach ($lecture->activeLectureSubjects as $lectureSubject) {
                    foreach ($lectureSubject->activeVersions as $version) {
                        if ($version->price > 0) {
                            $prices->push((float) $version->price);
                        }
                    }
                }

                return [
                    'id' => $lecture->id,
                    'title' => $lecture->title,
                    'slug' => $lecture->slug,
                    'description' => $lecture->description,
                    'thumbnail' => $lecture->thumbnail ? Storage::url($lecture->thumbnail) : null,
                    'minPrice' => $prices->isNotEmpty() ? $prices->min() : 0,
                    'maxPrice' => $prices->isNotEmpty() ? $prices->max() : 0,
                    'subjectsCount' => $lecture->activeLectureSubjects->count(),
                    'order' => $lecture->order ?? 0,
                    'show_price_on_homepage' => $lecture->show_price_on_homepage ?? true,
                    'button_text' => $lecture->button_text ?? 'Buy Now',
                    'is_active' => true,
                ];
            });

        // Get question bank categories for homepage display
        $questionBankCategories = \App\Models\QuestionBankCategory::where('is_active', true)
            ->orderBy('order', 'asc')
            ->orderBy('name', 'asc')
            ->get()
            ->map(function ($category) {
                return [
                    'id' => $category->id,
                    'name' => $category->name,
                    'slug' => $category->slug,
                ];
            });

        // Get homepage section settings
        $settings = SiteSetting::getAll();

        $heroSideButtons = json_decode($settings['home_hero_side_buttons'] ?? '[]', true);
        $heroSideButtons = is_array($heroSideButtons) ? array_values($heroSideButtons) : [];

        // Homepage section settings
        $homepageSettings = [
            'heroSlider' => [
                'enabled' => ($settings['home_hero_slider_enabled'] ?? '1') === '1',
            ],
            'courses' => [
                'enabled' => ($settings['home_courses_enabled'] ?? '1') === '1',
                'title' => $settings['home_courses_title'] ?? 'Our Courses',
                'description' => $settings['home_courses_description'] ?? 'Choose from our comprehensive range of banking and finance courses designed to elevate your career',
            ],
            'freeResources' => [
                'enabled' => ($settings['home_free_resources_enabled'] ?? '1') === '1',
                'title' => $settings['home_free_resources_title'] ?? 'Free Resources',
                'description' => $settings['home_free_resources_description'] ?? 'Access our collection of free educational videos covering banking, finance, and career development topics',
            ],
            'handnote' => [
                'enabled' => ($settings['home_handnote_enabled'] ?? '1') === '1',
                'title' => $settings['home_handnote_title'] ?? 'Handnotes',
                'description' => $settings['home_handnote_description'] ?? 'Access comprehensive handnotes in both soft copy and print copy formats. Choose your preferred version and category.',
            ],
            'videoLectures' => [
                'enabled' => ($settings['home_video_lectures_enabled'] ?? '1') === '1',
                'title' => $settings['home_video_lectures_title'] ?? 'Video Lectures',
                'description' => $settings['home_video_lectures_description'] ?? 'Purchase recorded video lectures by subject with ongoing and completed versions.',
            ],
            'services' => [
                'enabled' => ($settings['home_services_enabled'] ?? '1') === '1',
                'title' => $settings['home_services_title'] ?? 'Our Services',
                'description' => $settings['home_services_description'] ?? 'Explore our range of professional services designed to support your banking career journey.',
            ],
            'resourcePersons' => [
                'enabled' => ($settings['home_resource_persons_enabled'] ?? '1') === '1',
                'title' => $settings['home_resource_persons_title'] ?? 'Resource Persons',
                'description' => $settings['home_resource_persons_description'] ?? 'Meet our expert resource persons who bring years of industry experience and expertise to help you excel in your banking career.',
            ],
            'questionBank' => [
                'enabled' => ($settings['home_question_bank_enabled'] ?? '1') === '1',
                'title' => $settings['home_question_bank_title'] ?? 'Question Bank',
                'description' => $settings['home_question_bank_description'] ?? 'Access our comprehensive question bank with questions organized by category, year, and subject.',
            ],
            'atGlance' => [
                'enabled' => ($settings['home_at_glance_enabled'] ?? '1') === '1',
                'title' => $settings['home_at_glance_title'] ?? 'Timesmart at a Glance',
                'subheading' => $settings['home_at_glance_subheading'] ?? '',
                'items' => [],
            ],
            'whyChooseUs' => [
                'enabled' => ($settings['home_why_choose_enabled'] ?? '1') === '1',
                'title' => $settings['home_why_choose_title'] ?? 'Why Choose Us',
                'description' => $settings['home_why_choose_description'] ?? 'Discover what makes our banking coaching platform the best choice for your professional development',
                'features' => [],
                'cta' => [
                    'enabled' => ($settings['home_why_choose_cta_enabled'] ?? '1') === '1',
                    'title' => $settings['home_why_choose_cta_title'] ?? 'Ready to Start Your Banking Career Journey?',
                    'description' => $settings['home_why_choose_cta_description'] ?? 'Join thousands of professionals who have transformed their careers with our comprehensive banking coaching programs.',
                    'buttonText' => $settings['home_why_choose_cta_button_text'] ?? 'Browse Courses',
                    'buttonLink' => $settings['home_why_choose_cta_button_link'] ?? '/courses',
                    'button2Text' => $settings['home_why_choose_cta_button2_text'] ?? 'Contact Us',
                    'button2Link' => $settings['home_why_choose_cta_button2_link'] ?? '/contact',
                ],
            ],
            'shortFeatures' => [
                'enabled' => ($settings['home_short_features_enabled'] ?? '1') === '1',
                'features' => [],
            ],
        ];

        // Parse features from JSON
        if (isset($settings['home_why_choose_features']) && !empty($settings['home_why_choose_features'])) {
            $homepageSettings['whyChooseUs']['features'] = json_decode($settings['home_why_choose_features'], true) ?? [];
        }

        if (isset($settings['home_short_features']) && !empty($settings['home_short_features'])) {
            $homepageSettings['shortFeatures']['features'] = json_decode($settings['home_short_features'], true) ?? [];
        }

        if (isset($settings['home_at_glance_items']) && !empty($settings['home_at_glance_items'])) {
            $atGlanceItems = json_decode($settings['home_at_glance_items'], true) ?? [];
            $homepageSettings['atGlance']['items'] = collect($atGlanceItems)->map(function ($item) {
                return [
                    'heading' => $item['heading'] ?? '',
                    'description' => $item['description'] ?? '',
                    'link' => $item['link'] ?? '',
                    'order' => $item['order'] ?? 0,
                    'image' => !empty($item['image']) ? asset('storage/' . ltrim($item['image'], '/')) : null,
                ];
            })->values()->all();
        }

        // Get active services for homepage display
        $services = \App\Models\Service::where('is_active', true)
            ->orderBy('order', 'asc')
            ->orderBy('created_at', 'desc')
            ->limit(6) // Limit to 6 for homepage
            ->get()
            ->map(function ($service) {
                return [
                    'id' => $service->id,
                    'name' => $service->name,
                    'slug' => $service->slug,
                    'description' => $service->short_description ?? substr($service->description ?? '', 0, 150),
                    'price' => $service->price,
                    'image' => $service->image ? \Illuminate\Support\Facades\Storage::url($service->image) : null,
                    'requires_payment' => $service->requires_payment,
                    'order' => $service->order ?? 0,
                ];
            });

        // Get active resource persons for homepage display
        $resourcePersons = ResourcePerson::where('status', true)
            ->orderBy('order', 'asc')
            ->orderBy('created_at', 'desc')
            ->limit(8) // Limit to 8 for homepage
            ->get()
            ->map(function ($person) {
                return [
                    'id' => $person->id,
                    'name' => $person->name,
                    'designation' => $person->designation,
                    'company' => $person->company,
                    'short_description' => $person->short_description,
                    'image' => $person->image ? Storage::url($person->image) : null,
                    'order' => $person->order ?? 0,
                ];
            });

        // Get section order
        $defaultOrder = ['heroSlider', 'shortFeatures', 'courses', 'videoLectures', 'freeResources', 'handnote', 'services', 'resourcePersons', 'questionBank', 'atGlance', 'whyChooseUs'];
        $savedOrder = isset($settings['homepage_section_order']) && !empty($settings['homepage_section_order'])
            ? json_decode($settings['homepage_section_order'], true)
            : [];
        $sectionOrder = [];
        foreach ($savedOrder as $section) {
            if (in_array($section, $defaultOrder, true)) {
                $sectionOrder[] = $section;
            }
        }
        foreach ($defaultOrder as $section) {
            if (!in_array($section, $sectionOrder, true)) {
                $sectionOrder[] = $section;
            }
        }
        if (empty($sectionOrder)) {
            $sectionOrder = $defaultOrder;
        }

        // Get active libraries count for floating button visibility
        $activeLibrariesCount = Library::where('is_active', true)->count();

        // Ensure we always return at least an empty array, not null
        return Inertia::render('Home', [
            'courses' => $courses ?: [],
            'featuredCourse' => $featuredCourse,
            'freeResources' => $freeResources ? $freeResources->toArray() : [],
            'handnotes' => $handnotes,
            'videoLectures' => $videoLectures,
            'services' => $services,
            'resourcePersons' => $resourcePersons,
            'questionBankCategories' => $questionBankCategories,
            'whyChooseUs' => $homepageSettings['whyChooseUs'],
            'homepageSettings' => $homepageSettings,
            'heroSideButtons' => $heroSideButtons,
            'sectionOrder' => $sectionOrder,
            'activeLibrariesCount' => $activeLibrariesCount
        ]);
    }

    /**
     * Convert Bootstrap color classes to Tailwind color classes for Vue components
     */
    private static function convertBootstrapToTailwind($bootstrapClass)
    {
        $colorMap = [
            'bg-primary' => 'bg-blue-500/90',
            'bg-secondary' => 'bg-gray-500/90',
            'bg-success' => 'bg-green-500/90',
            'bg-danger' => 'bg-red-500/90',
            'bg-warning' => 'bg-yellow-500/90',
            'bg-info' => 'bg-cyan-500/90',
            'bg-dark' => 'bg-gray-900/90',
            'bg-light' => 'bg-gray-100/90',
            'bg-primary-subtle' => 'bg-blue-200/90',
            'bg-success-subtle' => 'bg-green-200/90',
            'bg-danger-subtle' => 'bg-red-200/90',
            'bg-warning-subtle' => 'bg-yellow-200/90',
            'bg-info-subtle' => 'bg-cyan-200/90',
        ];

        return $colorMap[$bootstrapClass] ?? $bootstrapClass; // Return original if not found (for backward compatibility)
    }
}
