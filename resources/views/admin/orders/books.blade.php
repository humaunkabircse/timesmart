@extends('layouts.admin')

@section('title', 'Book Orders')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Book Orders</h4>
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                            <li class="breadcrumb-item active">Book Orders</li>
                        </ol>
                    </div>
                </div>
                <p class="text-muted">View all book orders including handnote orders and subject book orders from course
                    purchases.</p>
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
                        <p class="text-muted mb-0">Filter book orders by handnote, subject, payment status, order status,
                            and date range.</p>
                        <button class="btn btn-sm btn-link mt-2" type="button" data-bs-toggle="collapse"
                            data-bs-target="#filtersCollapse" aria-expanded="true" aria-controls="filtersCollapse">
                            <i class="ri-arrow-down-s-line"></i> Toggle Filters
                        </button>
                    </div>
                    <div class="collapse show" id="filtersCollapse">
                        <div class="card-body">
                            <form method="GET" action="{{ route('admin.orders.books') }}" class="row g-3">
                                <div class="col-md-3">
                                    <label for="filter_handnote_id" class="form-label">Handnote</label>
                                    @php
                                        $selectedHandnoteIds = array_map('strval', (array) request('filter_handnote_id', []));
                                    @endphp
                                    <select class="form-select" id="filter_handnote_id" name="filter_handnote_id[]" multiple>
                                        @foreach($handnotes as $handnote)
                                            <option value="{{ $handnote->id }}" {{ in_array((string) $handnote->id, $selectedHandnoteIds, true) ? 'selected' : '' }}>{{ $handnote->title }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label for="filter_subject_id" class="form-label">Subject</label>
                                    <select class="form-select" id="filter_subject_id" name="filter_subject_id">
                                        <option value="">All Subjects</option>
                                        @foreach($subjects as $subject)
                                            <option value="{{ $subject->id }}" {{ request('filter_subject_id') == $subject->id ? 'selected' : '' }}>{{ $subject->code ?? 'N/A' }} - {{ $subject->name }} -
                                                {{ $subject->batch->course->title ?? 'N/A' }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label for="filter_payment_status" class="form-label">Payment Status</label>
                                    <select class="form-select" id="filter_payment_status" name="filter_payment_status">
                                        <option value="">All Statuses</option>
                                        @foreach($paymentStatuses as $status)
                                            <option value="{{ $status }}" {{ request('filter_payment_status') == $status ? 'selected' : '' }}>{{ ucfirst($status) }}</option>
                                        @endforeach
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
                                    <label for="filter_order_status" class="form-label">Order Status</label>
                                    <select class="form-select" id="filter_order_status" name="filter_order_status">
                                        <option value="">All Statuses</option>
                                        <option value="pending" {{ request('filter_order_status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="processing" {{ request('filter_order_status') == 'processing' ? 'selected' : '' }}>Processing</option>
                                        <option value="shipped" {{ request('filter_order_status') == 'shipped' ? 'selected' : '' }}>Shipped</option>
                                        <option value="completed" {{ request('filter_order_status') == 'completed' ? 'selected' : '' }}>Completed</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label for="filter_date_from" class="form-label">Date & Time From</label>
                                    <input type="datetime-local" class="form-control" id="filter_date_from"
                                        name="filter_date_from" value="{{ request('filter_date_from') }}">
                                </div>
                                <div class="col-md-3">
                                    <label for="filter_date_to" class="form-label">Date & Time To</label>
                                    <input type="datetime-local" class="form-control" id="filter_date_to"
                                        name="filter_date_to" value="{{ request('filter_date_to') }}">
                                </div>
                                <div class="col-md-3">
                                    <label for="search" class="form-label">Search</label>
                                    <input type="text" class="form-control" id="search" name="search"
                                        placeholder="Search by name, email, phone, invoice..."
                                        value="{{ request('search') }}">
                                </div>
                                <div class="col-md-3">
                                    <label for="per_page" class="form-label">Per Page</label>
                                    <select class="form-select" id="per_page" name="per_page">
                                        <option value="10" {{ request('per_page') == 10 ? 'selected' : '' }}>10</option>
                                        <option value="15" {{ request('per_page', 15) == 15 ? 'selected' : '' }}>15</option>
                                        <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25</option>
                                        <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                                        <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100</option>
                                    </select>
                                </div>
                                <div class="col-md-12">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="ri-search-line me-1"></i> Apply Filters
                                    </button>
                                    <a href="{{ route('admin.orders.books') }}" class="btn btn-secondary">
                                        <i class="ri-refresh-line me-1"></i> Reset
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bulk Actions Card -->
        {{-- <div class="row mb-3" id="bulkActionsCard" style="display: none;">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center gap-3 flex-wrap">
                            <span id="selectedCount" class="fw-bold">0</span> order(s) selected
                            <button type="button" class="btn btn-secondary btn-sm" id="clearSelectionBtn">
                                <i class="ri-close-line me-1"></i> Clear Selection
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div> --}}

        <!-- Orders Table -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                            <div>
                                <h4 class="header-title mb-1">Book Orders</h4>
                                <p class="text-muted mb-0">
                                    Showing {{ $purchases->firstItem() ?? 0 }} to {{ $purchases->lastItem() ?? 0 }} of
                                    {{ $purchases->total() }} entries
                                </p>
                            </div>
                            <div class="d-flex gap-2 flex-wrap align-items-center">
                                <a href="{{ route('admin.orders.books.export.excel', request()->query()) }}"
                                    class="btn btn-success btn-sm" id="exportExcelBtn">
                                    <i class="ri-file-excel-2-line me-1"></i> Export Excel
                                </a>
                                <a href="{{ route('admin.orders.books.export.pdf', request()->query()) }}"
                                    class="btn btn-danger btn-sm" id="exportPdfBtn">
                                    <i class="ri-file-pdf-line me-1"></i> Export PDF
                                </a>
                                <div id="bulkActionsHeader" class="d-flex gap-2 flex-wrap align-items-center">
                                    <select id="bulkOrderStatus" class="form-select" style="width: auto;">
                                        <option value="">Select Order Status</option>
                                        <option value="pending">Pending</option>
                                        <option value="processing">Processing</option>
                                        <option value="shipped">Shipped</option>
                                        <option value="completed">Completed</option>
                                    </select>
                                    <button type="button" class="btn btn-primary btn-sm" id="bulkUpdateBtn">
                                        <i class="ri-save-line me-1"></i> Update Order Status
                                    </button>
                                    <div class="btn-group">
                                        <button type="button" class="btn btn-info btn-sm dropdown-toggle"
                                            data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="ri-file-download-line me-1"></i> Download Courier Slip
                                        </button>
                                        <ul class="dropdown-menu">
                                            <li>
                                                <a class="dropdown-item" href="javascript:void(0);"
                                                    id="downloadCourierSlipPdfBtn">
                                                    <i class="ri-file-pdf-line me-2"></i> Download PDF
                                                </a>
                                            </li>
                                            <li>
                                                <a class="dropdown-item" href="javascript:void(0);"
                                                    id="downloadCourierSlipExcelBtn">
                                                    <i class="ri-file-excel-2-line me-2"></i> Download Excel
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive-sm">
                            <table class="table table-bordered table-striped table-hover table-centered mb-0">
                                <thead>
                                    <tr>
                                        <th class="text-center" style="width: 40px;">
                                            <input type="checkbox" id="selectAll">
                                        </th>
                                        <th>Date</th>
                                        <th>Invoice</th>
                                        <th>Customer</th>
                                        <th>Type</th>
                                        <th>Book Name</th>
                                        <th>Amount</th>
                                        <th>Payment Status</th>
                                        <th>Payment Type</th>
                                        <th>Order Status</th>
                                        <th class="text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($purchases as $purchase)
                                        <tr>
                                            <td class="text-center">
                                                <input type="checkbox" class="order-checkbox" value="{{ $purchase->id }}"
                                                    data-order-id="{{ $purchase->id }}">
                                            </td>
                                            <td>{{ $purchase->purchased_at->format('Y-m-d') }}</td>
                                            <td>{{ $purchase->invoice_number }}</td>
                                            <td>
                                                <div>
                                                    <strong>
                                                        {{ $purchase->user ? $purchase->user->name : ($purchase->billing_name ?? 'N/A') }}
                                                    </strong>
                                                </div>
                                                @if($purchase->user)
                                                    <small class="text-muted d-block">{{ $purchase->user->email }}</small>
                                                    <small class="text-muted d-block">{{ $purchase->user->phone }}</small>
                                                @elseif($purchase->billing_name)
                                                    <small class="text-muted d-block">{{ $purchase->billing_email ?? '' }}</small>
                                                    <small class="text-muted d-block">{{ $purchase->billing_phone ?? '' }}</small>
                                                @endif
                                            </td>
                                            <td>
                                                @php
                                                    $hasHandnotes = false;
                                                    $hasCourseBooks = false;
                                                    $handnoteCopyTypes = [];

                                                    foreach ($purchase->purchaseItems as $purchaseItem) {
                                                        // Direct book (handnote / legacy course_subject)
                                                        if ($purchaseItem->book && $purchaseItem->book->hasPrice()) {
                                                            if ($purchaseItem->isHandnote()) {
                                                                $hasHandnotes = true;
                                                                if ($purchaseItem->book->isPrintCopy()) {
                                                                    $handnoteCopyTypes['Print Copy'] = true;
                                                                } elseif ($purchaseItem->book->isSoftCopy()) {
                                                                    $handnoteCopyTypes['Soft Copy'] = true;
                                                                }
                                                            } elseif ($purchaseItem->isCourseSubject()) {
                                                                $hasCourseBooks = true;
                                                            }
                                                        }

                                                        // New: course_book grandchildren under course_subject
                                                        if ($purchaseItem->item_type === 'course_subject' && $purchaseItem->relationLoaded('children')) {
                                                            foreach ($purchaseItem->children as $child) {
                                                                if ($child->item_type === 'course_book' && $child->book && $child->book->hasPrice()) {
                                                                    $hasCourseBooks = true;
                                                                }
                                                            }
                                                        }
                                                    }

                                                    if ($hasHandnotes && $hasCourseBooks) {
                                                        $displayType = 'mixed';
                                                    } elseif ($hasCourseBooks) {
                                                        $displayType = 'course';
                                                    } elseif ($hasHandnotes) {
                                                        $displayType = 'handnote';
                                                    } else {
                                                        $displayType = $purchase->item_type;
                                                    }
                                                @endphp
                                                @if($displayType === 'handnote')
                                                    <span class="badge bg-info">
                                                        Handnote
                                                        @if(!empty($handnoteCopyTypes))
                                                            ({{ implode(', ', array_keys($handnoteCopyTypes)) }})
                                                        @endif
                                                    </span>
                                                @elseif($displayType === 'course')
                                                    <span class="badge bg-primary">Course Book</span>
                                                @elseif($displayType === 'mixed')
                                                    <span class="badge bg-warning">Mixed</span>
                                                @else
                                                    <span class="badge bg-secondary">{{ ucfirst($displayType) }}</span>
                                                @endif
                                            </td>
                                            <td>
                                                @php
                                                    // Collect book labels from the relational structure.
                                                    // New structure: course → course_subject → course_book (with book record)
                                                    // Legacy / handnote: purchase_item has book record directly
                                                    $bookItems = [];
                                                    foreach ($purchase->purchaseItems as $purchaseItem) {

                                                        // ── Handnote / direct book on this item ──────────────────
                                                        if ($purchaseItem->book && $purchaseItem->book->hasPrice()) {
                                                            if ($purchaseItem->isHandnote()) {
                                                                $bookTypeLabel = null;
                                                                if ($purchaseItem->book->isPrintCopy()) {
                                                                    $bookTypeLabel = 'Print Copy';
                                                                } elseif ($purchaseItem->book->isSoftCopy()) {
                                                                    $bookTypeLabel = 'Soft Copy';
                                                                }
                                                                $qty = $purchaseItem->quantity ?? 1;
                                                                $parts = array_filter([
                                                                    $bookTypeLabel,
                                                                    $qty > 1 ? '× ' . $qty : null,
                                                                ]);
                                                                $suffix = !empty($parts) ? ' (' . implode(' ', $parts) . ')' : '';
                                                                $bookItems[] = $purchaseItem->item_title . $suffix;
                                                            } elseif ($purchaseItem->isCourseSubject()) {
                                                                // Legacy: book directly on course_subject (pre-refactor data)
                                                                $bookItems[] = $purchaseItem->item_title
                                                                    . ' (' . $purchaseItem->book->book_version . ')';
                                                            }
                                                        }

                                                        // ── New structure: course_book children of course_subject ─
                                                        if ($purchaseItem->item_type === 'course_subject' && $purchaseItem->relationLoaded('children')) {
                                                            foreach ($purchaseItem->children as $child) {
                                                                if ($child->item_type === 'course_book' && $child->book && $child->book->hasPrice()) {
                                                                    // item_title already contains "SubjectName – BookVersion"
                                                                    $bookItems[] = $child->item_title;
                                                                }
                                                            }
                                                        }
                                                    }
                                                @endphp
                                                @if(!empty($bookItems))
                                                    {{ implode(', ', $bookItems) }}
                                                @else
                                                    <span class="text-muted">No book items</span>
                                                @endif
                                            </td>
                                            <td>
                                                @php
                                                    $subtotal = $purchase->books_subtotal;
                                                    $isSplitPayment = $purchase->payment_method === 'split';
                                                    $hasCodBooks = false;

                                                    if ($isSplitPayment || $purchase->payment_method === 'cod') {
                                                        foreach ($purchase->purchaseItems as $purchaseItem) {
                                                            if ($purchaseItem->book && $purchaseItem->book->isCod()) {
                                                                $hasCodBooks = true;
                                                                break;
                                                            }
                                                        }
                                                    }

                                                    if ($isSplitPayment) {
                                                        $codDue = (float) ($purchase->calculateSplitPaymentAmounts()['cod'] ?? 0);
                                                    } elseif ($purchase->payment_method === 'cod') {
                                                        $codDue = (float) $purchase->books_total_amount;
                                                    } else {
                                                        $codDue = 0;
                                                    }
                                                @endphp
                                                <strong>৳{{ number_format($subtotal, 0) }}</strong>
                                                @if($codDue > 0)
                                                    <br><small class="text-muted">(COD:
                                                        ৳{{ number_format($codDue, 0) }})</small>
                                                @endif
                                            </td>
                                            <td>
                                                @php
                                                    // For split payments with COD books, show pending (books are not yet paid)
                                                    $displayPaymentStatus = $purchase->payment_status;
                                                    if ($isSplitPayment && $hasCodBooks) {
                                                        $displayPaymentStatus = 'pending';
                                                    }
                                                @endphp
                                                @if($displayPaymentStatus === 'completed')
                                                    <span class="badge bg-success">Completed</span>
                                                @elseif($displayPaymentStatus === 'pending')
                                                    <span class="badge bg-warning">Pending</span>
                                                @elseif($displayPaymentStatus === 'failed')
                                                    <span class="badge bg-danger">Failed</span>
                                                @else
                                                    <span class="badge bg-secondary">{{ ucfirst($displayPaymentStatus) }}</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($purchase->payment_method === 'cod')
                                                    <span class="badge bg-warning">COD</span>
                                                @elseif($isSplitPayment && $hasCodBooks)
                                                    <span class="badge bg-warning">COD</span>
                                                @elseif($isSplitPayment)
                                                    <span class="badge bg-info">Split</span>
                                                @elseif(in_array($purchase->payment_method, ['sslcommerz', 'card', 'bank_transfer']))
                                                    <span class="badge bg-info">Online</span>
                                                @elseif($purchase->payment_method === 'manual')
                                                    <span class="badge bg-secondary">Manual</span>
                                                @else
                                                    <span
                                                        class="badge bg-secondary">{{ ucfirst($purchase->payment_method ?? 'N/A') }}</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($purchase->status === 'completed')
                                                    <span class="badge bg-success">Completed</span>
                                                @elseif($purchase->status === 'shipped')
                                                    <span class="badge bg-info">Shipped</span>
                                                @elseif($purchase->status === 'processing')
                                                    <span class="badge bg-warning">Processing</span>
                                                @elseif($purchase->status === 'pending')
                                                    <span class="badge bg-secondary">Pending</span>
                                                @elseif($purchase->status === 'cancelled')
                                                    <span class="badge bg-danger">Cancelled</span>
                                                @else
                                                    <span
                                                        class="badge bg-secondary">{{ ucfirst($purchase->status ?? 'Pending') }}</span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                {!! view('admin.orders.partials.actions', ['order' => $purchase, 'orderType' => 'purchase'])->render() !!}
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="11" class="text-center text-muted py-4">
                                                <i class="ri-inbox-line fs-24 d-block mb-2"></i>
                                                No book orders found.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div> <!-- end table-responsive-->

                        <!-- Pagination -->
                        @if($purchases->hasPages())
                            <div class="mt-3">
                                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-2">
                                    <div class="text-muted">
                                        Showing {{ $purchases->firstItem() ?? 0 }} to {{ $purchases->lastItem() ?? 0 }} of
                                        {{ $purchases->total() }} entries
                                    </div>
                                </div>
                                <nav aria-label="Page navigation">
                                    {{ $purchases->links('pagination::bootstrap-5') }}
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
    <link href="{{ asset('admin-assets/css/vendor/select2.min.css') }}" rel="stylesheet" type="text/css" />
    <style>
        .select2-container--default .select2-selection--multiple {
            min-height: 38px;
            border: 1px solid #dee2e6;
            border-radius: 0.375rem;
        }

        .select2-container--default .select2-selection--multiple .select2-selection__choice {
            background-color: #3bc0c3;
            border-color: #3bc0c3;
            color: #fff;
        }

        .table-responsive-sm {
            width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .table-centered th,
        .table-centered td {
            vertical-align: middle;
        }

        .table thead th:first-child,
        .table tbody td:first-child {
            text-align: center;
            width: 40px;
            min-width: 40px;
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

        /* Bulk Actions Header */
        #bulkActionsHeader {
            display: none !important;
        }

        #bulkActionsHeader.show {
            display: flex !important;
        }
    </style>
@endpush

@push('scripts')
    <script src="{{ asset('admin-assets/js/vendor/select2.min.js') }}"></script>
    <script>
        $(document).ready(function () {
            $('#filter_handnote_id').select2({
                placeholder: 'All Handnotes',
                allowClear: true,
                width: '100%'
            });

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

            // Select all checkbox
            $('#selectAll').on('change', function () {
                $('.order-checkbox').prop('checked', this.checked);
                updateBulkActions();
            });

            // Individual checkbox change
            $(document).on('change', '.order-checkbox', function () {
                var totalCheckboxes = $('.order-checkbox').length;
                var checkedCheckboxes = $('.order-checkbox:checked').length;
                $('#selectAll').prop('checked', totalCheckboxes === checkedCheckboxes);
                updateBulkActions();
            });

            // Update bulk actions visibility
            function updateBulkActions() {
                var selected = $('.order-checkbox:checked').length;
                $('#selectedCount').text(selected);
                if (selected > 0) {
                    $('#bulkActionsCard').slideDown();
                    $('#bulkActionsHeader').addClass('show');
                } else {
                    $('#bulkActionsCard').slideUp();
                    $('#bulkActionsHeader').removeClass('show');
                }
            }

            // Initialize bulk actions on page load
            updateBulkActions();

            // Clear selection
            $('#clearSelectionBtn').on('click', function () {
                $('.order-checkbox').prop('checked', false);
                $('#selectAll').prop('checked', false);
                updateBulkActions();
            });

            // Bulk update order status
            $('#bulkUpdateBtn').on('click', function () {
                var selectedIds = [];
                $('.order-checkbox:checked').each(function () {
                    // Add 'purchase_' prefix to IDs since these are book orders (Purchase model)
                    selectedIds.push('purchase_' + $(this).val());
                });

                if (selectedIds.length === 0) {
                    alert('Please select at least one order.');
                    return;
                }

                var orderStatus = $('#bulkOrderStatus').val();
                if (!orderStatus) {
                    alert('Please select an order status.');
                    return;
                }

                if (!confirm('Are you sure you want to update order status for ' + selectedIds.length + ' order(s)?')) {
                    return;
                }

                // Disable button to prevent double submission
                var $btn = $(this);
                $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> Updating...');

                $.ajax({
                    url: "{{ route('admin.orders.bulk-update-order-status') }}",
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        order_ids: selectedIds,
                        order_status: orderStatus
                    },
                    success: function (response) {
                        if (response.success) {
                            alert(response.message);
                            // Reload the page to show updated data
                            location.reload();
                        } else {
                            alert('Error: ' + response.message);
                            $btn.prop('disabled', false).html('<i class="ri-save-line me-1"></i> Update Order Status');
                        }
                    },
                    error: function (xhr) {
                        var errorMsg = 'An error occurred.';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMsg = xhr.responseJSON.message;
                        }
                        alert('Error: ' + errorMsg);
                        $btn.prop('disabled', false).html('<i class="ri-save-line me-1"></i> Update Order Status');
                    }
                });
            });

            // Download Courier Slip PDF for selected orders
            $('#downloadCourierSlipPdfBtn').on('click', function () {
                var selectedIds = [];
                $('.order-checkbox:checked').each(function () {
                    selectedIds.push($(this).val());
                });

                if (selectedIds.length === 0) {
                    alert('Please select at least one order.');
                    return;
                }

                // Build URL with selected IDs
                var url = "{{ route('admin.orders.books.courier-slip') }}?";
                url += 'selected_ids=' + encodeURIComponent(selectedIds.join(','));

                // Open in new window to trigger download
                window.open(url, '_blank');
            });

            // Download Courier Slip Excel for selected orders
            $('#downloadCourierSlipExcelBtn').on('click', function () {
                var selectedIds = [];
                $('.order-checkbox:checked').each(function () {
                    selectedIds.push($(this).val());
                });

                if (selectedIds.length === 0) {
                    alert('Please select at least one order.');
                    return;
                }

                // Build URL with selected IDs
                var url = "{{ route('admin.orders.books.courier-slip-excel') }}?";
                url += 'selected_ids=' + encodeURIComponent(selectedIds.join(','));

                // Navigate to URL to trigger download
                window.location.href = url;
            });

            // Handle Selective Excel Export
            $('#exportExcelBtn').on('click', function (e) {
                var selectedIds = [];
                $('.order-checkbox:checked').each(function () {
                    selectedIds.push($(this).val());
                });

                if (selectedIds.length > 0) {
                    e.preventDefault();
                    var url = "{{ route('admin.orders.books.export.excel') }}?";
                    // Preserve existing filters except page
                    var params = new URLSearchParams(window.location.search);
                    params.delete('page');
                    params.set('selected_ids', selectedIds.join(','));
                    window.location.href = url + params.toString();
                }
            });

            // Handle Selective PDF Export
            $('#exportPdfBtn').on('click', function (e) {
                var selectedIds = [];
                $('.order-checkbox:checked').each(function () {
                    selectedIds.push($(this).val());
                });

                if (selectedIds.length > 0) {
                    e.preventDefault();
                    var url = "{{ route('admin.orders.books.export.pdf') }}?";
                    // Preserve existing filters except page
                    var params = new URLSearchParams(window.location.search);
                    params.delete('page');
                    params.set('selected_ids', selectedIds.join(','));
                    window.open(url + params.toString(), '_blank');
                }
            });
        });
    </script>
@endpush