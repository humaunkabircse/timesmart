@extends('layouts.admin')

@section('title', 'Marquee Management')

@section('content')
<div class="container-fluid">
    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Marquee Management</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                        <li class="breadcrumb-item"><a href="javascript: void(0);">Content</a></li>
                        <li class="breadcrumb-item active">Marquee</li>
                    </ol>
                </div>
            </div>
            <p class="text-muted">Manage marquee items displayed on the homepage. Only active items will be displayed on the frontend.</p>
        </div>
    </div>
    <!-- end page title -->

    <!-- Create New Marquee Button -->
    <div class="row mb-3">
        <div class="col-12">
            <a href="{{ route('admin.marquees.create') }}" class="btn btn-primary">
                <i class="ri-add-line me-1"></i> Create New Marquee Item
            </a>
        </div>
    </div>

    <!-- Marquee Items List -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Order</th>
                                    <th>Text</th>
                                    <th>Link</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($marquees as $marquee)
                                    <tr>
                                        <td>{{ $marquee->order }}</td>
                                        <td>
                                            <div class="fw-semibold">
                                                {{ Str::limit($marquee->text, 80) }}
                                            </div>
                                        </td>
                                        <td>
                                            @if($marquee->link)
                                                <a href="{{ $marquee->link }}" target="_blank" class="text-primary">
                                                    {{ Str::limit($marquee->link, 40) }}
                                                    <i class="ri-external-link-line"></i>
                                                </a>
                                            @else
                                                <span class="text-muted">No link</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge {{ $marquee->is_active ? 'bg-success' : 'bg-secondary' }}">
                                                {{ $marquee->is_active ? 'Active' : 'Inactive' }}
                                            </span>
                                        </td>
                                        <td>
                                            <a href="{{ route('admin.marquees.edit', $marquee) }}" class="btn btn-sm btn-primary me-1">
                                                <i class="ri-edit-line"></i> Edit
                                            </a>
                                            <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deleteMarqueeModal" data-marquee-id="{{ $marquee->id }}" data-marquee-text="{{ Str::limit($marquee->text, 50) }}">
                                                <i class="ri-delete-bin-line"></i> Delete
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted">
                                            No marquee items found. <a href="{{ route('admin.marquees.create') }}">Create your first marquee item!</a>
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
<div class="modal fade" id="deleteMarqueeModal" tabindex="-1" aria-labelledby="deleteMarqueeModalLabel" aria-hidden="true">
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
                    <h4 class="mb-2">Delete Marquee Item</h4>
                    <p class="text-muted mb-4">Are you sure you want to delete this marquee item? This action cannot be undone.</p>
                    <div class="alert alert-warning mb-0" role="alert">
                        <strong id="marqueeItemText"></strong>
                    </div>
                </div>
            </div>
            <div class="modal-footer justify-content-center border-top-0 pt-0">
                <form id="deleteMarqueeForm" method="POST" class="d-inline">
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
    const deleteModal = document.getElementById('deleteMarqueeModal');
    const deleteForm = document.getElementById('deleteMarqueeForm');
    const marqueeItemText = document.getElementById('marqueeItemText');
    
    if (deleteModal) {
        deleteModal.addEventListener('show.bs.modal', function(event) {
            const button = event.relatedTarget;
            const marqueeId = button.getAttribute('data-marquee-id');
            const marqueeText = button.getAttribute('data-marquee-text');
            
            marqueeItemText.textContent = marqueeText;
            deleteForm.action = '{{ url("admin/marquees") }}/' + marqueeId;
        });
    }
});
</script>
@endpush
@endsection

