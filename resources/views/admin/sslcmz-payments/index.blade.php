@extends('layouts.admin')

@section('title', 'SSLCommerz Payments')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">SSLCommerz Payments</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                        <li class="breadcrumb-item active">SSLCommerz Payments</li>
                    </ol>
                </div>
            </div>
            <p class="text-muted">View and track all SSLCommerz payment transactions.</p>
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
                                <label for="filter_status" class="form-label">Status</label>
                                <select class="form-select" id="filter_status" name="filter_status">
                                    <option value="">All Statuses</option>
                                    <option value="pending">Pending</option>
                                    <option value="success">Success</option>
                                    <option value="failed">Failed</option>
                                    <option value="cancelled">Cancelled</option>
                                    <option value="processing">Processing</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="filter_sslcmz_status" class="form-label">SSLCommerz Status</label>
                                <select class="form-select" id="filter_sslcmz_status" name="filter_sslcmz_status">
                                    <option value="">All Statuses</option>
                                    <option value="VALID">VALID</option>
                                    <option value="VALIDATED">VALIDATED</option>
                                    <option value="FAILED">FAILED</option>
                                    <option value="CANCELLED">CANCELLED</option>
                                    <option value="SUCCESS">SUCCESS</option>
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

    <!-- Payments Table -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">All SSLCommerz Payments</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="payments-datatable" class="table table-bordered table-striped table-hover w-100">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Transaction ID</th>
                                    <th>Purchase</th>
                                    <th>Customer</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>SSLCommerz Status</th>
                                    <th>Card Type</th>
                                    <th>Bank Tran ID</th>
                                    <th>Date</th>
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

@push('scripts')
@include('admin.partials.datatable-scripts')
<script>
$(document).ready(function() {
    var table = $('#payments-datatable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: '{{ route("admin.sslcmz-payments.datatable") }}',
            data: function(d) {
                d.filter_status = $('#filter_status').val();
                d.filter_sslcmz_status = $('#filter_sslcmz_status').val();
                d.filter_date_from = $('#filter_date_from').val();
                d.filter_date_to = $('#filter_date_to').val();
                d.filter_amount_min = $('#filter_amount_min').val();
                d.filter_amount_max = $('#filter_amount_max').val();
            }
        },
        columns: [
            { data: 'id', name: 'id' },
            { data: 'transaction_id', name: 'transaction_id' },
            { 
                data: 'invoice_number', 
                name: 'invoice_number',
                render: function(data, type, row) {
                    return '<a href="{{ url("admin/orders") }}/' + row.purchase_id + '">' + data + '</a>';
                }
            },
            { 
                data: 'user_name', 
                name: 'user_name',
                render: function(data, type, row) {
                    return data + '<br><small class="text-muted">' + row.user_email + '</small>';
                }
            },
            { 
                data: 'amount', 
                name: 'amount',
                render: function(data, type, row) {
                    return row.currency + ' ' + data;
                }
            },
            { data: 'status_badge', name: 'status', orderable: false },
            { data: 'sslcmz_status_badge', name: 'sslcmz_status', orderable: false },
            { data: 'card_type', name: 'card_type' },
            { data: 'bank_tran_id', name: 'bank_tran_id' },
            { data: 'created_at', name: 'created_at' },
            { data: 'actions', name: 'actions', orderable: false, searchable: false }
        ],
        order: [[0, 'desc']],
        pageLength: 25,
        language: {
            processing: '<i class="ri-loader-4-line ri-spin"></i> Loading...'
        }
    });

    // Apply filters
    $('#applyFilters').on('click', function() {
        table.draw();
    });

    // Reset filters
    $('#resetFilters').on('click', function() {
        $('#filterForm')[0].reset();
        table.draw();
    });
});
</script>
@endpush

