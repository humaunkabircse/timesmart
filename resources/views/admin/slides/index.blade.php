@extends('layouts.admin')

@section('title', 'Homepage Slider Management')

@section('content')
<div class="container-fluid">
    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Homepage Slider Management</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                        <li class="breadcrumb-item"><a href="javascript: void(0);">Content</a></li>
                        <li class="breadcrumb-item active">Homepage Slider</li>
                    </ol>
                </div>
            </div>
            <p class="text-muted">Manage slides for your homepage hero slider. Only active slides will be displayed on the frontend.</p>
        </div>
    </div>
    <!-- end page title -->

    <!-- Create New Slide Button -->
    <div class="row mb-3">
        <div class="col-12">
            <a href="{{ route('admin.slides.create') }}" class="btn btn-primary">
                <i class="ri-add-line me-1"></i> Create New Slide
            </a>
        </div>
    </div>

    <!-- Slides List -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="slides-datatable" class="table table-bordered table-striped datatable-table w-100">
                            <thead>
                                <tr>
                                    <th>Order</th>
                                    <th>Title</th>
                                    <th>Preview</th>
                                    <th>Status</th>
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
<div class="modal fade" id="deleteSlideModal" tabindex="-1" aria-labelledby="deleteSlideModalLabel" aria-hidden="true">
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
                    <h4 class="mb-2">Delete Slide</h4>
                    <p class="text-muted mb-4">Are you sure you want to delete this slide? This action cannot be undone.</p>
                    <div class="alert alert-warning mb-0" role="alert">
                        <strong id="slideItemTitle"></strong>
                    </div>
                </div>
            </div>
            <div class="modal-footer justify-content-center border-top-0 pt-0">
                <form id="deleteSlideForm" method="POST" class="d-inline">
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

@push('styles')
@include('admin.partials.datatable-styles')
<style>
    #slides-datatable td:last-child,
    #slides-datatable td:nth-child(5) {
        white-space: nowrap;
        display: table-cell !important;
        visibility: visible !important;
        opacity: 1 !important;
        padding: 0.5rem 0.5rem !important;
    }
    #slides-datatable thead th:last-child,
    #slides-datatable thead th:nth-child(5) {
        display: table-cell !important;
        visibility: visible !important;
        padding: 0.75rem 0.5rem !important;
    }
</style>
@endpush

@push('scripts')
@include('admin.partials.datatable-scripts')
<script>
$(document).ready(function() {
    var table = $('#slides-datatable').DataTable({
        "processing": true,
        "serverSide": true,
        "ajax": {
            "url": "{{ route('admin.slides.datatable') }}",
            "type": "GET",
            "error": function(xhr, error, thrown) {
                console.error('DataTables error:', error);
            }
        },
        "columns": [
            { "data": "order", "name": "order" },
            { "data": "title", "name": "title", "orderable": true, "searchable": false },
            { "data": "preview", "name": "preview", "orderable": false, "searchable": false },
            { "data": "status", "name": "status", "orderable": true, "searchable": false },
            { 
                "data": "actions", 
                "name": "actions", 
                "orderable": false, 
                "searchable": false,
                "defaultContent": "",
                "render": function(data, type, row) {
                    return data || '';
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
            var api = this.api();
            var column = api.column(4);
            column.visible(true);
            setTimeout(function() {
                api.rows().every(function() {
                    var row = this.node();
                    var actionsCell = $(row).find('td:eq(4)');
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
                $('#slides-datatable thead th:eq(4)').css({
                    'display': 'table-cell !important',
                    'visibility': 'visible !important'
                });
            }, 100);
        },
        "pageLength": 10,
        "order": [[0, "asc"]],
        "columnDefs": [
            { "orderable": true, "targets": [0, 1, 3] },
            { 
                "orderable": false, 
                "targets": [2, 4],
                "width": "150px",
                "className": "text-center"
            }
        ],
        "autoWidth": false,
        "responsive": false
    });
    
    // Delete Modal Handler
    $(document).on('click', '.delete-slide-btn', function(e) {
        e.preventDefault();
        const slideId = $(this).data('slide-id');
        const slideTitle = $(this).data('slide-title');
        
        $('#slideItemTitle').text(slideTitle);
        $('#deleteSlideForm').attr('action', '{{ url("admin/slides") }}/' + slideId);
        
        const deleteModal = new bootstrap.Modal(document.getElementById('deleteSlideModal'));
        deleteModal.show();
    });
    
    // Handle delete form submission with AJAX
    $('#deleteSlideForm').on('submit', function(e) {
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
                $('#deleteSlideModal').modal('hide');
                table.ajax.reload(null, false);
                $.toast({
                    heading: 'Success',
                    text: 'Slide deleted successfully.',
                    icon: 'success',
                    position: 'top-right',
                    loader: true,
                    loaderBg: 'rgba(0,0,0,0.2)',
                    showHideTransition: 'fade',
                    hideAfter: 3000
                });
            },
            error: function(xhr) {
                let errorMessage = 'Error deleting slide. Please try again.';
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
        });
    });
    
    $(".dataTables_length select").addClass('form-select form-select-sm');
    $(".dataTables_length label").addClass('form-label');
});
</script>
@endpush
@endsection
