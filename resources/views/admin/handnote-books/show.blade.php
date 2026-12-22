@extends('layouts.admin')

@section('title', 'View Handnote Book')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">View Book</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.handnotes.index') }}">Handnotes</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.handnotes.books.index', $handnote) }}">Books</a></li>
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
                    <h4 class="card-title mb-0">Book Details</h4>
                    <div class="mt-2">
                        <a href="{{ route('admin.handnotes.books.edit', [$handnote, $handnoteBook]) }}" class="btn btn-sm btn-primary">
                            <i class="ri-edit-line me-1"></i> Edit
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <tr>
                            <th>Handnote:</th>
                            <td>{{ $handnote->title }}</td>
                        </tr>
                        <tr>
                            <th>Type:</th>
                            <td>
                                <span class="badge {{ $handnoteBook->type === 'soft_copy' ? 'bg-info' : 'bg-warning' }}">
                                    {{ ucfirst(str_replace('_', ' ', $handnoteBook->type)) }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <th>Version:</th>
                            <td>
                                <span class="badge bg-secondary">{{ ucfirst($handnoteBook->version) }}</span>
                            </td>
                        </tr>
                        <tr>
                            <th>Price:</th>
                            <td>৳{{ number_format($handnoteBook->price, 2) }}</td>
                        </tr>
                        <tr>
                            <th>PDF:</th>
                            <td>
                                @php
                                    $versions = $handnoteBook->relationLoaded('versions')
                                        ? $handnoteBook->versions
                                        : $handnoteBook->versions()->get();
                                @endphp
                                @if($handnote->type === 'soft_copy' && $versions->isNotEmpty())
                                    @foreach($versions as $version)
                                        @if($version->pdf_path)
                                            <a href="{{ route('admin.books.versions.pdf', ['book' => $handnoteBook, 'version' => $version->version]) }}" target="_blank" class="btn btn-sm btn-info me-1 mb-1">
                                                <i class="ri-file-pdf-line"></i> {{ ucfirst($version->version) }} PDF
                                            </a>
                                        @endif
                                    @endforeach
                                @else
                                    <span class="text-muted">N/A</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Status:</th>
                            <td>
                                <span class="badge {{ $handnoteBook->is_active ? 'bg-success' : 'bg-secondary' }}">
                                    {{ $handnoteBook->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection


