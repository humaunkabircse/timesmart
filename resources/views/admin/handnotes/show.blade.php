@extends('layouts.admin')

@section('title', 'View Handnote')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">View Handnote</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.handnotes.index') }}">Handnotes</a></li>
                        <li class="breadcrumb-item active">View</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">{{ $handnote->title }}</h4>
                    <div class="mt-2">
                        <a href="{{ route('admin.handnotes.books.index', $handnote) }}" class="btn btn-sm btn-success">
                            <i class="ri-book-line me-1"></i> Manage Books
                        </a>
                        <a href="{{ route('admin.handnotes.edit', $handnote) }}" class="btn btn-sm btn-primary">
                            <i class="ri-edit-line me-1"></i> Edit
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h5>Details</h5>
                            <table class="table table-bordered">
                                <tr>
                                    <th>Title:</th>
                                    <td>{{ $handnote->title }}</td>
                                </tr>
                                <tr>
                                    <th>Slug:</th>
                                    <td>{{ $handnote->slug }}</td>
                                </tr>
                                <tr>
                                    <th>Type:</th>
                                    <td>
                                        <span class="badge {{ $handnote->type === 'soft_copy' ? 'bg-info' : 'bg-warning' }}">
                                            {{ ucfirst(str_replace('_', ' ', $handnote->type ?? 'print_copy')) }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <td>{{ $handnote->order }}</td>
                                </tr>
                                <tr>
                                    <th>Status:</th>
                                    <td>
                                        <span class="badge {{ $handnote->is_active ? 'bg-success' : 'bg-secondary' }}">
                                            {{ $handnote->is_active ? 'Active' : 'Inactive' }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Books Count:</th>
                                    <td>{{ $handnote->books->count() }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            @if($handnote->thumbnail)
                                <h5>Thumbnail</h5>
                                <img src="{{ Storage::url($handnote->thumbnail) }}" alt="{{ $handnote->title }}" class="img-fluid">
                            @endif
                        </div>
                    </div>

                    <div class="row mt-4">
                        <div class="col-12">
                            <h5>Books</h5>
                            <a href="{{ route('admin.handnotes.books.create', $handnote) }}" class="btn btn-primary btn-sm mb-3">
                                <i class="ri-add-line me-1"></i> Add New Book
                            </a>
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Book Name</th>
                                            <th>Versions & Prices</th>
                                            <th>PDFs</th>
                                            @if($handnote->type === 'soft_copy')
                                                <th>Allow Download</th>
                                            @endif
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($handnote->books as $book)
                                            <tr>
                                                <td>
                                                    <strong>{{ $book->name }}</strong>
                                                </td>
                                                <td>
                                                    @if($book->versions && $book->versions->count() > 0)
                                                        <div class="d-flex flex-column gap-2">
                                                            @foreach($book->versions as $version)
                                                                <div>
                                                                    <span class="badge bg-secondary me-2">{{ ucfirst($version->version) }}</span>
                                                                    <strong>৳{{ number_format($version->price, 2) }}</strong>
                                                                    <span class="badge {{ $version->is_active ? 'bg-success' : 'bg-secondary' }} ms-2">
                                                                        {{ $version->is_active ? 'Active' : 'Inactive' }}
                                                                    </span>
                                                                    @if($handnote->type === 'soft_copy')
                                                                        <span class="badge {{ $version->is_downloadable ? 'bg-info' : 'bg-light text-dark' }} ms-2">
                                                                            {{ $version->is_downloadable ? 'Download on' : 'View only' }}
                                                                        </span>
                                                                        @if(!empty($version->purchase_instruction))
                                                                            <div class="small text-muted mt-1 ms-1">
                                                                                <i class="ri-information-line"></i>
                                                                                {{ Str::limit($version->purchase_instruction, 80) }}
                                                                            </div>
                                                                        @endif
                                                                    @endif
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    @else
                                                        <span class="text-muted">No versions</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if($book->versions && $book->versions->count() > 0)
                                                        <div class="d-flex flex-column gap-2">
                                                            @foreach($book->versions as $version)
                                                                <div>
                                                                    <strong>{{ ucfirst($version->version) }}:</strong>
                                                                    @if($handnote->type === 'soft_copy' && $version->pdf_path)
                                                                        <a href="{{ route('admin.books.versions.pdf', ['book' => $book, 'version' => $version->version]) }}" target="_blank" class="btn btn-sm btn-info ms-2">
                                                                            <i class="ri-file-pdf-line"></i> View PDF
                                                                        </a>
                                                                    @else
                                                                        <span class="text-muted ms-2">No PDF</span>
                                                                    @endif
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    @else
                                                        <span class="text-muted">No versions</span>
                                                    @endif
                                                </td>
                                                @if($handnote->type === 'soft_copy')
                                                    <td>
                                                        @if($book->versions && $book->versions->count() > 0)
                                                            <div class="d-flex flex-column gap-2">
                                                                @foreach($book->versions as $version)
                                                                    <div class="d-flex align-items-center gap-2">
                                                                        <span class="badge bg-secondary">{{ ucfirst($version->version) }}</span>
                                                                        @include('admin.handnote-books.partials.version-download-toggle', [
                                                                            'handnote' => $handnote,
                                                                            'book' => $book,
                                                                            'version' => $version,
                                                                        ])
                                                                    </div>
                                                                @endforeach
                                                            </div>
                                                        @else
                                                            <span class="text-muted">—</span>
                                                        @endif
                                                    </td>
                                                @endif
                                                <td>
                                                    <span class="badge {{ $book->is_active ? 'bg-success' : 'bg-secondary' }}">
                                                        {{ $book->is_active ? 'Active' : 'Inactive' }}
                                                    </span>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="{{ $handnote->type === 'soft_copy' ? 5 : 4 }}" class="text-center text-muted">
                                                    No books found. Add books when creating or editing the handnote.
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
    </div>
</div>
@endsection


