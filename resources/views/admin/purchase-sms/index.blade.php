@extends('layouts.admin')

@section('title', 'Purchase SMS Management')

@push('styles')
<link href="{{ asset('admin-assets/css/vendor/jquery.toast.min.css') }}" rel="stylesheet" type="text/css" />
@endpush

@section('content')
<div class="container-fluid">
    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Purchase SMS Management</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                        <li class="breadcrumb-item active">Purchase SMS</li>
                    </ol>
                </div>
            </div>
            <p class="text-muted">View and manage all purchase SMS records. You can view details and resend SMS messages.</p>
        </div>
    </div>
    <!-- end page title -->

    <!-- Search Form -->
    <div class="row mb-3">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <form method="GET" action="{{ route('admin.purchase-sms.index') }}" class="row g-3">
                        <div class="col-md-10">
                            <input type="text" name="search" class="form-control" placeholder="Search by name, mobile number, or invoice number..." value="{{ request('search') }}">
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="ri-search-line me-1"></i> Search
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- SMS Records List -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="ri-message-2-line me-1"></i> Purchase SMS Records
                    </h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Mobile Number</th>
                                    <th>Invoice Number</th>
                                    <th>SMS Preview</th>
                                    <th>Sent At</th>
                                    <th width="120px" class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($smsRecords as $sms)
                                    <tr data-sms-full="{{ htmlspecialchars($sms->sms, ENT_QUOTES, 'UTF-8') }}" data-purchase-id="{{ $sms->purchase_id }}">
                                        <td>{{ $sms->id }}</td>
                                        <td>
                                            <div class="fw-semibold">{{ $sms->name }}</div>
                                        </td>
                                        <td>
                                            <code>{{ $sms->mobile_number }}</code>
                                        </td>
                                        <td>
                                            @if($sms->purchase)
                                                <a href="{{ route('invoice.view', $sms->purchase_id) }}" target="_blank" class="text-decoration-none">
                                                    <code class="text-primary">{{ $sms->purchase->invoice_number }}</code>
                                                </a>
                                            @else
                                                <span class="text-muted">N/A</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div style="max-width: 500px; font-size: 14px; line-height: 1.5;" title="{{ $sms->sms }}">
                                                {{ $sms->sms }}
                                            </div>
                                        </td>
                                        <td>
                                            <small class="text-muted">
                                                {{ $sms->created_at->format('M d, Y') }}<br>
                                                {{ $sms->created_at->format('h:i A') }}
                                            </small>
                                        </td>
                                        <td>
                                            <div class="d-flex gap-1 justify-content-center">
                                                <button type="button" class="btn btn-sm btn-info view-details-btn" data-sms-id="{{ $sms->id }}" title="View Details">
                                                    <i class="ri-eye-line"></i>
                                                </button>
                                                <button type="button" class="btn btn-sm btn-success resend-sms-btn" data-sms-id="{{ $sms->id }}" data-mobile="{{ $sms->mobile_number }}" title="Resend SMS">
                                                    <i class="ri-send-plane-line"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-muted">
                                            No SMS records found.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="mt-3">
                        {{ $smsRecords->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Details Modal -->
<div class="modal fade" id="smsDetailsModal" tabindex="-1" aria-labelledby="smsDetailsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="smsDetailsModalLabel">SMS Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="smsDetailsContent">
                <div class="text-center">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('admin-assets/js/vendor/jquery.toast.min.js') }}"></script>
<script>
$(document).ready(function() {
    // View Details Modal Handler - using event delegation for pagination
    $(document).on('click', '.view-details-btn', function() {
        const btn = $(this);
        const row = btn.closest('tr');
        const smsId = btn.data('sms-id');
        const modal = $('#smsDetailsModal');
        const content = $('#smsDetailsContent');
        
        // Get data from the current row and data attributes
        const name = row.find('td').eq(1).text().trim();
        const mobileNumber = row.find('td').eq(2).find('code').text().trim();
        const invoiceNumber = row.find('td').eq(3).find('code').text().trim();
        const invoiceLink = row.find('td').eq(3).find('a').attr('href') || '#';
        // Get full SMS from data attribute (already HTML-encoded by PHP)
        const fullSmsEncoded = row.attr('data-sms-full') || row.find('td').eq(4).text().trim();
        const sentAt = row.find('td').eq(5).html();
        const purchaseId = row.attr('data-purchase-id') || 'N/A';
        
        // Build modal content using safe text insertion
        const $modalTable = $('<div>').addClass('table-responsive');
        const $table = $('<table>').addClass('table table-bordered');
        const $tbody = $('<tbody>');
        
        // Helper function to safely create table cells
        function createRow(label, value, isHtml = false) {
            const $row = $('<tr>');
            $row.append($('<th>').attr('width', '200px').text(label));
            const $td = $('<td>');
            if (isHtml) {
                $td.html(value);
            } else {
                $td.text(value);
            }
            $row.append($td);
            return $row;
        }
        
        $tbody.append(createRow('SMS ID', '#' + smsId));
        $tbody.append(createRow('Name', name));
        $tbody.append(createRow('Mobile Number', mobileNumber));
        
        // Purchase ID row
        const $purchaseRow = $('<tr>');
        $purchaseRow.append($('<th>').attr('width', '200px').text('Purchase ID'));
        $purchaseRow.append($('<td>').append($('<span>').addClass('badge bg-info').text('#' + purchaseId)));
        $tbody.append($purchaseRow);
        
        // Invoice Number row
        const $invoiceRow = $('<tr>');
        $invoiceRow.append($('<th>').attr('width', '200px').text('Invoice Number'));
        const $invoiceTd = $('<td>');
        if (invoiceNumber && invoiceLink !== '#') {
            $invoiceTd.append(
                $('<a>').attr('href', invoiceLink).attr('target', '_blank').addClass('text-decoration-none')
                    .append($('<code>').addClass('text-primary').text(invoiceNumber))
            );
        } else {
            $invoiceTd.append($('<span>').addClass('text-muted').text('N/A'));
        }
        $invoiceRow.append($invoiceTd);
        $tbody.append($invoiceRow);
        
        // Sent At row
        const $sentAtRow = $('<tr>');
        $sentAtRow.append($('<th>').attr('width', '200px').text('Sent At'));
        $sentAtRow.append($('<td>').html(sentAt));
        $tbody.append($sentAtRow);
        
        // Full SMS Message row
        const $smsRow = $('<tr>');
        $smsRow.append($('<th>').attr('width', '200px').text('Full SMS Message'));
        const $smsDiv = $('<div>').addClass('bg-light p-3 rounded')
            .css({
                'white-space': 'pre-wrap',
                'font-family': 'monospace',
                'font-size': '14px',
                'line-height': '1.6'
            });
        // Decode HTML entities and insert as text for safety
        $smsDiv.text($('<div>').html(fullSmsEncoded).text());
        $smsRow.append($('<td>').append($smsDiv));
        $tbody.append($smsRow);
        
        $table.append($tbody);
        $modalTable.append($table);
        content.html($modalTable);
        modal.modal('show');
    });
    
    // Resend SMS Handler - using event delegation for pagination
    $(document).on('click', '.resend-sms-btn', function() {
        const smsId = $(this).data('sms-id');
        const mobileNumber = $(this).data('mobile');
        const btn = $(this);
        
        if (!confirm('Are you sure you want to resend this SMS to ' + mobileNumber + '?')) {
            return;
        }
        
        // Disable button during request
        btn.prop('disabled', true);
        const originalHtml = btn.html();
        btn.html('<i class="ri-loader-4-line ri-spin"></i>');
        
        $.ajax({
            url: '{{ route("admin.purchase-sms.resend", ":id") }}'.replace(':id', smsId),
            type: 'POST',
            data: {
                _token: $('meta[name="csrf-token"]').attr('content'),
                _method: 'POST'
            },
            success: function(response) {
                // Show success toast
                $.toast({
                    heading: 'Success',
                    text: 'SMS resent successfully to ' + mobileNumber,
                    icon: 'success',
                    position: 'top-right',
                    loader: true,
                    loaderBg: 'rgba(0,0,0,0.2)',
                    showHideTransition: 'fade',
                    hideAfter: 3000
                });
                
                // Re-enable button
                btn.prop('disabled', false);
                btn.html(originalHtml);
            },
            error: function(xhr) {
                let errorMessage = 'Failed to resend SMS. Please try again.';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMessage = xhr.responseJSON.message;
                } else if (xhr.responseJSON && xhr.responseJSON.error) {
                    errorMessage = xhr.responseJSON.error;
                }
                
                // Show error toast
                $.toast({
                    heading: 'Error',
                    text: errorMessage,
                    icon: 'error',
                    position: 'top-right',
                    loader: true,
                    loaderBg: 'rgba(0,0,0,0.2)',
                    showHideTransition: 'fade',
                    hideAfter: 3000
                });
                
                // Re-enable button
                btn.prop('disabled', false);
                btn.html(originalHtml);
            }
        });
    });
    
});
</script>
@endpush
