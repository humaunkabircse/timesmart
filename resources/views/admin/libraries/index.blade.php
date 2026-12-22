@extends('layouts.admin')

@section('title', 'Libraries Management')

@section('content')
<div class="container-fluid">
    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Libraries Management</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                        <li class="breadcrumb-item active">Libraries</li>
                    </ol>
                </div>
            </div>
            <p class="text-muted">Manage library information including name, contact, location, district, and thana.</p>
        </div>
    </div>
    <!-- end page title -->

    <!-- Create New Library Button -->
    <div class="row mb-3">
        <div class="col-12">
            <a href="{{ route('admin.libraries.create') }}" class="btn btn-primary">
                <i class="ri-add-line me-1"></i> Add New Library
            </a>
        </div>
    </div>

    <!-- Libraries List -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Contact</th>
                                    <th>Location Address</th>
                                    <th>District</th>
                                    <th>Thana</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($libraries as $library)
                                    <tr>
                                        <td>
                                            <div class="fw-semibold">{{ $library->name }}</div>
                                        </td>
                                        <td>
                                            <div class="text-truncate" style="max-width: 200px;" title="{{ $library->contact }}">
                                                {{ $library->contact ?? 'N/A' }}
                                            </div>
                                        </td>
                                        <td>
                                            <div class="text-truncate" style="max-width: 250px;" title="{{ $library->location_address }}">
                                                {{ $library->location_address ?? 'N/A' }}
                                            </div>
                                        </td>
                                        <td>
                                            {{ $library->district->name ?? 'N/A' }}
                                        </td>
                                        <td>
                                            {{ $library->thana->name ?? 'N/A' }}
                                        </td>
                                        <td>
                                            <span class="badge {{ $library->is_active ? 'bg-success' : 'bg-secondary' }}">
                                                {{ $library->is_active ? 'Active' : 'Inactive' }}
                                            </span>
                                        </td>
                                        <td>
                                            <a href="{{ route('admin.libraries.edit', $library) }}" class="btn btn-sm btn-primary me-1">
                                                <i class="ri-edit-line"></i> Edit
                                            </a>
                                            <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deleteLibraryModal" data-library-id="{{ $library->id }}" data-library-name="{{ $library->name }}">
                                                <i class="ri-delete-bin-line"></i> Delete
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-muted">
                                            No libraries found. <a href="{{ route('admin.libraries.create') }}">Add your first library!</a>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteLibraryModal" tabindex="-1" aria-labelledby="deleteLibraryModalLabel" aria-hidden="true">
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
                    <h4 class="mb-2">Delete Library</h4>
                    <p class="text-muted mb-4">Are you sure you want to delete this library? This action cannot be undone.</p>
                    <div class="alert alert-warning mb-0" role="alert">
                        <strong id="libraryItemName"></strong>
                    </div>
                </div>
            </div>
            <div class="modal-footer justify-content-center border-top-0 pt-0">
                <form id="deleteLibraryForm" method="POST" class="d-inline">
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
<script>
document.addEventListener('DOMContentLoaded', function() {
    const deleteModal = document.getElementById('deleteLibraryModal');
    const deleteForm = document.getElementById('deleteLibraryForm');
    const libraryItemName = document.getElementById('libraryItemName');
    
    if (deleteModal) {
        deleteModal.addEventListener('show.bs.modal', function(event) {
            const button = event.relatedTarget;
            const libraryId = button.getAttribute('data-library-id');
            const libraryName = button.getAttribute('data-library-name');
            
            libraryItemName.textContent = libraryName;
            deleteForm.action = '{{ url("admin/libraries") }}/' + libraryId;
        });
    }
});
</script>
@endpush
@endsection
