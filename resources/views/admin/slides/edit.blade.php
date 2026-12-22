@extends('layouts.admin')

@section('title', 'Edit Slide')

@push('styles')
<style>
    .cropper-container {
        max-width: 100%;
        direction: ltr !important;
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
    #cropperSection {
        display: none;
    }
    #cropperSection.show {
        display: block;
    }
</style>
@endpush

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Edit Slide</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.slides.index') }}">Homepage Slider</a></li>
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
                    <h4 class="card-title mb-0">Edit Slide</h4>
                </div>
                <div class="card-body">
                    <form id="slideForm" action="{{ route('admin.slides.update', $slide) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <div class="col-12 mb-2">
                                <h5 class="mb-1"><i class="ri-text me-1"></i> Slide Text <span class="text-muted">(Optional)</span></h5>
                                <p class="text-muted small mb-0">Leave all fields blank to create an image-only slide with no overlay text.</p>
                            </div>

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
                                    placeholder="e.g., Master the Art of Banking Excellence"
                                    value="{{ old('title', $slide->title) }}"
                                />
                                <small class="form-text text-muted d-block mt-1">
                                    <i class="ri-information-line"></i> Main heading text displayed on the slide. Keep it concise and impactful.
                                </small>
                                @error('title')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Subtitle -->
                            <div class="col-md-6 mb-3">
                                <label for="subtitle" class="form-label">
                                    Subtitle <span class="text-muted">(Optional)</span>
                                </label>
                                <input
                                    id="subtitle"
                                    name="subtitle"
                                    type="text"
                                    maxlength="255"
                                    class="form-control"
                                    placeholder="e.g., Banking Excellence"
                                    value="{{ old('subtitle', $slide->subtitle) }}"
                                />
                                <small class="form-text text-muted d-block mt-1">
                                    <i class="ri-information-line"></i> Secondary text, often styled with gradient or different color.
                                </small>
                                @error('subtitle')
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
                                    value="{{ old('order', $slide->order) }}"
                                />
                                <small class="form-text text-muted d-block mt-1">
                                    <i class="ri-information-line"></i> Lower numbers appear first. Use 0, 1, 2, etc. to control sequence.
                                </small>
                                @error('order')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Description -->
                            <div class="col-md-12 mb-3">
                                <label for="description" class="form-label">
                                    Description <span class="text-muted">(Optional)</span>
                                </label>
                                <textarea
                                    id="description"
                                    name="description"
                                    rows="3"
                                    class="form-control"
                                    placeholder="e.g., Transform your banking career with our comprehensive coaching programs designed by industry experts."
                                >{{ old('description', $slide->description) }}</textarea>
                                <small class="form-text text-muted d-block mt-1">
                                    <i class="ri-information-line"></i> Supporting text below the title. Keep it engaging and informative.
                                </small>
                                @error('description')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Slide Link -->
                        <div class="row mb-4">
                            <div class="col-md-12 mb-3">
                                <label for="link" class="form-label">
                                    Slide Link <span class="text-muted">(Optional)</span>
                                </label>
                                <input
                                    id="link"
                                    name="link"
                                    type="text"
                                    maxlength="255"
                                    class="form-control"
                                    placeholder="e.g., /courses or https://example.com"
                                    value="{{ old('link', $slide->link) }}"
                                />
                                <small class="form-text text-muted d-block mt-1">
                                    <i class="ri-information-line"></i> If provided, clicking anywhere on the slide will navigate to this URL. Can be relative or full URL. This takes precedence over button links.
                                </small>
                                @error('link')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Background Image with Cropper -->
                        <div class="mb-4">
                            <div class="border rounded p-3 bg-light">
                                <label class="form-label fw-semibold mb-3">
                                    <i class="ri-image-line me-1"></i> Background Image <span class="text-danger">*</span>
                                </label>
                                <input
                                    type="file"
                                    id="imageInput"
                                    accept="image/*"
                                    class="form-control"
                                />
                                <input type="hidden" id="background_image" name="background_image" value="{{ $slide->background_image }}" />
                                <small class="form-text text-muted d-block mt-2">
                                    <i class="ri-information-line"></i> <strong>Recommended:</strong> 1920x1080px or larger (16:9 ratio). Click "Choose Image" to select and crop your image.
                                </small>
                                
                                <!-- Image Preview -->
                                <div id="imagePreviewSection" class="mt-3">
                                    @if($slide->background_image_url)
                                        <label class="form-label fw-semibold">Current Image</label>
                                        <div class="border rounded p-2 bg-white d-inline-block">
                                            <img id="imagePreview" src="{{ $slide->background_image_url }}" alt="Preview" class="img-thumbnail" style="max-height: 200px;" />
                                        </div>
                                        <p class="text-muted small mt-2 mb-0">
                                            <button type="button" id="changeImageBtn" class="btn btn-sm btn-outline-primary">
                                                <i class="ri-image-edit-line me-1"></i> Change Image
                                            </button>
                                        </p>
                                    @endif
                                </div>
                                @error('background_image')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Buttons Section -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h5 class="mb-3"><i class="ri-links-line me-1"></i> Call-to-Action Buttons</h5>
                            </div>
                            
                            <!-- First Button -->
                            <div class="col-md-6 mb-3">
                                <label for="button_text" class="form-label">
                                    First Button Text <span class="text-muted">(Optional)</span>
                                </label>
                                <input
                                    id="button_text"
                                    name="button_text"
                                    type="text"
                                    maxlength="255"
                                    class="form-control"
                                    placeholder="e.g., Start Your Journey"
                                    value="{{ old('button_text', $slide->button_text) }}"
                                />
                                <small class="form-text text-muted d-block mt-1">
                                    <i class="ri-information-line"></i> Primary button text. Use action-oriented text like "Get Started", "Learn More", etc.
                                </small>
                                @error('button_text')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="button_link" class="form-label">
                                    First Button Link <span class="text-muted">(Optional)</span>
                                </label>
                                <input
                                    id="button_link"
                                    name="button_link"
                                    type="text"
                                    maxlength="255"
                                    class="form-control"
                                    placeholder="e.g., /courses or https://example.com"
                                    value="{{ old('button_link', $slide->button_link) }}"
                                />
                                <small class="form-text text-muted d-block mt-1">
                                    <i class="ri-information-line"></i> URL where the first button should navigate. Can be relative or full URL.
                                </small>
                                @error('button_link')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Second Button -->
                            <div class="col-md-6 mb-3">
                                <label for="button2_text" class="form-label">
                                    Second Button Text <span class="text-muted">(Optional)</span>
                                </label>
                                <input
                                    id="button2_text"
                                    name="button2_text"
                                    type="text"
                                    maxlength="255"
                                    class="form-control"
                                    placeholder="e.g., Learn More"
                                    value="{{ old('button2_text', $slide->button2_text) }}"
                                />
                                <small class="form-text text-muted d-block mt-1">
                                    <i class="ri-information-line"></i> Secondary button text. Usually styled as outline/secondary button.
                                </small>
                                @error('button2_text')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="button2_link" class="form-label">
                                    Second Button Link <span class="text-muted">(Optional)</span>
                                </label>
                                <input
                                    id="button2_link"
                                    name="button2_link"
                                    type="text"
                                    maxlength="255"
                                    class="form-control"
                                    placeholder="e.g., /about or https://example.com"
                                    value="{{ old('button2_link', $slide->button2_link) }}"
                                />
                                <small class="form-text text-muted d-block mt-1">
                                    <i class="ri-information-line"></i> URL where the second button should navigate. Can be relative or full URL.
                                </small>
                                @error('button2_link')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Status -->
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label class="form-label d-block">Status</label>
                                <input type="hidden" name="is_active" value="0">
                                <div class="form-check form-switch">
                                    <input
                                        type="checkbox"
                                        id="is_active"
                                        name="is_active"
                                        value="1"
                                        class="form-check-input"
                                        {{ old('is_active', $slide->is_active) ? 'checked' : '' }}
                                    />
                                    <label for="is_active" class="form-check-label">
                                        <strong>Active</strong>
                                    </label>
                                </div>
                                <small class="form-text text-muted d-block mt-1">
                                    <i class="ri-information-line"></i> Only active slides will be displayed on the homepage.
                                </small>
                            </div>
                        </div>

                        <div class="mt-4 pt-3 border-top">
                            <button type="submit" id="submitBtn" class="btn btn-primary">
                                <span id="submitSpinner" class="spinner-border spinner-border-sm me-1 d-none" role="status" aria-hidden="true"></span>
                                <i id="submitIcon" class="ri-save-line me-1"></i>
                                <span id="submitText">Update Slide</span>
                            </button>
                            <a href="{{ route('admin.slides.index') }}" class="btn btn-secondary ms-2">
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
<div class="modal fade" id="imageCropperModal" tabindex="-1" role="dialog" aria-labelledby="imageCropperModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="imageCropperModalLabel">
                    <i class="ri-crop-line me-1"></i> Crop Your Image
                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-info mb-3">
                    <p class="mb-2 small">Adjust the crop area below. The cropped portion will be used as the slide background. Recommended: 16:9 aspect ratio.</p>
                    <div class="d-flex gap-2">
                        <button type="button" id="setAspectRatioBtn" class="btn btn-sm btn-primary">
                            <i class="ri-aspect-ratio-line me-1"></i> Set 16:9 Ratio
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
                        <div class="ratio ratio-16x9 bg-light rounded border mb-2">
                            <img id="previewImage" class="cropper-preview" style="width: 100%; height: 100%; object-fit: cover;" />
                        </div>
                        <p class="text-muted small mb-0">
                            This preview shows how the cropped area will appear in the slider.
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
@endsection

@push('scripts')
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
        
        // Return the cropper instance for method calls, or jQuery object for chaining
        return (typeof options === 'string' && result !== null) ? result : this;
    };
}

$(document).ready(function() {
    'use strict';
    
    // Check if jQuery cropper plugin is available
    if (typeof $.fn.cropper === 'undefined') {
        alert('Image cropper library failed to load. Please refresh the page.');
        return;
    }
    
    initializeCropperApp();
});

function initializeCropperApp() {
    'use strict';

    let cropper = null;
    let currentImageSrc = null;
    const $imageInput = $('#imageInput');
    const $imagePreviewSection = $('#imagePreviewSection');
    const $imagePreview = $('#imagePreview');
    const $changeImageBtn = $('#changeImageBtn');
    const $cropperImage = $('#cropperImage');
    const $previewImage = $('#previewImage');
    const $backgroundImageInput = $('#background_image');
    const $submitBtn = $('#submitBtn');
    const $submitSpinner = $('#submitSpinner');
    const $submitIcon = $('#submitIcon');
    const $submitText = $('#submitText');
    const $setAspectRatioBtn = $('#setAspectRatioBtn');
    const $resetCropperBtn = $('#resetCropperBtn');
    const $applyCropBtn = $('#applyCropBtn');
    const $slideForm = $('#slideForm');
    const $imageCropperModal = $('#imageCropperModal');
    let modal = null;
    
    // Initialize Bootstrap modal
    if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
        modal = new bootstrap.Modal($imageCropperModal[0]);
    } else {
        // Fallback: use jQuery to show/hide modal
        modal = {
            show: function() {
                $imageCropperModal.modal('show');
            },
            hide: function() {
                $imageCropperModal.modal('hide');
            }
        };
    }
    const originalImage = '{{ $slide->background_image }}';

    // Handle image file selection
    $imageInput.on('change', function(event) {
        const file = event.target.files[0];
        if (!file) return;

        if (!file.type.match('image.*')) {
            alert('Please select an image file');
            return;
        }

        if (file.size > 10 * 1024 * 1024) {
            alert('Image size should be less than 10MB');
            return;
        }

        const reader = new FileReader();
        reader.onload = function(e) {
            currentImageSrc = e.target.result;
            openCropperModal(e.target.result);
        };
        reader.readAsDataURL(file);
    });

    // Handle change image button
    $changeImageBtn.on('click', function() {
        $imageInput.click();
    });

    // Open cropper modal
    function openCropperModal(imageSrc) {
        currentImageSrc = imageSrc;
        modal.show();
    }

    // Initialize cropper when modal is shown
    $imageCropperModal.on('shown.bs.modal', function() {
        if (currentImageSrc) {
            // Small delay to ensure modal is fully rendered
            setTimeout(function() {
                initCropper(currentImageSrc);
            }, 100);
        }
    });

    // Initialize CropperJS
    function initCropper(imageSrc) {
        destroyCropper();
        
        if ($cropperImage.length === 0) {
            return;
        }
        
        // Set image source
        $cropperImage.attr('src', imageSrc);
        
        // Wait for image to load
        $cropperImage.off('load').on('load', function() {
            try {
                // Initialize cropper using jQuery plugin syntax
                $cropperImage.cropper({
                    aspectRatio: 16 / 9,
                    viewMode: 1,
                    dragMode: 'move',
                    autoCropArea: 1,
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
                
                cropper = $cropperImage.data('cropper');
            } catch (error) {
                alert('Error initializing image cropper: ' + error.message);
            }
        });
        
        $cropperImage.off('error').on('error', function() {
            alert('Error loading image. Please try again.');
        });
        
        // If image is already loaded
        const cropperImageEl = $cropperImage[0];
        if (cropperImageEl.complete && cropperImageEl.naturalWidth > 0) {
            $cropperImage.trigger('load');
        }
    }

    // Update preview image
    function updatePreview() {
        if (cropper && $previewImage.length > 0) {
            const canvas = cropper.getCroppedCanvas({
                width: 1920,
                height: 1080,
            });
            if (canvas) {
                $previewImage.attr('src', canvas.toDataURL());
            }
        }
    }

    // Set aspect ratio
    $setAspectRatioBtn.on('click', function() {
        if (cropper) {
            cropper.setAspectRatio(16 / 9);
        }
    });

    // Reset cropper
    $resetCropperBtn.on('click', function() {
        if (cropper) {
            cropper.reset();
        }
    });

    // Apply crop
    $applyCropBtn.on('click', function() {
        if (!cropper) {
            alert('Please wait for the cropper to initialize');
            return;
        }

        const canvas = cropper.getCroppedCanvas({
            width: 1920,
            height: 1080,
            imageSmoothingEnabled: true,
            imageSmoothingQuality: 'high',
        });
        
        if (!canvas) {
            alert('Failed to get cropped canvas');
            return;
        }
        
        const croppedImageData = canvas.toDataURL('image/jpeg', 0.9);
        
        // Set the cropped image data
        $backgroundImageInput.val(croppedImageData);
        
        // Update preview
        $imagePreview.attr('src', croppedImageData);
        $imagePreviewSection.show();
        
        // Hide modal
        modal.hide();
        
        // Destroy cropper
        destroyCropper();
    });

    // Destroy cropper
    function destroyCropper() {
        if ($cropperImage.length > 0 && $cropperImage.data('cropper')) {
            $cropperImage.cropper('destroy');
        }
        cropper = null;
    }

    // Cleanup when modal is hidden
    $imageCropperModal.on('hidden.bs.modal', function() {
        destroyCropper();
    });

    // Handle form submission
    $slideForm.on('submit', function(e) {
        e.preventDefault();
        
        // Get cropped image data from hidden input, or use original if no new image
        let imageData = $backgroundImageInput.val();
        if (!imageData) {
            imageData = originalImage;
        }

        if (!imageData) {
            alert('Please select and crop an image');
            return;
        }

        // Set loading state
        $submitBtn.prop('disabled', true);
        $submitSpinner.removeClass('d-none');
        $submitIcon.addClass('d-none');
        $submitText.text('Updating...');

        // Submit the form
        $slideForm[0].submit();
    });

    // Cleanup on page unload
    $(window).on('beforeunload', function() {
        destroyCropper();
    });
}
</script>
@endpush
