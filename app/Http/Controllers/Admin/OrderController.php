<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Purchase;
use App\Models\Enrollment;
use App\Models\User;
use App\Models\Course;
use App\Models\Batch;
use App\Models\Handnote;
use App\Models\Subject;
use App\Models\VideoLecture;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\OrdersExport;
use App\Exports\AdmissionsExport;
use App\Exports\BooksExport;
use App\Exports\CourierSlipsExport;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class OrderController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:view admission', only: ['admissions', 'admissionsDatatable', 'exportAdmissionsExcel', 'exportAdmissionsPdf']),
            new Middleware('permission:view book order', only: ['books', 'booksDatatable', 'exportBooksExcel', 'exportBooksPdf', 'viewCourierSlip']),
            new Middleware('permission:view video lecture order', only: ['videoLectures']),
            new Middleware('permission:view order', only: ['index', 'unsuccessful', 'unsuccessfulDetails', 'show', 'datatable', 'export']),
            new Middleware('permission:edit order', only: ['bulkUpdateShippingStatus', 'bulkUpdateOrderStatus', 'updateShippingStatus', 'uploadCourierSlip', 'deleteCourierSlip']),
            new Middleware('permission:view reports', only: ['reports']),
        ];
    }
    public function index()
    {
        // Redirect to admissions page by default, or show a selection page
        return redirect()->route('admin.orders.admissions');
    }

    /**
     * Show admission orders (Enrollment based)
     */
    public function admissions(Request $request)
    {
        $courses = Course::where('is_active', true)->orderBy('title')->get();
        $batches = Batch::with('course')->orderBy('created_at', 'desc')->get();
        $paymentMethods = ['cod', 'sslcommerz', 'manual', 'card'];
        $subjects = Subject::where('is_active', true)->with('batch.course')->orderBy('name')->get();

        // Get Enrollment orders only
        $enrollmentQuery = Enrollment::with(['user', 'course', 'batch', 'purchase', 'enrollmentSubjects.subject']);

        // Apply filters
        if ($request->has('filter_course_id') && $request->filter_course_id) {
            $enrollmentQuery->where('course_id', $request->filter_course_id);
        }

        if ($request->has('filter_batch_id') && $request->filter_batch_id) {
            $enrollmentQuery->where('batch_id', $request->filter_batch_id);
        }

        if ($request->has('filter_subject_id') && $request->filter_subject_id) {
            $enrollmentQuery->whereHas('enrollmentSubjects', function ($q) use ($request) {
                $q->where('subject_id', $request->filter_subject_id);
            });
        }

        if ($request->has('filter_date_from') && $request->filter_date_from) {
            $enrollmentQuery->whereDate('enrolled_at', '>=', $request->filter_date_from);
        }

        if ($request->has('filter_date_to') && $request->filter_date_to) {
            $enrollmentQuery->whereDate('enrolled_at', '<=', $request->filter_date_to);
        }

        if ($request->has('filter_admission_status') && $request->filter_admission_status) {
            $enrollmentQuery->where('admission_status', $request->filter_admission_status);
        }

        // Filter by payment method
        if ($request->has('filter_payment_method') && $request->filter_payment_method) {
            $enrollmentQuery->whereHas('purchase', function ($q) use ($request) {
                $q->where('payment_method', $request->filter_payment_method);
            });
        }

        // Exclude unsuccessful orders (online payment with pending status)
        $enrollmentQuery->whereHas('purchase', function ($q) {
            $q->where(function ($query) {
                // Include orders where payment_method is NOT online (sslcommerz or card)
                // OR where payment_method IS online but payment_status is NOT pending
                $query->whereNotIn('payment_method', ['sslcommerz', 'card', 'split'])
                    ->orWhere(function ($q2) {
                        $q2->whereIn('payment_method', ['sslcommerz', 'card', 'split'])
                            ->where('payment_status', 'completed');
                    });
            });
        });

        // Apply search
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $enrollmentQuery->where(function ($q) use ($search) {
                $q->whereHas('user', function ($userQuery) use ($search) {
                    $userQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                })
                    ->orWhereHas('course', function ($courseQuery) use ($search) {
                        $courseQuery->where('title', 'like', "%{$search}%");
                    })
                    ->orWhereHas('batch', function ($batchQuery) use ($search) {
                        $batchQuery->where('name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('purchase', function ($purchaseQuery) use ($search) {
                        $purchaseQuery->where('invoice_number', 'like', "%{$search}%");
                    });
            });
        }

        // Order and paginate
        $enrollments = $enrollmentQuery->orderBy('enrolled_at', 'desc')->paginate(15)->withQueryString();

        return view('admin.orders.admissions', compact(
            'courses',
            'batches',
            'subjects',
            'enrollments',
            'paymentMethods'
        ));
    }

    /**
     * Export admission orders to Excel
     */
    public function exportAdmissionsExcel(Request $request)
    {
        // Get Enrollment orders with same filters as admissions page
        $enrollmentQuery = Enrollment::with(['user', 'course', 'batch', 'purchase.user', 'enrollmentSubjects.subject']);

        // Apply filters
        if ($request->has('filter_course_id') && $request->filter_course_id) {
            $enrollmentQuery->where('course_id', $request->filter_course_id);
        }

        if ($request->has('filter_batch_id') && $request->filter_batch_id) {
            $enrollmentQuery->where('batch_id', $request->filter_batch_id);
        }

        if ($request->has('filter_subject_id') && $request->filter_subject_id) {
            $enrollmentQuery->whereHas('enrollmentSubjects', function ($q) use ($request) {
                $q->where('subject_id', $request->filter_subject_id);
            });
        }

        if ($request->has('filter_date_from') && $request->filter_date_from) {
            $enrollmentQuery->whereDate('enrolled_at', '>=', $request->filter_date_from);
        }

        if ($request->has('filter_date_to') && $request->filter_date_to) {
            $enrollmentQuery->whereDate('enrolled_at', '<=', $request->filter_date_to);
        }

        if ($request->has('filter_admission_status') && $request->filter_admission_status) {
            $enrollmentQuery->where('admission_status', $request->filter_admission_status);
        }

        // Filter by payment method
        if ($request->has('filter_payment_method') && $request->filter_payment_method) {
            $enrollmentQuery->whereHas('purchase', function ($q) use ($request) {
                $q->where('payment_method', $request->filter_payment_method);
            });
        }

        // Exclude unsuccessful orders (online payment with pending status)
        $enrollmentQuery->whereHas('purchase', function ($q) {
            $q->where(function ($query) {
                // Include orders where payment_method is NOT online (sslcommerz or card)
                // OR where payment_method IS online but payment_status is NOT pending
                $query->whereNotIn('payment_method', ['sslcommerz', 'card', 'split'])
                    ->orWhere(function ($q2) {
                        $q2->whereIn('payment_method', ['sslcommerz', 'card', 'split'])
                            ->where('payment_status', '!=', 'pending');
                    });
            });
        });

        // Apply search
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $enrollmentQuery->where(function ($q) use ($search) {
                $q->whereHas('user', function ($userQuery) use ($search) {
                    $userQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                })
                    ->orWhereHas('course', function ($courseQuery) use ($search) {
                        $courseQuery->where('title', 'like', "%{$search}%");
                    })
                    ->orWhereHas('batch', function ($batchQuery) use ($search) {
                        $batchQuery->where('name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('purchase', function ($purchaseQuery) use ($search) {
                        $purchaseQuery->where('invoice_number', 'like', "%{$search}%");
                    });
            });
        }

        // Get all enrollments (no pagination for export)
        $enrollments = $enrollmentQuery->orderBy('enrolled_at', 'desc')->get();

        $filename = 'admission-orders-' . date('Y-m-d-His') . '.xlsx';

        return Excel::download(new AdmissionsExport($enrollments), $filename);
    }

    /**
     * Export admission orders to PDF
     */
    public function exportAdmissionsPdf(Request $request)
    {
        // Get Enrollment orders with same filters as admissions page
        $enrollmentQuery = Enrollment::with(['user', 'course', 'batch', 'purchase.user', 'enrollmentSubjects.subject']);

        // Apply filters
        if ($request->has('filter_course_id') && $request->filter_course_id) {
            $enrollmentQuery->where('course_id', $request->filter_course_id);
        }

        if ($request->has('filter_batch_id') && $request->filter_batch_id) {
            $enrollmentQuery->where('batch_id', $request->filter_batch_id);
        }

        if ($request->has('filter_subject_id') && $request->filter_subject_id) {
            $enrollmentQuery->whereHas('enrollmentSubjects', function ($q) use ($request) {
                $q->where('subject_id', $request->filter_subject_id);
            });
        }

        if ($request->has('filter_date_from') && $request->filter_date_from) {
            $enrollmentQuery->whereDate('enrolled_at', '>=', $request->filter_date_from);
        }

        if ($request->has('filter_date_to') && $request->filter_date_to) {
            $enrollmentQuery->whereDate('enrolled_at', '<=', $request->filter_date_to);
        }

        if ($request->has('filter_admission_status') && $request->filter_admission_status) {
            $enrollmentQuery->where('admission_status', $request->filter_admission_status);
        }

        // Filter by payment method
        if ($request->has('filter_payment_method') && $request->filter_payment_method) {
            $enrollmentQuery->whereHas('purchase', function ($q) use ($request) {
                $q->where('payment_method', $request->filter_payment_method);
            });
        }

        // Exclude unsuccessful orders (online payment with pending status)
        $enrollmentQuery->whereHas('purchase', function ($q) {
            $q->where(function ($query) {
                // Include orders where payment_method is NOT online (sslcommerz or card)
                // OR where payment_method IS online but payment_status is NOT pending
                $query->whereNotIn('payment_method', ['sslcommerz', 'card', 'split'])
                    ->orWhere(function ($q2) {
                        $q2->whereIn('payment_method', ['sslcommerz', 'card', 'split'])
                            ->where('payment_status', '!=', 'pending');
                    });
            });
        });

        // Apply search
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $enrollmentQuery->where(function ($q) use ($search) {
                $q->whereHas('user', function ($userQuery) use ($search) {
                    $userQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                })
                    ->orWhereHas('course', function ($courseQuery) use ($search) {
                        $courseQuery->where('title', 'like', "%{$search}%");
                    })
                    ->orWhereHas('batch', function ($batchQuery) use ($search) {
                        $batchQuery->where('name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('purchase', function ($purchaseQuery) use ($search) {
                        $purchaseQuery->where('invoice_number', 'like', "%{$search}%");
                    });
            });
        }

        // Get all enrollments (no pagination for export)
        $enrollments = $enrollmentQuery->orderBy('enrolled_at', 'desc')->get();

        // Build filter description
        $filters = [];
        if ($request->filter_course_id) {
            $course = Course::find($request->filter_course_id);
            $filters[] = 'Course: ' . ($course ? $course->title : 'N/A');
        }
        if ($request->filter_subject_id) {
            $subject = Subject::find($request->filter_subject_id);
            $filters[] = 'Subject: ' . ($subject ? $subject->name : 'N/A');
        }
        if ($request->filter_date_from) {
            $filters[] = 'From: ' . $request->filter_date_from;
        }
        if ($request->filter_date_to) {
            $filters[] = 'To: ' . $request->filter_date_to;
        }
        if ($request->filter_admission_status) {
            $filters[] = 'Status: ' . ucfirst(str_replace('_', ' ', $request->filter_admission_status));
        }
        if ($request->filter_payment_method) {
            $paymentMethodLabel = $request->filter_payment_method === 'cod' ? 'COD' : ($request->filter_payment_method === 'sslcommerz' ? 'Online Payment' : ucfirst($request->filter_payment_method));
            $filters[] = 'Payment Method: ' . $paymentMethodLabel;
        }
        if ($request->search) {
            $filters[] = 'Search: ' . $request->search;
        }

        $uniquePurchases = $enrollments->pluck('purchase')->filter()->unique('id');

        $html = view('admin.orders.admissions-pdf', [
            'enrollments' => $enrollments,
            'filters' => $filters,
            'total' => $enrollments->count(),
            'orderAmount' => $uniquePurchases->sum(fn ($p) => (float) $p->subtotal),
            'courierAmount' => $uniquePurchases->sum(fn ($p) => (float) $p->courier_charge),
            'discountAmount' => $uniquePurchases->sum(fn ($p) => (float) $p->discount),
            'receivedAmount' => $uniquePurchases->sum(fn ($p) => (float) $p->total),
        ])->render();

        $pdf = Pdf::loadHTML($html);
        $pdf->setPaper('a4', 'landscape');
        $pdf->setOption('enable-local-file-access', true);
        $pdf->setOption('isHtml5ParserEnabled', true);
        $pdf->setOption('isRemoteEnabled', true);
        $pdf->setOption('defaultFont', 'solaimanlipi');
        $pdf->setOption('enableFontSubsetting', false);
        $pdf->setOption('isPhpEnabled', false);
        $pdf->setOption('isJavascriptEnabled', false);
        $pdf->setOption('defaultEncoding', 'UTF-8');

        $filename = 'admission-orders-' . date('Y-m-d-His') . '.pdf';

        return $pdf->download($filename);
    }

    /**
     * Show book orders (Purchase based - handnotes and course subject books)
     */
    public function books(Request $request)
    {
        $handnotes = Handnote::where('is_active', true)->orderBy('title')->get();
        $subjects = Subject::where('is_active', true)->with('batch.course')->orderBy('name')->get();
        $paymentStatuses = ['pending', 'completed', 'failed', 'refunded', 'incomplete'];
        $paymentMethods = ['cod', 'sslcommerz', 'manual', 'card'];

        // Get Purchase orders that contain books using the relational structure
        $purchaseQuery = Purchase::with([
            'user',
            'billingDistrict',
            'billingThana',
            'purchaseItems.book',
            'purchaseItems.children.book' // Eager load items and their book details
        ])
            ->whereHas('purchaseItems', function ($q) {
                // Only purchases that have items with books (price > 0 and not "No Book")
                $q->where(function ($inner) {
                    $inner->whereHas('book', function ($b) {
                        $b->where('book_price', '>', 0)->where('book_version', '!=', 'No Book');
                    })->orWhereHas('children', function ($c) {
                        $c->whereHas('book', function ($b) {
                            $b->where('book_price', '>', 0)->where('book_version', '!=', 'No Book');
                        });
                    });
                });
            });

        // Filter by handnote
        $filterHandnoteIds = $this->getFilterHandnoteIds($request);

        // Filter by subject
        $filterSubjectId = $request->has('filter_subject_id') && $request->filter_subject_id ? $request->filter_subject_id : null;

        // Apply specific handnote/subject filters using the relational structure
        $this->applyHandnoteFilterToPurchaseQuery($purchaseQuery, $filterHandnoteIds);

        if ($filterSubjectId !== null) {
            $purchaseQuery->whereHas('purchaseItems', function ($q) use ($filterSubjectId) {
                $q->where(function ($inner) use ($filterSubjectId) {
                    $inner->whereHas('book', function ($b) use ($filterSubjectId) {
                        $b->where('subject_id', $filterSubjectId);
                    })->orWhereHas('children', function ($c) use ($filterSubjectId) {
                        $c->whereHas('book', function ($b) use ($filterSubjectId) {
                            $b->where('subject_id', $filterSubjectId);
                        });
                    });
                });
            });
        }

        // Filter by payment status
        if ($request->has('filter_payment_status') && $request->filter_payment_status) {
            $purchaseQuery->where('payment_status', $request->filter_payment_status);
        }

        // Filter by payment method
        if ($request->has('filter_payment_method') && $request->filter_payment_method) {
            $purchaseQuery->where('payment_method', $request->filter_payment_method);
        }

        // Exclude unsuccessful orders (online payment with pending status)
        $purchaseQuery->where(function ($q) {
            // Include orders where payment_method is NOT online (sslcommerz or card)
            // OR where payment_method IS online but payment_status is NOT pending
            $q->whereNotIn('payment_method', ['sslcommerz', 'card', 'split'])
                ->orWhere(function ($q2) {
                    $q2->whereIn('payment_method', ['sslcommerz', 'card', 'split'])
                        ->where('payment_status', 'completed');
                });
        });

        // Filter by shipping status
        if ($request->has('filter_shipping_status') && $request->filter_shipping_status) {
            $purchaseQuery->where('shipping_status', $request->filter_shipping_status);
        }

        // Filter by date and time range
        if ($request->has('filter_date_from') && $request->filter_date_from) {
            $purchaseQuery->where('purchased_at', '>=', $request->filter_date_from);
        }

        if ($request->has('filter_date_to') && $request->filter_date_to) {
            $purchaseQuery->where('purchased_at', '<=', $request->filter_date_to);
        }

        // Apply search
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $purchaseQuery->where(function ($q) use ($search) {
                $q->where('invoice_number', 'like', "%{$search}%")
                    ->orWhere('item_title', 'like', "%{$search}%")
                    // Search in billing fields (for guest orders)
                    ->orWhere('billing_name', 'like', "%{$search}%")
                    ->orWhere('billing_phone', 'like', "%{$search}%")
                    ->orWhere('billing_email', 'like', "%{$search}%")
                    // Search in user fields (for registered user orders)
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%")
                            ->orWhere('phone', 'like', "%{$search}%");
                    });
            });
        }

        // Get per page value from request, default to 15
        $perPage = $request->get('per_page', 15);
        $perPage = in_array($perPage, [10, 15, 25, 50, 100]) ? $perPage : 15;

        // Get paginated results - much more efficient now
        $purchases = $purchaseQuery
            ->orderBy('purchased_at', 'desc')
            ->paginate($perPage)
            ->withQueryString();

        return view('admin.orders.books', compact(
            'handnotes',
            'subjects',
            'paymentStatuses',
            'paymentMethods',
            'purchases'
        ));
    }

    /**
     * Video lecture selling reports / orders
     */
    public function videoLectures(Request $request)
    {
        $videoLectures = VideoLecture::orderBy('title')->get();
        $paymentStatuses = ['pending', 'completed', 'failed', 'refunded', 'incomplete'];
        $paymentMethods = ['cod', 'sslcommerz', 'manual', 'card', 'split'];

        $purchaseQuery = Purchase::with(['user', 'billingDistrict', 'billingThana'])
            ->where(function ($q) {
                $q->where('item_type', 'video_lecture')
                    ->orWhere('item_type', 'video-lecture-version')
                    ->orWhere(function ($mixed) {
                        $mixed->where('item_type', 'mixed')
                            ->whereNotNull('items');
                    });
            });

        if ($request->filled('filter_payment_status')) {
            $purchaseQuery->where('payment_status', $request->filter_payment_status);
        }

        if ($request->filled('filter_payment_method')) {
            $purchaseQuery->where('payment_method', $request->filter_payment_method);
        }

        if ($request->filled('filter_date_from')) {
            $purchaseQuery->whereDate('purchased_at', '>=', $request->filter_date_from);
        }

        if ($request->filled('filter_date_to')) {
            $purchaseQuery->whereDate('purchased_at', '<=', $request->filter_date_to);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $purchaseQuery->where(function ($q) use ($search) {
                $q->where('invoice_number', 'like', "%{$search}%")
                    ->orWhere('billing_name', 'like', "%{$search}%")
                    ->orWhere('billing_phone', 'like', "%{$search}%")
                    ->orWhere('item_title', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('phone', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        $filterLectureId = $request->filter_video_lecture_id ?: null;

        $purchases = $purchaseQuery
            ->orderBy('purchased_at', 'desc')
            ->get()
            ->filter(function (Purchase $purchase) use ($filterLectureId) {
                $items = $purchase->items ?? [];
                $videoItems = collect($items)->filter(function ($item) {
                    $type = $item['item_type'] ?? $item['type'] ?? '';
                    return $type === 'video-lecture-version' || $type === 'video_lecture';
                });

                if ($videoItems->isEmpty() && !in_array($purchase->item_type, ['video_lecture', 'video-lecture-version'], true)) {
                    return false;
                }

                if ($filterLectureId) {
                    return $videoItems->contains(function ($item) use ($filterLectureId) {
                        $meta = $item['metadata'] ?? [];
                        return (string) ($meta['video_lecture_id'] ?? '') === (string) $filterLectureId;
                    });
                }

                return $videoItems->isNotEmpty() || in_array($purchase->item_type, ['video_lecture', 'video-lecture-version'], true);
            })
            ->values();

        // Manual pagination
        $perPage = (int) $request->get('per_page', 15);
        $perPage = in_array($perPage, [10, 15, 25, 50, 100]) ? $perPage : 15;
        $page = max(1, (int) $request->get('page', 1));
        $total = $purchases->count();
        $items = $purchases->slice(($page - 1) * $perPage, $perPage)->values();

        $paginator = new \Illuminate\Pagination\LengthAwarePaginator(
            $items,
            $total,
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        $completedTotal = $purchases->where('payment_status', 'completed')->sum('total');
        $completedCount = $purchases->where('payment_status', 'completed')->count();

        return view('admin.orders.video-lectures', [
            'videoLectures' => $videoLectures,
            'paymentStatuses' => $paymentStatuses,
            'paymentMethods' => $paymentMethods,
            'purchases' => $paginator,
            'completedTotal' => $completedTotal,
            'completedCount' => $completedCount,
        ]);
    }

    /**
     * Show unsuccessful orders (online payment with non-completed status)
     * Includes both admission orders (Enrollment) and book orders (Purchase) in a single table
     */
    public function unsuccessful(Request $request)
    {
        $courses = Course::where('is_active', true)->orderBy('title')->get();
        $batches = Batch::with('course')->orderBy('created_at', 'desc')->get();
        $handnotes = Handnote::where('is_active', true)->orderBy('title')->get();
        $subjects = Subject::where('is_active', true)->with('batch.course')->orderBy('name')->get();

        // Get Enrollment orders (admission orders) with online payment and non-completed status
        $enrollmentQuery = Enrollment::with(['user', 'course', 'batch', 'purchase'])
            ->whereHas('purchase', function ($q) {
                $q->whereIn('payment_method', ['sslcommerz', 'card', 'split'])
                    ->where('payment_status', '!=', 'completed');
            });

        // Get Purchase orders (book orders and handnote orders) with online payment and non-completed status
        // Exclude purchases that already have enrollments (those will be shown as enrollment orders)
        $purchaseQuery = Purchase::with([
            'user',
            'billingDistrict',
            'billingThana',
            'purchaseItems.book',
            'purchaseItems.children.book',
            'enrollments'
        ])
            ->whereIn('payment_method', ['sslcommerz', 'card', 'split'])
            ->where('payment_status', '!=', 'completed')
            ->whereDoesntHave('enrollments') // Exclude purchases that have enrollments
            ->where(function ($q) {
                // Include purchases that have course subject books
                $q->whereHas('purchaseItems', function ($itemQuery) {
                    $itemQuery->where('item_type', 'course_subject')
                        ->whereHas('book', function ($bookQuery) {
                            $bookQuery->where('book_price', '>', 0)
                                ->where('book_version', '!=', 'No Book');
                        });
                })
                    // OR purchases that have handnote books in purchaseItems
                    ->orWhereHas('purchaseItems', function ($itemQuery) {
                    $itemQuery->whereIn('item_type', ['handnote-book', 'soft-copy-handnote', 'print-copy-handnote'])
                        ->whereHas('book', function ($bookQuery) {
                            $bookQuery->where('book_price', '>', 0)
                                ->where('book_version', '!=', 'No Book');
                        });
                })
                    // OR purchases with handnote item_type at purchase level (for older orders)
                    ->orWhereIn('item_type', ['handnote', 'soft-copy-handnote', 'print-copy-handnote', 'handnote-book']);
            });

        // Apply filters for enrollments
        if ($request->has('filter_course_id') && $request->filter_course_id) {
            $enrollmentQuery->where('course_id', $request->filter_course_id);
        }

        if ($request->has('filter_batch_id') && $request->filter_batch_id) {
            $enrollmentQuery->where('batch_id', $request->filter_batch_id);
        }

        // Apply filters for purchases (books)
        if ($request->has('filter_handnote_id') && $request->filter_handnote_id) {
            $purchaseQuery->whereHas('purchaseItems', function ($q) use ($request) {
                $q->where(function ($inner) use ($request) {
                    $inner->whereHas('book', function ($b) use ($request) {
                        $b->where('handnote_id', $request->filter_handnote_id);
                    })->orWhereHas('children', function ($c) use ($request) {
                        $c->whereHas('book', function ($b) use ($request) {
                            $b->where('handnote_id', $request->filter_handnote_id);
                        });
                    });
                });
            });
        }

        if ($request->has('filter_subject_id') && $request->filter_subject_id) {
            $purchaseQuery->whereHas('purchaseItems', function ($q) use ($request) {
                $q->where(function ($inner) use ($request) {
                    $inner->whereHas('book', function ($b) use ($request) {
                        $b->where('subject_id', $request->filter_subject_id);
                    })->orWhereHas('children', function ($c) use ($request) {
                        $c->whereHas('book', function ($b) use ($request) {
                            $b->where('subject_id', $request->filter_subject_id);
                        });
                    });
                });
            });
        }

        // Filter by date range for enrollments
        if ($request->has('filter_date_from') && $request->filter_date_from) {
            $enrollmentQuery->whereDate('enrolled_at', '>=', $request->filter_date_from);
        }

        if ($request->has('filter_date_to') && $request->filter_date_to) {
            $enrollmentQuery->whereDate('enrolled_at', '<=', $request->filter_date_to);
        }

        // Filter by date range for purchases
        if ($request->has('filter_date_from') && $request->filter_date_from) {
            $purchaseQuery->whereDate('purchased_at', '>=', $request->filter_date_from);
        }

        if ($request->has('filter_date_to') && $request->filter_date_to) {
            $purchaseQuery->whereDate('purchased_at', '<=', $request->filter_date_to);
        }

        // Apply search for enrollments
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $enrollmentQuery->where(function ($q) use ($search) {
                $q->whereHas('user', function ($userQuery) use ($search) {
                    $userQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                })
                    ->orWhereHas('course', function ($courseQuery) use ($search) {
                        $courseQuery->where('title', 'like', "%{$search}%");
                    })
                    ->orWhereHas('batch', function ($batchQuery) use ($search) {
                        $batchQuery->where('name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('purchase', function ($purchaseQuery) use ($search) {
                        $purchaseQuery->where('invoice_number', 'like', "%{$search}%");
                    });
            });
        }

        // Apply search for purchases
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $purchaseQuery->where(function ($q) use ($search) {
                $q->where('invoice_number', 'like', "%{$search}%")
                    ->orWhere('item_title', 'like', "%{$search}%")
                    ->orWhere('billing_name', 'like', "%{$search}%")
                    ->orWhere('billing_phone', 'like', "%{$search}%")
                    ->orWhere('billing_email', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%")
                            ->orWhere('phone', 'like', "%{$search}%");
                    });
            });
        }

        // Get all results (no pagination yet)
        $enrollments = $enrollmentQuery->orderBy('enrolled_at', 'desc')->get();
        $purchases = $purchaseQuery->orderBy('purchased_at', 'desc')->get();

        // Transform enrollments to unified format
        $unifiedOrders = collect();

        foreach ($enrollments as $enrollment) {
            $unifiedOrders->push((object) [
                'id' => $enrollment->id,
                'type' => 'enrollment',
                'date' => $enrollment->enrolled_at,
                'invoice' => $enrollment->purchase ? $enrollment->purchase->invoice_number : 'N/A',
                'customer' => $enrollment->user,
                'customer_name' => $enrollment->user ? $enrollment->user->name : 'N/A',
                'customer_email' => $enrollment->user ? $enrollment->user->email : 'N/A',
                'customer_phone' => $enrollment->user ? $enrollment->user->phone : 'N/A',
                'order_type' => 'Course',
                'order_type_display' => $enrollment->course ? $enrollment->course->title : 'Course',
                'batch_number' => $enrollment->batch ? $enrollment->batch->name : null,
                'payment_method' => $enrollment->purchase ? $enrollment->purchase->payment_method : 'N/A',
                'payment_status' => $enrollment->purchase ? $enrollment->purchase->payment_status : 'pending',
                'original' => $enrollment,
            ]);
        }

        // Transform purchases to unified format
        foreach ($purchases as $purchase) {
            // Determine order type (Handnote or Course)
            $orderType = 'Handnote';
            $hasHandnote = false;
            $hasCourseSubject = false;

            foreach ($purchase->purchaseItems as $purchaseItem) {
                if ($purchaseItem->book && $purchaseItem->book->hasPrice()) {
                    if ($purchaseItem->isHandnote()) {
                        $hasHandnote = true;
                    } elseif ($purchaseItem->isCourseSubject()) {
                        $hasCourseSubject = true;
                    }
                }
                if ($purchaseItem->item_type === 'course_subject' && $purchaseItem->relationLoaded('children')) {
                    foreach ($purchaseItem->children as $child) {
                        if ($child->item_type === 'course_book' && $child->book && $child->book->hasPrice()) {
                            $hasCourseSubject = true;
                        }
                    }
                }
            }

            // If it has course subjects, it's a Course order
            $batchNumber = null;
            if ($hasCourseSubject) {
                $orderType = 'Course';
                // Try to get batch info from enrollments if available
                $enrollment = $purchase->enrollments->first();
                if ($enrollment && $enrollment->batch) {
                    $batchNumber = $enrollment->batch->name;
                } else {
                    // Try to get batch from purchase items (subject's batch)
                    foreach ($purchase->purchaseItems as $purchaseItem) {
                        if ($purchaseItem->isCourseSubject() && $purchaseItem->book && $purchaseItem->book->subject) {
                            $subject = $purchaseItem->book->subject;
                            if ($subject && $subject->batch) {
                                $batchNumber = $subject->batch->name;
                                break;
                            }
                        }
                    }
                }
            }

            $unifiedOrders->push((object) [
                'id' => $purchase->id,
                'type' => 'purchase',
                'date' => $purchase->purchased_at,
                'invoice' => $purchase->invoice_number,
                'customer' => $purchase->user,
                'customer_name' => $purchase->user ? $purchase->user->name : ($purchase->billing_name ?? 'N/A'),
                'customer_email' => $purchase->user ? $purchase->user->email : ($purchase->billing_email ?? 'N/A'),
                'customer_phone' => $purchase->user ? $purchase->user->phone : ($purchase->billing_phone ?? 'N/A'),
                'order_type' => $orderType,
                'order_type_display' => $orderType === 'Course' && $batchNumber ? $batchNumber : $orderType,
                'batch_number' => $batchNumber,
                'payment_method' => $purchase->payment_method,
                'payment_status' => $purchase->payment_status,
                'original' => $purchase,
            ]);
        }

        // Sort by date descending
        $unifiedOrders = $unifiedOrders->sortByDesc('date')->values();

        // Get per page value from request, default to 15
        $perPage = $request->get('per_page', 15);
        $perPage = in_array($perPage, [10, 15, 25, 50, 100]) ? $perPage : 15;

        // Manual pagination
        $currentPage = $request->get('page', 1);
        $currentItems = $unifiedOrders->slice(($currentPage - 1) * $perPage, $perPage)->values();
        $total = $unifiedOrders->count();

        // Create paginator manually
        $orders = new \Illuminate\Pagination\LengthAwarePaginator(
            $currentItems,
            $total,
            $perPage,
            $currentPage,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return view('admin.orders.unsuccessful', compact(
            'courses',
            'batches',
            'handnotes',
            'subjects',
            'orders'
        ));
    }

    /**
     * Show unsuccessful order details
     * Shows subjects and books for both enrollment and purchase orders
     * Reads data directly from the items JSON column which is the source of truth
     */
    public function unsuccessfulDetails(Request $request, $id)
    {
        // Determine order type from query parameter
        $orderType = $request->get('type');

        if ($orderType === 'enrollment') {
            $enrollment = Enrollment::with(['user', 'course', 'batch', 'purchase'])->findOrFail($id);
            $purchase = $enrollment->purchase;

            if (!$purchase) {
                abort(404, 'Purchase not found for this enrollment');
            }
        } else {
            // Purchase order
            $purchase = Purchase::with([
                'user',
                'billingDistrict',
                'billingThana',
                'enrollments.batch',
                'enrollments.course'
            ])->findOrFail($id);
            $enrollment = $purchase->enrollments->first();
        }

        // Read data from items JSON column - this is the source of truth
        $items = $purchase->items ?? [];
        $subjectsWithBooks = collect();
        $handnoteItems = collect();

        foreach ($items as $item) {
            $itemType = $item['type'] ?? $item['item_type'] ?? null;
            $metadata = $item['metadata'] ?? [];

            // Handle course orders with selectedItems
            if ($itemType === 'course' && isset($metadata['selectedItems']) && is_array($metadata['selectedItems'])) {
                foreach ($metadata['selectedItems'] as $selectedItem) {
                    $subjectName = $selectedItem['subjectName'] ?? 'Unknown Subject';
                    $subjectPrice = $selectedItem['subjectPrice'] ?? 0;
                    $bookVersion = $selectedItem['bookVersion'] ?? null;
                    $bookPrice = $selectedItem['bookPrice'] ?? 0;
                    $totalPrice = $selectedItem['price'] ?? ($subjectPrice + $bookPrice);

                    // Check if book exists and is not "No Book"
                    $hasBook = false;
                    if ($bookVersion && strtolower(trim($bookVersion)) !== 'no book') {
                        $hasBook = true;
                    }

                    $subjectsWithBooks->push([
                        'subject_name' => $subjectName,
                        'subject_price' => (float) $subjectPrice,
                        'book_version' => $hasBook ? $bookVersion : null,
                        'book_price' => $hasBook ? (float) $bookPrice : 0,
                        'total_price' => (float) $totalPrice,
                    ]);
                }
            }

            // Handle handnote items
            if (in_array($itemType, ['handnote', 'handnote-book', 'soft-copy-handnote', 'print-copy-handnote'])) {
                $handnoteName = $item['name'] ?? $item['item_title'] ?? 'Unknown Handnote';
                $bookVersion = $metadata['version'] ?? $metadata['book_version'] ?? null;
                $bookPrice = $item['price'] ?? 0;
                $bookType = $metadata['book_type'] ?? null;

                // Check if it's a valid book (not "No Book")
                $isNoBook = false;
                if ($bookVersion) {
                    $normalizedVersion = strtolower(trim($bookVersion));
                    $isNoBook = in_array($normalizedVersion, ['no book', 'no_book', 'nobook']);
                }

                if (!$isNoBook && $bookVersion) {
                    $handnoteItems->push([
                        'handnote_name' => $handnoteName,
                        'book_version' => $bookVersion,
                        'book_price' => (float) $bookPrice,
                        'book_type' => $bookType,
                    ]);
                }
            }
        }

        // Determine if this is an enrollment or purchase order for view
        $isEnrollment = $orderType === 'enrollment' || ($enrollment !== null);

        if ($isEnrollment && $enrollment) {
            return view('admin.orders.unsuccessful-details', [
                'order' => $enrollment,
                'purchase' => $purchase,
                'orderType' => 'enrollment',
                'subjectsWithBooks' => $subjectsWithBooks,
                'handnoteItems' => $handnoteItems,
            ]);
        } else {
            return view('admin.orders.unsuccessful-details', [
                'order' => $purchase,
                'purchase' => $purchase,
                'orderType' => 'purchase',
                'subjectsWithBooks' => $subjectsWithBooks,
                'handnoteItems' => $handnoteItems,
            ]);
        }
    }

    public function datatable(Request $request)
    {
        $draw = $request->get('draw');
        $start = $request->get('start', 0);
        $length = $request->get('length', 10);
        $search = $request->get('search')['value'] ?? '';

        // Handle ordering
        $orderColumn = 0;
        $orderDir = 'desc';
        if ($request->has('order') && !empty($request->get('order'))) {
            $orderColumn = $request->get('order')[0]['column'] ?? 0;
            $orderDir = $request->get('order')[0]['dir'] ?? 'desc';
        }

        // Get Purchase orders
        $purchaseQuery = Purchase::with('user');
        $enrollmentQuery = Enrollment::with(['user', 'course', 'batch', 'purchase']);

        // Apply filters to purchases
        if ($request->has('filter_user_id') && $request->filter_user_id) {
            $purchaseQuery->where('user_id', $request->filter_user_id);
        }

        if ($request->has('filter_item_type') && $request->filter_item_type) {
            $purchaseQuery->where('item_type', $request->filter_item_type);
        }

        if ($request->has('filter_payment_status') && $request->filter_payment_status) {
            $purchaseQuery->where('payment_status', $request->filter_payment_status);
        }

        if ($request->has('filter_order_status') && $request->filter_order_status) {
            $purchaseQuery->where('status', $request->filter_order_status);
        }

        if ($request->has('filter_shipping_status') && $request->filter_shipping_status) {
            $purchaseQuery->where('shipping_status', $request->filter_shipping_status);
        }

        if ($request->has('filter_payment_method') && $request->filter_payment_method) {
            $purchaseQuery->where('payment_method', $request->filter_payment_method);
        }

        if ($request->has('filter_date_from') && $request->filter_date_from) {
            $purchaseQuery->whereDate('purchased_at', '>=', $request->filter_date_from);
        }

        if ($request->has('filter_date_to') && $request->filter_date_to) {
            $purchaseQuery->whereDate('purchased_at', '<=', $request->filter_date_to);
        }

        if ($request->has('filter_amount_min') && $request->filter_amount_min !== null && $request->filter_amount_min !== '') {
            $purchaseQuery->where('total', '>=', $request->filter_amount_min);
        }

        if ($request->has('filter_amount_max') && $request->filter_amount_max !== null && $request->filter_amount_max !== '') {
            $purchaseQuery->where('total', '<=', $request->filter_amount_max);
        }

        if ($request->has('filter_order_type') && $request->filter_order_type) {
            if ($request->filter_order_type === 'purchase') {
                // Only show purchases
            } elseif ($request->filter_order_type === 'enrollment') {
                $purchaseQuery->whereRaw('1 = 0'); // Exclude all purchases
            }
        }

        // Apply filters to enrollments
        if ($request->has('filter_user_id') && $request->filter_user_id) {
            $enrollmentQuery->where('user_id', $request->filter_user_id);
        }

        if ($request->has('filter_course_id') && $request->filter_course_id) {
            $enrollmentQuery->where('course_id', $request->filter_course_id);
        }

        if ($request->has('filter_batch_id') && $request->filter_batch_id) {
            $enrollmentQuery->where('batch_id', $request->filter_batch_id);
        }

        if ($request->has('filter_payment_status') && $request->filter_payment_status) {
            $enrollmentQuery->where('payment_status', $request->filter_payment_status);
        }

        if ($request->has('filter_admission_status') && $request->filter_admission_status) {
            $enrollmentQuery->where('admission_status', $request->filter_admission_status);
        }

        if ($request->has('filter_shipping_status') && $request->filter_shipping_status) {
            $enrollmentQuery->where('shipping_status', $request->filter_shipping_status);
        }

        if ($request->has('filter_date_from') && $request->filter_date_from) {
            $enrollmentQuery->whereDate('enrolled_at', '>=', $request->filter_date_from);
        }

        if ($request->has('filter_date_to') && $request->filter_date_to) {
            $enrollmentQuery->whereDate('enrolled_at', '<=', $request->filter_date_to);
        }

        if ($request->has('filter_amount_min') && $request->filter_amount_min !== null && $request->filter_amount_min !== '') {
            $enrollmentQuery->where('total_price', '>=', $request->filter_amount_min);
        }

        if ($request->has('filter_amount_max') && $request->filter_amount_max !== null && $request->filter_amount_max !== '') {
            $enrollmentQuery->where('total_price', '<=', $request->filter_amount_max);
        }

        if ($request->has('filter_order_type') && $request->filter_order_type) {
            if ($request->filter_order_type === 'enrollment') {
                // Only show enrollments
            } elseif ($request->filter_order_type === 'purchase') {
                $enrollmentQuery->whereRaw('1 = 0'); // Exclude all enrollments
            }
        }

        // Apply search to purchases
        if (!empty($search)) {
            $purchaseQuery->where(function ($q) use ($search) {
                $q->where('invoice_number', 'like', "%{$search}%")
                    ->orWhere('item_title', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%")
                            ->orWhere('phone', 'like', "%{$search}%");
                    });
            });
        }

        // Apply search to enrollments
        if (!empty($search)) {
            $enrollmentQuery->where(function ($q) use ($search) {
                $q->whereHas('user', function ($userQuery) use ($search) {
                    $userQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                })
                    ->orWhereHas('course', function ($courseQuery) use ($search) {
                        $courseQuery->where('title', 'like', "%{$search}%");
                    })
                    ->orWhereHas('batch', function ($batchQuery) use ($search) {
                        $batchQuery->where('name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('purchase', function ($purchaseQuery) use ($search) {
                        $purchaseQuery->where('invoice_number', 'like', "%{$search}%");
                    });
            });
        }

        // Get all purchases and enrollments first (before filtering for count)
        $purchaseTotal = Purchase::count();
        $enrollmentTotal = Enrollment::count();
        $recordsTotal = $purchaseTotal + $enrollmentTotal;

        // Get purchases with filters applied
        $purchases = $purchaseQuery->orderBy('purchased_at', 'desc')->get();

        // Get enrollments with filters applied
        $enrollments = $enrollmentQuery->orderBy('enrolled_at', 'desc')->get();

        // Combine and sort
        $allOrders = collect();

        foreach ($purchases as $purchase) {
            $allOrders->push([
                'type' => 'purchase',
                'id' => $purchase->id,
                'date' => $purchase->purchased_at,
                'data' => $purchase,
            ]);
        }

        foreach ($enrollments as $enrollment) {
            $allOrders->push([
                'type' => 'enrollment',
                'id' => $enrollment->id,
                'date' => $enrollment->enrolled_at,
                'data' => $enrollment,
            ]);
        }

        // Sort by date descending
        $allOrders = $allOrders->sortByDesc(function ($item) {
            return $item['date'];
        })->values();

        // Get filtered count after combining
        $recordsFiltered = $allOrders->count();

        // Paginate manually - slice the collection
        // Convert to array to ensure proper slicing
        $allOrdersArray = $allOrders->toArray();
        $paginatedOrders = array_slice($allOrdersArray, $start, $length);

        // Format data for DataTables
        $data = collect($paginatedOrders)->map(function ($orderItem) {
            if ($orderItem['type'] === 'purchase') {
                return $this->formatPurchaseOrder($orderItem['data']);
            } else {
                return $this->formatEnrollmentOrder($orderItem['data']);
            }
        })->values()->toArray();

        return response()->json([
            'draw' => intval($draw),
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $data,
        ]);
    }

    /**
     * Datatable for admission orders (Enrollment only)
     */
    public function admissionsDatatable(Request $request)
    {
        $draw = $request->get('draw');
        $start = $request->get('start', 0);
        $length = $request->get('length', 10);
        $search = $request->get('search')['value'] ?? '';

        // Handle ordering
        $orderColumn = 0;
        $orderDir = 'desc';
        if ($request->has('order') && !empty($request->get('order'))) {
            $orderColumn = $request->get('order')[0]['column'] ?? 0;
            $orderDir = $request->get('order')[0]['dir'] ?? 'desc';
        }

        // Get Enrollment orders only
        $enrollmentQuery = Enrollment::with(['user', 'course', 'batch', 'purchase']);

        // Apply filters
        if ($request->has('filter_course_id') && $request->filter_course_id) {
            $enrollmentQuery->where('course_id', $request->filter_course_id);
        }

        if ($request->has('filter_batch_id') && $request->filter_batch_id) {
            $enrollmentQuery->where('batch_id', $request->filter_batch_id);
        }

        if ($request->has('filter_date_from') && $request->filter_date_from) {
            $enrollmentQuery->whereDate('enrolled_at', '>=', $request->filter_date_from);
        }

        if ($request->has('filter_date_to') && $request->filter_date_to) {
            $enrollmentQuery->whereDate('enrolled_at', '<=', $request->filter_date_to);
        }

        if ($request->has('filter_admission_status') && $request->filter_admission_status) {
            $enrollmentQuery->where('admission_status', $request->filter_admission_status);
        }

        // Apply search
        if (!empty($search)) {
            $enrollmentQuery->where(function ($q) use ($search) {
                $q->whereHas('user', function ($userQuery) use ($search) {
                    $userQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                })
                    ->orWhereHas('course', function ($courseQuery) use ($search) {
                        $courseQuery->where('title', 'like', "%{$search}%");
                    })
                    ->orWhereHas('batch', function ($batchQuery) use ($search) {
                        $batchQuery->where('name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('purchase', function ($purchaseQuery) use ($search) {
                        $purchaseQuery->where('invoice_number', 'like', "%{$search}%");
                    });
            });
        }

        // Get total count
        $recordsTotal = Enrollment::count();

        // Get filtered enrollments
        $enrollments = $enrollmentQuery->orderBy('enrolled_at', 'desc')->get();

        // Get filtered count
        $recordsFiltered = $enrollments->count();

        // Paginate manually - keep as collection
        $paginatedEnrollments = $enrollments->slice($start, $length);

        // Format data for DataTables
        $data = $paginatedEnrollments->map(function ($enrollment) {
            return $this->formatEnrollmentOrder($enrollment);
        })->values()->toArray();

        return response()->json([
            'draw' => intval($draw),
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $data,
        ]);
    }

    /**
     * Datatable for book orders (Purchase with handnotes and course subject books)
     */
    public function booksDatatable(Request $request)
    {
        $draw = $request->get('draw');
        $start = $request->get('start', 0);
        $length = $request->get('length', 10);
        $search = $request->get('search')['value'] ?? '';

        // Handle ordering
        $orderColumn = 0;
        $orderDir = 'desc';
        if ($request->has('order') && !empty($request->get('order'))) {
            $orderColumn = $request->get('order')[0]['column'] ?? 0;
            $orderDir = $request->get('order')[0]['dir'] ?? 'desc';
        }

        // Get Purchase orders that contain handnotes or course subject books
        $purchaseQuery = Purchase::with('user')
            ->where(function ($q) {
                // Handnote orders
                $q->where('item_type', 'handnote')
                    // Or mixed orders that might contain handnotes
                    ->orWhere('item_type', 'mixed')
                    // Or course orders that contain subject books
                    ->orWhere(function ($subQ) {
                    $subQ->where('item_type', 'course')
                        ->whereNotNull('items');
                });
            });

        // Filter by handnote - we'll filter after getting results
        $filterHandnoteIds = $this->getFilterHandnoteIds($request);

        // Filter by subject - we'll filter after getting results
        $filterSubjectId = $request->has('filter_subject_id') && $request->filter_subject_id ? $request->filter_subject_id : null;

        // Filter by payment status
        if ($request->has('filter_payment_status') && $request->filter_payment_status) {
            $purchaseQuery->where('payment_status', $request->filter_payment_status);
        }

        // Filter by shipping status
        if ($request->has('filter_shipping_status') && $request->filter_shipping_status) {
            $purchaseQuery->where('shipping_status', $request->filter_shipping_status);
        }

        // Filter by date range
        if ($request->has('filter_date_from') && $request->filter_date_from) {
            $purchaseQuery->whereDate('purchased_at', '>=', $request->filter_date_from);
        }

        if ($request->has('filter_date_to') && $request->filter_date_to) {
            $purchaseQuery->whereDate('purchased_at', '<=', $request->filter_date_to);
        }

        // Apply search
        if (!empty($search)) {
            $purchaseQuery->where(function ($q) use ($search) {
                $q->where('invoice_number', 'like', "%{$search}%")
                    ->orWhere('item_title', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%")
                            ->orWhere('phone', 'like', "%{$search}%");
                    });
            });
        }

        // Get total count (only purchases with handnotes or course subject books)
        $recordsTotal = Purchase::where(function ($q) {
            $q->where('item_type', 'handnote')
                ->orWhere('item_type', 'mixed')
                ->orWhere(function ($subQ) {
                    $subQ->where('item_type', 'course')
                        ->whereNotNull('items');
                });
        })->count();

        // Get filtered purchases
        $purchases = $purchaseQuery->orderBy('purchased_at', 'desc')->get();

        // Filter to only include purchases with handnotes or course subject books
        $purchases = $purchases->filter(function ($purchase) use ($filterHandnoteIds, $filterSubjectId) {
            $hasHandnote = false;
            $hasSubjectBook = false;
            $matchesHandnoteFilter = empty($filterHandnoteIds);
            $matchesSubjectFilter = $filterSubjectId === null;

            // Check if it's a handnote order
            if ($purchase->item_type === 'handnote') {
                $hasHandnote = true;
                // Check handnote filter
                if (!empty($filterHandnoteIds) && $purchase->items && is_array($purchase->items)) {
                    foreach ($purchase->items as $item) {
                        $handnoteId = $item['metadata']['handnote_id'] ?? null;
                        if ($handnoteId !== null && in_array((int) $handnoteId, $filterHandnoteIds, true)) {
                            $matchesHandnoteFilter = true;
                            break;
                        }
                    }
                }
            }

            // Check if it's a mixed order with handnotes OR subject books
            if ($purchase->item_type === 'mixed' && $purchase->items && is_array($purchase->items)) {
                foreach ($purchase->items as $item) {
                    $itemType = $item['item_type'] ?? null;

                    // Check for handnote items
                    if (in_array($itemType, ['handnote-book', 'soft-copy-handnote', 'print-copy-handnote'])) {
                        $hasHandnote = true;
                        // Check handnote filter
                        if (!empty($filterHandnoteIds)) {
                            $handnoteId = $item['metadata']['handnote_id'] ?? null;
                            if ($handnoteId !== null && in_array((int) $handnoteId, $filterHandnoteIds, true)) {
                                $matchesHandnoteFilter = true;
                            }
                        }
                    }

                    // Check for subject book items in mixed orders
                    if (
                        $itemType === 'course_subject' &&
                        isset($item['metadata']['book_version']) &&
                        $item['metadata']['book_version'] !== 'No Book' &&
                        isset($item['metadata']['book_price']) &&
                        $item['metadata']['book_price'] > 0
                    ) {
                        $hasSubjectBook = true;
                        // Check subject filter
                        if ($filterSubjectId !== null) {
                            $subjectId = $item['metadata']['subject_id'] ?? $item['item_id'] ?? null;
                            if ($subjectId == $filterSubjectId || $subjectId === (string) $filterSubjectId) {
                                $matchesSubjectFilter = true;
                            }
                        }
                    }
                }
            }

            // Check if it's a course order with subject books
            if ($purchase->item_type === 'course' && $purchase->items && is_array($purchase->items)) {
                foreach ($purchase->items as $item) {
                    $itemType = $item['item_type'] ?? null;
                    // Check if it has book_version and book_price (indicating a book was purchased)
                    if (
                        $itemType === 'course_subject' && isset($item['metadata']['book_version']) &&
                        $item['metadata']['book_version'] !== 'No Book' &&
                        isset($item['metadata']['book_price']) &&
                        $item['metadata']['book_price'] > 0
                    ) {
                        $hasSubjectBook = true;
                        // Check subject filter
                        if ($filterSubjectId !== null) {
                            $subjectId = $item['metadata']['subject_id'] ?? $item['item_id'] ?? null;
                            if ($subjectId == $filterSubjectId || $subjectId === (string) $filterSubjectId) {
                                $matchesSubjectFilter = true;
                            }
                        }
                    }
                }
            }

            // Must have either handnote or subject book, and match filters
            return ($hasHandnote || $hasSubjectBook) && $matchesHandnoteFilter && $matchesSubjectFilter;
        });

        // Get filtered count
        $recordsFiltered = $purchases->count();

        // Paginate manually - keep as collection
        $paginatedPurchases = $purchases->values()->slice($start, $length);

        // Format data for DataTables
        $data = $paginatedPurchases->map(function ($purchase) {
            return $this->formatBookOrder($purchase);
        })->values()->toArray();

        return response()->json([
            'draw' => intval($draw),
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $data,
        ]);
    }

    /**
     * Export book orders to Excel
     */
    public function exportBooksExcel(Request $request)
    {
        // Get Purchase orders that contain books using the relational structure
        $purchaseQuery = Purchase::with([
            'user',
            'purchaseItems.book',
            'purchaseItems.children.book'
        ])
            ->whereHas('purchaseItems', function ($q) {
                // Only purchases that have items with books (price > 0 and not "No Book")
                $q->where(function ($inner) {
                    $inner->whereHas('book', function ($b) {
                        $b->where('book_price', '>', 0)->where('book_version', '!=', 'No Book');
                    })->orWhereHas('children', function ($c) {
                        $c->whereHas('book', function ($b) {
                            $b->where('book_price', '>', 0)->where('book_version', '!=', 'No Book');
                        });
                    });
                });
            });

        // Handle selected IDs if provided
        if ($request->has('selected_ids') && !empty($request->selected_ids)) {
            $selectedIds = is_array($request->selected_ids) ? $request->selected_ids : explode(',', $request->selected_ids);
            $purchaseQuery->whereIn('id', $selectedIds);
        } else {
            // APPLY FILTERS only if no selected IDs are provided

            $this->applyBookOrderFilters($purchaseQuery, $request);
        }

        // Get all purchases
        $purchases = $purchaseQuery->orderBy('purchased_at', 'desc')->get();

        $filename = 'book-orders-' . date('Y-m-d-His') . '.xlsx';

        return Excel::download(new BooksExport($purchases), $filename);
    }

    /**
     * Export book orders to PDF
     */
    public function exportBooksPdf(Request $request)
    {
        // Get Purchase orders that contain books using the relational structure
        $purchaseQuery = Purchase::with([
            'user',
            'purchaseItems.book',
            'purchaseItems.children.book'
        ])
            ->whereHas('purchaseItems', function ($q) {
                // Only purchases that have items with books (price > 0 and not "No Book")
                $q->where(function ($inner) {
                    $inner->whereHas('book', function ($b) {
                        $b->where('book_price', '>', 0)->where('book_version', '!=', 'No Book');
                    })->orWhereHas('children', function ($c) {
                        $c->whereHas('book', function ($b) {
                            $b->where('book_price', '>', 0)->where('book_version', '!=', 'No Book');
                        });
                    });
                });
            });

        // Handle selected IDs if provided
        if ($request->has('selected_ids') && !empty($request->selected_ids)) {
            $selectedIds = is_array($request->selected_ids) ? $request->selected_ids : explode(',', $request->selected_ids);
            $purchaseQuery->whereIn('id', $selectedIds);
        } else {
            // APPLY FILTERS only if no selected IDs are provided

            $this->applyBookOrderFilters($purchaseQuery, $request);
        }

        // Get all purchases
        $purchases = $purchaseQuery->orderBy('purchased_at', 'desc')->get();

        // Build filter description
        $filters = [];
        $filterHandnoteIds = $this->getFilterHandnoteIds($request);
        if (!empty($filterHandnoteIds)) {
            $handnoteTitles = Handnote::whereIn('id', $filterHandnoteIds)->pluck('title')->toArray();
            $filters[] = 'Handnote: ' . (!empty($handnoteTitles) ? implode(', ', $handnoteTitles) : 'N/A');
        }
        if ($request->filter_subject_id) {
            $subject = Subject::find($request->filter_subject_id);
            $filters[] = 'Subject: ' . ($subject ? $subject->name : 'N/A');
        }
        if ($request->filter_payment_status) {
            $filters[] = 'Payment Status: ' . ucfirst($request->filter_payment_status);
        }
        if ($request->filter_payment_method) {
            $paymentMethodLabel = $request->filter_payment_method === 'cod' ? 'COD' : ($request->filter_payment_method === 'sslcommerz' ? 'Online Payment' : ucfirst($request->filter_payment_method));
            $filters[] = 'Payment Method: ' . $paymentMethodLabel;
        }
        if ($request->filter_shipping_status) {
            $filters[] = 'Shipping Status: ' . ucfirst($request->filter_shipping_status);
        }
        if ($request->filter_date_from) {
            $filters[] = 'From: ' . $request->filter_date_from;
        }
        if ($request->filter_date_to) {
            $filters[] = 'To: ' . $request->filter_date_to;
        }
        if ($request->selected_ids) {
            $filters[] = 'Selected Orders: ' . (is_array($request->selected_ids) ? count($request->selected_ids) : count(explode(',', $request->selected_ids)));
        }

        $html = view('admin.orders.books-pdf', [
            'purchases' => $purchases,
            'filters' => $filters,
            'total' => $purchases->count(),
            'orderAmount' => $purchases->sum(fn ($p) => (float) $p->books_subtotal),
            'courierAmount' => $purchases->sum(fn ($p) => (float) $p->courier_charge),
            'discountAmount' => $purchases->sum(fn ($p) => (float) $p->discount),
            'receivedAmount' => $purchases->sum(fn ($p) => (float) $p->books_order_total),
        ])->render();

        $pdf = Pdf::loadHTML($html);
        $pdf->setPaper('a4', 'landscape');
        $pdf->setOption('enable-local-file-access', true);
        $pdf->setOption('isHtml5ParserEnabled', true);
        $pdf->setOption('isRemoteEnabled', false);
        $pdf->setOption('defaultFont', 'solaimanlipi');
        $pdf->setOption('enableFontSubsetting', false);
        $pdf->setOption('isPhpEnabled', false);
        $pdf->setOption('isJavascriptEnabled', false);
        $pdf->setOption('defaultEncoding', 'UTF-8');

        $filename = 'book-orders-' . date('Y-m-d-His') . '.pdf';

        return $pdf->download($filename);
    }

    /**
     * Format book order for datatable
     */
    private function formatBookOrder($order)
    {
        $user = $order->user;
        $paymentStatusBadge = $this->getPaymentStatusBadge($order->payment_status);
        $orderStatusBadge = $this->getOrderStatusBadge($order->status);

        // Determine order type (handnote or course subject book)
        $orderType = 'Unknown';
        $orderTypeBadge = '<span class="badge bg-secondary">Unknown</span>';
        $itemTitle = $order->item_title;

        // Check items to determine type
        if ($order->items && is_array($order->items)) {
            $hasHandnote = false;
            $hasSubjectBook = false;

            foreach ($order->items as $item) {
                $itemType = $item['item_type'] ?? null;

                // Check for handnote
                if (in_array($itemType, ['handnote-book', 'soft-copy-handnote', 'print-copy-handnote'])) {
                    $hasHandnote = true;
                }

                // Check for course subject book
                if (
                    $itemType === 'course_subject' && isset($item['metadata']['book_version']) &&
                    $item['metadata']['book_version'] !== 'No Book' &&
                    isset($item['metadata']['book_price']) &&
                    $item['metadata']['book_price'] > 0
                ) {
                    $hasSubjectBook = true;
                }
            }

            if ($hasHandnote && $hasSubjectBook) {
                $orderType = 'Mixed';
                $orderTypeBadge = '<span class="badge bg-warning">Mixed</span>';
            } elseif ($hasHandnote) {
                $orderType = 'Handnote';
                $orderTypeBadge = '<span class="badge bg-info">Handnote</span>';
            } elseif ($hasSubjectBook) {
                $orderType = 'Subject Book';
                $orderTypeBadge = '<span class="badge bg-primary">Subject Book</span>';
            }
        } elseif ($order->item_type === 'handnote') {
            $orderType = 'Handnote';
            $orderTypeBadge = '<span class="badge bg-info">Handnote</span>';
        }

        // Check if order needs shipping
        $needsShipping = $this->orderNeedsShipping($order);

        // Check if it's a soft copy handnote
        $isSoftCopy = false;
        if ($order->item_type === 'handnote' && !$needsShipping) {
            if ($order->items && is_array($order->items)) {
                foreach ($order->items as $item) {
                    $bookType = $item['metadata']['book_type'] ?? null;
                    $itemType = $item['item_type'] ?? null;

                    if (
                        $itemType === 'soft-copy-handnote' ||
                        (($itemType === 'handnote-book' || $itemType === 'handnote') && $bookType === 'soft_copy')
                    ) {
                        $isSoftCopy = true;
                        break;
                    }
                }
            }
        }

        // Set shipping status badge
        if ($isSoftCopy) {
            $shippingStatusBadge = '<span class="badge bg-info">Soft Copy</span>';
        } elseif ($needsShipping) {
            $shippingStatusBadge = $this->getShippingStatusBadge($order->shipping_status);
        } else {
            $shippingStatusBadge = '<span class="badge bg-secondary">N/A</span>';
        }

        return [
            'id' => 'purchase_' . $order->id,
            'order_id' => $order->id,
            'order_type' => 'purchase',
            'date' => $order->purchased_at->format('Y-m-d H:i:s'),
            'invoice_number' => $order->invoice_number,
            'user_name' => $user ? $user->name : 'N/A',
            'user_email' => $user ? $user->email : 'N/A',
            'user_phone' => $user ? $user->phone : 'N/A',
            'item_type' => $orderType,
            'item_type_badge' => $orderTypeBadge,
            'item_title' => $itemTitle,
            'subtotal' => number_format((float) $order->subtotal, 2),
            'discount' => number_format((float) $order->discount, 2),
            'tax' => number_format((float) $order->tax, 2),
            'total' => number_format((float) $order->total, 2),
            'payment_method' => $order->payment_method ?? 'N/A',
            'payment_status' => $order->payment_status,
            'payment_status_badge' => $paymentStatusBadge,
            'status' => $order->status,
            'status_badge' => $orderStatusBadge,
            'needs_shipping' => $needsShipping,
            'is_soft_copy' => $isSoftCopy,
            'shipping_status' => $needsShipping ? ($order->shipping_status ?? 'N/A') : ($isSoftCopy ? 'soft_copy' : 'N/A'),
            'shipping_status_badge' => $shippingStatusBadge,
            'actions' => view('admin.orders.partials.actions', ['order' => $order, 'orderType' => 'purchase'])->render(),
        ];
    }

    private function formatPurchaseOrder($order)
    {
        $user = $order->user;
        $itemTypeBadge = $this->getItemTypeBadge($order->item_type);
        $paymentStatusBadge = $this->getPaymentStatusBadge($order->payment_status);
        $orderStatusBadge = $this->getOrderStatusBadge($order->status);

        // Check if order needs shipping (has print_copy handnotes or course purchases)
        $needsShipping = $this->orderNeedsShipping($order);

        // Check if it's a soft copy handnote (only for handnote orders, not course orders)
        $isSoftCopy = false;
        if (($order->item_type === 'handnote' || $order->item_type === 'mixed') && !$needsShipping) {
            if ($order->items && is_array($order->items)) {
                foreach ($order->items as $item) {
                    $bookType = $item['metadata']['book_type'] ?? null;
                    $itemType = $item['item_type'] ?? null;

                    // Skip course items when checking for soft copy
                    if ($itemType === 'course' || $itemType === 'course-item') {
                        continue;
                    }

                    if (
                        $itemType === 'soft-copy-handnote' ||
                        (($itemType === 'handnote-book' || $itemType === 'handnote') && $bookType === 'soft_copy')
                    ) {
                        $isSoftCopy = true;
                        break;
                    }
                }
            }
        }

        // Set shipping status badge
        if ($isSoftCopy) {
            $shippingStatusBadge = '<span class="badge bg-info">Soft Copy</span>';
        } elseif ($needsShipping) {
            $shippingStatusBadge = $this->getShippingStatusBadge($order->shipping_status);
        } else {
            $shippingStatusBadge = '<span class="badge bg-secondary">N/A</span>';
        }

        return [
            'id' => 'purchase_' . $order->id,
            'order_id' => $order->id,
            'order_type' => 'purchase',
            'date' => $order->purchased_at->format('Y-m-d H:i:s'),
            'invoice_number' => $order->invoice_number,
            'user_name' => $user ? $user->name : 'N/A',
            'user_email' => $user ? $user->email : 'N/A',
            'user_phone' => $user ? $user->phone : 'N/A',
            'item_type' => $order->item_type,
            'item_type_badge' => $itemTypeBadge,
            'item_title' => $order->item_title,
            'subtotal' => number_format((float) $order->subtotal, 2),
            'discount' => number_format((float) $order->discount, 2),
            'tax' => number_format((float) $order->tax, 2),
            'total' => number_format((float) $order->total, 2),
            'payment_method' => $order->payment_method ?? 'N/A',
            'payment_status' => $order->payment_status,
            'payment_status_badge' => $paymentStatusBadge,
            'status' => $order->status,
            'status_badge' => $orderStatusBadge,
            'needs_shipping' => $needsShipping,
            'is_soft_copy' => $isSoftCopy,
            'shipping_status' => $needsShipping ? ($order->shipping_status ?? 'N/A') : ($isSoftCopy ? 'soft_copy' : 'N/A'),
            'shipping_status_badge' => $shippingStatusBadge,
            'actions' => view('admin.orders.partials.actions', ['order' => $order, 'orderType' => 'purchase'])->render(),
        ];
    }

    private function formatEnrollmentOrder($enrollment)
    {
        $user = $enrollment->user;
        $course = $enrollment->course;
        $batch = $enrollment->batch;
        $purchase = $enrollment->purchase;

        $admissionStatusBadge = $this->getAdmissionStatusBadge($enrollment->admission_status);
        $paymentStatusBadge = $this->getPaymentStatusBadge($enrollment->payment_status);
        // Enrollments always need shipping (they're for course admissions with physical materials)
        $needsShipping = true;
        $shippingStatusBadge = $this->getShippingStatusBadge($enrollment->shipping_status);

        return [
            'id' => 'enrollment_' . $enrollment->id,
            'order_id' => $enrollment->id,
            'order_type' => 'enrollment',
            'date' => $enrollment->enrolled_at->format('Y-m-d'),
            'invoice_number' => $purchase ? $purchase->invoice_number : 'N/A',
            'user_name' => $user ? $user->name : 'N/A',
            'user_email' => $user ? $user->email : 'N/A',
            'user_phone' => $user ? $user->phone : 'N/A',
            'course_title' => $course ? $course->title : 'N/A',
            'batch_name' => $batch ? $batch->name : 'N/A',
            'item_type' => 'admission',
            'item_type_badge' => '<span class="badge bg-success">Admission</span>',
            'item_title' => ($course ? $course->title : 'N/A') . ' - ' . ($batch ? $batch->name : 'N/A'),
            'subtotal' => number_format((float) $enrollment->total_price, 2),
            'discount' => '0.00',
            'tax' => '0.00',
            'total' => number_format((float) $enrollment->total_price, 2),
            'payment_method' => $purchase ? ($purchase->payment_method ?? 'N/A') : 'N/A',
            'payment_status' => $enrollment->payment_status,
            'payment_status_badge' => $paymentStatusBadge,
            'status' => $enrollment->admission_status,
            'status_badge' => $admissionStatusBadge,
            'needs_shipping' => $needsShipping,
            'shipping_status' => $enrollment->shipping_status ?? 'N/A',
            'shipping_status_badge' => $shippingStatusBadge,
            'actions' => view('admin.orders.partials.actions', ['order' => $enrollment, 'orderType' => 'enrollment'])->render(),
        ];
    }

    public function show(Request $request, $id)
    {
        // Determine order type from query parameter
        $orderType = $request->get('type', 'purchase');

        if ($orderType === 'enrollment') {
            $order = Enrollment::with(['user', 'course', 'batch', 'purchase', 'enrollmentSubjects.subject'])->findOrFail($id);
            return view('admin.orders.admission-details', compact('order'));
        } else {
            $order = Purchase::with(['user', 'enrollments.batch', 'enrollments.course', 'purchaseItems.book', 'purchaseItems.children.book'])->findOrFail($id);

            // Check if this is a book order (has books)
            $hasBooks = $order->purchaseItems->contains(function ($item) {
                return $item->book && $item->book->hasPrice();
            });

            if ($hasBooks) {
                // Show book details page for orders with books
                return view('admin.orders.book-details', compact('order'));
            } else {
                // Show regular order details for non-book orders
                $orderType = 'purchase';
                $needsShipping = $this->orderNeedsShipping($order);
                return view('admin.orders.show', compact('order', 'orderType', 'needsShipping'));
            }
        }
    }

    /**
     * Bulk update shipping status
     */
    public function bulkUpdateShippingStatus(Request $request)
    {
        $request->validate([
            'order_ids' => 'required|array',
            'order_ids.*' => 'required|string',
            'shipping_status' => 'required|in:pending,processing,shipped,delivered,cancelled',
        ]);

        try {
            $updated = 0;

            foreach ($request->order_ids as $orderId) {
                // Parse order ID to determine type
                if (strpos($orderId, 'purchase_') === 0) {
                    $id = str_replace('purchase_', '', $orderId);
                    $purchase = Purchase::find($id);
                    if ($purchase) {
                        $purchase->update(['shipping_status' => $request->shipping_status]);
                        $updated++;
                    }
                } elseif (strpos($orderId, 'enrollment_') === 0) {
                    $id = str_replace('enrollment_', '', $orderId);
                    $enrollment = Enrollment::find($id);
                    if ($enrollment) {
                        $enrollment->update(['shipping_status' => $request->shipping_status]);
                        $updated++;
                    }
                }
            }

            return response()->json([
                'success' => true,
                'message' => "Shipping status updated for {$updated} order(s)."
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update shipping status: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Bulk update order status for book orders
     */
    public function bulkUpdateOrderStatus(Request $request)
    {
        $request->validate([
            'order_ids' => 'required|array',
            'order_ids.*' => 'required|string',
            'order_status' => 'required|in:pending,processing,shipped,completed',
        ]);

        try {
            $updated = 0;

            foreach ($request->order_ids as $orderId) {
                // Parse order ID to determine type
                if (strpos($orderId, 'purchase_') === 0) {
                    $id = str_replace('purchase_', '', $orderId);
                    $purchase = Purchase::find($id);
                    if ($purchase) {
                        $updateData = ['status' => $request->order_status];

                        // If order status is set to 'completed', also update payment_status to 'completed'
                        // This means the order is fully completed (delivered and paid, including COD if applicable)
                        if ($request->order_status === 'completed') {
                            $updateData['payment_status'] = 'completed';
                        }

                        $purchase->update($updateData);
                        $updated++;
                    }
                }
            }

            return response()->json([
                'success' => true,
                'message' => "Order status updated for {$updated} order(s)."
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update order status: ' . $e->getMessage()
            ], 500);
        }
    }

    public function export(Request $request)
    {
        // Similar to datatable but export all
        $purchaseQuery = Purchase::with('user');
        $enrollmentQuery = Enrollment::with(['user', 'course', 'batch', 'purchase']);

        // Apply same filters as datatable
        // ... (similar filter logic)

        $purchases = $purchaseQuery->orderBy('purchased_at', 'desc')->get();
        $enrollments = $enrollmentQuery->orderBy('enrolled_at', 'desc')->get();

        $filename = 'orders_' . date('Y-m-d_His') . '.xlsx';

        return Excel::download(new OrdersExport($purchases, $enrollments), $filename);
    }

    public function reports()
    {
        // Total orders count
        $totalOrders = Purchase::count() + Enrollment::count();

        // Total revenue
        $totalRevenue = Purchase::where('payment_status', 'completed')->sum('total') +
            Enrollment::where('payment_status', 'completed')->sum('total_price');

        // Orders by type
        $purchaseOrdersByType = Purchase::select('item_type', DB::raw('count(*) as count'), DB::raw('sum(total) as revenue'))
            ->where('payment_status', 'completed')
            ->groupBy('item_type')
            ->get();

        $enrollmentCount = Enrollment::where('payment_status', 'completed')->count();
        $enrollmentRevenue = Enrollment::where('payment_status', 'completed')->sum('total_price');

        // Orders by payment status
        $purchaseByPaymentStatus = Purchase::select('payment_status', DB::raw('count(*) as count'))
            ->groupBy('payment_status')
            ->get();

        $enrollmentByPaymentStatus = Enrollment::select('payment_status', DB::raw('count(*) as count'))
            ->groupBy('payment_status')
            ->get();

        // Recent orders
        $recentPurchases = Purchase::with('user:id,name,email')
            ->orderBy('purchased_at', 'desc')
            ->take(5)
            ->get();

        $recentEnrollments = Enrollment::with('user:id,name,email')
            ->orderBy('enrolled_at', 'desc')
            ->take(5)
            ->get();

        return view('admin.orders.reports', compact(
            'totalOrders',
            'totalRevenue',
            'purchaseOrdersByType',
            'enrollmentCount',
            'enrollmentRevenue',
            'purchaseByPaymentStatus',
            'enrollmentByPaymentStatus',
            'recentPurchases',
            'recentEnrollments'
        ));
    }

    private function getItemTypeBadge($itemType)
    {
        $badges = [
            'course' => '<span class="badge bg-primary">Course</span>',
            'handnote' => '<span class="badge bg-info">Handnote</span>',
            'mixed' => '<span class="badge bg-warning">Mixed</span>',
        ];

        return $badges[$itemType] ?? '<span class="badge bg-secondary">' . ucfirst($itemType) . '</span>';
    }

    private function getPaymentStatusBadge($status)
    {
        $badges = [
            'pending' => '<span class="badge bg-warning">Pending</span>',
            'completed' => '<span class="badge bg-success">Completed</span>',
            'failed' => '<span class="badge bg-danger">Failed</span>',
            'refunded' => '<span class="badge bg-secondary">Refunded</span>',
            'incomplete' => '<span class="badge bg-danger">Incomplete</span>',
        ];

        return $badges[$status] ?? '<span class="badge bg-secondary">' . ucfirst($status) . '</span>';
    }

    private function getOrderStatusBadge($status)
    {
        $badges = [
            'pending' => '<span class="badge bg-warning">Pending</span>',
            'processing' => '<span class="badge bg-info">Processing</span>',
            'completed' => '<span class="badge bg-success">Completed</span>',
            'cancelled' => '<span class="badge bg-danger">Cancelled</span>',
        ];

        return $badges[$status] ?? '<span class="badge bg-secondary">' . ucfirst($status) . '</span>';
    }

    private function getShippingStatusBadge($status)
    {
        if (!$status || $status === 'N/A') {
            return '<span class="badge bg-secondary">Not Set</span>';
        }

        $badges = [
            'pending' => '<span class="badge bg-warning">Pending</span>',
            'processing' => '<span class="badge bg-info">Processing</span>',
            'shipped' => '<span class="badge bg-primary">Shipped</span>',
            'delivered' => '<span class="badge bg-success">Delivered</span>',
            'cancelled' => '<span class="badge bg-danger">Cancelled</span>',
        ];

        return $badges[$status] ?? '<span class="badge bg-secondary">' . ucfirst($status) . '</span>';
    }

    private function getAdmissionStatusBadge($status)
    {
        $badges = [
            'active' => '<span class="badge bg-success">Active</span>',
            'payment_pending' => '<span class="badge bg-warning">Payment Pending</span>',
            'payment_incomplete' => '<span class="badge bg-danger">Payment Incomplete</span>',
        ];

        return $badges[$status] ?? '<span class="badge bg-secondary">' . ucfirst(str_replace('_', ' ', $status)) . '</span>';
    }

    /**
     * Check if an order needs shipping (has print_copy handnotes or course purchases with books)
     */
    private function orderNeedsShipping($order)
    {
        // Enrollment orders always need shipping (they're for course admissions with physical materials)
        if ($order instanceof Enrollment) {
            return true;
        }

        // Course purchases need shipping (they include books that need to be shipped)
        if ($order->item_type === 'course') {
            return true;
        }

        // For purchase orders, check if they have print_copy handnotes
        if ($order->item_type === 'handnote' || $order->item_type === 'mixed') {
            if ($order->items && is_array($order->items)) {
                foreach ($order->items as $item) {
                    $bookType = $item['metadata']['book_type'] ?? null;
                    // Also check item_type for soft-copy-handnote vs print-copy-handnote
                    $itemType = $item['item_type'] ?? null;

                    if ($itemType === 'print-copy-handnote') {
                        return true;
                    }

                    if ($itemType === 'soft-copy-handnote') {
                        continue; // Skip soft copy
                    }

                    // For handnote-book type, check metadata
                    if (($itemType === 'handnote-book' || $itemType === 'handnote') && $bookType === 'print_copy') {
                        return true;
                    }
                }
            }
        }

        // Mixed orders might have course items, so check for course items
        if ($order->item_type === 'mixed' && $order->items && is_array($order->items)) {
            foreach ($order->items as $item) {
                $itemType = $item['item_type'] ?? null;
                // If it has course items, it needs shipping
                if ($itemType === 'course' || $itemType === 'course-item') {
                    return true;
                }
            }
        }

        // Default: if it's a purchase order with items, check if any need shipping
        return false;
    }

    /**
     * Update shipping status for an order
     */
    public function updateShippingStatus(Request $request, $id)
    {
        $request->validate([
            'shipping_status' => 'required|in:pending,processing,shipped,delivered,cancelled',
            'order_type' => 'required|in:purchase,enrollment',
        ]);

        try {
            if ($request->order_type === 'enrollment') {
                $order = Enrollment::findOrFail($id);
            } else {
                $order = Purchase::findOrFail($id);
            }

            $order->update([
                'shipping_status' => $request->shipping_status,
            ]);

            return redirect()->back()->with('success', 'Shipping status updated successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to update shipping status: ' . $e->getMessage());
        }
    }

    /**
     * Upload courier slip for an order
     */
    public function uploadCourierSlip(Request $request, $id)
    {
        $request->validate([
            'courier_slip' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'cropped_image' => 'nullable|string',
            'order_type' => 'required|in:purchase,enrollment',
        ]);

        try {
            if ($request->order_type === 'enrollment') {
                $order = Enrollment::findOrFail($id);
            } else {
                $order = Purchase::findOrFail($id);
            }

            if (!$request->hasFile('courier_slip') && !$request->filled('cropped_image')) {
                return redirect()->back()->with('error', 'Please select a file or crop an image.');
            }

            if ($order->courier_slip && Storage::disk('public')->exists($order->courier_slip)) {
                Storage::disk('public')->delete($order->courier_slip);
            }

            $directory = 'courier_slips';
            if (!Storage::disk('public')->exists($directory)) {
                Storage::disk('public')->makeDirectory($directory);
            }

            $filePath = null;

            if ($request->filled('cropped_image')) {
                $croppedImageData = $request->input('cropped_image');

                if (preg_match('/^data:image\/(\w+);base64,/', $croppedImageData, $matches)) {
                    $imageType = strtolower($matches[1]);
                    $imageData = substr($croppedImageData, strpos($croppedImageData, ',') + 1);
                    $imageData = base64_decode($imageData);

                    if (in_array($imageType, ['jpeg', 'jpg', 'png'])) {
                        $prefix = $request->order_type === 'enrollment' ? 'enrollment' : 'order';
                        $fileName = $prefix . '_' . $order->id . '_' . time() . '.' . ($imageType === 'jpeg' ? 'jpg' : $imageType);
                        $filePath = $directory . '/' . $fileName;
                        Storage::disk('public')->put($filePath, $imageData);
                    } else {
                        return redirect()->back()->with('error', 'Invalid image format. Only JPG and PNG are supported.');
                    }
                } else {
                    return redirect()->back()->with('error', 'Invalid image data format.');
                }
            } elseif ($request->hasFile('courier_slip')) {
                $file = $request->file('courier_slip');
                $prefix = $request->order_type === 'enrollment' ? 'enrollment' : 'order';
                $fileName = $prefix . '_' . $order->id . '_' . time() . '.' . $file->getClientOriginalExtension();
                $filePath = $file->storeAs($directory, $fileName, 'public');
            }

            if (!$filePath || !Storage::disk('public')->exists($filePath)) {
                throw new \Exception('File was not saved successfully');
            }

            $order->update([
                'courier_slip' => $filePath,
                'shipping_status' => 'shipped',
            ]);

            return redirect()->back()->with('success', 'Courier slip uploaded successfully. Shipping status updated to "Shipped".');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to upload courier slip: ' . $e->getMessage());
        }
    }

    /**
     * Delete courier slip for an order
     */
    public function deleteCourierSlip(Request $request, $id)
    {
        try {
            $orderType = $request->get('order_type', 'purchase');

            if ($orderType === 'enrollment') {
                $order = Enrollment::findOrFail($id);
            } else {
                $order = Purchase::findOrFail($id);
            }

            if ($order->courier_slip && Storage::disk('public')->exists($order->courier_slip)) {
                Storage::disk('public')->delete($order->courier_slip);

                $order->update([
                    'courier_slip' => null,
                ]);

                return redirect()->back()->with('success', 'Courier slip deleted successfully.');
            }

            return redirect()->back()->with('error', 'No courier slip found to delete.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to delete courier slip: ' . $e->getMessage());
        }
    }

    /**
     * Download courier slip for book orders
     */
    /**
     * View courier slips as HTML page (for frontend PDF generation)
     */
    public function viewCourierSlip(Request $request)
    {
        // Get purchases based on filters or selected IDs using relational structure
        $purchaseQuery = Purchase::with([
            'user',
            'billingDivision',
            'billingDistrict',
            'billingThana',
            'purchaseItems.book.handnote',
            'purchaseItems.children.book' // Eager load items and their book details
        ]);

        // Initialize filter variables
        $filterHandnoteIds = $this->getFilterHandnoteIds($request);
        $filterSubjectId = $request->has('filter_subject_id') && $request->filter_subject_id ? $request->filter_subject_id : null;

        // Check if specific IDs are selected
        if ($request->has('selected_ids') && !empty($request->selected_ids)) {
            $selectedIds = explode(',', $request->selected_ids);
            $purchaseQuery->whereIn('id', $selectedIds);
        } else {
            // Apply filters if no specific IDs selected

            // Filter by payment status
            if ($request->has('filter_payment_status') && $request->filter_payment_status) {
                $purchaseQuery->where('payment_status', $request->filter_payment_status);
            }

            // Filter by order status
            if ($request->has('filter_order_status') && $request->filter_order_status) {
                $purchaseQuery->where('status', $request->filter_order_status);
            }

            // Filter by date range
            if ($request->has('filter_date_from') && $request->filter_date_from) {
                $purchaseQuery->whereDate('purchased_at', '>=', $request->filter_date_from);
            }

            if ($request->has('filter_date_to') && $request->filter_date_to) {
                $purchaseQuery->whereDate('purchased_at', '<=', $request->filter_date_to);
            }

            // Apply search
            if ($request->has('search') && !empty($request->search)) {
                $search = $request->search;
                $purchaseQuery->where(function ($q) use ($search) {
                    $q->where('invoice_number', 'like', "%{$search}%")
                        ->orWhere('item_title', 'like', "%{$search}%")
                        // Search in billing fields (for guest orders)
                        ->orWhere('billing_name', 'like', "%{$search}%")
                        ->orWhere('billing_phone', 'like', "%{$search}%")
                        ->orWhere('billing_email', 'like', "%{$search}%")
                        // Search in user fields (for registered user orders)
                        ->orWhereHas('user', function ($userQuery) use ($search) {
                            $userQuery->where('name', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%")
                                ->orWhere('phone', 'like', "%{$search}%");
                        });
                });
            }
        }

        // Only get purchases that have physical (non soft-copy) books
        $this->applyPhysicalBooksConstraintToPurchaseQuery($purchaseQuery);

        // Apply specific handnote/subject filters if provided
        $this->applyHandnoteFilterToPurchaseQuery($purchaseQuery, $filterHandnoteIds);

        if ($filterSubjectId !== null) {
            $purchaseQuery->whereHas('purchaseItems', function ($q) use ($filterSubjectId) {
                $q->where(function ($inner) use ($filterSubjectId) {
                    $inner->whereHas('book', function ($b) use ($filterSubjectId) {
                        $b->where('subject_id', $filterSubjectId);
                    })->orWhereHas('children', function ($c) use ($filterSubjectId) {
                        $c->whereHas('book', function ($b) use ($filterSubjectId) {
                            $b->where('subject_id', $filterSubjectId);
                        });
                    });
                });
            });
        }

        // Get all purchases
        $purchases = $purchaseQuery->orderBy('purchased_at', 'desc')->get();

        // Update status from 'pending' to 'processing' for selected orders when downloading courier slip
        foreach ($purchases as $purchase) {
            // Load purchase items with books relationship
            if (!$purchase->relationLoaded('purchaseItems')) {
                $purchase->load(['purchaseItems.book', 'purchaseItems.children.book']);
            }

            $shouldUpdate = false;

            // Check if it's a split payment with COD books
            $isSplitPayment = $purchase->payment_method === 'split';

            if ($isSplitPayment) {
                // Check if there are any COD books
                $hasCodBooks = false;
                foreach ($purchase->purchaseItems as $purchaseItem) {
                    if ($purchaseItem->book && $purchaseItem->book->isCod()) {
                        $hasCodBooks = true;
                        break;
                    }
                    if ($purchaseItem->item_type === 'course_subject' && $purchaseItem->relationLoaded('children')) {
                        foreach ($purchaseItem->children as $child) {
                            if ($child->item_type === 'course_book' && $child->book && $child->book->isCod()) {
                                $hasCodBooks = true;
                                break 2;
                            }
                        }
                    }
                }

                // For split payments with COD books, update if status is 'pending' or 'completed'
                // (completed might exist from old data before the fix)
                if ($hasCodBooks && ($purchase->status === 'pending' || $purchase->status === 'completed')) {
                    $shouldUpdate = true;
                }
            } else {
                // For regular orders (COD or online), only update if status is 'pending'
                if ($purchase->status === 'pending') {
                    $shouldUpdate = true;
                }
            }

            if ($shouldUpdate) {
                // update() already sets status in-memory; avoid refresh() which
                // clears eager-loaded purchaseItems.children needed for course books
                $purchase->update(['status' => 'processing']);
            }
        }

        return view('admin.orders.courier-slip', [
            'purchases' => $purchases,
        ]);
    }

    public function downloadCourierSlip(Request $request)
    {
        // Get purchases based on filters or selected IDs using relational structure
        $purchaseQuery = Purchase::with([
            'user',
            'billingDivision',
            'billingDistrict',
            'billingThana',
            'purchaseItems.book.handnote',
            'purchaseItems.children.book' // Eager load items and their book details
        ]);

        // Initialize filter variables
        $filterHandnoteIds = $this->getFilterHandnoteIds($request);
        $filterSubjectId = $request->has('filter_subject_id') && $request->filter_subject_id ? $request->filter_subject_id : null;

        // Check if specific IDs are selected
        if ($request->has('selected_ids') && !empty($request->selected_ids)) {
            $selectedIds = explode(',', $request->selected_ids);
            $purchaseQuery->whereIn('id', $selectedIds);
        } else {
            // Apply filters if no specific IDs selected

            // Filter by payment status
            if ($request->has('filter_payment_status') && $request->filter_payment_status) {
                $purchaseQuery->where('payment_status', $request->filter_payment_status);
            }

            // Filter by order status
            if ($request->has('filter_order_status') && $request->filter_order_status) {
                $purchaseQuery->where('status', $request->filter_order_status);
            }

            // Filter by date range
            if ($request->has('filter_date_from') && $request->filter_date_from) {
                $purchaseQuery->whereDate('purchased_at', '>=', $request->filter_date_from);
            }

            if ($request->has('filter_date_to') && $request->filter_date_to) {
                $purchaseQuery->whereDate('purchased_at', '<=', $request->filter_date_to);
            }

            // Apply search
            if ($request->has('search') && !empty($request->search)) {
                $search = $request->search;
                $purchaseQuery->where(function ($q) use ($search) {
                    $q->where('invoice_number', 'like', "%{$search}%")
                        ->orWhere('item_title', 'like', "%{$search}%")
                        // Search in billing fields (for guest orders)
                        ->orWhere('billing_name', 'like', "%{$search}%")
                        ->orWhere('billing_phone', 'like', "%{$search}%")
                        ->orWhere('billing_email', 'like', "%{$search}%")
                        // Search in user fields (for registered user orders)
                        ->orWhereHas('user', function ($userQuery) use ($search) {
                            $userQuery->where('name', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%")
                                ->orWhere('phone', 'like', "%{$search}%");
                        });
                });
            }
        }

        // Only get purchases that have physical (non soft-copy) books
        $this->applyPhysicalBooksConstraintToPurchaseQuery($purchaseQuery);

        // Apply specific handnote/subject filters if provided
        $this->applyHandnoteFilterToPurchaseQuery($purchaseQuery, $filterHandnoteIds);

        if ($filterSubjectId !== null) {
            $purchaseQuery->whereHas('purchaseItems', function ($q) use ($filterSubjectId) {
                $q->where(function ($inner) use ($filterSubjectId) {
                    $inner->whereHas('book', function ($b) use ($filterSubjectId) {
                        $b->where('subject_id', $filterSubjectId);
                    })->orWhereHas('children', function ($c) use ($filterSubjectId) {
                        $c->whereHas('book', function ($b) use ($filterSubjectId) {
                            $b->where('subject_id', $filterSubjectId);
                        });
                    });
                });
            });
        }

        // Get all purchases
        $purchases = $purchaseQuery->orderBy('purchased_at', 'desc')->get();

        // Update status from 'pending' to 'processing' for selected orders when downloading courier slip
        foreach ($purchases as $purchase) {
            // Load purchase items with books relationship
            if (!$purchase->relationLoaded('purchaseItems')) {
                $purchase->load(['purchaseItems.book', 'purchaseItems.children.book']);
            }

            $shouldUpdate = false;

            // Check if it's a split payment with COD books
            $isSplitPayment = $purchase->payment_method === 'split';

            if ($isSplitPayment) {
                // Check if there are any COD books
                $hasCodBooks = false;
                foreach ($purchase->purchaseItems as $purchaseItem) {
                    if ($purchaseItem->book && $purchaseItem->book->isCod()) {
                        $hasCodBooks = true;
                        break;
                    }
                    if ($purchaseItem->item_type === 'course_subject' && $purchaseItem->relationLoaded('children')) {
                        foreach ($purchaseItem->children as $child) {
                            if ($child->item_type === 'course_book' && $child->book && $child->book->isCod()) {
                                $hasCodBooks = true;
                                break 2;
                            }
                        }
                    }
                }

                // For split payments with COD books, update if status is 'pending' or 'completed'
                // (completed might exist from old data before the fix)
                if ($hasCodBooks && ($purchase->status === 'pending' || $purchase->status === 'completed')) {
                    $shouldUpdate = true;
                }
            } else {
                // For regular orders (COD or online), only update if status is 'pending'
                if ($purchase->status === 'pending') {
                    $shouldUpdate = true;
                }
            }

            if ($shouldUpdate) {
                // update() already sets status in-memory; avoid refresh() which
                // clears eager-loaded purchaseItems.children needed for course books
                $purchase->update(['status' => 'processing']);
            }
        }

        // Generate PDF with courier slips (2 columns per row)
        try {
            // Use loadView to match the exact pattern from ServiceRequestController
            $pdf = Pdf::loadView('admin.orders.courier-slip', [
                'purchases' => $purchases,
            ]);

            // Set paper size and orientation
            $pdf->setPaper('a4', 'portrait');

            // Set options for Bengali font support
            // Font files are now in vendor/dompdf/dompdf/lib/fonts/ as a workaround
            $pdf->setOptions([
                'isHtml5ParserEnabled' => true,
                'isRemoteEnabled' => true,
                'defaultFont' => 'SolaimanLipi',
            ]);

            return $pdf->download('courier-slips-' . now()->format('Y-m-d-His') . '.pdf');
        } catch (\Exception $e) {
            \Log::error('Courier slip PDF generation error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);

            return back()->with('error', 'Failed to generate courier slip PDF: ' . $e->getMessage());
        }
    }

    /**
     * Download courier slips as Excel (2 columns format)
     */
    public function downloadCourierSlipExcel(Request $request)
    {
        // Get purchases based on filters or selected IDs using relational structure
        $purchaseQuery = Purchase::with([
            'user',
            'billingDivision',
            'billingDistrict',
            'billingThana',
            'purchaseItems.book.handnote',
            'purchaseItems.children.book' // Eager load items and their book details
        ]);

        // Initialize filter variables
        $filterHandnoteIds = $this->getFilterHandnoteIds($request);
        $filterSubjectId = $request->has('filter_subject_id') && $request->filter_subject_id ? $request->filter_subject_id : null;

        // Check if specific IDs are selected
        if ($request->has('selected_ids') && !empty($request->selected_ids)) {
            $selectedIds = explode(',', $request->selected_ids);
            $purchaseQuery->whereIn('id', $selectedIds);
        } else {
            // Apply filters if no specific IDs selected

            // Filter by payment status
            if ($request->has('filter_payment_status') && $request->filter_payment_status) {
                $purchaseQuery->where('payment_status', $request->filter_payment_status);
            }

            // Filter by order status
            if ($request->has('filter_order_status') && $request->filter_order_status) {
                $purchaseQuery->where('status', $request->filter_order_status);
            }

            // Filter by date range
            if ($request->has('filter_date_from') && $request->filter_date_from) {
                $purchaseQuery->whereDate('purchased_at', '>=', $request->filter_date_from);
            }

            if ($request->has('filter_date_to') && $request->filter_date_to) {
                $purchaseQuery->whereDate('purchased_at', '<=', $request->filter_date_to);
            }

            // Apply search
            if ($request->has('search') && !empty($request->search)) {
                $search = $request->search;
                $purchaseQuery->where(function ($q) use ($search) {
                    $q->where('invoice_number', 'like', "%{$search}%")
                        ->orWhere('item_title', 'like', "%{$search}%")
                        // Search in billing fields (for guest orders)
                        ->orWhere('billing_name', 'like', "%{$search}%")
                        ->orWhere('billing_phone', 'like', "%{$search}%")
                        ->orWhere('billing_email', 'like', "%{$search}%")
                        // Search in user fields (for registered user orders)
                        ->orWhereHas('user', function ($userQuery) use ($search) {
                            $userQuery->where('name', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%")
                                ->orWhere('phone', 'like', "%{$search}%");
                        });
                });
            }
        }

        // Only get purchases that have physical (non soft-copy) books
        $this->applyPhysicalBooksConstraintToPurchaseQuery($purchaseQuery);

        // Apply specific handnote/subject filters if provided
        $this->applyHandnoteFilterToPurchaseQuery($purchaseQuery, $filterHandnoteIds);

        if ($filterSubjectId !== null) {
            $purchaseQuery->whereHas('purchaseItems', function ($q) use ($filterSubjectId) {
                $q->where(function ($inner) use ($filterSubjectId) {
                    $inner->whereHas('book', function ($b) use ($filterSubjectId) {
                        $b->where('subject_id', $filterSubjectId);
                    })->orWhereHas('children', function ($c) use ($filterSubjectId) {
                        $c->whereHas('book', function ($b) use ($filterSubjectId) {
                            $b->where('subject_id', $filterSubjectId);
                        });
                    });
                });
            });
        }

        // Get all purchases
        $purchases = $purchaseQuery->orderBy('purchased_at', 'desc')->get();

        // Update status from 'pending' to 'processing' for selected orders when downloading courier slip
        foreach ($purchases as $purchase) {
            // Load purchase items with books relationship
            if (!$purchase->relationLoaded('purchaseItems')) {
                $purchase->load(['purchaseItems.book', 'purchaseItems.children.book']);
            }

            $shouldUpdate = false;

            // Check if it's a split payment with COD books
            $isSplitPayment = $purchase->payment_method === 'split';

            if ($isSplitPayment) {
                // Check if there are any COD books
                $hasCodBooks = false;
                foreach ($purchase->purchaseItems as $purchaseItem) {
                    if ($purchaseItem->book && $purchaseItem->book->isCod()) {
                        $hasCodBooks = true;
                        break;
                    }
                    if ($purchaseItem->item_type === 'course_subject' && $purchaseItem->relationLoaded('children')) {
                        foreach ($purchaseItem->children as $child) {
                            if ($child->item_type === 'course_book' && $child->book && $child->book->isCod()) {
                                $hasCodBooks = true;
                                break 2;
                            }
                        }
                    }
                }

                // For split payments with COD books, update if status is 'pending' or 'completed'
                // (completed might exist from old data before the fix)
                if ($hasCodBooks && ($purchase->status === 'pending' || $purchase->status === 'completed')) {
                    $shouldUpdate = true;
                }
            } else {
                // For regular orders (COD or online), only update if status is 'pending'
                if ($purchase->status === 'pending') {
                    $shouldUpdate = true;
                }
            }

            if ($shouldUpdate) {
                // update() already sets status in-memory; avoid refresh() which
                // clears eager-loaded purchaseItems.children needed for course books
                $purchase->update(['status' => 'processing']);
            }
        }

        // Generate Excel with courier slips (2 columns per row)
        return Excel::download(
            new CourierSlipsExport($purchases),
            'courier-slips-' . now()->format('Y-m-d-His') . '.xlsx'
        );
    }

    /**
     * Normalize handnote filter input from single or multi-select requests.
     */
    private function getFilterHandnoteIds(Request $request): array
    {
        $value = $request->input('filter_handnote_id');

        if ($value === null || $value === '' || $value === []) {
            return [];
        }

        $ids = is_array($value) ? $value : [$value];

        return array_values(array_filter(array_map('intval', $ids)));
    }

    /**
     * Limit courier-slip queries to purchases that have physical (shippable) books.
     * Soft-copy books are digital-only and must not appear on courier slips.
     */
    private function applyPhysicalBooksConstraintToPurchaseQuery($purchaseQuery): void
    {
        $purchaseQuery->whereHas('purchaseItems', function ($q) {
            $q->where(function ($inner) {
                $inner->whereHas('book', function ($b) {
                    $b->where('book_price', '>', 0)
                        ->where('book_version', '!=', 'No Book')
                        ->where(function ($type) {
                            $type->whereNull('book_type')
                                ->orWhere('book_type', '!=', 'soft_copy');
                        });
                })->orWhereHas('children', function ($c) {
                    $c->whereHas('book', function ($b) {
                        $b->where('book_price', '>', 0)
                            ->where('book_version', '!=', 'No Book')
                            ->where(function ($type) {
                                $type->whereNull('book_type')
                                    ->orWhere('book_type', '!=', 'soft_copy');
                            });
                    });
                });
            });
        });
    }

    /**
     * Apply handnote filter to a purchase query.
     */
    private function applyHandnoteFilterToPurchaseQuery($query, array $handnoteIds): void
    {
        if (empty($handnoteIds)) {
            return;
        }

        $query->whereHas('purchaseItems', function ($q) use ($handnoteIds) {
            $q->where(function ($inner) use ($handnoteIds) {
                $inner->whereHas('book', function ($b) use ($handnoteIds) {
                    $b->whereIn('handnote_id', $handnoteIds);
                })->orWhereHas('children', function ($c) use ($handnoteIds) {
                    $c->whereHas('book', function ($b) use ($handnoteIds) {
                        $b->whereIn('handnote_id', $handnoteIds);
                    });
                });
            });
        });
    }

    /**
     * Apply shared book order list filters used by exports.
     */
    private function applyBookOrderFilters($purchaseQuery, Request $request): void
    {
        $this->applyHandnoteFilterToPurchaseQuery($purchaseQuery, $this->getFilterHandnoteIds($request));

        if ($request->has('filter_subject_id') && $request->filter_subject_id) {
            $purchaseQuery->whereHas('purchaseItems', function ($q) use ($request) {
                $q->where(function ($inner) use ($request) {
                    $inner->whereHas('book', function ($b) use ($request) {
                        $b->where('subject_id', $request->filter_subject_id);
                    })->orWhereHas('children', function ($c) use ($request) {
                        $c->whereHas('book', function ($b) use ($request) {
                            $b->where('subject_id', $request->filter_subject_id);
                        });
                    });
                });
            });
        }

        if ($request->has('filter_payment_status') && $request->filter_payment_status) {
            $purchaseQuery->where('payment_status', $request->filter_payment_status);
        }

        if ($request->has('filter_payment_method') && $request->filter_payment_method) {
            $purchaseQuery->where('payment_method', $request->filter_payment_method);
        }

        if ($request->has('filter_shipping_status') && $request->filter_shipping_status) {
            $purchaseQuery->where('shipping_status', $request->filter_shipping_status);
        }

        if ($request->has('filter_date_from') && $request->filter_date_from) {
            $purchaseQuery->where('purchased_at', '>=', $request->filter_date_from);
        }

        if ($request->has('filter_date_to') && $request->filter_date_to) {
            $purchaseQuery->where('purchased_at', '<=', $request->filter_date_to);
        }

        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $purchaseQuery->where(function ($q) use ($search) {
                $q->where('invoice_number', 'like', "%{$search}%")
                    ->orWhere('item_title', 'like', "%{$search}%")
                    ->orWhere('billing_name', 'like', "%{$search}%")
                    ->orWhere('billing_phone', 'like', "%{$search}%")
                    ->orWhere('billing_email', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%")
                            ->orWhere('phone', 'like', "%{$search}%");
                    });
            });
        }

        $purchaseQuery->where(function ($q) {
            $q->whereNotIn('payment_method', ['sslcommerz', 'card', 'split'])
                ->orWhere(function ($q2) {
                    $q2->whereIn('payment_method', ['sslcommerz', 'card', 'split'])
                        ->where('payment_status', 'completed');
                });
        });
    }
}
