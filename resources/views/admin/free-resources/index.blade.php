@extends('layouts.admin')

@section('title', 'Free Resources Management')

@php
use Illuminate\Support\Facades\Storage;
@endphp

@section('content')
<div class="container-fluid">
    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Free Resources Management</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                        <li class="breadcrumb-item"><a href="javascript: void(0);">Content</a></li>
                        <li class="breadcrumb-item active">Free Resources</li>
                    </ol>
                </div>
            </div>
            <p class="text-muted">Manage free resources (YouTube videos, PDFs, images, audio, and video files) for your free resources section. Only active resources will be displayed on the frontend.</p>
        </div>
    </div>
    <!-- end page title -->

    <!-- Create New Resource Button -->
    <div class="row mb-3">
        <div class="col-12">
            <a href="{{ route('admin.free-resources.create') }}" class="btn btn-primary">
                <i class="ri-add-line me-1"></i> Add New Resource
            </a>
        </div>
    </div>

    <!-- Resources List -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Title</th>
                                    <th>Description</th>
                                    <th>Items</th>
                                    <th>Thumbnail</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($freeResources as $resource)
                                    <tr>
                                        <td>
                                            <div class="fw-semibold">
                                                {{ $resource->title }}
                                            </div>
                                        </td>
                                        <td>
                                            @if($resource->description)
                                                <div class="text-muted small">
                                                    {{ Str::limit($resource->description, 80) }}
                                                </div>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge bg-info">{{ $resource->items()->count() }} item(s)</span>
                                        </td>
                                        <td>
                                            @if($resource->thumbnail_image)
                                                <img src="{{ Storage::url($resource->thumbnail_image) }}" alt="Thumbnail" class="img-thumbnail" style="max-width: 80px; max-height: 60px;">
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge {{ $resource->is_active ? 'bg-success' : 'bg-secondary' }}">
                                                {{ $resource->is_active ? 'Active' : 'Inactive' }}
                                            </span>
                                        </td>
                                        <td>
                                            <a href="{{ route('admin.free-resources.edit', $resource) }}" class="btn btn-sm btn-primary me-1">
                                                <i class="ri-edit-line"></i> Edit
                                            </a>
                                            <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deleteResourceModal" data-resource-id="{{ $resource->id }}" data-resource-title="{{ $resource->title }}">
                                                <i class="ri-delete-bin-line"></i> Delete
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted">
                                            No free resources found. <a href="{{ route('admin.free-resources.create') }}">Add your first resource!</a>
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
<div class="modal fade" id="deleteResourceModal" tabindex="-1" aria-labelledby="deleteResourceModalLabel" aria-hidden="true">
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
                    <h4 class="mb-2">Delete Free Resource</h4>
                    <p class="text-muted mb-4">Are you sure you want to delete this resource? This action cannot be undone.</p>
                    <div class="alert alert-warning mb-0" role="alert">
                        <strong id="resourceItemTitle"></strong>
                    </div>
                </div>
            </div>
            <div class="modal-footer justify-content-center border-top-0 pt-0">
                <form id="deleteResourceForm" method="POST" class="d-inline">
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
    const deleteModal = document.getElementById('deleteResourceModal');
    const deleteForm = document.getElementById('deleteResourceForm');
    const resourceItemTitle = document.getElementById('resourceItemTitle');
    
    if (deleteModal) {
        deleteModal.addEventListener('show.bs.modal', function(event) {
            const button = event.relatedTarget;
            const resourceId = button.getAttribute('data-resource-id');
            const resourceTitle = button.getAttribute('data-resource-title');
            
            resourceItemTitle.textContent = resourceTitle;
            deleteForm.action = '{{ url("admin/free-resources") }}/' + resourceId;
        });
    }
});
</script>
@endpush
@endsection

