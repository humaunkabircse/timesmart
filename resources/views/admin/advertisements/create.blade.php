@extends('layouts.admin')

@section('title', 'Create Advertisement')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Create New Advertisement</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.advertisements.index') }}">Advertisements</a></li>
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
                    <h4 class="card-title mb-0">Create New Advertisement</h4>
                </div>
                <div class="card-body">
                    <form id="advertisementForm" action="{{ route('admin.advertisements.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <!-- Title -->
                            <div class="col-md-12 mb-3">
                                <label for="title" class="form-label">
                                    Title <span class="text-muted">(Optional)</span>
                                </label>
                                <input
                                    id="title"
                                    name="title"
                                    type="text"
                                    maxlength="255"
                                    class="form-control"
                                    placeholder="Enter advertisement title"
                                    value="{{ old('title') }}"
                                />
                                <small class="form-text text-muted d-block mt-1">
                                    <i class="ri-information-line"></i> Optional title for the advertisement.
                                </small>
                                @error('title')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Text Content -->
                            <div class="col-md-12 mb-3">
                                <label for="text" class="form-label">
                                    Text Content <span class="text-muted">(Optional)</span>
                                </label>
                                <textarea
                                    id="text"
                                    name="text"
                                    rows="4"
                                    class="form-control"
                                    placeholder="Enter advertisement text content"
                                >{{ old('text') }}</textarea>
                                <small class="form-text text-muted d-block mt-1">
                                    <i class="ri-information-line"></i> Optional text content for the advertisement popup.
                                </small>
                                @error('text')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Image -->
                            <div class="col-md-12 mb-3">
                                <label for="image" class="form-label">
                                    Image <span class="text-muted">(Optional)</span>
                                </label>
                                <input
                                    id="image"
                                    name="image"
                                    type="file"
                                    accept="image/jpeg,image/png,image/jpg,image/gif,image/webp"
                                    class="form-control"
                                    onchange="previewImage(this)"
                                />
                                <small class="form-text text-muted d-block mt-1">
                                    <i class="ri-information-line"></i> Supported formats: JPEG, PNG, GIF, WebP (Max 2MB)
                                </small>
                                @error('image')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                                <div id="imagePreview" class="mt-3" style="display: none;">
                                    <img id="previewImg" src="" alt="Preview" class="img-thumbnail" style="max-height: 200px; max-width: 300px; object-fit: cover;">
                                </div>
                            </div>

                            <!-- Link URL -->
                            <div class="col-md-12 mb-3">
                                <label for="link" class="form-label">
                                    Link URL <span class="text-muted">(Optional)</span>
                                </label>
                                <input
                                    id="link"
                                    name="link"
                                    type="url"
                                    class="form-control"
                                    placeholder="https://example.com"
                                    value="{{ old('link') }}"
                                />
                                <small class="form-text text-muted d-block mt-1">
                                    <i class="ri-information-line"></i> Optional URL that the advertisement will link to when clicked.
                                </small>
                                @error('link')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Display Duration -->
                            <div class="col-md-6 mb-3">
                                <label for="display_duration" class="form-label">
                                    Display Duration (seconds)
                                </label>
                                <input
                                    id="display_duration"
                                    name="display_duration"
                                    type="number"
                                    min="1"
                                    max="30"
                                    class="form-control"
                                    placeholder="5"
                                    value="{{ old('display_duration', 5) }}"
                                />
                                <small class="form-text text-muted d-block mt-1">
                                    <i class="ri-information-line"></i> The popup will auto-close after this duration (1-30 seconds).
                                </small>
                                @error('display_duration')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Is Active -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Status</label>
                                <div class="form-check form-switch form-switch-lg">
                                    <input
                                        type="hidden"
                                        name="is_active"
                                        value="0"
                                    />
                                    <input
                                        type="checkbox"
                                        class="form-check-input"
                                        id="is_active"
                                        name="is_active"
                                        value="1"
                                        {{ old('is_active', true) ? 'checked' : '' }}
                                    />
                                    <label class="form-check-label" for="is_active">
                                        Active (Only active advertisements will be shown)
                                    </label>
                                </div>
                                @error('is_active')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Form Actions -->
                        <div class="row mt-4">
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary" id="submitBtn">
                                    <i class="ri-save-line me-1"></i>
                                    <span id="submitText">Create Advertisement</span>
                                </button>
                                <a href="{{ route('admin.advertisements.index') }}" class="btn btn-secondary ms-2">
                                    <i class="ri-close-line me-1"></i> Cancel
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('previewImg').src = e.target.result;
            document.getElementById('imagePreview').style.display = 'block';
        };
        reader.readAsDataURL(input.files[0]);
    }
}

document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('advertisementForm');
    const submitBtn = document.getElementById('submitBtn');
    const submitText = document.getElementById('submitText');
    
    if (form) {
        form.addEventListener('submit', function() {
            submitBtn.disabled = true;
            submitText.textContent = 'Creating...';
        });
    }
});
</script>
@endpush
@endsection

