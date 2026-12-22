@extends('layouts.admin')

@section('title', 'Subjects Management')

@push('styles')
    @include('admin.partials.datatable-styles')
@endpush

@section('content')
    <div class="container-fluid">
        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Subjects Management</h4>
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                            <li class="breadcrumb-item active">Subjects</li>
                        </ol>
                    </div>
                </div>
                <p class="text-muted">Manage subject information including code, name, description, and status.</p>
            </div>
        </div>
        <!-- end page title -->

        <!-- Create New Subject Button -->
        <div class="row mb-3">
            <div class="col-12">
                <a href="{{ route('admin.subjects.create') }}" class="btn btn-primary">
                    <i class="ri-add-line me-1"></i> Add New Subject
                </a>
            </div>
        </div>

        <!-- Subjects List -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="subjects-datatable"
                                class="table table-bordered table-striped table-hover mb-0 w-100">
                                <thead>
                                    <tr>
                                        <th>Image</th>
                                        <th>Code</th>
                                        <th>Name</th>
                                        <th>Description</th>
                                        <th>Status</th>
                                        <th width="150px">Actions</th>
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
    <div class="modal fade" id="deleteSubjectModal" tabindex="-1" aria-labelledby="deleteSubjectModalLabel"
        aria-hidden="true">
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
                        <h4 class="mb-2">Delete Subject</h4>
                        <p class="text-muted mb-4">Are you sure you want to delete this subject? This action cannot be
                            undone.</p>
                        <div class="alert alert-warning mb-0" role="alert">
                            <strong id="subjectItemName"></strong>
                        </div>
                    </div>
                </div>
                <div class="modal-footer justify-content-center border-top-0 pt-0">
                    <form id="deleteSubjectForm" method="POST" class="d-inline">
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

    @push('scripts')
        @include('admin.partials.datatable-scripts')
        <script>
            $(document).ready(function () {
                // Initialize DataTable
                var table = $('#subjects-datatable').DataTable({
                    "processing": true,
                    "serverSide": true,
                    "ajax": {
                        "url": "{{ route('admin.subjects.datatable') }}",
                        "type": "GET",
                        "error": function (xhr, error, thrown) {
                            console.error('DataTables error:', error);
                        }
                    },
                    "columns": [
                        { "data": "image", "orderable": false, "searchable": false },
                        { "data": "code", "name": "code" },
                        { "data": "name", "name": "name" },
                        { "data": "description", "name": "description" },
                        { "data": "is_active", "name": "is_active", "orderable": true, "searchable": false },
                        { "data": "actions", "orderable": false, "searchable": false }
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
                    },
                    "pageLength": 10,
                    "order": [[1, "asc"]], // Sort by Code ascending
                    "autoWidth": false,
                    "responsive": true
                });

                // Style DataTables elements
                setTimeout(function () {
                    $(".dataTables_length select").addClass('form-select form-select-sm');
                    $(".dataTables_length label").addClass('form-label');
                    $(".dataTables_filter input").addClass('form-control form-control-sm');
                    $(".dataTables_filter label").addClass('form-label');
                }, 100);

                // Delete Modal Handler using event delegation
                $(document).on('click', '[data-bs-target="#deleteSubjectModal"]', function () {
                    const subjectId = $(this).attr('data-subject-id');
                    const subjectName = $(this).attr('data-subject-name');

                    $('#subjectItemName').text(subjectName);
                    $('#deleteSubjectForm').attr('action', '{{ url("admin/subjects") }}/' + subjectId);
                });

                // Handle delete form submission with AJAX for better UX
                $('#deleteSubjectForm').on('submit', function (e) {
                    e.preventDefault();
                    const form = $(this);
                    const actionUrl = form.attr('action');

                    $.ajax({
                        url: actionUrl,
                        type: 'POST',
                        data: form.serialize(),
                        success: function (response) {
                            $('#deleteSubjectModal').modal('hide');
                            table.ajax.reload(null, false); // false to stay on current page

                            // Show success message using toast if available, otherwise reload or show alert
                            if (typeof $.toast !== 'undefined') {
                                $.toast({
                                    heading: 'Success',
                                    text: 'Subject deleted successfully',
                                    icon: 'success',
                                    position: 'top-right'
                                });
                            } else {
                                // Fallback to page refresh if toast not available (though it should be)
                                location.reload();
                            }
                        },
                        error: function (xhr) {
                            alert('Error deleting subject. Please try again.');
                        }
                    });
                });
            });
        </script>
    @endpush
@endsection