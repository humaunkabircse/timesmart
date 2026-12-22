@extends('layouts.admin')

@section('title', 'Manage Videos')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Manage Videos - {{ $batch->name }}</h4>
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                            <li class="breadcrumb-item"><a
                                    href="{{ route('admin.batches.index', ['course' => $batch->course_id]) }}">Batches</a>
                            </li>
                            <li class="breadcrumb-item active">Videos</li>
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
                <a href="{{ route('admin.batches.videos.create', $batch) }}" class="btn btn-primary ms-2">
                    <i class="ri-add-line me-1"></i> Add Video
                </a>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title mb-0">Videos for Batch: {{ $batch->name }}</h4>
                    </div>
                    <div class="card-body">
                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>Title</th>
                                        <th>Subject</th>
                                        <th>Video Link</th>
                                        <th>Type</th>
                                        <th>Duration</th>
                                        <th>Order</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($videos as $video)
                                        <tr>
                                            <td>
                                                <div class="fw-semibold">{{ $video->title }}</div>
                                                @if($video->description)
                                                    <div class="text-muted small">{{ Str::limit($video->description, 50) }}</div>
                                                @endif
                                            </td>
                                            <td>
                                                @if($video->subject)
                                                    <span class="badge bg-info">{{ $video->subject->code }} -
                                                        {{ $video->subject->name }}</span>
                                                @else
                                                    <span class="badge bg-secondary">Batch Level</span>
                                                @endif
                                            </td>
                                            <td>
                                                <a href="{{ $video->video_link }}" target="_blank" class="btn btn-sm btn-info">
                                                    <i class="ri-external-link-line"></i> Watch
                                                </a>
                                            </td>
                                            <td>
                                                <span
                                                    class="badge bg-primary">{{ ucfirst($video->video_type ?: 'direct') }}</span>
                                            </td>
                                            <td>
                                                @if($video->duration)
                                                    {{ gmdate('H:i:s', $video->duration) }}
                                                @else
                                                    N/A
                                                @endif
                                            </td>
                                            <td>{{ $video->order }}</td>
                                            <td>
                                                <span class="badge {{ $video->is_active ? 'bg-success' : 'bg-secondary' }}">
                                                    {{ $video->is_active ? 'Active' : 'Inactive' }}
                                                </span>
                                            </td>
                                            <td>
                                                <a href="{{ route('admin.batches.videos.edit', [$batch, $video]) }}"
                                                    class="btn btn-sm btn-primary">
                                                    <i class="ri-edit-line"></i>
                                                </a>
                                                <form action="{{ route('admin.batches.videos.destroy', [$batch, $video]) }}"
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
                                            <td colspan="8" class="text-center text-muted">
                                                No videos found. <a
                                                    href="{{ route('admin.batches.videos.create', $batch) }}">Add your first
                                                    video!</a>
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
@endsection

@push('styles')
    <style>
        .table-responsive {
            position: relative;
            overflow: visible !important;
        }
    </style>
@endpush