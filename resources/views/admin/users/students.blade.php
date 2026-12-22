@extends('layouts.admin')

@section('title', 'Students Management')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Students Management</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                        <li class="breadcrumb-item active">Students</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="card-title mb-0">Students</h4>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Batch Filter -->
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label for="batch_filter" class="form-label">Filter by Batch</label>
                            <select id="batch_filter" class="form-select">
                                <option value="">All Batches</option>
                                @foreach($batches as $batch)
                                    <option value="{{ $batch['id'] }}" {{ $selectedBatchId == $batch['id'] ? 'selected' : '' }}>
                                        {{ $batch['name'] }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    
                    <div class="table-responsive">
                        <table id="users-datatable" class="table table-bordered table-striped w-100">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Role</th>
                                    <th>Status</th>
                                    @if($selectedBatchId)
                                        <th>Admission Status</th>
                                    @else
                                        <th>Batches</th>
                                    @endif
                                    <th width="150px" class="text-center">Actions</th>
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

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteUserModal" tabindex="-1" aria-labelledby="deleteUserModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-bottom-0">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center p-4">
                <div class="mb-4">
                    <div class="avatar-md mx-auto mb-4">
                        <div class="avatar-title bg-danger-subtle text-danger rounded-circle display-5">
                            <i class="ri-delete-bin-line"></i>
                        </div>
                    </div>
                    <h4 class="mb-2">Delete User</h4>
                    <p class="text-muted mb-4">Are you sure you want to delete this user? This action cannot be undone.</p>
                    <div class="alert alert-warning mb-0" role="alert">
                        <strong id="userItemName"></strong>
                    </div>
                </div>
            </div>
            <div class="modal-footer justify-content-center border-top-0 pt-0">
                <form id="deleteUserForm" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                        <i class="ri-close-line me-1"></i> Cancel
                    </button>
                    <button type="submit" class="btn btn-danger">
                        <i class="ri-delete-bin-line me-1"></i> Yes, Delete It
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Status Change Confirmation Modal -->
<div class="modal fade" id="statusChangeModal" tabindex="-1" aria-labelledby="statusChangeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-bottom-0">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center p-4">
                <div class="mb-4">
                    <div class="avatar-md mx-auto mb-4">
                        <div class="avatar-title bg-warning-subtle text-warning rounded-circle display-5">
                            <i class="ri-toggle-line"></i>
                        </div>
                    </div>
                    <h4 class="mb-2">Change User Status</h4>
                    <p class="text-muted mb-4">Are you sure you want to change this user's status?</p>
                    <div class="alert alert-info mb-0" role="alert">
                        <strong id="statusUserName"></strong><br>
                        <span id="statusChangeText"></span>
                    </div>
                </div>
            </div>
            <div class="modal-footer justify-content-center border-top-0 pt-0">
                <form id="statusChangeForm" method="POST" class="d-inline">
                    @csrf
                    @method('POST')
                    <input type="hidden" name="status" id="statusChangeValue">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                        <i class="ri-close-line me-1"></i> Cancel
                    </button>
                    <button type="submit" class="btn btn-warning">
                        <i class="ri-check-line me-1"></i> Yes, Change Status
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Password Update Modal -->
<div class="modal fade" id="passwordUpdateModal" tabindex="-1" aria-labelledby="passwordUpdateModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-bottom-0">
                <h5 class="modal-title" id="passwordUpdateModalLabel">Change Password</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="mb-3">
                    <div class="avatar-md mx-auto mb-3 text-center">
                        <div class="avatar-title bg-info-subtle text-info rounded-circle display-5">
                            <i class="ri-lock-password-line"></i>
                        </div>
                    </div>
                    <p class="text-muted text-center mb-4">Update password for <strong id="passwordUserName"></strong></p>
                </div>
                <form id="passwordUpdateForm" method="POST">
                    @csrf
                    @method('POST')
                    <div class="mb-3">
                        <label for="new_password" class="form-label">New Password <span class="text-danger">*</span></label>
                        <input type="password" class="form-control @error('password') is-invalid @enderror" id="new_password" name="password" required>
                        <div class="invalid-feedback" id="password-error"></div>
                    </div>
                    <div class="mb-3">
                        <label for="password_confirmation" class="form-label">Confirm Password <span class="text-danger">*</span></label>
                        <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required>
                        <div class="invalid-feedback" id="password-confirmation-error"></div>
                    </div>
                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="send_sms" name="send_sms">
                        <label class="form-check-label" for="send_sms">Send SMS</label>
                    </div>
                </form>
            </div>
            <div class="modal-footer justify-content-center border-top-0 pt-0">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                    <i class="ri-close-line me-1"></i> Cancel
                </button>
                <button type="button" class="btn btn-info" id="submitPasswordForm">
                    <i class="ri-save-line me-1"></i> Update Password
                </button>
            </div>
        </div>
    </div>
</div>

@push('styles')
<link href="{{ asset('admin-assets/css/vendor/dataTables.bootstrap5.min.css') }}" rel="stylesheet" type="text/css" />
<link href="{{ asset('admin-assets/css/vendor/responsive.bootstrap5.min.css') }}" rel="stylesheet" type="text/css" />
<link href="{{ asset('admin-assets/css/vendor/jquery.toast.min.css') }}" rel="stylesheet" type="text/css" />
<style>
    #users-datatable td {
        position: relative;
        padding: 0.5rem 0.75rem !important;
    }
    #users-datatable .btn {
        position: relative;
        z-index: 10;
        pointer-events: auto;
        margin: 0;
        padding: 0.25rem 0.5rem;
    }
    #users-datatable thead th {
        padding: 0.75rem 0.75rem !important;
    }
    #users-datatable td:last-child,
    #users-datatable td:nth-child(6) {
        white-space: nowrap;
        display: table-cell !important;
        visibility: visible !important;
        opacity: 1 !important;
        padding: 0.5rem 0.5rem !important;
    }
    #users-datatable thead th:last-child,
    #users-datatable thead th:nth-child(6) {
        display: table-cell !important;
        visibility: visible !important;
        padding: 0.75rem 0.5rem !important;
    }
    #users-datatable .form-check-input {
        position: relative;
        z-index: 1;
        pointer-events: auto;
    }
</style>
@endpush

@push('scripts')
<script src="{{ asset('admin-assets/js/vendor/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('admin-assets/js/vendor/dataTables.bootstrap5.min.js') }}"></script>
<script src="{{ asset('admin-assets/js/vendor/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('admin-assets/js/vendor/responsive.bootstrap5.min.js') }}"></script>
<script src="{{ asset('admin-assets/js/vendor/jquery.toast.min.js') }}"></script>
<script>
$(document).ready(function() {
    // Initialize DataTable with server-side processing
    var table = $('#users-datatable').DataTable({
        "processing": true,
        "serverSide": true,
        "ajax": {
            "url": "{{ route('admin.users.students.datatable') }}",
            "type": "GET",
            "data": function(d) {
                d.batch_id = $('#batch_filter').val();
            },
            "error": function(xhr, error, thrown) {
                console.error('DataTables error:', error);
            }
        },
        "columns": [
            { "data": "name", "name": "name" },
            { "data": "email", "name": "email" },
            { "data": "phone", "name": "phone" },
            { "data": "role_badge", "name": "role", "orderable": true, "searchable": false },
            { "data": "status_switch", "name": "status", "orderable": true, "searchable": false },
            { "data": "batch_info", "name": "batch_info", "orderable": false, "searchable": false },
            { 
                "data": "actions", 
                "name": "actions", 
                "orderable": false, 
                "searchable": false,
                "defaultContent": "",
                "render": function(data, type, row) {
                    if (type === 'display') {
                        return data ? data : '';
                    }
                    return data ? data : '';
                }
            }
        ],
        "language": {
            "paginate": {
                "previous": "<i class='ri-arrow-left-s-line'>",
                "next": "<i class='ri-arrow-right-s-line'>"
            },
            "processing": "<div class='spinner-border spinner-border-sm' role='status'><span class='visually-hidden'>Loading...</span></div> Processing..."
        },
        "drawCallback": function (settings) {
            $('.dataTables_paginate > .pagination').addClass('pagination-rounded');
            
            // Force actions column to be visible
            var api = this.api();
            var column = api.column(5);
            column.visible(true);
            
            // Ensure action buttons column is visible and clickable
            setTimeout(function() {
                api.rows().every(function() {
                    var row = this.node();
                    var actionsCell = $(row).find('td:eq(5)');
                    if (actionsCell.length) {
                        actionsCell.css({
                            'display': 'table-cell !important',
                            'visibility': 'visible !important',
                            'opacity': '1 !important',
                            'width': '150px !important'
                        });
                        actionsCell.find('.btn, a').css({
                            'pointer-events': 'auto',
                            'z-index': '10',
                            'position': 'relative',
                            'display': 'inline-block'
                        });
                    }
                });
                
                // Also force the header
                $('#users-datatable thead th:eq(5)').css({
                    'display': 'table-cell !important',
                    'visibility': 'visible !important'
                });
            }, 100);
        },
        "pageLength": 10,
        "order": [[0, "desc"]], // Sort by Name descending
        "columnDefs": [
            { "orderable": true, "targets": [0, 1, 2, 3, 4] },
            { 
                "orderable": false, 
                "targets": [5], // Actions column not sortable
                "width": "150px",
                "className": "text-center",
                "responsivePriority": 1
            }
        ],
        "autoWidth": false,
        "responsive": false,
        "rowCallback": function(row, data) {
            $(row).find('.btn, a').css({
                'pointer-events': 'auto',
                'z-index': '10',
                'position': 'relative'
            });
        }
    });
    
    // Batch filter change handler
    $('#batch_filter').on('change', function() {
        table.ajax.reload();
    });
    
    // Use event delegation for dynamically generated content
    let currentSwitch = null;
    
    // Delete Modal Handler - using event delegation
    $(document).on('click', '.delete-user-btn', function(e) {
        e.preventDefault();
        const userId = $(this).data('user-id');
        const userName = $(this).data('user-name');
        
        $('#userItemName').text(userName);
        $('#deleteUserForm').attr('action', '{{ url("admin/users") }}/' + userId);
        
        // Show the modal
        const deleteModal = new bootstrap.Modal(document.getElementById('deleteUserModal'));
        deleteModal.show();
    });
    
    // Handle delete form submission with AJAX
    $('#deleteUserForm').on('submit', function(e) {
        e.preventDefault();
        
        const form = $(this);
        const formAction = form.attr('action');
        
        $.ajax({
            url: formAction,
            type: 'POST',
            data: {
                _token: $('meta[name="csrf-token"]').attr('content'),
                _method: 'DELETE'
            },
            success: function(response) {
                // Close modal
                $('#deleteUserModal').modal('hide');
                
                // Reload DataTable to reflect changes
                table.ajax.reload(null, false); // false = don't reset pagination
                
                // Show success toast
                $.toast({
                    heading: 'Success',
                    text: 'User deleted successfully.',
                    icon: 'success',
                    position: 'top-right',
                    loader: true,
                    loaderBg: 'rgba(0,0,0,0.2)',
                    showHideTransition: 'fade',
                    hideAfter: 3000
                });
            },
            error: function(xhr) {
                let errorMessage = 'Error deleting user. Please try again.';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMessage = xhr.responseJSON.message;
                } else if (xhr.responseJSON && xhr.responseJSON.error) {
                    errorMessage = xhr.responseJSON.error;
                }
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
            }
        });
    });
    
    // Status Change Modal Handler - using event delegation
    $(document).on('change', '.status-switch', function() {
        currentSwitch = this;
        const userId = $(this).data('user-id');
        const userName = $(this).data('user-name');
        const currentStatus = $(this).data('current-status');
        const newStatus = $(this).is(':checked') ? 'active' : 'inactive';
        const newStatusText = newStatus === 'active' ? 'Active' : 'Inactive';
        const currentStatusText = currentStatus === 'active' ? 'Active' : 'Inactive';
        
        // Update modal content
        $('#statusUserName').text(userName);
        $('#statusChangeText').text(`Change status from ${currentStatusText} to ${newStatusText}`);
        $('#statusChangeValue').val(newStatus);
        $('#statusChangeForm').attr('action', '{{ url("admin/users") }}/' + userId + '/update-status');
        
        // Show modal
        const modal = new bootstrap.Modal(document.getElementById('statusChangeModal'));
        modal.show();
    });
    
    // Handle modal close - revert switch if cancelled
    $('#statusChangeModal').on('hidden.bs.modal', function() {
        if (currentSwitch) {
            // Revert to original state
            const currentStatus = $(currentSwitch).data('current-status');
            $(currentSwitch).prop('checked', currentStatus === 'active');
            currentSwitch = null;
        }
    });
    
    // Handle form submission - update current status attribute
    $('#statusChangeForm').on('submit', function(e) {
        e.preventDefault();
        
        const form = $(this);
        const formAction = form.attr('action');
        const formData = form.serialize();
        
        $.ajax({
            url: formAction,
            type: 'POST',
            data: formData,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                // Close modal
                $('#statusChangeModal').modal('hide');
                
                // Reload DataTable to reflect changes
                table.ajax.reload(null, false); // false = don't reset pagination
                
                // Show success toast
                if (response.message) {
                    $.toast({
                        heading: 'Success',
                        text: response.message,
                        icon: 'success',
                        position: 'top-right',
                        loader: true,
                        loaderBg: 'rgba(0,0,0,0.2)',
                        showHideTransition: 'fade',
                        hideAfter: 3000
                    });
                }
            },
            error: function(xhr) {
                $.toast({
                    heading: 'Error',
                    text: 'Error updating status. Please try again.',
                    icon: 'error',
                    position: 'top-right',
                    loader: true,
                    loaderBg: 'rgba(0,0,0,0.2)',
                    showHideTransition: 'fade',
                    hideAfter: 3000
                });
                // Revert switch if error
                if (currentSwitch) {
                    const currentStatus = $(currentSwitch).data('current-status');
                    $(currentSwitch).prop('checked', currentStatus === 'active');
                }
            }
        });
    });
    
    // Password Update Modal Handler - using event delegation
    $(document).on('click', '.change-password-btn', function(e) {
        e.preventDefault();
        const userId = $(this).data('user-id');
        const userName = $(this).data('user-name');
        
        $('#passwordUserName').text(userName);
        $('#passwordUpdateForm').attr('action', '{{ url("admin/users") }}/' + userId + '/update-password');
        $('#passwordUpdateForm')[0].reset();
        $('#new_password, #password_confirmation').removeClass('is-invalid');
        $('#password-error, #password-confirmation-error').text('');
        
        // Show the modal
        const passwordModal = new bootstrap.Modal(document.getElementById('passwordUpdateModal'));
        passwordModal.show();
    });
    
    // Handle password form submission
    $('#submitPasswordForm').on('click', function(e) {
        e.preventDefault();
        
        const form = $('#passwordUpdateForm');
        const formAction = form.attr('action');
        const formData = form.serialize();
        
        // Clear previous errors
        $('#new_password, #password_confirmation').removeClass('is-invalid');
        $('#password-error, #password-confirmation-error').text('');
        
        $.ajax({
            url: formAction,
            type: 'POST',
            data: formData,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                // Close modal
                $('#passwordUpdateModal').modal('hide');
                
                // Show success toast notification
                if (response.message) {
                    $.toast({
                        heading: 'Success',
                        text: response.message,
                        icon: 'success',
                        position: 'top-right',
                        loader: true,
                        loaderBg: 'rgba(0,0,0,0.2)',
                        showHideTransition: 'fade',
                        hideAfter: 3000
                    });
                }
            },
            error: function(xhr) {
                if (xhr.status === 422) {
                    const errors = xhr.responseJSON.errors;
                    if (errors.password) {
                        $('#new_password').addClass('is-invalid');
                        $('#password-error').text(errors.password[0]);
                    }
                    if (errors.password_confirmation) {
                        $('#password_confirmation').addClass('is-invalid');
                        $('#password-confirmation-error').text(errors.password_confirmation[0]);
                    }
                } else {
                    let errorMessage = 'Error updating password. Please try again.';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMessage = xhr.responseJSON.message;
                    }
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
                }
            }
        });
    });
    
    // Style DataTables elements
    $(".dataTables_length select").addClass('form-select form-select-sm');
    $(".dataTables_length label").addClass('form-label');
});
</script>
@endpush
@endsection
