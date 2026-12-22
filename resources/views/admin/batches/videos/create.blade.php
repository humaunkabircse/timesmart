@extends('layouts.admin')

@section('title', 'Add Video')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Add Video</h4>
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                            <li class="breadcrumb-item"><a
                                    href="{{ route('admin.batches.index', ['course' => $batch->course_id]) }}">Batches</a>
                            </li>
                            <li class="breadcrumb-item"><a
                                    href="{{ route('admin.batches.videos.index', $batch) }}">Videos</a></li>
                            <li class="breadcrumb-item active">Create</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title mb-0">Add Video for Batch: {{ $batch->name }}</h4>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('admin.batches.videos.store', $batch) }}" method="POST">
                            @csrf

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="subject_id" class="form-label">Subject</label>
                                    <select class="form-select subject-select @error('subject_id') is-invalid @enderror"
                                        id="subject_id" name="subject_id">
                                        <option value="">Batch Level (No Subject)</option>
                                        @foreach($subjects as $s)
                                            <option value="{{ $s->id }}" {{ old('subject_id') == $s->id ? 'selected' : '' }}>
                                                {{ $s->code }} - {{ $s->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('subject_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">Leave empty for batch-level video</small>
                                </div>

                                <div class="col-md-6">
                                    <label for="title" class="form-label">Video Title <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('title') is-invalid @enderror" id="title"
                                        name="title" value="{{ old('title') }}" required>
                                    @error('title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-12">
                                    <label for="description" class="form-label">Description</label>
                                    <textarea class="form-control @error('description') is-invalid @enderror"
                                        id="description" name="description" rows="3">{{ old('description') }}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-8">
                                    <label for="video_link" class="form-label">Video Link <span
                                            class="text-danger">*</span></label>
                                    <input type="url" class="form-control @error('video_link') is-invalid @enderror"
                                        id="video_link" name="video_link" value="{{ old('video_link') }}" required
                                        placeholder="https://youtube.com/watch?v=... or https://vimeo.com/...">
                                    @error('video_link')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">YouTube, Vimeo, or direct video URL</small>
                                </div>

                                <div class="col-md-4">
                                    <label for="video_type" class="form-label">Video Type</label>
                                    <select class="form-select @error('video_type') is-invalid @enderror" id="video_type"
                                        name="video_type">
                                        <option value="">Auto-detect</option>
                                        <option value="youtube" {{ old('video_type') == 'youtube' ? 'selected' : '' }}>YouTube
                                        </option>
                                        <option value="vimeo" {{ old('video_type') == 'vimeo' ? 'selected' : '' }}>Vimeo
                                        </option>
                                        <option value="direct" {{ old('video_type') == 'direct' ? 'selected' : '' }}>Direct
                                            Link</option>
                                    </select>
                                    @error('video_type')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="duration" class="form-label">Duration (seconds)</label>
                                    <input type="number" min="0"
                                        class="form-control @error('duration') is-invalid @enderror" id="duration"
                                        name="duration" value="{{ old('duration') }}" placeholder="e.g., 3600 for 1 hour">
                                    @error('duration')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">Optional: Duration in seconds</small>
                                </div>

                                <div class="col-md-6">
                                    <label for="order" class="form-label">Order</label>
                                    <input type="number" min="0" class="form-control @error('order') is-invalid @enderror"
                                        id="order" name="order" value="{{ old('order', 0) }}">
                                    @error('order')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-12">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="is_active" name="is_active"
                                            value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="is_active">Active</label>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-3">
                                <button type="submit" class="btn btn-primary">
                                    <i class="ri-save-line me-1"></i> Add Video
                                </button>
                                <a href="{{ route('admin.batches.videos.index', $batch) }}" class="btn btn-secondary">
                                    <i class="ri-close-line me-1"></i> Cancel
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @push('styles')
        <link href="{{ asset('admin-assets/css/vendor/select2.min.css') }}" rel="stylesheet" type="text/css" />
    @endpush

    @push('scripts')
        <script src="{{ asset('admin-assets/js/vendor/select2.min.js') }}"></script>
        <script>
            $(document).ready(function () {
                $('.subject-select').select2({
                    placeholder: 'Select Subject',
                    allowClear: true,
                    width: '100%'
                });
            });
        </script>
    @endpush
@endsection