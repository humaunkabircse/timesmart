@extends('layouts.admin')

@php
    use Illuminate\Support\Facades\Storage;
@endphp

@section('title', 'Manage Materials')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Manage Materials - {{ $batch->name }}</h4>
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                            <li class="breadcrumb-item"><a
                                    href="{{ route('admin.batches.index', ['course' => $batch->course_id]) }}">Batches</a>
                            </li>
                            <li class="breadcrumb-item active">Materials</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-12">
                <a href="{{ route('admin.batches.show', $batch) }}" class="btn btn-secondary">
                    <i class="ri-arrow-left-line me-1"></i> Back to Batch
                </a>
            </div>
        </div>

        <div class="row">
            @foreach($subjects as $subject)
                <div class="col-md-6 mb-4">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="card-title mb-0">{{ $subject->code }} - {{ $subject->name }}</h5>
                            <a href="{{ route('admin.batches.materials.create', [$batch, $subject]) }}"
                                class="btn btn-sm btn-primary">
                                <i class="ri-add-line me-1"></i> Add Material
                            </a>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-sm table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Book Version</th>
                                            <th>Title</th>
                                            <th>Price</th>
                                            <th>File</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($subject->materials as $material)
                                            <tr>
                                                <td>
                                                    @if($material->book_version === 'no_book')
                                                        <span class="badge bg-secondary">No Book</span>
                                                    @elseif($material->book_version === 'english_book')
                                                        <span class="badge bg-primary">English Book</span>
                                                    @elseif($material->book_version === 'bangla_book')
                                                        <span class="badge bg-success">Bangla Book</span>
                                                    @endif
                                                </td>
                                                <td>{{ $material->title ?: 'N/A' }}</td>
                                                <td>৳{{ number_format($material->price, 2) }}</td>
                                                <td>
                                                    @if($material->file_path)
                                                        <a href="{{ Storage::url($material->file_path) }}" target="_blank"
                                                            class="btn btn-sm btn-info">
                                                            <i class="ri-download-line"></i> Download
                                                        </a>
                                                    @else
                                                        <span class="text-muted">No file</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <a href="{{ route('admin.batches.materials.edit', [$batch, $subject, $material]) }}"
                                                        class="btn btn-sm btn-primary">
                                                        <i class="ri-edit-line"></i>
                                                    </a>
                                                    <form
                                                        action="{{ route('admin.batches.materials.destroy', [$batch, $subject, $material]) }}"
                                                        method="POST" class="d-inline" onsubmit="return confirm('Are you sure?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-danger">
                                                            <i class="ri-delete-bin-line"></i>
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5" class="text-center text-muted">
                                                    No materials. <a
                                                        href="{{ route('admin.batches.materials.create', [$batch, $subject]) }}">Add
                                                        one</a>
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection