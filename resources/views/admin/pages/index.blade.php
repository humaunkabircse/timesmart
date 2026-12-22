@extends('layouts.admin')

@section('title', 'Pages Management')

@section('content')
<div class="container-fluid">
    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Pages Management</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                        <li class="breadcrumb-item"><a href="javascript: void(0);">Content</a></li>
                        <li class="breadcrumb-item active">Pages</li>
                    </ol>
                </div>
            </div>
            <p class="text-muted">Manage static pages for your website. Pages marked to show in footer will appear in the footer menu. Fixed pages (Terms & Conditions, Privacy Policy, Refund Policy) have fixed URLs and cannot be deleted.</p>
        </div>
    </div>
    <!-- end page title -->

    <!-- Create New Page Button -->
    <div class="row mb-3">
        <div class="col-12">
            <a href="{{ route('admin.pages.create') }}" class="btn btn-primary">
                <i class="ri-add-line me-1"></i> Add New Dynamic Page
            </a>
        </div>
    </div>

    <!-- Fixed Pages Section -->
    @if($fixedPages->count() > 0)
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="card-title mb-0">
                        <i class="ri-lock-line me-1"></i> Fixed Pages
                    </h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Order</th>
                                    <th>Title</th>
                                    <th>Slug</th>
                                    <th>Status</th>
                                    <th>Show in Footer</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($fixedPages as $page)
                                    <tr>
                                        <td>{{ $page->order }}</td>
                                        <td>
                                            <div class="fw-semibold">
                                                {{ $page->title }}
                                                <span class="badge bg-warning ms-2">Fixed</span>
                                            </div>
                                        </td>
                                        <td>
                                            <code class="text-primary">/{{ $page->slug }}</code>
                                        </td>
                                        <td>
                                            <span class="badge {{ $page->is_active ? 'bg-success' : 'bg-secondary' }}">
                                                {{ $page->is_active ? 'Active' : 'Inactive' }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge {{ $page->show_in_footer ? 'bg-info' : 'bg-secondary' }}">
                                                {{ $page->show_in_footer ? 'Yes' : 'No' }}
                                            </span>
                                        </td>
                                        <td>
                                            <a href="{{ route('admin.pages.edit', $page) }}" class="btn btn-sm btn-primary me-1">
                                                <i class="ri-edit-line"></i> Edit
                                            </a>
                                            <a href="/{{ $page->slug }}" target="_blank" class="btn btn-sm btn-info">
                                                <i class="ri-eye-line"></i> View
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Dynamic Pages Section -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="ri-file-list-line me-1"></i> Dynamic Pages
                    </h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Order</th>
                                    <th>Title</th>
                                    <th>Slug</th>
                                    <th>Status</th>
                                    <th>Show in Footer</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($dynamicPages as $page)
                                    <tr>
                                        <td>{{ $page->order }}</td>
                                        <td>
                                            <div class="fw-semibold">{{ $page->title }}</div>
                                        </td>
                                        <td>
                                            <code class="text-primary">/{{ $page->slug }}</code>
                                        </td>
                                        <td>
                                            <span class="badge {{ $page->is_active ? 'bg-success' : 'bg-secondary' }}">
                                                {{ $page->is_active ? 'Active' : 'Inactive' }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge {{ $page->show_in_footer ? 'bg-info' : 'bg-secondary' }}">
                                                {{ $page->show_in_footer ? 'Yes' : 'No' }}
                                            </span>
                                        </td>
                                        <td>
                                            <a href="{{ route('admin.pages.edit', $page) }}" class="btn btn-sm btn-primary me-1">
                                                <i class="ri-edit-line"></i> Edit
                                            </a>
                                            <a href="/{{ $page->slug }}" target="_blank" class="btn btn-sm btn-info me-1">
                                                <i class="ri-eye-line"></i> View
                                            </a>
                                            <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deletePageModal" data-page-id="{{ $page->id }}" data-page-title="{{ $page->title }}">
                                                <i class="ri-delete-bin-line"></i> Delete
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted">
                                            No dynamic pages found. <a href="{{ route('admin.pages.create') }}">Add your first page!</a>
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
<div class="modal fade" id="deletePageModal" tabindex="-1" aria-labelledby="deletePageModalLabel" aria-hidden="true">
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
                    <h4 class="mb-2">Delete Page</h4>
                    <p class="text-muted mb-4">Are you sure you want to delete this page? This action cannot be undone.</p>
                    <div class="alert alert-warning mb-0" role="alert">
                        <strong id="pageItemTitle"></strong>
                    </div>
                </div>
            </div>
            <div class="modal-footer justify-content-center border-top-0 pt-0">
                <form id="deletePageForm" method="POST" class="d-inline">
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
    const deleteModal = document.getElementById('deletePageModal');
    const deleteForm = document.getElementById('deletePageForm');
    const pageItemTitle = document.getElementById('pageItemTitle');
    
    if (deleteModal) {
        deleteModal.addEventListener('show.bs.modal', function(event) {
            const button = event.relatedTarget;
            const pageId = button.getAttribute('data-page-id');
            const pageTitle = button.getAttribute('data-page-title');
            
            pageItemTitle.textContent = pageTitle;
            deleteForm.action = '{{ url("admin/pages") }}/' + pageId;
        });
    }
});
</script>
@endpush
@endsection
