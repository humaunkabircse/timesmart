@extends('layouts.admin')

@php
use Illuminate\Support\Facades\Storage;
@endphp

@section('title', 'Edit Resource Person')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Edit Resource Person</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.resource-persons.index') }}">Resource Persons</a></li>
                        <li class="breadcrumb-item active">Edit</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">Edit Resource Person: {{ $resourcePerson->name }}</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.resource-persons.update', $resourcePerson) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <!-- Name -->
                            <div class="col-md-12 mb-3">
                                <label for="name" class="form-label">
                                    Name <span class="text-danger">*</span>
                                </label>
                                <input
                                    id="name"
                                    name="name"
                                    type="text"
                                    required
                                    maxlength="255"
                                    class="form-control"
                                    value="{{ old('name', $resourcePerson->name) }}"
                                />
                                @error('name')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Designation -->
                            <div class="col-md-6 mb-3">
                                <label for="designation" class="form-label">
                                    Designation <span class="text-muted">(Optional)</span>
                                </label>
                                <input
                                    id="designation"
                                    name="designation"
                                    type="text"
                                    maxlength="255"
                                    class="form-control"
                                    value="{{ old('designation', $resourcePerson->designation) }}"
                                />
                                @error('designation')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Company -->
                            <div class="col-md-6 mb-3">
                                <label for="company" class="form-label">
                                    Company <span class="text-muted">(Optional)</span>
                                </label>
                                <input
                                    id="company"
                                    name="company"
                                    type="text"
                                    maxlength="255"
                                    class="form-control"
                                    value="{{ old('company', $resourcePerson->company) }}"
                                />
                                @error('company')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Short Description -->
                            <div class="col-md-12 mb-3">
                                <label for="short_description" class="form-label">
                                    Short Description <span class="text-muted">(Optional)</span>
                                </label>
                                <textarea
                                    id="short_description"
                                    name="short_description"
                                    rows="4"
                                    class="form-control"
                                >{{ old('short_description', $resourcePerson->short_description) }}</textarea>
                                @error('short_description')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Order -->
                            <div class="col-md-6 mb-3">
                                <label for="order" class="form-label">
                                    Display Order
                                </label>
                                <input
                                    id="order"
                                    name="order"
                                    type="number"
                                    min="0"
                                    class="form-control"
                                    value="{{ old('order', $resourcePerson->order) }}"
                                />
                                @error('order')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Status -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label d-block">Status</label>
                                <input type="hidden" name="is_active" value="0">
                                <div class="form-check form-switch">
                                    <input
                                        type="checkbox"
                                        id="is_active"
                                        name="is_active"
                                        value="1"
                                        class="form-check-input"
                                        {{ old('is_active', $resourcePerson->status) ? 'checked' : '' }}
                                    />
                                    <label for="is_active" class="form-check-label">
                                        <strong>Active</strong>
                                    </label>
                                </div>
                                <small class="form-text text-muted d-block mt-1">
                                    <i class="ri-information-line"></i> Only active resource persons will be displayed.
                                </small>
                            </div>

                            <!-- Image -->
                            <div class="col-md-12 mb-3">
                                <label for="image" class="form-label">
                                    Image <span class="text-muted">(Optional)</span>
                                </label>
                                <div class="mb-3">
                                    <input type="file" class="form-control" id="imageInput" accept="image/*" style="display: none;">
                                    <div class="d-flex gap-2 flex-wrap">
                                        <button type="button" class="btn btn-primary" onclick="document.getElementById('imageInput').click()">
                                            <i class="ri-upload-cloud-line me-1"></i> {{ $resourcePerson->image ? 'Change Image' : 'Choose Image' }}
                                        </button>
                                        @if($resourcePerson->image)
                                        <button type="button" class="btn btn-outline-danger" id="removeImageBtn" onclick="removeImage()">
                                            <i class="ri-delete-bin-line me-1"></i> Remove
                                        </button>
                                        @endif
                                    </div>
                                </div>
                                <div id="imagePreview" class="mt-3 mb-3" style="{{ $resourcePerson->image ? 'display: block;' : 'display: none;' }}">
                                    <div class="border rounded p-3 bg-light d-inline-block shadow-sm">
                                        <img id="previewImageImg" src="{{ $resourcePerson->image ? Storage::url($resourcePerson->image) : '' }}" alt="Preview" class="img-thumbnail rounded" style="max-width: 300px; max-height: 200px; border: 2px dashed #dee2e6;">
                                    </div>
                                </div>
                                <input type="hidden" name="image" id="image" value="{{ $resourcePerson->image ?? '' }}">
                                @error('image')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                                <small class="form-text text-muted d-block mt-2">
                                    <i class="ri-information-line me-1"></i>Recommended size: 400x300px. Maximum file size: 2MB. Leave empty to keep current image.
                                </small>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary">
                                    <i class="ri-save-line me-1"></i> Update Resource Person
                                </button>
                                <a href="{{ route('admin.resource-persons.index') }}" class="btn btn-secondary">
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

<!-- Image Cropper Modal -->
<div class="modal fade" id="imageCropperModal" tabindex="-1" role="dialog" aria-labelledby="imageCropperModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="imageCropperModalLabel">
                    <i class="ri-crop-line me-1"></i> Crop Resource Person Image
                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-info mb-3">
                    <p class="mb-2 small">Adjust the crop area below. Recommended size: 400x300px</p>
                    <div class="d-flex gap-2">
                        <button type="button" id="setAspectRatioBtn" class="btn btn-sm btn-primary">
                            <i class="ri-aspect-ratio-line me-1"></i> Set 4:3 Ratio
                        </button>
                        <button type="button" id="resetCropperBtn" class="btn btn-sm btn-secondary">
                            <i class="ri-refresh-line me-1"></i> Reset
                        </button>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-8">
                        <div class="border rounded p-2 bg-white" style="min-height: 400px;">
                            <img id="cropperImage" class="img-fluid" style="max-width: 100%; display: block;" />
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Preview</label>
                        <div class="ratio ratio-4x3 bg-light rounded border mb-2">
                            <img id="previewImage" class="cropper-preview" style="width: 100%; height: 100%; object-fit: cover;" />
                        </div>
                        <p class="text-muted small mb-0">
                            This preview shows how the cropped image will appear.
                        </p>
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
</style>
@endpush

@push('scripts')
<!-- CropperJS JS - Must be loaded after jQuery -->
<script src="{{ asset('admin-assets/js/vendor/cropper.min.js') }}"></script>
<script>
// Create jQuery wrapper for CropperJS if it doesn't exist
if (typeof jQuery !== 'undefined' && typeof Cropper !== 'undefined' && typeof jQuery.fn.cropper === 'undefined') {
    jQuery.fn.cropper = function(options) {
        var args = Array.prototype.slice.call(arguments, 1);
        var result = null;
        
        this.each(function() {
            var $this = jQuery(this);
            var cropper = $this.data('cropper');
            
            if (typeof options === 'string') {
                // Method call
                if (cropper && typeof cropper[options] === 'function') {
                    result = cropper[options].apply(cropper, args);
                    if (options === 'destroy') {
                        $this.data('cropper', null);
                    }
                }
            } else {
                // Initialize
                if (!cropper) {
                    cropper = new Cropper(this, options || {});
                    $this.data('cropper', cropper);
                    result = cropper;
                }
            }
        });
        
        return (typeof options === 'string' && result !== null) ? result : this;
    };
}

document.addEventListener('DOMContentLoaded', function() {
    // Image Cropper
    let cropper = null;
    let currentImageSrc = null;
    const imageInput = document.getElementById('imageInput');
    const imagePreview = document.getElementById('imagePreview');
    const previewImageImg = document.getElementById('previewImageImg');
    const removeImageBtn = document.getElementById('removeImageBtn');
    const cropperImage = document.getElementById('cropperImage');
    const previewImage = document.getElementById('previewImage');
    const imageCropperModal = document.getElementById('imageCropperModal');
    const setAspectRatioBtn = document.getElementById('setAspectRatioBtn');
    const resetCropperBtn = document.getElementById('resetCropperBtn');
    const applyCropBtn = document.getElementById('applyCropBtn');
    const imageHiddenInput = document.getElementById('image');
    let modal = null;

    if (imageCropperModal) {
        modal = new bootstrap.Modal(imageCropperModal);
    }

    // Handle file input change
    if (imageInput) {
        imageInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    currentImageSrc = e.target.result;
                    if (modal) {
                        modal.show();
                    }
                };
                reader.readAsDataURL(file);
            }
        });
    }

    // Initialize cropper when modal is shown
    if (imageCropperModal) {
        imageCropperModal.addEventListener('shown.bs.modal', function() {
            if (currentImageSrc) {
                initCropper(currentImageSrc);
            }
        });
    }

    // Initialize CropperJS
    function initCropper(imageSrc) {
        destroyCropper();

        if (!cropperImage) {
            return;
        }

        if (typeof jQuery === 'undefined' || typeof jQuery.fn.cropper === 'undefined') {
            console.error('CropperJS jQuery plugin not available');
            alert('Image cropper is not available. Please refresh the page.');
            return;
        }

        cropperImage.src = imageSrc;

        cropperImage.onload = function() {
            try {
                $(cropperImage).cropper({
                    aspectRatio: 4 / 3,
                    viewMode: 1,
                    dragMode: 'move',
                    autoCropArea: 0.8,
                    restore: false,
                    guides: true,
                    center: true,
                    highlight: false,
                    cropBoxMovable: true,
                    cropBoxResizable: true,
                    toggleable: false,
                    ready: function() {
                        updatePreview();
                    },
                    crop: function() {
                        updatePreview();
                    }
                });

                cropper = $(cropperImage).data('cropper');
            } catch (error) {
                console.error('Error initializing image cropper:', error);
                alert('Error initializing image cropper: ' + error.message);
            }
        };

        if (cropperImage.complete && cropperImage.naturalWidth > 0) {
            cropperImage.dispatchEvent(new Event('load'));
        }
    }

    // Update preview image
    function updatePreview() {
        if (cropper && previewImage) {
            const canvas = cropper.getCroppedCanvas({
                width: 400,
                height: 300,
            });
            if (canvas) {
                previewImage.src = canvas.toDataURL();
            }
        }
    }

    // Set aspect ratio
    if (setAspectRatioBtn) {
        setAspectRatioBtn.addEventListener('click', function() {
            if (cropper) {
                cropper.setAspectRatio(4 / 3);
            }
        });
    }

    // Reset cropper
    if (resetCropperBtn) {
        resetCropperBtn.addEventListener('click', function() {
            if (cropper) {
                cropper.reset();
            }
        });
    }

    // Apply crop
    if (applyCropBtn) {
        applyCropBtn.addEventListener('click', function() {
            if (!cropper) {
                alert('Please wait for the cropper to initialize');
                return;
            }

            const canvas = cropper.getCroppedCanvas({
                width: 400,
                height: 300,
                imageSmoothingEnabled: true,
                imageSmoothingQuality: 'high',
            });

            if (canvas) {
                canvas.toBlob(function(blob) {
                    const formData = new FormData();
                    formData.append('cropped_image', blob, 'resource-person-image.jpg');
                    formData.append('_token', '{{ csrf_token() }}');

                    // Upload cropped image
                    fetch('{{ route("admin.resource-persons.upload-cropped-image") }}', {
                        method: 'POST',
                        body: formData
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success && data.path) {
                            imageHiddenInput.value = data.path;
                            previewImageImg.src = canvas.toDataURL();
                            imagePreview.style.display = 'block';
                            if (removeImageBtn) {
                                removeImageBtn.style.display = 'inline-block';
                            }
                            imageInput.value = '';

                            if (modal) {
                                modal.hide();
                            }
                        } else {
                            alert('Error uploading cropped image: ' + (data.message || 'Unknown error'));
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Error uploading cropped image. Please try again.');
                    });
                }, 'image/jpeg', 0.9);
            }
        });
    }

    // Remove image
    window.removeImage = function() {
        imageHiddenInput.value = '';
        imagePreview.style.display = 'none';
        if (removeImageBtn) {
            removeImageBtn.style.display = 'none';
        }
        previewImageImg.src = '';
        imageInput.value = '';
    };

    // Destroy cropper
    function destroyCropper() {
        if (cropperImage && $(cropperImage).data('cropper')) {
            $(cropperImage).cropper('destroy');
        }
        cropper = null;
    }

    if (imageCropperModal) {
        imageCropperModal.addEventListener('hidden.bs.modal', function() {
            destroyCropper();
        });
    }
});
</script>
@endpush
@endsection
