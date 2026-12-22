@extends('layouts.admin')

@section('title', 'Social Links Management')

@section('content')
<div class="container-fluid">
    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Social Links Management</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                        <li class="breadcrumb-item"><a href="javascript: void(0);">Settings</a></li>
                        <li class="breadcrumb-item active">Social Links</li>
                    </ol>
                </div>
            </div>
            <p class="text-muted">Manage social media links displayed in the top address bar. Only active links will be displayed on the frontend.</p>
        </div>
    </div>
    <!-- end page title -->

    <!-- Create New Social Link Button -->
    <div class="row mb-3">
        <div class="col-12">
            <a href="{{ route('admin.social-links.create') }}" class="btn btn-primary">
                <i class="ri-add-line me-1"></i> Add New Social Link
            </a>
        </div>
    </div>

    <!-- Social Links List -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Order</th>
                                    <th>Platform</th>
                                    <th>Name</th>
                                    <th>URL</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($socialLinks as $link)
                                    <tr>
                                        <td>{{ $link->order }}</td>
                                        <td>
                                            <span class="badge bg-primary">{{ ucfirst($link->platform) }}</span>
                                        </td>
                                        <td>
                                            <div class="fw-semibold">{{ $link->name }}</div>
                                        </td>
                                        <td>
                                            <a href="{{ $link->url }}" target="_blank" class="text-primary">
                                                {{ Str::limit($link->url, 40) }}
                                            </a>
                                        </td>
                                        <td>
                                            <span class="badge {{ $link->is_active ? 'bg-success' : 'bg-secondary' }}">
                                                {{ $link->is_active ? 'Active' : 'Inactive' }}
                                            </span>
                                        </td>
                                        <td>
                                            <a href="{{ route('admin.social-links.edit', $link) }}" class="btn btn-sm btn-primary me-1">
                                                <i class="ri-edit-line"></i> Edit
                                            </a>
                                            <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deleteLinkModal" data-link-id="{{ $link->id }}" data-link-name="{{ $link->name }}">
                                                <i class="ri-delete-bin-line"></i> Delete
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted">
                                            No social links found. <a href="{{ route('admin.social-links.create') }}">Add your first social link!</a>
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
<div class="modal fade" id="deleteLinkModal" tabindex="-1" aria-labelledby="deleteLinkModalLabel" aria-hidden="true">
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
                    <h4 class="mb-2">Delete Social Link</h4>
                    <p class="text-muted mb-4">Are you sure you want to delete this social link? This action cannot be undone.</p>
                    <div class="alert alert-warning mb-0" role="alert">
                        <strong id="linkItemName"></strong>
                    </div>
                </div>
            </div>
            <div class="modal-footer justify-content-center border-top-0 pt-0">
                <form id="deleteLinkForm" method="POST" class="d-inline">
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
    const deleteModal = document.getElementById('deleteLinkModal');
    const deleteForm = document.getElementById('deleteLinkForm');
    const linkItemName = document.getElementById('linkItemName');
    
    if (deleteModal) {
        deleteModal.addEventListener('show.bs.modal', function(event) {
            const button = event.relatedTarget;
            const linkId = button.getAttribute('data-link-id');
            const linkName = button.getAttribute('data-link-name');
            
            linkItemName.textContent = linkName;
            deleteForm.action = '{{ url("admin/social-links") }}/' + linkId;
        });
    }
});
</script>
@endpush
@endsection

