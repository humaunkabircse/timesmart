@extends('layouts.admin')

@section('title', 'Advertisement Management')

@section('content')
<div class="container-fluid">
    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Advertisement Management</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                        <li class="breadcrumb-item"><a href="javascript: void(0);">Content</a></li>
                        <li class="breadcrumb-item active">Advertisements</li>
                    </ol>
                </div>
            </div>
            <p class="text-muted">Manage popup advertisements for your home page. Only active advertisements will be displayed on the frontend.</p>
        </div>
    </div>
    <!-- end page title -->

    <!-- Create New Advertisement Button -->
    <div class="row mb-3">
        <div class="col-12">
            <a href="{{ route('admin.advertisements.create') }}" class="btn btn-primary">
                <i class="ri-add-line me-1"></i> Create New Advertisement
            </a>
        </div>
    </div>

    <!-- Advertisements List -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Title</th>
                                    <th>Type</th>
                                    <th>Preview</th>
                                    <th>Status</th>
                                    <th>Duration</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($advertisements as $ad)
                                    <tr>
                                        <td>
                                            <div class="fw-semibold">
                                                {{ $ad->title ?: 'No Title' }}
                                            </div>
                                            @if($ad->text)
                                                <div class="text-muted small">
                                                    {{ Str::limit($ad->text, 50) }}
                                                </div>
                                            @endif
                                        </td>
                                        <td>
                                            @if($ad->image && $ad->text)
                                                <span class="badge bg-info">Image + Text</span>
                                            @elseif($ad->image)
                                                <span class="badge bg-primary">Image Only</span>
                                            @elseif($ad->text)
                                                <span class="badge bg-secondary">Text Only</span>
                                            @else
                                                <span class="badge bg-light text-dark">Empty</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($ad->image_url)
                                                <img
                                                    src="{{ $ad->image_url }}"
                                                    alt="Advertisement preview"
                                                    class="img-thumbnail"
                                                    style="max-height: 60px; max-width: 120px; object-fit: cover;"
                                                />
                                            @else
                                                <span class="text-muted">No image</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge {{ $ad->is_active ? 'bg-success' : 'bg-secondary' }}">
                                                {{ $ad->is_active ? 'Active' : 'Inactive' }}
                                            </span>
                                        </td>
                                        <td>
                                            {{ $ad->display_duration ? ($ad->display_duration / 1000) . 's' : 'N/A' }}
                                        </td>
                                        <td>
                                            <a href="{{ route('admin.advertisements.edit', $ad) }}" class="btn btn-sm btn-primary me-1">
                                                <i class="ri-edit-line"></i> Edit
                                            </a>
                                            <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deleteAdModal" data-ad-id="{{ $ad->id }}" data-ad-title="{{ $ad->title ?: 'Untitled Advertisement' }}">
                                                <i class="ri-delete-bin-line"></i> Delete
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted">
                                            No advertisements found. <a href="{{ route('admin.advertisements.create') }}">Create your first advertisement!</a>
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
<div class="modal fade" id="deleteAdModal" tabindex="-1" aria-labelledby="deleteAdModalLabel" aria-hidden="true">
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
                    <h4 class="mb-2">Delete Advertisement</h4>
                    <p class="text-muted mb-4">Are you sure you want to delete this advertisement? This action cannot be undone.</p>
                    <div class="alert alert-warning mb-0" role="alert">
                        <strong id="adItemTitle"></strong>
                    </div>
                </div>
            </div>
            <div class="modal-footer justify-content-center border-top-0 pt-0">
                <form id="deleteAdForm" method="POST" class="d-inline">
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
    const deleteModal = document.getElementById('deleteAdModal');
    const deleteForm = document.getElementById('deleteAdForm');
    const adItemTitle = document.getElementById('adItemTitle');
    
    if (deleteModal) {
        deleteModal.addEventListener('show.bs.modal', function(event) {
            const button = event.relatedTarget;
            const adId = button.getAttribute('data-ad-id');
            const adTitle = button.getAttribute('data-ad-title');
            
            adItemTitle.textContent = adTitle;
            deleteForm.action = '{{ url("admin/advertisements") }}/' + adId;
        });
    }
});
</script>
@endpush
@endsection

