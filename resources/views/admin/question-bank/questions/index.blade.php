@extends('layouts.admin')

@section('title', 'Question Bank Questions')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Question Bank Questions</h4>
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                            <li class="breadcrumb-item active">Question Bank Questions</li>
                        </ol>
                    </div>
                </div>
                <p class="text-muted">Manage question bank questions.</p>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-12">
                <a href="{{ route('admin.question-bank-questions.create') }}" class="btn btn-primary">
                    <i class="ri-add-line me-1"></i> Add New Question
                </a>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <h4 class="card-title mb-0">All Questions</h4>
                        </div>
                    </div>
                    <div class="card-body">
                        <!-- Filters -->
                        <div class="row mb-3">
                            <div class="col-md-2">
                                <label for="filter_category_id" class="form-label">Category</label>
                                <select id="filter_category_id" class="form-select">
                                    <option value="">All Categories</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label for="filter_subject_id" class="form-label">Subject</label>
                                <select id="filter_subject_id" class="form-select">
                                    <option value="">All Subjects</option>
                                    @foreach($subjects as $subject)
                                        <option value="{{ $subject->id }}">[{{ $subject->code }}] {{ $subject->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label for="filter_year" class="form-label">Year</label>
                                <select id="filter_year" class="form-select">
                                    <option value="">All Years</option>
                                    @foreach($years as $year)
                                        <option value="{{ $year }}">{{ $year }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label for="filter_file_type" class="form-label">File Type</label>
                                <select id="filter_file_type" class="form-select">
                                    <option value="">All Types</option>
                                    <option value="pdf">PDF</option>
                                    <option value="image">Image</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label for="filter_is_active" class="form-label">Status</label>
                                <select id="filter_is_active" class="form-select">
                                    <option value="">All Status</option>
                                    <option value="1">Active</option>
                                    <option value="0">Inactive</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label for="filter_is_downloadable" class="form-label">Downloadable</label>
                                <select id="filter_is_downloadable" class="form-select">
                                    <option value="">All</option>
                                    <option value="1">Yes</option>
                                    <option value="0">No</option>
                                </select>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-12">
                                <button type="button" id="resetFilters" class="btn btn-secondary btn-sm">
                                    <i class="ri-refresh-line me-1"></i> Reset Filters
                                </button>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table id="questions-datatable" class="table table-bordered table-striped w-100">
                                <thead>
                                    <tr>
                                        <th>Category</th>
                                        <th>Subject</th>
                                        <th>Year</th>
                                        <th>File Type</th>
                                        <th>File</th>
                                        <th>Status</th>
                                        <th>Downloadable</th>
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
    <div class="modal fade" id="deleteQuestionModal" tabindex="-1" aria-labelledby="deleteQuestionModalLabel"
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
                        <h4 class="mb-2">Delete Question</h4>
                        <p class="text-muted mb-4">Are you sure you want to delete this question? This action cannot be
                            undone.</p>
                        <div class="alert alert-warning mb-0" role="alert">
                            <strong id="questionItemInfo"></strong>
                        </div>
                    </div>
                </div>
                <div class="modal-footer justify-content-center border-top-0 pt-0">
                    <form id="deleteQuestionForm" method="POST" class="d-inline">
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
        <link href="{{ asset('admin-assets/css/vendor/dataTables.bootstrap5.min.css') }}" rel="stylesheet" type="text/css" />
        <link href="{{ asset('admin-assets/css/vendor/responsive.bootstrap5.min.css') }}" rel="stylesheet" type="text/css" />
        <link href="{{ asset('admin-assets/css/vendor/select2.min.css') }}" rel="stylesheet" type="text/css" />
        <style>
            #questions-datatable td {
                position: relative;
                padding: 0.5rem 0.75rem !important;
            }

            #questions-datatable .btn {
                position: relative;
                z-index: 10;
                pointer-events: auto;
                margin: 0;
                padding: 0.25rem 0.5rem;
            }

            #questions-datatable thead th {
                padding: 0.75rem 0.75rem !important;
            }

            #questions-datatable td:last-child {
                white-space: nowrap;
                display: table-cell !important;
                visibility: visible !important;
                opacity: 1 !important;
                padding: 0.5rem 0.5rem !important;
            }

            #questions-datatable thead th:last-child {
                display: table-cell !important;
                visibility: visible !important;
                padding: 0.75rem 0.5rem !important;
            }
        </style>
    @endpush

    @push('scripts')
        <script src="{{ asset('admin-assets/js/vendor/jquery.dataTables.min.js') }}"></script>
        <script src="{{ asset('admin-assets/js/vendor/dataTables.bootstrap5.min.js') }}"></script>
        <script src="{{ asset('admin-assets/js/vendor/dataTables.responsive.min.js') }}"></script>
        <script src="{{ asset('admin-assets/js/vendor/responsive.bootstrap5.min.js') }}"></script>
        <script src="{{ asset('admin-assets/js/vendor/select2.min.js') }}"></script>
        <script>
            $(document).ready(function () {
                // Initialize Select2 for Subject Filter
                $('#filter_subject_id').select2({
                    placeholder: "All Subjects",
                    allowClear: true
                });

                // Initialize DataTable with server-side processing first
                var table = $('#questions-datatable').DataTable({
                    "processing": true,
                    "serverSide": true,
                    "ajax": {
                        "url": "{{ route('admin.question-bank-questions.datatable') }}",
                        "type": "GET",
                        "data": function (d) {
                            d.filter_category_id = $('#filter_category_id').val();
                            d.filter_subject_id = $('#filter_subject_id').val();
                            d.filter_year = $('#filter_year').val();
                            d.filter_file_type = $('#filter_file_type').val();
                            d.filter_is_active = $('#filter_is_active').val();
                            d.filter_is_downloadable = $('#filter_is_downloadable').val();
                        },
                        "dataSrc": function (json) {
                            if (json.error) {
                                console.error('Server Error:', json.error);
                                alert('Error: ' + json.error);
                            }
                            return json.data || [];
                        },
                        "error": function (xhr, error, thrown) {
                            console.error('DataTables error:', error);
                            console.error('XHR Status:', xhr.status);
                            console.error('XHR Response:', xhr.responseText);
                            if (xhr.status === 500) {
                                alert('An error occurred while loading data. Please check the console for details.');
                            } else if (xhr.status === 404) {
                                alert('The datatable endpoint was not found. Please check the route.');
                            }
                        }
                    },
                    "columns": [
                        { "data": "category", "name": "category", "orderable": false },
                        { "data": "subject", "name": "subject", "orderable": false },
                        { "data": "year", "name": "year", "orderable": true },
                        { "data": "file_type_badge", "name": "file_type", "orderable": true, "searchable": false },
                        { "data": "file", "name": "file", "orderable": false, "searchable": false },
                        { "data": "status", "name": "status", "orderable": true, "searchable": false },
                        { "data": "is_downloadable", "name": "is_downloadable", "orderable": true, "searchable": false },
                        {
                            "data": "actions",
                            "name": "actions",
                            "orderable": false,
                            "searchable": false,
                            "defaultContent": "",
                            "render": function (data, type, row) {
                                if (type === 'display') {
                                    return data ? data : '';
                                }
                                return data ? data : '';
                            }
                        }
                    ],
                    "order": [[2, "desc"]], // Default order by year descending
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
                    "pageLength": 15,
                    "lengthMenu": [[10, 15, 25, 50, 100], [10, 15, 25, 50, 100]]
                });

                // Reload DataTable when filters change
                $('#filter_category_id, #filter_subject_id, #filter_year, #filter_file_type, #filter_is_active, #filter_is_downloadable').on('change', function () {
                    table.ajax.reload();
                });

                // Reset filters
                $('#resetFilters').on('click', function () {
                    $('#filter_category_id').val('').trigger('change');
                    $('#filter_subject_id').val('').trigger('change');
                    $('#filter_year').val('');
                    $('#filter_file_type').val('');
                    $('#filter_is_active').val('');
                    $('#filter_is_downloadable').val('');
                    table.ajax.reload();
                });

                // Delete modal handler
                const deleteModal = document.getElementById('deleteQuestionModal');
                const deleteForm = document.getElementById('deleteQuestionForm');
                const questionItemInfo = document.getElementById('questionItemInfo');

                if (deleteModal) {
                    deleteModal.addEventListener('show.bs.modal', function (event) {
                        const button = event.relatedTarget;
                        const questionId = button.getAttribute('data-question-id');
                        const questionInfo = button.getAttribute('data-question-info');

                        questionItemInfo.textContent = questionInfo;
                        deleteForm.action = '{{ url("admin/question-bank-questions") }}/' + questionId;
                    });
                }
            });
        </script>
    @endpush
@endsection