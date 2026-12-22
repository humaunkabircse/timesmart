@extends('layouts.admin')

@section('title', 'Unsuccessful Orders')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Unsuccessful Orders</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                        <li class="breadcrumb-item active">Unsuccessful Orders</li>
                    </ol>
                </div>
            </div>
            <p class="text-muted">View all orders with online payment method (SSLCommerz/Card/Split) that have non-completed payment status (pending, failed, incomplete, refunded, cancelled, etc.). Includes both course orders and handnote orders.</p>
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
                    <p class="text-muted mb-0">Filter unsuccessful orders by course, batch, handnote, subject, and date range.</p>
                    <button class="btn btn-sm btn-link mt-2" type="button" data-bs-toggle="collapse" data-bs-target="#filtersCollapse" aria-expanded="true" aria-controls="filtersCollapse">
                        <i class="ri-arrow-down-s-line"></i> Toggle Filters
                    </button>
                </div>
                <div class="collapse show" id="filtersCollapse">
                    <div class="card-body">
                        <form method="GET" action="{{ route('admin.orders.unsuccessful') }}" class="row g-3">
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
                                <select class="form-select" id="filter_batch_id" name="filter_batch_id">
                                    <option value="">All Batches</option>
                                    @foreach($batches as $batch)
                                        <option value="{{ $batch->id }}" {{ request('filter_batch_id') == $batch->id ? 'selected' : '' }}>{{ $batch->name }} - {{ $batch->course->title ?? 'N/A' }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="filter_handnote_id" class="form-label">Handnote</label>
                                <select class="form-select" id="filter_handnote_id" name="filter_handnote_id">
                                    <option value="">All Handnotes</option>
                                    @foreach($handnotes as $handnote)
                                        <option value="{{ $handnote->id }}" {{ request('filter_handnote_id') == $handnote->id ? 'selected' : '' }}>{{ $handnote->title }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="filter_subject_id" class="form-label">Subject</label>
                                <select class="form-select" id="filter_subject_id" name="filter_subject_id">
                                    <option value="">All Subjects</option>
                                    @foreach($subjects as $subject)
                                        <option value="{{ $subject->id }}" {{ request('filter_subject_id') == $subject->id ? 'selected' : '' }}>{{ $subject->name }} - {{ $subject->batch->name ?? 'N/A' }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="filter_date_from" class="form-label">Date From</label>
                                <input type="date" class="form-control" id="filter_date_from" name="filter_date_from" value="{{ request('filter_date_from') }}">
                            </div>
                            <div class="col-md-3">
                                <label for="filter_date_to" class="form-label">Date To</label>
                                <input type="date" class="form-control" id="filter_date_to" name="filter_date_to" value="{{ request('filter_date_to') }}">
                            </div>
                            <div class="col-md-3">
                                <label for="search" class="form-label">Search</label>
                                <input type="text" class="form-control" id="search" name="search" placeholder="Search by name, email, phone, invoice..." value="{{ request('search') }}">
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
                                <a href="{{ route('admin.orders.unsuccessful') }}" class="btn btn-secondary">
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
                            <h4 class="header-title mb-1">Unsuccessful Orders</h4>
                            <p class="text-muted mb-0">
                                Showing {{ $orders->firstItem() ?? 0 }} to {{ $orders->lastItem() ?? 0 }} of {{ $orders->total() }} entries
                            </p>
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
                                    <th>Order Type</th>
                                    <th>Payment Method</th>
                                    <th>Payment Status</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($orders as $order)
                                    <tr>
                                        <td>{{ $order->date->format('Y-m-d') }}</td>
                                        <td>{{ $order->invoice }}</td>
                                        <td>
                                            <div>
                                                <strong>{{ $order->customer_name }}</strong>
                                            </div>
                                            @if($order->customer_email)
                                                <small class="text-muted d-block">{{ $order->customer_email }}</small>
                                            @endif
                                            @if($order->customer_phone)
                                                <small class="text-muted d-block">{{ $order->customer_phone }}</small>
                                            @endif
                                        </td>
                                        <td>
                                            @if($order->order_type === 'Course')
                                                @if($order->batch_number)
                                                    <span class="badge bg-primary">{{ $order->order_type }} - {{ $order->batch_number }}</span>
                                                @else
                                                    <span class="badge bg-primary">{{ $order->order_type }}</span>
                                                @endif
                                            @else
                                                <span class="badge bg-info">{{ $order->order_type }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($order->payment_method === 'sslcommerz')
                                                <span class="badge bg-info">SSLCommerz</span>
                                            @elseif($order->payment_method === 'card')
                                                <span class="badge bg-info">Card</span>
                                            @elseif($order->payment_method === 'split')
                                                <span class="badge bg-warning">Split</span>
                                            @else
                                                <span class="badge bg-secondary">{{ ucfirst($order->payment_method) }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($order->payment_status === 'pending')
                                                <span class="badge bg-warning">Pending</span>
                                            @elseif($order->payment_status === 'failed')
                                                <span class="badge bg-danger">Failed</span>
                                            @elseif($order->payment_status === 'cancelled')
                                                <span class="badge bg-danger">Cancelled</span>
                                            @elseif($order->payment_status === 'incomplete')
                                                <span class="badge bg-danger">Incomplete</span>
                                            @elseif($order->payment_status === 'refunded')
                                                <span class="badge bg-info">Refunded</span>
                                            @else
                                                <span class="badge bg-secondary">{{ ucfirst($order->payment_status ?? 'N/A') }}</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <a href="{{ route('admin.orders.unsuccessful.details', ['id' => $order->id, 'type' => $order->type]) }}" class="btn btn-sm btn-primary" title="View Details">
                                                <i class="ri-eye-line"></i> Details
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-muted py-4">
                                            <i class="ri-inbox-line fs-24 d-block mb-2"></i>
                                            No unsuccessful orders found.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Pagination -->
                    @if($orders->hasPages())
                    <div class="mt-3">
                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-2">
                            <div class="text-muted">
                                Showing {{ $orders->firstItem() ?? 0 }} to {{ $orders->lastItem() ?? 0 }} of {{ $orders->total() }} entries
                            </div>
                        </div>
                        <nav aria-label="Page navigation">
                            {{ $orders->links('pagination::bootstrap-5') }}
                        </nav>
                    </div>
                    @endif
                </div>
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
    
    /* Pagination Styles */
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
</style>
@endpush

@push('scripts')
<script>
$(document).ready(function() {
    // Ensure pagination-rounded class is applied
    $('.pagination').addClass('pagination-rounded');
});
</script>
@endpush
