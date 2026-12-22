@extends('layouts.admin')

@section('title', 'Question Bank Categories')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Question Bank Categories</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                        <li class="breadcrumb-item active">Question Bank Categories</li>
                    </ol>
                </div>
            </div>
            <p class="text-muted">Manage question bank categories.</p>
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-12">
            <a href="{{ route('admin.question-bank-categories.create') }}" class="btn btn-primary">
                <i class="ri-add-line me-1"></i> Add New Category
            </a>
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
                                    <th>Name</th>
                                    <th>Slug</th>
                                    <th>Description</th>
                                    <th>Order</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($categories as $category)
                                    <tr>
                                        <td>
                                            <div class="fw-semibold">{{ $category->name }}</div>
                                        </td>
                                        <td>
                                            <code>{{ $category->slug }}</code>
                                        </td>
                                        <td>
                                            <div class="text-truncate" style="max-width: 300px;" title="{{ $category->description }}">
                                                {{ $category->description ?? 'N/A' }}
                                            </div>
                                        </td>
                                        <td>{{ $category->order }}</td>
                                        <td>
                                            <span class="badge {{ $category->is_active ? 'bg-success' : 'bg-secondary' }}">
                                                {{ $category->is_active ? 'Active' : 'Inactive' }}
                                            </span>
                                        </td>
                                        <td>
                                            <a href="{{ route('admin.question-bank-categories.edit', $category) }}" class="btn btn-sm btn-primary me-1">
                                                <i class="ri-edit-line"></i> Edit
                                            </a>
                                            <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deleteCategoryModal" data-category-id="{{ $category->id }}" data-category-name="{{ $category->name }}">
                                                <i class="ri-delete-bin-line"></i> Delete
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted">
                                            No categories found. <a href="{{ route('admin.question-bank-categories.create') }}">Add your first category!</a>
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
<div class="modal fade" id="deleteCategoryModal" tabindex="-1" aria-labelledby="deleteCategoryModalLabel" aria-hidden="true">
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
                    <h4 class="mb-2">Delete Category</h4>
                    <p class="text-muted mb-4">Are you sure you want to delete this category? This action cannot be undone.</p>
                    <div class="alert alert-warning mb-0" role="alert">
                        <strong id="categoryItemName"></strong>
                    </div>
                </div>
            </div>
            <div class="modal-footer justify-content-center border-top-0 pt-0">
                <form id="deleteCategoryForm" method="POST" class="d-inline">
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
    const deleteModal = document.getElementById('deleteCategoryModal');
    const deleteForm = document.getElementById('deleteCategoryForm');
    const categoryItemName = document.getElementById('categoryItemName');
    
    if (deleteModal) {
        deleteModal.addEventListener('show.bs.modal', function(event) {
            const button = event.relatedTarget;
            const categoryId = button.getAttribute('data-category-id');
            const categoryName = button.getAttribute('data-category-name');
            
            categoryItemName.textContent = categoryName;
            deleteForm.action = '{{ url("admin/question-bank-categories") }}/' + categoryId;
        });
    }
});
</script>
@endpush
@endsection
