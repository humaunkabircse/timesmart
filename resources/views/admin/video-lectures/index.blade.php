@extends('layouts.admin')

@section('title', 'Video Lectures')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Video Lectures</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                        <li class="breadcrumb-item active">Video Lectures</li>
                    </ol>
                </div>
            </div>
            <p class="text-muted">Manage recorded video lecture packages with subjects, sample videos, and priced Drive links.</p>
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-12">
            @can('create video lecture')
                <a href="{{ route('admin.video-lectures.create') }}" class="btn btn-primary">
                    <i class="ri-add-line me-1"></i> Create Video Lecture
                </a>
            @endcan
        </div>
    </div>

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
                                    <th>Subjects</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($videoLectures as $lecture)
                                    <tr>
                                        <td>{{ $lecture->order }}</td>
                                        <td>
                                            @if($lecture->thumbnail)
                                                <img src="{{ Storage::url($lecture->thumbnail) }}" alt="{{ $lecture->title }}"
                                                    class="img-thumbnail" style="max-width: 80px; max-height: 80px;">
                                            @else
                                                <span class="text-muted">No thumbnail</span>
                                            @endif
                                        </td>
                                        <td class="fw-semibold">{{ $lecture->title }}</td>
                                        <td>
                                            <span class="badge bg-info">{{ $lecture->lecture_subjects_count }} Subject(s)</span>
                                        </td>
                                        <td>
                                            <span class="badge {{ $lecture->is_active ? 'bg-success' : 'bg-secondary' }}">
                                                {{ $lecture->is_active ? 'Active' : 'Inactive' }}
                                            </span>
                                        </td>
                                        <td>
                                            <a href="{{ route('admin.video-lectures.show', $lecture) }}" class="btn btn-sm btn-info me-1">
                                                <i class="ri-eye-line"></i>
                                            </a>
                                            @can('edit video lecture')
                                                <a href="{{ route('admin.video-lectures.edit', $lecture) }}" class="btn btn-sm btn-primary me-1">
                                                    <i class="ri-edit-line"></i>
                                                </a>
                                            @endcan
                                            @can('delete video lecture')
                                                <form action="{{ route('admin.video-lectures.destroy', $lecture) }}" method="POST" class="d-inline"
                                                    onsubmit="return confirm('Delete this video lecture?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger">
                                                        <i class="ri-delete-bin-line"></i>
                                                    </button>
                                                </form>
                                            @endcan
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted">
                                            No video lectures yet.
                                            @can('create video lecture')
                                                <a href="{{ route('admin.video-lectures.create') }}">Create one</a>
                                            @endcan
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
