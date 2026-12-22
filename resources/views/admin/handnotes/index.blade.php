@extends('layouts.admin')

@section('title', 'Handnotes Management')

@section('content')
<div class="container-fluid">
    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Handnotes Management</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                        <li class="breadcrumb-item"><a href="javascript: void(0);">Content</a></li>
                        <li class="breadcrumb-item active">Handnotes</li>
                    </ol>
                </div>
            </div>
            <p class="text-muted">Manage handnotes. Create handnotes first, then add books to each handnote.</p>
        </div>
    </div>
    <!-- end page title -->

    <!-- Create New Handnote Button -->
    <div class="row mb-3">
        <div class="col-12">
            <a href="{{ route('admin.handnotes.create') }}" class="btn btn-primary">
                <i class="ri-add-line me-1"></i> Create New Handnote
            </a>
        </div>
    </div>

    <!-- Handnotes List -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Order</th>
                                    <th>Thumbnail</th>
                                    <th>Title</th>
                                    <th>Type</th>
                                    <th>Books Count</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($handnotes as $handnote)
                                    <tr>
                                        <td>{{ $handnote->order }}</td>
                                        <td>
                                            @if($handnote->thumbnail)
                                                <img src="{{ Storage::url($handnote->thumbnail) }}" alt="{{ $handnote->title }}" class="img-thumbnail" style="max-width: 80px; max-height: 80px;">
                                            @else
                                                <span class="text-muted">No thumbnail</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="fw-semibold">
                                                {{ $handnote->title }}
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge {{ $handnote->type === 'soft_copy' ? 'bg-info' : 'bg-warning' }}">
                                                {{ ucfirst(str_replace('_', ' ', $handnote->type ?? 'print_copy')) }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge bg-info">{{ $handnote->books_count ?? 0 }} Book(s)</span>
                                        </td>
                                        <td>
                                            <span class="badge {{ $handnote->is_active ? 'bg-success' : 'bg-secondary' }}">
                                                {{ $handnote->is_active ? 'Active' : 'Inactive' }}
                                            </span>
                                        </td>
                                        <td>
                                            <a href="{{ route('admin.handnotes.books.index', $handnote) }}" class="btn btn-sm btn-success me-1" title="Manage Books">
                                                <i class="ri-book-line"></i> Books
                                            </a>
                                            <a href="{{ route('admin.handnotes.show', $handnote) }}" class="btn btn-sm btn-info me-1">
                                                <i class="ri-eye-line"></i> View
                                            </a>
                                            <a href="{{ route('admin.handnotes.edit', $handnote) }}" class="btn btn-sm btn-primary me-1">
                                                <i class="ri-edit-line"></i> Edit
                                            </a>
                                            <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deleteHandnoteModal" data-handnote-id="{{ $handnote->id }}" data-handnote-title="{{ $handnote->title }}" data-books-count="{{ $handnote->books_count ?? 0 }}">
                                                <i class="ri-delete-bin-line"></i> Delete
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-muted">
                                            No handnotes found. <a href="{{ route('admin.handnotes.create') }}">Create your first handnote!</a>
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
<div class="modal fade" id="deleteHandnoteModal" tabindex="-1" aria-labelledby="deleteHandnoteModalLabel" aria-hidden="true">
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
                    <h4 class="mb-2">Delete Handnote</h4>
                    <p class="text-muted mb-4">Are you sure you want to delete this handnote? This action cannot be undone.</p>
                    <div class="alert alert-warning mb-0" role="alert">
                        <strong id="handnoteItemName"></strong>
                        <div id="handnoteBooksCount" class="mt-2"></div>
                    </div>
                </div>
            </div>
            <div class="modal-footer justify-content-center border-top-0 pt-0">
                <form id="deleteHandnoteForm" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                        <i class="ri-close-line me-1"></i> Cancel
                    </button>
                    <button type="submit" class="btn btn-danger" id="deleteHandnoteBtn">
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
    const deleteModal = document.getElementById('deleteHandnoteModal');
    const deleteForm = document.getElementById('deleteHandnoteForm');
    const handnoteItemName = document.getElementById('handnoteItemName');
    const handnoteBooksCount = document.getElementById('handnoteBooksCount');
    const deleteHandnoteBtn = document.getElementById('deleteHandnoteBtn');
    
    if (deleteModal) {
        deleteModal.addEventListener('show.bs.modal', function(event) {
            const button = event.relatedTarget;
            const handnoteId = button.getAttribute('data-handnote-id');
            const handnoteTitle = button.getAttribute('data-handnote-title');
            const booksCount = button.getAttribute('data-books-count');
            
            handnoteItemName.textContent = handnoteTitle;
            
            if (parseInt(booksCount) > 0) {
                handnoteBooksCount.innerHTML = '<span class="text-danger">This handnote has ' + booksCount + ' book(s). Cannot be deleted!</span>';
                deleteHandnoteBtn.disabled = true;
                deleteHandnoteBtn.classList.add('disabled');
            } else {
                handnoteBooksCount.innerHTML = '';
                deleteHandnoteBtn.disabled = false;
                deleteHandnoteBtn.classList.remove('disabled');
            }
            
            deleteForm.action = '{{ url("admin/handnotes") }}/' + handnoteId;
        });
    }
});
</script>
@endpush
@endsection


