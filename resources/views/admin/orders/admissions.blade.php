@extends('layouts.admin')

@section('title', 'Admission Orders')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Admission Orders</h4>
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                            <li class="breadcrumb-item active">Admission Orders</li>
                        </ol>
                    </div>
                </div>
                <p class="text-muted">View all admission orders based on course and subject enrollment.</p>
            </div>
        </div>

        <!-- Filters Card -->
        <div class="row mb-3">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="header-title">
                            <i class="ri-filter-line me-1"></i> Filters
                        </h4>
                        <p class="text-muted mb-0">Filter admission orders by course, subject, date range, and status.</p>
                        <button class="btn btn-sm btn-link mt-2" type="button" data-bs-toggle="collapse"
                            data-bs-target="#filtersCollapse" aria-expanded="true" aria-controls="filtersCollapse">
                            <i class="ri-arrow-down-s-line"></i> Toggle Filters
                        </button>
                    </div>
                    <div class="collapse show" id="filtersCollapse">
                        <div class="card-body">
                            <form method="GET" action="{{ route('admin.orders.admissions') }}" class="row g-3">
                                <div class="col-md-3">
                                    <label for="filter_course_id" class="form-label">Course</label>
                                    <select class="form-select" id="filter_course_id" name="filter_course_id">
                                        <option value="">All Courses</option>
                                        @foreach($courses as $course)
                                            <option value="{{ $course->id }}" {{ request('filter_course_id') == $course->id ? 'selected' : '' }}>{{ $course->title }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-3">
                                    <label for="filter_batch_id" class="form-label">Batch</label>
                                    <select class="form-select" id="filter_batch_id" name="filter_batch_id"
                                        data-selected-batch-id="{{ request('filter_batch_id') }}">
                                        <option value="">All Batches</option>
                                    </select>
                                </div>

                                <div class="col-md-3">
                                    <label for="filter_subject_id" class="form-label">Subject</label>
                                    <select class="form-select" id="filter_subject_id" name="filter_subject_id">
                                        <option value="">All Subjects</option>
                                        @foreach ($subjects as $subject)
                                            <option value="{{ $subject->id }}" {{ request('filter_subject_id') == $subject->id ? 'selected' : '' }}>
                                                {{ $subject->name }} ({{ $subject->batch->course->title ?? 'N/A' }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label for="filter_date_from" class="form-label">Date From</label>
                                    <input type="date" class="form-control" id="filter_date_from" name="filter_date_from"
                                        value="{{ request('filter_date_from') }}">
                                </div>
                                <div class="col-md-3">
                                    <label for="filter_date_to" class="form-label">Date To</label>
                                    <input type="date" class="form-control" id="filter_date_to" name="filter_date_to"
                                        value="{{ request('filter_date_to') }}">
                                </div>
                                <div class="col-md-3">
                                    <label for="filter_admission_status" class="form-label">Admission Status</label>
                                    <select class="form-select" id="filter_admission_status" name="filter_admission_status">
                                        <option value="">All Statuses</option>
                                        <option value="active" {{ request('filter_admission_status') == 'active' ? 'selected' : '' }}>Active</option>
                                        <option value="payment_pending" {{ request('filter_admission_status') == 'payment_pending' ? 'selected' : '' }}>
                                            Payment Pending</option>
                                        <option value="payment_incomplete" {{ request('filter_admission_status') == 'payment_incomplete' ? 'selected' : '' }}>
                                            Payment Incomplete</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label for="filter_payment_method" class="form-label">Payment Method</label>
                                    <select class="form-select" id="filter_payment_method" name="filter_payment_method">
                                        <option value="">All Methods</option>
                                        @foreach($paymentMethods as $method)
                                            <option value="{{ $method }}" {{ request('filter_payment_method') == $method ? 'selected' : '' }}>
                                                {{ ucfirst($method === 'cod' ? 'Cash on Delivery' : ($method === 'sslcommerz' ? 'Online Payment' : $method)) }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label for="search" class="form-label">Search</label>
                                    <input type="text" class="form-control" id="search" name="search"
                                        placeholder="Search by name, email, phone, invoice..."
                                        value="{{ request('search') }}">
                                </div>
                                <div class="col-md-12">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="ri-search-line me-1"></i> Apply Filters
                                    </button>
                                    <a href="{{ route('admin.orders.admissions') }}" class="btn btn-secondary">
                                        <i class="ri-refresh-line me-1"></i> Reset
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Orders Table -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                            <div>
                                <h4 class="header-title mb-1">Admission Orders</h4>
                                <p class="text-muted mb-0">
                                    Showing {{ $enrollments->firstItem() ?? 0 }} to {{ $enrollments->lastItem() ?? 0 }} of
                                    {{ $enrollments->total() }} entries
                                </p>
                            </div>
                            <div class="d-flex gap-2">
                                <a href="{{ route('admin.orders.admissions.export.excel', request()->query()) }}"
                                    class="btn btn-success btn-sm">
                                    <i class="ri-file-excel-2-line me-1"></i> Export Excel
                                </a>
                                <a href="{{ route('admin.orders.admissions.export.pdf', request()->query()) }}"
                                    class="btn btn-danger btn-sm">
                                    <i class="ri-file-pdf-line me-1"></i> Export PDF
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive-sm">
                            <table class="table table-bordered table-striped table-hover table-centered mb-0">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Invoice</th>
                                        <th>Customer</th>
                                        <th>Course</th>
                                        <th>Subject</th>
                                        <th>Amount</th>
                                        <th>Admission Status</th>
                                        <th class="text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($enrollments as $enrollment)
                                        <tr>
                                            <td>{{ $enrollment->enrolled_at->format('Y-m-d') }}</td>
                                            <td>{{ $enrollment->purchase ? $enrollment->purchase->invoice_number : 'N/A' }}</td>
                                            <td>
                                                <div>
                                                    <strong>{{ $enrollment->user ? $enrollment->user->name : 'N/A' }}</strong>
                                                </div>
                                                @if($enrollment->user)
                                                    <small class="text-muted d-block">{{ $enrollment->user->email }}</small>
                                                    <small class="text-muted d-block">{{ $enrollment->user->phone }}</small>
                                                @endif
                                            </td>
                                            <td>{{ $enrollment->course ? $enrollment->course->title : 'N/A' }}</td>
                                            <td>
                                                @if ($enrollment->enrollmentSubjects->count() > 0)
                                                    @foreach ($enrollment->enrollmentSubjects as $es)
                                                        <span
                                                            class="badge bg-info-subtle text-info border border-info-subtle">{{ $es->subject->name ?? 'N/A' }}</span>
                                                        @if (!$loop->last)
                                                            <br>
                                                        @endif
                                                    @endforeach
                                                @else
                                                    <span class="text-muted">N/A</span>
                                                @endif
                                            </td>

                                            <td><strong>৳{{ number_format((float) $enrollment->total_price, 2) }}</strong></td>
                                            <td>
                                                @if($enrollment->admission_status === 'active')
                                                    <span class="badge bg-success">Active</span>
                                                @elseif($enrollment->admission_status === 'payment_pending')
                                                    <span class="badge bg-warning">Payment Pending</span>
                                                @elseif($enrollment->admission_status === 'payment_incomplete')
                                                    <span class="badge bg-danger">Payment Incomplete</span>
                                                @else
                                                    <span
                                                        class="badge bg-secondary">{{ ucfirst(str_replace('_', ' ', $enrollment->admission_status)) }}</span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                {!! view('admin.orders.partials.actions', ['order' => $enrollment, 'orderType' => 'enrollment'])->render() !!}
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="8" class="text-center text-muted py-4">
                                                <i class="ri-inbox-line fs-24 d-block mb-2"></i>
                                                No admission orders found.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div> <!-- end table-responsive-->

                        <!-- Pagination -->
                        @if($enrollments->hasPages())
                            <div class="mt-3">
                                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-2">
                                    <div class="text-muted">
                                        Showing {{ $enrollments->firstItem() ?? 0 }} to {{ $enrollments->lastItem() ?? 0 }} of
                                        {{ $enrollments->total() }} entries
                                    </div>
                                </div>
                                <nav aria-label="Page navigation">
                                    {{ $enrollments->links('pagination::bootstrap-5') }}
                                </nav>
                            </div>
                        @endif
                    </div> <!-- end card body-->
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .table-responsive-sm {
            width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .table-centered th,
        .table-centered td {
            vertical-align: middle;
        }

        .table thead th:last-child,
        .table tbody td:last-child {
            white-space: nowrap;
        }

        /* Pagination Styles - Velonic Admin Design */
        .pagination {
            margin-bottom: 0;
            display: flex;
            padding-left: 0;
            list-style: none;
            justify-content: flex-end;
            flex-wrap: wrap;
        }

        .pagination .page-item {
            margin: 0 2px;
        }

        .pagination .page-link {
            position: relative;
            display: block;
            padding: 0.375rem 0.75rem;
            font-size: 0.875rem;
            color: #6c757d;
            background-color: #fff;
            border: 1px solid #dee2e6;
            border-radius: 0.25rem;
            text-decoration: none;
            transition: all 0.15s ease-in-out;
            min-width: 38px;
            text-align: center;
        }

        .pagination .page-link:hover:not(.disabled) {
            z-index: 2;
            color: #0d6efd;
            background-color: #f8f9fa;
            border-color: #dee2e6;
        }

        .pagination .page-item.active .page-link {
            z-index: 3;
            color: #fff;
            background-color: #3bc0c3;
            border-color: #3bc0c3;
        }

        .pagination .page-item.disabled .page-link {
            color: #6c757d;
            background-color: #fff;
            border-color: #dee2e6;
            cursor: not-allowed;
            opacity: 0.6;
            pointer-events: none;
        }

        /* Rounded Pagination - Velonic Style */
        .pagination-rounded .page-link {
            border-radius: 30px !important;
            margin: 0 3px !important;
            border: none !important;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 38px;
            height: 38px;
            padding: 0.375rem 0.75rem;
            transition: all 0.15s ease-in-out;
        }

        /* Icon-only buttons (previous/next) - more specific targeting */
        .pagination-rounded .page-link i {
            font-size: 1.1rem;
            line-height: 1;
            display: inline-block;
        }

        /* When link contains only icon, make it square */
        .pagination-rounded .page-item:first-child .page-link,
        .pagination-rounded .page-item:last-child .page-link {
            padding: 0.375rem;
            min-width: 38px;
            width: 38px;
        }

        .pagination-rounded .page-item.active .page-link {
            background-color: #3bc0c3 !important;
            color: #fff !important;
        }

        .pagination-rounded .page-item:not(.disabled):not(.active) .page-link:hover {
            background-color: #f8f9fa !important;
            color: #0d6efd !important;
        }

        .pagination-rounded .page-item.disabled .page-link {
            background-color: #fff !important;
            border: none !important;
            opacity: 0.6;
            cursor: not-allowed;
            pointer-events: none;
        }
    </style>
@endpush

@push('scripts')
    <script>
        $(document).ready(function () {
            const allBatches = [
                @foreach($batches as $batch)
                    {
                        id: {{ $batch->id }},
                        name: @json($batch->name),
                        course_id: {{ $batch->course_id }},
                        course_title: @json($batch->course->title ?? ''),
                    }@if(!$loop->last),@endif
                @endforeach
            ];

            const $courseFilter = $('#filter_course_id');
            const $batchFilter = $('#filter_batch_id');
            const selectedBatchId = String($batchFilter.data('selected-batch-id') || '');

            function populateBatchOptions() {
                const selectedCourseId = String($courseFilter.val() || '');
                const currentBatchId = String($batchFilter.val() || '');
                const keepBatchId = currentBatchId || selectedBatchId;

                $batchFilter.empty().append('<option value="">All Batches</option>');

                allBatches
                    .filter(function (batch) {
                        return !selectedCourseId || String(batch.course_id) === selectedCourseId;
                    })
                    .forEach(function (batch) {
                        const isSelected = String(batch.id) === keepBatchId ? ' selected' : '';
                        const label = batch.course_title
                            ? batch.name + ' — ' + batch.course_title
                            : batch.name;
                        $batchFilter.append('<option value="' + batch.id + '"' + isSelected + '>' + label + '</option>');
                    });
            }

            $courseFilter.on('change', function () {
                // Reset batch filter when course changes, then load matching batches.
                $batchFilter.val('');
                populateBatchOptions();
            });

            populateBatchOptions();

            // Ensure pagination-rounded class is applied
            $('.pagination').addClass('pagination-rounded');

            // Ensure icons in pagination links are properly centered
            $('.pagination .page-link').each(function () {
                var $link = $(this);
                if ($link.find('i').length > 0) {
                    $link.css({
                        'display': 'inline-flex',
                        'align-items': 'center',
                        'justify-content': 'center'
                    });
                }
            });
        });
    </script>
@endpush