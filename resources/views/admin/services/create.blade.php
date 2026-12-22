@extends('layouts.admin')

@section('title', 'Create Service')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Create New Service</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.services.index') }}">Services</a></li>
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
                    <h4 class="card-title mb-0">Create New Service</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.services.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <!-- Name -->
                            <div class="col-md-12 mb-3">
                                <label for="name" class="form-label">
                                    Service Name <span class="text-danger">*</span>
                                </label>
                                <input
                                    id="name"
                                    name="name"
                                    type="text"
                                    required
                                    maxlength="255"
                                    class="form-control"
                                    placeholder="e.g., Document Verification Service"
                                    value="{{ old('name') }}"
                                />
                                @error('name')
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
                                    rows="3"
                                    maxlength="500"
                                    class="form-control"
                                    placeholder="Brief description shown on homepage"
                                >{{ old('short_description') }}</textarea>
                                @error('short_description')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Description -->
                            <div class="col-md-12 mb-3">
                                <label for="description" class="form-label">
                                    Full Description <span class="text-muted">(Optional)</span>
                                </label>
                                <textarea
                                    id="description"
                                    name="description"
                                    rows="5"
                                    class="form-control"
                                    placeholder="Detailed description of the service"
                                >{{ old('description') }}</textarea>
                                @error('description')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Price -->
                            <div class="col-md-6 mb-3">
                                <label for="price" class="form-label">
                                    Price (BDT) <span class="text-danger">*</span>
                                </label>
                                <input
                                    id="price"
                                    name="price"
                                    type="number"
                                    step="0.01"
                                    min="0"
                                    required
                                    class="form-control"
                                    placeholder="0.00"
                                    value="{{ old('price', 0) }}"
                                />
                                @error('price')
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
                                    placeholder="0"
                                    value="{{ old('order', 0) }}"
                                />
                                @error('order')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                            <!-- Show Description -->
                            <div class="col-md-6 mb-3">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="show_description" name="show_description" value="1" {{ old('show_description', true) ? 'checked' : '' }} />
                                    <label class="form-check-label" for="show_description">Show Image and Instructions on Service Details Page</label>
                                </div>
                                <small class="form-text text-muted d-block mt-1">
                                    <i class="ri-information-line"></i> If unchecked, the image and instructions will not be shown on the service details page.
                                </small>
                            </div>
                            <!-- Image -->
                            <div class="col-md-12 mb-3">
                                <label for="image" class="form-label">
                                    Service Image <span class="text-muted">(Optional)</span>
                                </label>
                                <div class="mb-3">
                                    <input type="file" class="form-control" id="imageInput" accept="image/*" style="display: none;">
                                    <div class="d-flex gap-2 flex-wrap">
                                        <button type="button" class="btn btn-primary" onclick="document.getElementById('imageInput').click()">
                                            <i class="ri-upload-cloud-line me-1"></i> Choose Image
                                        </button>
                                        <button type="button" class="btn btn-outline-danger" id="removeImageBtn" style="display: none;" onclick="removeImage()">
                                            <i class="ri-delete-bin-line me-1"></i> Remove
                                        </button>
                                    </div>
                                </div>
                                <div id="imagePreview" class="mt-3 mb-3" style="display: none;">
                                    <div class="border rounded p-3 bg-light d-inline-block shadow-sm">
                                        <img id="previewImageImg" src="" alt="Preview" class="img-thumbnail rounded" style="max-width: 300px; max-height: 200px; border: 2px dashed #dee2e6;">
                                    </div>
                                </div>
                                <input type="hidden" name="image" id="image" value="">
                                @error('image')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                                <small class="form-text text-muted d-block mt-2">
                                    <i class="ri-information-line me-1"></i>Recommended aspect ratio: 4:3 (e.g., 800×600px) for the two-column service grid. Maximum file size: 2MB
                                </small>
                            </div>

                            <!-- Instructions -->
                            <div class="col-md-12 mb-3">
                                <label for="instructions" class="form-label">
                                    Instructions for Users <span class="text-muted">(Optional)</span>
                                </label>
                                <textarea
                                    id="instructions"
                                    name="instructions"
                                    rows="4"
                                    class="form-control"
                                    placeholder="Instructions that will be shown to users when requesting this service"
                                >{{ old('instructions') }}</textarea>
                                @error('instructions')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Requires Payment -->
                            <div class="col-md-6 mb-3">
                                <div class="form-check form-switch">
                                    <input
                                        class="form-check-input"
                                        type="checkbox"
                                        id="requires_payment"
                                        name="requires_payment"
                                        value="1"
                                        {{ old('requires_payment', true) ? 'checked' : '' }}
                                    />
                                    <label class="form-check-label" for="requires_payment">
                                        Requires Payment
                                    </label>
                                </div>
                                <small class="form-text text-muted d-block mt-1">
                                    <i class="ri-information-line"></i> If unchecked, service will be free
                                </small>
                            </div>

                            <!-- Requires Courier Charge -->
                            <div class="col-md-6 mb-3">
                                <div class="form-check form-switch">
                                    <input
                                        class="form-check-input"
                                        type="checkbox"
                                        id="requires_courier_charge"
                                        name="requires_courier_charge"
                                        value="1"
                                        {{ old('requires_courier_charge', false) ? 'checked' : '' }}
                                    />
                                    <label class="form-check-label" for="requires_courier_charge">
                                        Apply Courier Charge
                                    </label>
                                </div>
                                <small class="form-text text-muted d-block mt-1">
                                    <i class="ri-information-line"></i> Courier charge will be calculated from charge settings based on location
                                </small>
                            </div>

                            <!-- Is Active -->
                            <div class="col-md-6 mb-3">
                                <div class="form-check form-switch">
                                    <input
                                        class="form-check-input"
                                        type="checkbox"
                                        id="is_active"
                                        name="is_active"
                                        value="1"
                                        {{ old('is_active', true) ? 'checked' : '' }}
                                    />
                                    <label class="form-check-label" for="is_active">
                                        Active
                                    </label>
                                </div>
                            </div>
                        </div>

                        @include('admin.partials.seo_fields', ['model' => null])

                        <div class="row mt-3">
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary">
                                    <i class="ri-save-line me-1"></i> Create Service
                                </button>
                                <a href="{{ route('admin.services.index') }}" class="btn btn-secondary">
                                    <i class="ri-close-line me-1"></i> Cancel
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Fields Management -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0">Service Fields</h4>
                    <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addFieldModal">
                        <i class="ri-add-line me-1"></i> Add Field
                    </button>
                </div>
                <div class="card-body">
                    <div id="fieldsList">
                        <p class="text-muted" id="noFieldsMessage">No fields added yet. Add fields to collect information from users.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- File Requirements Management -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0">File Requirements</h4>
                    <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addFileRequirementModal">
                        <i class="ri-add-line me-1"></i> Add File Requirement
                    </button>
                </div>
                <div class="card-body">
                    <div id="fileRequirementsList">
                        <p class="text-muted" id="noFileRequirementsMessage">No file requirements added yet. Add file requirements if users need to upload files.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Field Modal -->
<div class="modal fade" id="addFieldModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Field</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="addFieldForm">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Label <span class="text-danger">*</span></label>
                        <input type="text" name="label" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Field Name (snake_case) <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" pattern="[a-z_]+" required>
                        <small class="text-muted">Only lowercase letters and underscores</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Type <span class="text-danger">*</span></label>
                        <select name="type" class="form-select" required>
                            <option value="text">Text</option>
                            <option value="textarea">Textarea</option>
                            <option value="email">Email</option>
                            <option value="number">Number</option>
                            <option value="select">Select</option>
                            <option value="checkbox">Checkbox</option>
                            <option value="radio">Radio</option>
                            <option value="date">Date</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Placeholder</label>
                        <input type="text" name="placeholder" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Help Text</label>
                        <textarea name="help_text" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="mb-3">
                        <div class="form-check">
                            <input type="checkbox" name="is_required" value="1" class="form-check-input" id="fieldRequired">
                            <label class="form-check-label" for="fieldRequired">Required</label>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Order</label>
                        <input type="number" name="order" class="form-control" value="0" min="0">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Add Field</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Add File Requirement Modal -->
<div class="modal fade" id="addFileRequirementModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add File Requirement</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="addFileRequirementForm">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Label <span class="text-danger">*</span></label>
                        <input type="text" name="label" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Field Name (snake_case) <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" pattern="[a-z_]+" required>
                        <small class="text-muted">Only lowercase letters and underscores</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Allowed Types</label>
                        <input type="text" name="allowed_types" class="form-control" placeholder="e.g., pdf,jpg,png or * for all">
                        <small class="text-muted">Comma-separated file extensions or * for all types</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Max Size (KB)</label>
                        <input type="number" name="max_size" class="form-control" min="1" placeholder="e.g., 2048">
                    </div>
                    <div class="mb-3">
                        <div class="form-check">
                            <input type="checkbox" name="is_required" value="1" class="form-check-input" id="fileRequired">
                            <label class="form-check-label" for="fileRequired">Required</label>
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="form-check">
                            <input type="checkbox" name="allow_multiple" value="1" class="form-check-input" id="allowMultiple">
                            <label class="form-check-label" for="allowMultiple">Allow Multiple Files</label>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Order</label>
                        <input type="number" name="order" class="form-control" value="0" min="0">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Add File Requirement</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Image Cropper Modal -->
<div class="modal fade" id="imageCropperModal" tabindex="-1" role="dialog" aria-labelledby="imageCropperModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="imageCropperModalLabel">
                    <i class="ri-crop-line me-1"></i> Crop Service Image
                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-info mb-3">
                    <p class="mb-2 small">Adjust the crop area below. Use a 4:3 ratio (e.g., 800×600px) so the image fits the two-column service cards on mobile and desktop.</p>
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
                        <div class="bg-light rounded border mb-2 overflow-hidden" style="aspect-ratio: 4 / 3;">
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
                width: 800,
                height: 600,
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
                width: 800,
                height: 600,
                imageSmoothingEnabled: true,
                imageSmoothingQuality: 'high',
            });

            if (canvas) {
                canvas.toBlob(function(blob) {
                    const formData = new FormData();
                    formData.append('cropped_image', blob, 'service-image.jpg');
                    formData.append('_token', '{{ csrf_token() }}');

                    // Upload cropped image
                    fetch('{{ route("admin.services.upload-cropped-image") }}', {
                        method: 'POST',
                        body: formData
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success && data.path) {
                            imageHiddenInput.value = data.path;
                            previewImageImg.src = canvas.toDataURL();
                            imagePreview.style.display = 'block';
                            removeImageBtn.style.display = 'inline-block';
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
        removeImageBtn.style.display = 'none';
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

    // Fields and File Requirements Management
    let fieldsData = [];
    let fileRequirementsData = [];
    let fieldCounter = 0;
    let fileRequirementCounter = 0;

    // Handle Add Field Form
    const addFieldForm = document.getElementById('addFieldForm');
    if (addFieldForm) {
        addFieldForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(addFieldForm);
            const fieldData = {
                id: 'field_' + (++fieldCounter),
                label: formData.get('label'),
                name: formData.get('name'),
                type: formData.get('type'),
                placeholder: formData.get('placeholder') || '',
                help_text: formData.get('help_text') || '',
                is_required: formData.get('is_required') || '0',
                order: formData.get('order') || '0',
            };
            fieldsData.push(fieldData);
            renderFields();
            addFieldForm.reset();
            bootstrap.Modal.getInstance(document.getElementById('addFieldModal')).hide();
        });
    }

    // Handle Add File Requirement Form
    const addFileRequirementForm = document.getElementById('addFileRequirementForm');
    if (addFileRequirementForm) {
        addFileRequirementForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(addFileRequirementForm);
            const reqData = {
                id: 'req_' + (++fileRequirementCounter),
                label: formData.get('label'),
                name: formData.get('name'),
                description: formData.get('description') || '',
                allowed_types: formData.get('allowed_types') || '',
                max_size: formData.get('max_size') || '',
                is_required: formData.get('is_required') || '0',
                allow_multiple: formData.get('allow_multiple') || '0',
                order: formData.get('order') || '0',
            };
            fileRequirementsData.push(reqData);
            renderFileRequirements();
            addFileRequirementForm.reset();
            bootstrap.Modal.getInstance(document.getElementById('addFileRequirementModal')).hide();
        });
    }

    // Render Fields
    function renderFields() {
        const fieldsList = document.getElementById('fieldsList');
        const noFieldsMessage = document.getElementById('noFieldsMessage');
        
        if (fieldsData.length === 0) {
            fieldsList.innerHTML = '<p class="text-muted" id="noFieldsMessage">No fields added yet. Add fields to collect information from users.</p>';
            return;
        }

        noFieldsMessage?.remove();
        let html = '<div class="table-responsive"><table class="table table-bordered"><thead><tr><th>Label</th><th>Name</th><th>Type</th><th>Required</th><th>Order</th><th>Actions</th></tr></thead><tbody>';
        
        fieldsData.forEach((field, index) => {
            html += `<tr>
                <td>${field.label}</td>
                <td><code>${field.name}</code></td>
                <td><span class="badge bg-info">${field.type}</span></td>
                <td><span class="badge ${field.is_required === '1' ? 'bg-danger' : 'bg-secondary'}">${field.is_required === '1' ? 'Yes' : 'No'}</span></td>
                <td>${field.order}</td>
                <td>
                    <button type="button" class="btn btn-sm btn-danger" onclick="removeField('${field.id}')">
                        <i class="ri-delete-bin-line"></i>
                    </button>
                </td>
            </tr>`;
        });
        
        html += '</tbody></table></div>';
        fieldsList.innerHTML = html;
    }

    // Render File Requirements
    function renderFileRequirements() {
        const fileRequirementsList = document.getElementById('fileRequirementsList');
        const noFileRequirementsMessage = document.getElementById('noFileRequirementsMessage');
        
        if (fileRequirementsData.length === 0) {
            fileRequirementsList.innerHTML = '<p class="text-muted" id="noFileRequirementsMessage">No file requirements added yet. Add file requirements if users need to upload files.</p>';
            return;
        }

        noFileRequirementsMessage?.remove();
        let html = '<div class="table-responsive"><table class="table table-bordered"><thead><tr><th>Label</th><th>Name</th><th>Allowed Types</th><th>Max Size</th><th>Required</th><th>Multiple</th><th>Actions</th></tr></thead><tbody>';
        
        fileRequirementsData.forEach((req) => {
            html += `<tr>
                <td>${req.label}</td>
                <td><code>${req.name}</code></td>
                <td>${req.allowed_types || 'All'}</td>
                <td>${req.max_size ? req.max_size + ' KB' : 'No limit'}</td>
                <td><span class="badge ${req.is_required === '1' ? 'bg-danger' : 'bg-secondary'}">${req.is_required === '1' ? 'Yes' : 'No'}</span></td>
                <td><span class="badge ${req.allow_multiple === '1' ? 'bg-success' : 'bg-secondary'}">${req.allow_multiple === '1' ? 'Yes' : 'No'}</span></td>
                <td>
                    <button type="button" class="btn btn-sm btn-danger" onclick="removeFileRequirement('${req.id}')">
                        <i class="ri-delete-bin-line"></i>
                    </button>
                </td>
            </tr>`;
        });
        
        html += '</tbody></table></div>';
        fileRequirementsList.innerHTML = html;
    }

    // Remove Field
    window.removeField = function(fieldId) {
        if (confirm('Are you sure you want to remove this field?')) {
            fieldsData = fieldsData.filter(f => f.id !== fieldId);
            renderFields();
        }
    };

    // Remove File Requirement
    window.removeFileRequirement = function(reqId) {
        if (confirm('Are you sure you want to remove this file requirement?')) {
            fileRequirementsData = fileRequirementsData.filter(r => r.id !== reqId);
            renderFileRequirements();
        }
    };

    // Handle form submission - add fields and file requirements as hidden inputs
    const serviceForm = document.querySelector('form[action="{{ route("admin.services.store") }}"]');
    if (serviceForm) {
        serviceForm.addEventListener('submit', function(e) {
            // Remove existing hidden inputs if any
            document.querySelectorAll('input[name^="fields["], input[name^="file_requirements["]').forEach(el => el.remove());

            // Add fields as hidden inputs
            fieldsData.forEach((field, index) => {
                Object.keys(field).forEach(key => {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = `fields[${index}][${key}]`;
                    input.value = field[key];
                    serviceForm.appendChild(input);
                });
            });

            // Add file requirements as hidden inputs
            fileRequirementsData.forEach((req, index) => {
                Object.keys(req).forEach(key => {
                    if (key !== 'id') {
                        const input = document.createElement('input');
                        input.type = 'hidden';
                        input.name = `file_requirements[${index}][${key}]`;
                        input.value = req[key];
                        serviceForm.appendChild(input);
                    }
                });
            });
        });
    }
});
</script>
@endpush
@endsection

