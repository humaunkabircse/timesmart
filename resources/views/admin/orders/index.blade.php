@extends('layouts.admin')

@section('title', 'Orders')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Orders</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                        <li class="breadcrumb-item active">Orders</li>
                    </ol>
                </div>
            </div>
            <p class="text-muted">View all orders including handnote purchases and course admissions.</p>
        </div>
    </div>

    <!-- Filters Card -->
    <div class="row mb-3">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="ri-filter-line me-1"></i> Filters
                        <button class="btn btn-sm btn-link ms-2" type="button" data-bs-toggle="collapse" data-bs-target="#filtersCollapse" aria-expanded="true" aria-controls="filtersCollapse">
                            <i class="ri-arrow-down-s-line"></i>
                        </button>
                    </h5>
                </div>
                <div class="collapse show" id="filtersCollapse">
                    <div class="card-body">
                        <form id="filterForm" class="row g-3">
                            <div class="col-md-3">
                                <label for="filter_order_type" class="form-label">Order Type</label>
                                <select class="form-select" id="filter_order_type" name="filter_order_type">
                                    <option value="">All Orders</option>
                                    <option value="purchase">Purchase Orders (Handnotes)</option>
                                    <option value="enrollment">Admission Orders</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="filter_user_id" class="form-label">Customer</label>
                                <select class="form-select" id="filter_user_id" name="filter_user_id">
                                    <option value="">All Customers</option>
                                    @foreach($users as $user)
                                        <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="filter_item_type" class="form-label">Item Type (Purchase)</label>
                                <select class="form-select" id="filter_item_type" name="filter_item_type">
                                    <option value="">All Types</option>
                                    @foreach($itemTypes as $type)
                                        <option value="{{ $type }}">{{ ucfirst($type) }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="filter_course_id" class="form-label">Course (Admission)</label>
                                <select class="form-select" id="filter_course_id" name="filter_course_id">
                                    <option value="">All Courses</option>
                                    @foreach($courses as $course)
                                        <option value="{{ $course->id }}">{{ $course->title }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="filter_batch_id" class="form-label">Batch (Admission)</label>
                                <select class="form-select" id="filter_batch_id" name="filter_batch_id">
                                    <option value="">All Batches</option>
                                    @foreach($batches as $batch)
                                        <option value="{{ $batch->id }}">{{ $batch->name }} - {{ $batch->course->title ?? 'N/A' }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="filter_payment_status" class="form-label">Payment Status</label>
                                <select class="form-select" id="filter_payment_status" name="filter_payment_status">
                                    <option value="">All Statuses</option>
                                    @foreach($paymentStatuses as $status)
                                        <option value="{{ $status }}">{{ ucfirst($status) }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="filter_order_status" class="form-label">Order Status</label>
                                <select class="form-select" id="filter_order_status" name="filter_order_status">
                                    <option value="">All Statuses</option>
                                    @foreach($orderStatuses as $status)
                                        <option value="{{ $status }}">{{ ucfirst($status) }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="filter_shipping_status" class="form-label">Shipping Status</label>
                                <select class="form-select" id="filter_shipping_status" name="filter_shipping_status">
                                    <option value="">All Statuses</option>
                                    @foreach($shippingStatuses as $status)
                                        <option value="{{ $status }}">{{ ucfirst($status) }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="filter_admission_status" class="form-label">Admission Status</label>
                                <select class="form-select" id="filter_admission_status" name="filter_admission_status">
                                    <option value="">All Statuses</option>
                                    <option value="active">Active</option>
                                    <option value="payment_pending">Payment Pending</option>
                                    <option value="payment_incomplete">Payment Incomplete</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="filter_payment_method" class="form-label">Payment Method</label>
                                <select class="form-select" id="filter_payment_method" name="filter_payment_method">
                                    <option value="">All Methods</option>
                                    @foreach($paymentMethods as $method)
                                        <option value="{{ $method }}">{{ ucfirst(str_replace('_', ' ', $method)) }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="filter_date_from" class="form-label">Date From</label>
                                <input type="date" class="form-control" id="filter_date_from" name="filter_date_from">
                            </div>
                            <div class="col-md-3">
                                <label for="filter_date_to" class="form-label">Date To</label>
                                <input type="date" class="form-control" id="filter_date_to" name="filter_date_to">
                            </div>
                            <div class="col-md-3">
                                <label for="filter_amount_min" class="form-label">Amount Min</label>
                                <input type="number" step="0.01" class="form-control" id="filter_amount_min" name="filter_amount_min" placeholder="0.00">
                            </div>
                            <div class="col-md-3">
                                <label for="filter_amount_max" class="form-label">Amount Max</label>
                                <input type="number" step="0.01" class="form-control" id="filter_amount_max" name="filter_amount_max" placeholder="0.00">
                            </div>
                            <div class="col-md-12">
                                <button type="button" class="btn btn-primary" id="applyFilters">
                                    <i class="ri-search-line me-1"></i> Apply Filters
                                </button>
                                <button type="button" class="btn btn-secondary" id="resetFilters">
                                    <i class="ri-refresh-line me-1"></i> Reset
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bulk Actions Card -->
    <div class="row mb-3" id="bulkActionsCard" style="display: none;">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3">
                        <span id="selectedCount" class="fw-bold">0</span> order(s) selected
                        <select id="bulkShippingStatus" class="form-select" style="width: auto;">
                            <option value="">Select Status</option>
                            @foreach($shippingStatuses as $status)
                                <option value="{{ $status }}">{{ ucfirst($status) }}</option>
                            @endforeach
                        </select>
                        <button type="button" class="btn btn-primary btn-sm" id="bulkUpdateBtn">
                            <i class="ri-save-line me-1"></i> Update Shipping Status
                        </button>
                        <button type="button" class="btn btn-secondary btn-sm" id="clearSelectionBtn">
                            <i class="ri-close-line me-1"></i> Clear Selection
                        </button>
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
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="card-title mb-0">All Orders</h4>
                        <a href="{{ route('admin.orders.export') }}" class="btn btn-sm btn-success">
                            <i class="ri-download-line me-1"></i> Export
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="orders-datatable" class="table table-bordered table-striped table-hover w-100">
                            <thead>
                                <tr>
                                    <th class="text-center" style="width: 40px;">
                                        <input type="checkbox" id="selectAll">
                                    </th>
                                    <th>Date</th>
                                    <th>Invoice</th>
                                    <th>Customer</th>
                                    <th>Type</th>
                                    <th>Item</th>
                                    <th>Amount</th>
                                    <th>Payment Status</th>
                                    <th>Order Status</th>
                                    <th>Shipping Status</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Data will be loaded via AJAX -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    /* Table container - only scroll when needed */
    .table-responsive {
        width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }
    
    /* Table styling */
    #orders-datatable {
        width: 100%;
        margin: 0;
        border-collapse: separate;
        border-spacing: 0;
    }
    
    /* Column widths - use percentages for better responsiveness */
    #orders-datatable thead th:first-child,
    #orders-datatable tbody td:first-child {
        text-align: center;
        width: 40px;
        min-width: 40px;
    }
    
    #orders-datatable thead th:last-child,
    #orders-datatable tbody td:last-child {
        text-align: center;
        white-space: nowrap;
    }
    
    /* Ensure proper padding */
    #orders-datatable th,
    #orders-datatable td {
        padding: 0.75rem;
        vertical-align: middle;
    }
    
    /* DataTables wrapper */
    .dataTables_wrapper {
        width: 100%;
        position: relative;
    }
    
    .dataTables_wrapper .dataTables_paginate {
        margin-top: 1rem;
    }
    
    .dataTables_wrapper .dataTables_length,
    .dataTables_wrapper .dataTables_filter {
        margin-bottom: 1rem;
    }
    
    /* Small screens - force scroll */
    @media (max-width: 1200px) {
        .table-responsive {
            overflow-x: auto;
        }
        #orders-datatable {
            min-width: 1200px;
        }
    }
    
    /* Medium screens (MacBook 1710px, etc.) - compact but no scroll */
    @media (min-width: 1201px) and (max-width: 1920px) {
        .table-responsive {
            overflow-x: visible;
        }
        #orders-datatable {
            width: 100%;
            min-width: auto;
        }
        /* More compact padding for medium screens */
        #orders-datatable th,
        #orders-datatable td {
            padding: 0.5rem 0.4rem;
            font-size: 0.875rem;
        }
        /* Compact column widths */
        #orders-datatable thead th:nth-child(2),
        #orders-datatable tbody td:nth-child(2) {
            width: 130px;
            min-width: 130px;
        }
        #orders-datatable thead th:nth-child(3),
        #orders-datatable tbody td:nth-child(3) {
            width: 130px;
            min-width: 130px;
        }
        #orders-datatable thead th:nth-child(4),
        #orders-datatable tbody td:nth-child(4) {
            width: 180px;
            min-width: 180px;
        }
        #orders-datatable thead th:nth-child(5),
        #orders-datatable tbody td:nth-child(5) {
            width: 90px;
            min-width: 90px;
        }
        #orders-datatable thead th:nth-child(6),
        #orders-datatable tbody td:nth-child(6) {
            width: 200px;
            min-width: 200px;
        }
        #orders-datatable thead th:nth-child(7),
        #orders-datatable tbody td:nth-child(7) {
            width: 90px;
            min-width: 90px;
        }
        #orders-datatable thead th:nth-child(8),
        #orders-datatable tbody td:nth-child(8),
        #orders-datatable thead th:nth-child(9),
        #orders-datatable tbody td:nth-child(9),
        #orders-datatable thead th:nth-child(10),
        #orders-datatable tbody td:nth-child(10) {
            width: 110px;
            min-width: 110px;
        }
        #orders-datatable thead th:nth-child(11),
        #orders-datatable tbody td:nth-child(11) {
            width: 90px;
            min-width: 90px;
        }
    }
    
    /* Large screens (1920px+) - full spacing */
    @media (min-width: 1921px) {
        .table-responsive {
            overflow-x: visible;
        }
        #orders-datatable {
            width: 100%;
            min-width: auto;
        }
        #orders-datatable th,
        #orders-datatable td {
            padding: 0.75rem;
            font-size: 1rem;
        }
    }
</style>
@endpush

@push('scripts')
<script src="{{ asset('admin-assets/js/vendor/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('admin-assets/js/vendor/dataTables.bootstrap5.min.js') }}"></script>
<script src="{{ asset('admin-assets/js/vendor/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('admin-assets/js/vendor/responsive.bootstrap5.min.js') }}"></script>
<script>
$(document).ready(function() {
    var table = $('#orders-datatable').DataTable({
        "processing": true,
        "serverSide": true,
        "ajax": {
            "url": "{{ route('admin.orders.datatable') }}",
            "type": "GET",
            "data": function(d) {
                d.filter_order_type = $('#filter_order_type').val();
                d.filter_user_id = $('#filter_user_id').val();
                d.filter_item_type = $('#filter_item_type').val();
                d.filter_course_id = $('#filter_course_id').val();
                d.filter_batch_id = $('#filter_batch_id').val();
                d.filter_payment_status = $('#filter_payment_status').val();
                d.filter_order_status = $('#filter_order_status').val();
                d.filter_shipping_status = $('#filter_shipping_status').val();
                d.filter_admission_status = $('#filter_admission_status').val();
                d.filter_payment_method = $('#filter_payment_method').val();
                d.filter_date_from = $('#filter_date_from').val();
                d.filter_date_to = $('#filter_date_to').val();
                d.filter_amount_min = $('#filter_amount_min').val();
                d.filter_amount_max = $('#filter_amount_max').val();
            },
            "error": function(xhr, error, thrown) {
                console.error('DataTables error:', error);
                console.error('XHR response:', xhr.responseText);
                console.error('Thrown:', thrown);
            }
        },
        "columns": [
            { 
                "data": "id", 
                "name": "id",
                "orderable": false,
                "searchable": false,
                "render": function(data, type, row) {
                    return '<input type="checkbox" class="order-checkbox" value="' + data + '">';
                }
            },
            { "data": "date", "name": "date" },
            { "data": "invoice_number", "name": "invoice_number" },
            { 
                "data": "user_name", 
                "name": "user_name",
                "render": function(data, type, row) {
                    return data + '<br><small class="text-muted">' + row.user_email + '</small><br><small class="text-muted">' + row.user_phone + '</small>';
                }
            },
            { "data": "item_type_badge", "name": "item_type", "orderable": false, "searchable": false },
            { "data": "item_title", "name": "item_title" },
            { 
                "data": "total", 
                "name": "total",
                "render": function(data, type, row) {
                    return '৳' + data;
                }
            },
            { "data": "payment_status_badge", "name": "payment_status", "orderable": false, "searchable": false },
            { "data": "status_badge", "name": "status", "orderable": false, "searchable": false },
            { 
                "data": "shipping_status_badge", 
                "name": "shipping_status", 
                "orderable": false, 
                "searchable": false,
                "render": function(data, type, row) {
                    // Return the badge from server (handles soft copy, shipping status, or N/A)
                    return data || '<span class="badge bg-secondary">N/A</span>';
                }
            },
            { 
                "data": "actions", 
                "name": "actions", 
                "orderable": false, 
                "searchable": false,
                "defaultContent": ""
            }
        ],
        "language": {
            "paginate": {
                "previous": "<i class='ri-arrow-left-s-line'>",
                "next": "<i class='ri-arrow-right-s-line'>"
            },
            "processing": "<div class='spinner-border spinner-border-sm' role='status'><span class='visually-hidden'>Loading...</span></div> Processing..."
        },
        "pageLength": 25,
        "lengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
        "order": [[1, "desc"]],
        "columnDefs": [
            { "orderable": true, "targets": [1, 2, 3, 5, 6] },
            { 
                "orderable": false, 
                "targets": [0, 4, 7, 8, 9, 10]
            },
            {
                "targets": [0, 10],
                "className": "text-center"
            }
        ],
        "scrollX": false,
        "autoWidth": false,
        "deferRender": false,
        "dom": '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>rt<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
    });
    
    // Apply filters
    $('#applyFilters').on('click', function() {
        table.ajax.reload(null, false); // false = don't reset pagination
    });
    
    // Reset filters
    $('#resetFilters').on('click', function() {
        $('#filterForm')[0].reset();
        $('#filter_order_type').val('');
        $('#filter_user_id').val('');
        $('#filter_item_type').val('');
        $('#filter_course_id').val('');
        $('#filter_batch_id').val('');
        $('#filter_payment_status').val('');
        $('#filter_order_status').val('');
        $('#filter_shipping_status').val('');
        $('#filter_admission_status').val('');
        $('#filter_payment_method').val('');
        $('#filter_date_from').val('');
        $('#filter_date_to').val('');
        $('#filter_amount_min').val('');
        $('#filter_amount_max').val('');
        table.ajax.reload();
    });
    
    // Auto-apply filters on change
    $('#filter_order_type, #filter_user_id, #filter_item_type, #filter_course_id, #filter_batch_id, #filter_payment_status, #filter_order_status, #filter_shipping_status, #filter_admission_status, #filter_payment_method').on('change', function() {
        table.ajax.reload(null, false); // false = don't reset pagination
    });

    // Select all checkbox
    $('#selectAll').on('change', function() {
        $('.order-checkbox').prop('checked', this.checked);
        updateBulkActions();
    });

    // Individual checkbox change
    $(document).on('change', '.order-checkbox', function() {
        updateBulkActions();
    });

    // Update bulk actions visibility
    function updateBulkActions() {
        var selected = $('.order-checkbox:checked').length;
        $('#selectedCount').text(selected);
        if (selected > 0) {
            $('#bulkActionsCard').slideDown();
        } else {
            $('#bulkActionsCard').slideUp();
        }
    }

    // Clear selection
    $('#clearSelectionBtn').on('click', function() {
        $('.order-checkbox').prop('checked', false);
        $('#selectAll').prop('checked', false);
        updateBulkActions();
    });

    // Bulk update shipping status
    $('#bulkUpdateBtn').on('click', function() {
        var selectedIds = [];
        $('.order-checkbox:checked').each(function() {
            selectedIds.push($(this).val());
        });

        if (selectedIds.length === 0) {
            alert('Please select at least one order.');
            return;
        }

        var shippingStatus = $('#bulkShippingStatus').val();
        if (!shippingStatus) {
            alert('Please select a shipping status.');
            return;
        }

        if (!confirm('Are you sure you want to update shipping status for ' + selectedIds.length + ' order(s)?')) {
            return;
        }

        $.ajax({
            url: "{{ route('admin.orders.bulk-update-shipping-status') }}",
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                order_ids: selectedIds,
                shipping_status: shippingStatus
            },
            success: function(response) {
                if (response.success) {
                    alert(response.message);
                    table.ajax.reload();
                    $('.order-checkbox').prop('checked', false);
                    $('#selectAll').prop('checked', false);
                    updateBulkActions();
                } else {
                    alert('Error: ' + response.message);
                }
            },
            error: function(xhr) {
                var errorMsg = 'An error occurred.';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMsg = xhr.responseJSON.message;
                }
                alert('Error: ' + errorMsg);
            }
        });
    });
});
</script>
@endpush
