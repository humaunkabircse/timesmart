@extends('layouts.admin')

@section('title', 'Service Requests')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Service Requests</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                        <li class="breadcrumb-item active">Service Requests</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters and Export Section -->
    <div class="row mb-3">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <form method="GET" action="{{ route('admin.service-requests.index') }}" id="filterForm">
                        <div class="row g-3">
                            <div class="col-md-3">
                                <label for="search" class="form-label">Search</label>
                                <input type="text" class="form-control" id="search" name="search" 
                                       value="{{ request('search') }}" 
                                       placeholder="Request #, Service, Customer...">
                            </div>
                            <div class="col-md-2">
                                <label for="filter_service_id" class="form-label">Service</label>
                                <select class="form-select" id="filter_service_id" name="filter_service_id">
                                    <option value="">All Services</option>
                                    @foreach($services as $service)
                                        <option value="{{ $service->id }}" {{ request('filter_service_id') == $service->id ? 'selected' : '' }}>
                                            {{ $service->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label for="filter_payment_status" class="form-label">Payment Status</label>
                                <select class="form-select" id="filter_payment_status" name="filter_payment_status">
                                    <option value="">All</option>
                                    <option value="pending" {{ request('filter_payment_status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="completed" {{ request('filter_payment_status') == 'completed' ? 'selected' : '' }}>Completed</option>
                                    <option value="failed" {{ request('filter_payment_status') == 'failed' ? 'selected' : '' }}>Failed</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label for="filter_status" class="form-label">Request Status</label>
                                <select class="form-select" id="filter_status" name="filter_status">
                                    <option value="">All</option>
                                    <option value="pending" {{ request('filter_status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="in_progress" {{ request('filter_status') == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                                    <option value="completed" {{ request('filter_status') == 'completed' ? 'selected' : '' }}>Completed</option>
                                    <option value="cancelled" {{ request('filter_status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label for="filter_date_from" class="form-label">Date From</label>
                                <input type="date" class="form-control" id="filter_date_from" name="filter_date_from" 
                                       value="{{ request('filter_date_from') }}">
                            </div>
                            <div class="col-md-2">
                                <label for="filter_date_to" class="form-label">Date To</label>
                                <input type="date" class="form-control" id="filter_date_to" name="filter_date_to" 
                                       value="{{ request('filter_date_to') }}">
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary">
                                    <i class="ri-search-line me-1"></i> Apply Filters
                                </button>
                                <a href="{{ route('admin.service-requests.index') }}" class="btn btn-secondary">
                                    <i class="ri-refresh-line me-1"></i> Reset
                                </a>
                                <div class="btn-group ms-2">
                                    <button type="button" class="btn btn-success dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="ri-download-line me-1"></i> Export
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li>
                                            <a class="dropdown-item" href="#" onclick="exportData('excel'); return false;">
                                                <i class="ri-file-excel-line me-2"></i> Export to Excel
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item" href="#" onclick="exportData('pdf'); return false;">
                                                <i class="ri-file-pdf-line me-2"></i> Export to PDF
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                                <div class="btn-group ms-2">
                                    <button type="button" class="btn btn-info btn-sm dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="ri-file-download-line me-1"></i> Courier Slip (All)
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li>
                                            <a class="dropdown-item" href="{{ route('admin.service-requests.courier-slip', request()->query()) }}" target="_blank">
                                                <i class="ri-file-pdf-line me-2"></i> Download PDF
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item" href="{{ route('admin.service-requests.courier-slip-excel', request()->query()) }}">
                                                <i class="ri-file-excel-2-line me-2"></i> Download Excel
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Bulk Actions Card -->
    <div class="row mb-3" id="bulkActionsCard" style="display: none;">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3 flex-wrap">
                        <span id="selectedCount" class="fw-bold">0</span> request(s) selected
                        <select id="bulkCourierStatus" class="form-select" style="width: auto;">
                            <option value="">Select Courier Status</option>
                            @foreach($shippingStatuses as $status)
                                <option value="{{ $status }}">{{ ucfirst($status) }}</option>
                            @endforeach
                        </select>
                        <button type="button" class="btn btn-primary btn-sm" id="bulkUpdateBtn">
                            <i class="ri-save-line me-1"></i> Update Courier Status
                        </button>
                        <div class="btn-group">
                            <button type="button" class="btn btn-info btn-sm dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="ri-file-download-line me-1"></i> Download Courier Slip
                            </button>
                            <ul class="dropdown-menu">
                                <li>
                                    <a class="dropdown-item" href="javascript:void(0);" id="downloadCourierSlipPdfBtn">
                                        <i class="ri-file-pdf-line me-2"></i> Download PDF
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="javascript:void(0);" id="downloadCourierSlipExcelBtn">
                                        <i class="ri-file-excel-2-line me-2"></i> Download Excel
                                    </a>
                                </li>
                            </ul>
                        </div>
                        <button type="button" class="btn btn-secondary btn-sm" id="clearSelectionBtn">
                            <i class="ri-close-line me-1"></i> Clear Selection
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-hover mb-0">
                            <thead>
                                <tr>
                                    <th class="text-center" style="width: 40px;">
                                        <input type="checkbox" id="selectAll">
                                    </th>
                                    <th>Request #</th>
                                    <th>Service</th>
                                    <th>Customer</th>
                                    <th>Amount</th>
                                    <th>Payment Status</th>
                                    <th>Status</th>
                                    <th>Courier Status</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($requests as $request)
                                    <tr>
                                        <td class="text-center">
                                            <input type="checkbox" class="request-checkbox" value="{{ $request->id }}" data-request-id="{{ $request->id }}">
                                        </td>
                                        <td>
                                            <strong>{{ $request->request_number }}</strong>
                                        </td>
                                        <td>{{ $request->service->name ?? 'N/A' }}</td>
                                        <td>
                                            <div>{{ $request->purchase->billing_name ?? ($request->user->name ?? 'N/A') }}</div>
                                            <small class="text-muted">{{ $request->purchase->billing_email ?? ($request->user->email ?? 'N/A') }}</small>
                                        </td>
                                        <td>
                                            <strong>৳{{ number_format($request->purchase->total ?? 0, 2) }}</strong>
                                        </td>
                                        <td>
                                            @php
                                                $paymentStatus = $request->purchase->payment_status ?? 'pending';
                                            @endphp
                                            <span class="badge {{ $paymentStatus === 'completed' ? 'bg-success' : ($paymentStatus === 'pending' ? 'bg-warning' : 'bg-danger') }}">
                                                {{ ucfirst($paymentStatus) }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge {{ $request->status === 'completed' ? 'bg-success' : ($request->status === 'in_progress' ? 'bg-info' : ($request->status === 'cancelled' ? 'bg-danger' : 'bg-secondary')) }}">
                                                {{ ucfirst(str_replace('_', ' ', $request->status)) }}
                                            </span>
                                        </td>
                                        <td>
                                            @php
                                                $courierStatus = $request->courier_status ?? 'pending';
                                            @endphp
                                            @if($courierStatus === 'delivered')
                                                <span class="badge bg-success">Delivered</span>
                                            @elseif($courierStatus === 'shipped')
                                                <span class="badge bg-info">Shipped</span>
                                            @elseif($courierStatus === 'processing')
                                                <span class="badge bg-warning">Processing</span>
                                            @elseif($courierStatus === 'pending')
                                                <span class="badge bg-secondary">Pending</span>
                                            @elseif($courierStatus === 'cancelled')
                                                <span class="badge bg-danger">Cancelled</span>
                                            @else
                                                <span class="badge bg-secondary">{{ ucfirst($courierStatus) }}</span>
                                            @endif
                                        </td>
                                        <td>{{ $request->created_at->format('M d, Y') }}</td>
                                        <td>
                                            <a href="{{ route('admin.service-requests.show', $request) }}" class="btn btn-sm btn-primary">
                                                <i class="ri-eye-line"></i> View
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="10" class="text-center text-muted">
                                            No service requests found.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    @if($requests->hasPages())
                        <div class="mt-3">
                            {{ $requests->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function exportData(format) {
        const form = document.getElementById('filterForm');
        const formData = new FormData(form);
        
        // Build query string from form data
        const params = new URLSearchParams();
        for (const [key, value] of formData.entries()) {
            if (value) {
                params.append(key, value);
            }
        }
        
        // Redirect to export route
        const exportUrl = format === 'excel' 
            ? '{{ route("admin.service-requests.export.excel") }}'
            : '{{ route("admin.service-requests.export.pdf") }}';
        
        window.location.href = exportUrl + '?' + params.toString();
    }

    $(document).ready(function() {
        // Select all checkbox
        $('#selectAll').on('change', function() {
            $('.request-checkbox').prop('checked', this.checked);
            updateBulkActions();
        });

        // Individual checkbox change
        $(document).on('change', '.request-checkbox', function() {
            var totalCheckboxes = $('.request-checkbox').length;
            var checkedCheckboxes = $('.request-checkbox:checked').length;
            $('#selectAll').prop('checked', totalCheckboxes === checkedCheckboxes);
            updateBulkActions();
        });

        // Update bulk actions visibility
        function updateBulkActions() {
            var selected = $('.request-checkbox:checked').length;
            $('#selectedCount').text(selected);
            if (selected > 0) {
                $('#bulkActionsCard').slideDown();
            } else {
                $('#bulkActionsCard').slideUp();
            }
        }

        // Clear selection
        $('#clearSelectionBtn').on('click', function() {
            $('.request-checkbox').prop('checked', false);
            $('#selectAll').prop('checked', false);
            updateBulkActions();
        });

        // Bulk update courier status
        $('#bulkUpdateBtn').on('click', function() {
            var selectedIds = [];
            $('.request-checkbox:checked').each(function() {
                selectedIds.push($(this).val());
            });

            if (selectedIds.length === 0) {
                alert('Please select at least one service request.');
                return;
            }

            var courierStatus = $('#bulkCourierStatus').val();
            if (!courierStatus) {
                alert('Please select a courier status.');
                return;
            }

            if (!confirm('Are you sure you want to update courier status for ' + selectedIds.length + ' service request(s)?')) {
                return;
            }

            // Disable button to prevent double submission
            var $btn = $(this);
            $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> Updating...');

            $.ajax({
                url: "{{ route('admin.service-requests.bulk-update-courier-status') }}",
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    request_ids: selectedIds,
                    courier_status: courierStatus
                },
                success: function(response) {
                    if (response.success) {
                        alert(response.message);
                        // Reload the page to show updated data
                        location.reload();
                    } else {
                        alert('Error: ' + response.message);
                        $btn.prop('disabled', false).html('<i class="ri-save-line me-1"></i> Update Courier Status');
                    }
                },
                error: function(xhr) {
                    var errorMsg = 'An error occurred.';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMsg = xhr.responseJSON.message;
                    }
                    alert('Error: ' + errorMsg);
                    $btn.prop('disabled', false).html('<i class="ri-save-line me-1"></i> Update Courier Status');
                }
            });
        });

        // Download Courier Slip PDF for selected requests
        $('#downloadCourierSlipPdfBtn').on('click', function() {
            var selectedIds = [];
            $('.request-checkbox:checked').each(function() {
                selectedIds.push($(this).val());
            });

            if (selectedIds.length === 0) {
                alert('Please select at least one service request.');
                return;
            }

            // Build URL with selected IDs
            var url = "{{ route('admin.service-requests.courier-slip') }}?";
            url += 'selected_ids=' + encodeURIComponent(selectedIds.join(','));
            
            // Open in new window to trigger download
            window.open(url, '_blank');
        });

        // Download Courier Slip Excel for selected requests
        $('#downloadCourierSlipExcelBtn').on('click', function() {
            var selectedIds = [];
            $('.request-checkbox:checked').each(function() {
                selectedIds.push($(this).val());
            });

            if (selectedIds.length === 0) {
                alert('Please select at least one service request.');
                return;
            }

            // Build URL with selected IDs
            var url = "{{ route('admin.service-requests.courier-slip-excel') }}?";
            url += 'selected_ids=' + encodeURIComponent(selectedIds.join(','));
            
            // Redirect to download
            window.location.href = url;
        });
    });
</script>
@endpush
@endsection


