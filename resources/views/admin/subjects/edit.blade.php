@extends('layouts.admin')

@section('title', 'Edit Subject')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Edit Subject</h4>
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.subjects.index') }}">Subjects</a></li>
                            <li class="breadcrumb-item active">Edit</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-primary text-white">
                        <div class="d-flex align-items-center">
                            <i class="ri-edit-line me-2 fs-4"></i>
                            <h4 class="card-title mb-0">Edit Subject: {{ $subject->name }}</h4>
                        </div>
                    </div>
                    <div class="card-body p-4">
                        <form action="{{ route('admin.subjects.update', $subject) }}" method="POST"
                            enctype="multipart/form-data" id="subjectForm">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="code" class="form-label fw-semibold">Subject Code <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('code') is-invalid @enderror" id="code"
                                        name="code" value="{{ old('code', $subject->code) }}"
                                        placeholder="Enter subject code" required>
                                    <div id="code-feedback" class="mt-1 small"></div>
                                    @error('code')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="name" class="form-label fw-semibold">Subject Name <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" id="name"
                                        name="name" value="{{ old('name', $subject->name) }}"
                                        placeholder="Enter subject name" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12 mb-3">
                                    <label for="description" class="form-label fw-semibold">Description</label>
                                    <textarea class="form-control @error('description') is-invalid @enderror"
                                        id="description" name="description" rows="4"
                                        placeholder="Enter subject description">{{ old('description', $subject->description) }}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-12 mb-4">
                                    <label for="image" class="form-label fw-semibold">Subject Image</label>
                                    <div class="mb-3">
                                        <input type="file" class="form-control @error('image') is-invalid @enderror"
                                            id="imageInput" accept="image/*" style="display: none;">
                                        <div class="d-flex gap-2 flex-wrap">
                                            <button type="button" class="btn btn-primary"
                                                onclick="document.getElementById('imageInput').click()">
                                                <i class="ri-upload-cloud-line me-1"></i> Change Image
                                            </button>
                                            <button type="button" class="btn btn-outline-danger" id="removeImageBtn"
                                                style="{{ $subject->image ? 'display: inline-block;' : 'display: none;' }}"
                                                onclick="removeImage()">
                                                <i class="ri-delete-bin-line me-1"></i> Remove
                                            </button>
                                        </div>
                                    </div>
                                    <div id="imagePreview" class="mt-3 mb-3"
                                        style="{{ $subject->image ? 'display: block;' : 'display: none;' }}">
                                        <div class="border rounded p-3 bg-light d-inline-block shadow-sm">
                                            <img id="previewImg"
                                                src="{{ $subject->image ? asset('storage/' . $subject->image) : '' }}"
                                                alt="Preview" class="img-thumbnail rounded"
                                                style="max-width: 300px; max-height: 200px; border: 2px dashed #dee2e6;">
                                        </div>
                                    </div>
                                    <input type="hidden" name="image" id="imagePath" value="{{ $subject->image }}">
                                    @error('image')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted d-block mt-2">
                                        <i class="ri-information-line me-1"></i>Recommended size: 200x200px. Maximum file
                                        size: 5MB
                                    </small>
                                </div>

                                <div class="col-12 mb-4">
                                    <div class="form-check form-switch form-switch-lg">
                                        <input class="form-check-input" type="checkbox" id="is_active" name="is_active"
                                            value="1" {{ old('is_active', $subject->is_active) ? 'checked' : '' }}>
                                        <label class="form-check-label fw-semibold ms-2" for="is_active">Active
                                            Status</label>
                                    </div>
                                </div>
                            </div>

                            @include('admin.partials.seo_fields', ['model' => $subject])

                            <div class="d-flex gap-2 mt-4">
                                <button type="submit" class="btn btn-primary px-4">
                                    <i class="ri-save-line me-1"></i> Update Subject
                                </button>
                                <a href="{{ route('admin.subjects.index') }}" class="btn btn-light px-4">
                                    <i class="ri-close-line me-1"></i> Cancel
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Image Cropper Modal -->
    <div class="modal fade" id="imageCropperModal" tabindex="-1" role="dialog" aria-labelledby="imageCropperModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="imageCropperModalLabel">
                        <i class="ri-crop-line me-1"></i> Crop Subject Image
                    </h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-info mb-3 small">
                        <i class="ri-information-line me-1"></i> Adjust the crop area below. Recommended aspect ratio: 1:1
                    </div>
                    <div class="row">
                        <div class="col-md-8">
                            <div class="border rounded p-2 bg-white" style="min-height: 400px;">
                                <img id="cropperImage" class="img-fluid" style="max-width: 100%; display: block;" />
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Preview</label>
                            <div class="ratio ratio-1x1 bg-light rounded border mb-2" style="max-width: 200px;">
                                <img id="previewImage" class="cropper-preview"
                                    style="width: 100%; height: 100%; object-fit: cover;" />
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" id="applyCropBtn" class="btn btn-primary">
                        <i class="ri-check-line me-1"></i> Apply Crop
                    </button>
                </div>
            </div>
        </div>
    </div>

    @push('styles')
        <link href="{{ asset('admin-assets/css/vendor/cropper.min.css') }}" rel="stylesheet" type="text/css" />
        <style>
            .cropper-container {
                direction: ltr;
            }

            .cropper-preview {
                width: 100%;
                height: 100%;
                object-fit: cover;
            }

            #cropperImage {
                max-width: 100%;
                display: block;
            }

            .form-switch-lg .form-check-input {
                width: 3rem;
                height: 1.5rem;
            }
        </style>
    @endpush

    @push('scripts')
        <script src="{{ asset('admin-assets/js/vendor/cropper.min.js') }}"></script>
        <script>
            let cropper = null;
            const imageInput = document.getElementById('imageInput');
            const imagePathInput = document.getElementById('imagePath');
            const imagePreview = document.getElementById('imagePreview');
            const previewImg = document.getElementById('previewImg');
            const removeImageBtn = document.getElementById('removeImageBtn');
            const cropperModal = new bootstrap.Modal(document.getElementById('imageCropperModal'));
            const cropperImage = document.getElementById('cropperImage');
            const applyCropBtn = document.getElementById('applyCropBtn');

            imageInput.addEventListener('change', function (e) {
                const files = e.target.files;
                if (files && files.length > 0) {
                    const reader = new FileReader();
                    reader.onload = function (event) {
                        cropperImage.src = event.target.result;
                        cropperModal.show();
                    };
                    reader.readAsDataURL(files[0]);
                }
            });

            const cropperModalEl = document.getElementById('imageCropperModal');
            cropperModalEl.addEventListener('shown.bs.modal', function () {
                if (cropper) {
                    cropper.destroy();
                }
                cropper = new Cropper(cropperImage, {
                    aspectRatio: 1,
                    viewMode: 1,
                    preview: '#previewImage',
                    autoCropArea: 0.8,
                });
            });

            applyCropBtn.addEventListener('click', function () {
                if (!cropper) return;

                const canvas = cropper.getCroppedCanvas({
                    width: 400,
                    height: 400,
                });

                canvas.toBlob(function (blob) {
                    const formData = new FormData();
                    formData.append('cropped_image', blob, 'subject.jpg');

                    applyCropBtn.disabled = true;
                    applyCropBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Uploading...';

                    fetch('{{ route("admin.subjects.upload-cropped-image") }}', {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        }
                    })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                imagePathInput.value = data.path;
                                previewImg.src = data.url;
                                imagePreview.style.display = 'block';
                                removeImageBtn.style.display = 'inline-block';
                                cropperModal.hide();
                            } else {
                                alert('Upload failed: ' + data.message);
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            alert('An error occurred during upload.');
                        })
                        .finally(() => {
                            applyCropBtn.disabled = false;
                            applyCropBtn.innerHTML = '<i class="ri-check-line me-1"></i> Apply Crop';
                        });
                }, 'image/jpeg', 0.9);
            });

            function removeImage() {
                imagePathInput.value = '';
                previewImg.src = '';
                imagePreview.style.display = 'none';
                removeImageBtn.style.display = 'none';
                imageInput.value = '';
            }

            // AJAX Code Uniqueness Check
            const codeInput = document.getElementById('code');
            const codeFeedback = document.getElementById('code-feedback');
            const submitBtn = document.querySelector('button[type="submit"]');
            const subjectId = '{{ $subject->id }}';
            let timeout = null;

            codeInput.addEventListener('keyup', function () {
                clearTimeout(timeout);
                const code = this.value.trim();

                if (code.length === 0) {
                    codeFeedback.innerHTML = '';
                    codeInput.classList.remove('is-invalid', 'is-valid');
                    return;
                }

                timeout = setTimeout(() => {
                    fetch(`{{ route('admin.subjects.check-code') }}?code=${encodeURIComponent(code)}&id=${subjectId}`)
                        .then(response => response.json())
                        .then(data => {
                            if (data.unique) {
                                codeInput.classList.remove('is-invalid');
                                codeInput.classList.add('is-valid');
                                codeFeedback.innerHTML = '<span class="text-success"><i class="ri-checkbox-circle-line me-1"></i>Subject code is available</span>';
                                submitBtn.disabled = false;
                            } else {
                                codeInput.classList.remove('is-valid');
                                codeInput.classList.add('is-invalid');
                                codeFeedback.innerHTML = '<span class="text-danger"><i class="ri-error-warning-line me-1"></i>Subject code already exists</span>';
                                submitBtn.disabled = true;
                            }
                        })
                        .catch(error => {
                            console.error('Error checking code uniqueness:', error);
                        });
                }, 500);
            });
        </script>
    @endpush
@endsection