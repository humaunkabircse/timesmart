@extends('layouts.admin')

@section('title', 'Handnote Books Management')

@section('content')
    <div class="container-fluid">
        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Books for: {{ $handnote->title }}</h4>
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.handnotes.index') }}">Handnotes</a></li>
                            <li class="breadcrumb-item active">Books</li>
                        </ol>
                    </div>
                </div>
                <p class="text-muted">Manage books for this handnote.
                    @if($handnote->type === 'soft_copy')
                        Use the <strong>Allow Download</strong> switches below to let purchasers download PDFs from their student panel (off by default).
                    @else
                        Each book can be available in Bangla or English version.
                    @endif
                </p>
            </div>
        </div>
        <!-- end page title -->

        <!-- Actions -->
        <div class="row mb-3">
            <div class="col-12">
                <a href="{{ route('admin.handnotes.books.create', $handnote) }}" class="btn btn-primary">
                    <i class="ri-add-line me-1"></i> Add New Book
                </a>
                <a href="{{ route('admin.handnotes.index') }}" class="btn btn-light">
                    <i class="ri-arrow-left-line me-1"></i> Back to Handnotes
                </a>
            </div>
        </div>

        <!-- Books List -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>Subject</th>
                                        <th>Handnote Type</th>
                                        <th>Versions (Price & PDF)</th>
                                        @if($handnote->type === 'soft_copy')
                                            <th>Allow Download</th>
                                        @endif
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($books as $book)
                                        <tr>
                                            <td>
                                                <strong>{{ $book->subject->code ?? 'N/A' }} -
                                                    {{ $book->subject->name ?? 'N/A' }}</strong>
                                            </td>
                                            <td>
                                                <span
                                                    class="badge {{ $handnote->type === 'soft_copy' ? 'bg-info' : 'bg-warning' }}">
                                                    {{ ucfirst(str_replace('_', ' ', $handnote->type)) }}
                                                </span>
                                            </td>
                                            <td>
                                                @foreach($book->versions as $version)
                                                    <div class="mb-1">
                                                        <span class="badge bg-secondary">{{ ucfirst($version->version) }}</span>:
                                                        <strong>৳{{ number_format($version->price, 2) }}</strong>
                                                        @if($handnote->type === 'soft_copy' && $version->pdf_path)
                                                            <a href="{{ route('admin.books.versions.pdf', ['book' => $book, 'version' => $version->version]) }}" target="_blank"
                                                                class="text-info ms-1" title="View PDF">
                                                                <i class="ri-file-pdf-line"></i>
                                                            </a>
                                                        @endif
                                                        @if($handnote->type === 'soft_copy' && !empty($version->purchase_instruction))
                                                            <div class="small text-muted mt-1">
                                                                <i class="ri-information-line"></i>
                                                                {{ Str::limit($version->purchase_instruction, 60) }}
                                                            </div>
                                                        @endif
                                                    </div>
                                                @endforeach
                                                @if($book->versions->isEmpty())
                                                    <span class="text-muted italic small">No versions added</span>
                                                @endif
                                            </td>
                                            @if($handnote->type === 'soft_copy')
                                                <td>
                                                    @foreach($book->versions as $version)
                                                        <div class="mb-2">
                                                            <span class="badge bg-secondary me-1">{{ ucfirst($version->version) }}</span>
                                                            @include('admin.handnote-books.partials.version-download-toggle', [
                                                                'handnote' => $handnote,
                                                                'book' => $book,
                                                                'version' => $version,
                                                            ])
                                                        </div>
                                                    @endforeach
                                                    @if($book->versions->isEmpty())
                                                        <span class="text-muted small">—</span>
                                                    @endif
                                                </td>
                                            @endif
                                            <td>
                                                <span class="badge {{ $book->is_active ? 'bg-success' : 'bg-secondary' }}">
                                                    {{ $book->is_active ? 'Active' : 'Inactive' }}
                                                </span>
                                            </td>
                                            <td>
                                                <a href="{{ route('admin.books.edit', $book) }}"
                                                    class="btn btn-sm btn-primary me-1">
                                                    <i class="ri-edit-line"></i> Edit
                                                </a>
                                                <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal"
                                                    data-bs-target="#deleteBookModal" data-book-id="{{ $book->id }}">
                                                    <i class="ri-delete-bin-line"></i> Delete
                                                </button>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="{{ $handnote->type === 'soft_copy' ? 6 : 5 }}" class="text-center text-muted">
                                                No books found. <a
                                                    href="{{ route('admin.handnotes.books.create', $handnote) }}">Add your first
                                                    book!</a>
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
    <div class="modal fade" id="deleteBookModal" tabindex="-1" aria-labelledby="deleteBookModalLabel" aria-hidden="true">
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
                        <h4 class="mb-2">Delete Book</h4>
                        <p class="text-muted mb-4">Are you sure you want to delete this book? This action cannot be undone.
                        </p>
                    </div>
                </div>
                <div class="modal-footer justify-content-center border-top-0 pt-0">
                    <form id="deleteBookForm" method="POST" class="d-inline">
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
            document.addEventListener('DOMContentLoaded', function () {
                const deleteModal = document.getElementById('deleteBookModal');
                const deleteForm = document.getElementById('deleteBookForm');

                if (deleteModal) {
                    deleteModal.addEventListener('show.bs.modal', function (event) {
                        const button = event.relatedTarget;
                        const bookId = button.getAttribute('data-book-id');

                        deleteForm.action = '{{ url("admin/books") }}/' + bookId;
                    });
                }
            });
        </script>
    @endpush
@endsection