@extends('layouts.admin')

@section('title', 'Edit Free Resource')

@php
use Illuminate\Support\Facades\Storage;
@endphp

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Edit Video Resource</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.free-resources.index') }}">Free Resources</a></li>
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
                    <h4 class="card-title mb-0">Edit Free Resource</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.free-resources.update', $freeResource) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <!-- Title -->
                            <div class="col-md-12 mb-3">
                                <label for="title" class="form-label">
                                    Resource Title <span class="text-danger">*</span>
                                </label>
                                <input
                                    id="title"
                                    name="title"
                                    type="text"
                                    required
                                    maxlength="255"
                                    class="form-control"
                                    placeholder="e.g., Introduction to Commercial Banking - Complete Guide"
                                    value="{{ old('title', $freeResource->title) }}"
                                />
                                @error('title')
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
                                    rows="5"
                                    class="form-control"
                                    placeholder="e.g., Learn the fundamentals of commercial banking, including how banks operate, types of banking services, and the role of banks in the economy. This description will be displayed on the homepage card (first 150 characters will be shown)."
                                >{{ old('description', $freeResource->description) }}</textarea>
                                <small class="form-text text-muted d-block mt-1">
                                    <i class="ri-information-line"></i> The first 150 characters of this description will be displayed on the homepage card.
                                </small>
                                @error('description')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Thumbnail Image Upload with Cropper -->
                            <div class="col-md-12 mb-3">
                                <label class="form-label">
                                    Thumbnail Image <span class="text-muted">(Optional)</span>
                                </label>
                                @if($freeResource->thumbnail_image)
                                    <div class="mb-2" id="current_thumbnail_container">
                                        <img src="{{ Storage::url($freeResource->thumbnail_image) }}" alt="Current thumbnail" id="current_thumbnail_preview" class="img-thumbnail" style="max-width: 300px; max-height: 200px;">
                                        <div class="mt-2">
                                            <a href="{{ Storage::url($freeResource->thumbnail_image) }}" target="_blank" class="text-primary">
                                                <i class="ri-image-line me-1"></i> View current thumbnail
                                            </a>
                                        </div>
                                    </div>
                                @endif
                                <div class="mb-2">
                                    <input type="file" id="thumbnail_image_input" accept="image/*" class="form-control" />
                                    <input type="hidden" id="thumbnail_image" name="thumbnail_image" value="{{ old('thumbnail_image', $freeResource->thumbnail_image) }}" />
                                    <small class="form-text text-muted d-block mt-1">
                                        <i class="ri-information-line"></i> Upload and crop a thumbnail image that will be displayed on the homepage. Recommended size: 1280x720px or 16:9 aspect ratio.
                                    </small>
                                </div>
                                <div id="thumbnail_preview_container" style="display: {{ $freeResource->thumbnail_image ? 'block' : 'none' }};" class="mt-2">
                                    <div class="border rounded p-2 bg-light" style="max-width: 300px;">
                                        <img id="thumbnail_preview" src="{{ $freeResource->thumbnail_image ? Storage::url($freeResource->thumbnail_image) : '' }}" alt="Thumbnail preview" class="img-fluid" style="max-width: 100%;" />
                                        <button type="button" class="btn btn-sm btn-danger mt-2" id="remove_thumbnail_btn">
                                            <i class="ri-delete-bin-line"></i> Remove
                                        </button>
                                    </div>
                                </div>
                                <button type="button" class="btn btn-sm btn-primary mt-2" id="open_thumbnail_cropper_btn" style="display: {{ $freeResource->thumbnail_image ? 'inline-block' : 'none' }};">
                                    <i class="ri-crop-line"></i> Crop Thumbnail
                                </button>
                                @error('thumbnail_image')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Show description on details page -->
                            <div class="col-md-12 mb-3">
                                <div class="form-check form-switch">
                                    <input
                                        class="form-check-input"
                                        type="checkbox"
                                        id="show_description_on_details_page"
                                        name="show_description_on_details_page"
                                        value="1"
                                        {{ old('show_description_on_details_page', $freeResource->show_description_on_details_page) ? 'checked' : '' }}
                                    />
                                    <label class="form-check-label" for="show_description_on_details_page">
                                        Show Description on Details Page
                                    </label>
                                </div>
                                <small class="form-text text-muted d-block mt-1">
                                    <i class="ri-information-line"></i> If unchecked, the description will not be shown on the details page.
                                </small>
                            </div>
                            <!-- Is Active -->
                            <div class="col-md-12 mb-3">
                                <div class="form-check form-switch">
                                    <input
                                        class="form-check-input"
                                        type="checkbox"
                                        id="is_active"
                                        name="is_active"
                                        value="1"
                                        {{ old('is_active', $freeResource->is_active) ? 'checked' : '' }}
                                    />
                                    <label class="form-check-label" for="is_active">
                                        Active (Display on frontend)
                                    </label>
                                </div>
                                <small class="form-text text-muted d-block mt-1">
                                    <i class="ri-information-line"></i> Only active resources will be displayed on the frontend.
                                </small>
                            </div>
                            <!-- order -->
                            <div class="col-md-12 mb-3">
                                <label for="order" class="form-label">Order <span class="text-muted">(Optional)</span></label>
                                <input type="number" class="form-control" id="order" name="order" value="{{ old('order', $freeResource->order) }}" min="0">
                                <small class="form-text text-muted d-block mt-1">
                                    <i class="ri-information-line"></i> The order of the resource in the list. The lowest number will be displayed first.
                                </small>
                            </div>
                        </div>

                        <!-- Resource Items Section -->
                        <div class="row mt-4">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-header d-flex justify-content-between align-items-center">
                                        <div>
                                            <h5 class="card-title mb-0">Resource Items</h5>
                                            <p class="text-muted small mb-0">Add multiple items (PDF, image, YouTube video, audio, or link) to this resource.</p>
                                        </div>
                                        <button type="button" class="btn btn-sm btn-primary" id="add_resource_item_btn">
                                            <i class="ri-add-line me-1"></i> Add Item
                                        </button>
                                    </div>
                                    <div class="card-body">
                                        <div id="resource_items_container">
                                            @forelse($freeResource->items as $item)
                                                <div class="card mb-3 resource-item-card" data-item-id="{{ $item->id }}">
                                                    <div class="card-body">
                                                        <div class="d-flex justify-content-between align-items-start">
                                                            <div class="flex-grow-1">
                                                                <h6 class="mb-1">{{ $item->title ?: 'Untitled Item' }}</h6>
                                                                <p class="text-muted small mb-2">{{ $item->description }}</p>
                                                                <div class="d-flex gap-2">
                                                                    <span class="badge bg-info">{{ ucfirst($item->item_type) }}</span>
                                                                    <span class="badge {{ $item->is_active ? 'bg-success' : 'bg-secondary' }}">
                                                                        {{ $item->is_active ? 'Active' : 'Inactive' }}
                                                                    </span>
                                                                </div>
                                                            </div>
                                                            <div class="d-flex gap-2">
                                                                <button type="button" class="btn btn-sm btn-primary edit-item-btn" data-item-id="{{ $item->id }}">
                                                                    <i class="ri-edit-line"></i>
                                                                </button>
                                                                <button type="button" class="btn btn-sm btn-danger delete-item-btn" data-item-id="{{ $item->id }}">
                                                                    <i class="ri-delete-bin-line"></i>
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @empty
                                                <p class="text-muted">No items added yet. Click "Add Item" to add resource items.</p>
                                            @endforelse
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Form Actions -->
                        <div class="row mt-4">
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary">
                                    <i class="ri-save-line me-1"></i> Update Resource
                                </button>
                                <a href="{{ route('admin.free-resources.index') }}" class="btn btn-light">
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

<!-- Add/Edit Resource Item Modal -->
<div class="modal fade" id="resourceItemModal" tabindex="-1" aria-labelledby="resourceItemModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="resourceItemModalLabel">Add Resource Item</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="resource_item_form" enctype="multipart/form-data">
                    <input type="hidden" id="item_id" value="">
                    
                    <!-- Item Type -->
                    <div class="mb-3">
                        <label for="item_type" class="form-label">Item Type <span class="text-danger">*</span></label>
                        <select class="form-select" id="item_type" name="item_type" required>
                            <option value="">Select Type</option>
                            <option value="pdf">PDF</option>
                            <option value="image">Image</option>
                            <option value="audio">Audio</option>
                            <option value="link">Link</option>
                        </select>
                    </div>

                    <!-- Title -->
                    <div class="mb-3">
                        <label for="item_title" class="form-label">Title <span class="text-muted">(Optional)</span></label>
                        <input type="text" class="form-control" id="item_title" name="title" placeholder="Enter item title">
                    </div>

                    <!-- Description -->
                    <div class="mb-3">
                        <label for="item_description" class="form-label">Description <span class="text-muted">(Optional)</span></label>
                        <textarea class="form-control" id="item_description" name="description" rows="3" placeholder="Enter item description"></textarea>
                    </div>

                    <!-- File Upload (for PDF, Image, Audio) -->
                    <div class="mb-3" id="item_file_container" style="display: none;">
                        <label for="item_file" class="form-label">File <span id="file_required_label" class="text-danger">*</span></label>
                        <input type="file" class="form-control" id="item_file" name="file" accept="">
                        <small class="form-text text-muted">Max file size: 10MB. Leave empty to keep existing file.</small>
                        <div id="current_file_info" class="mt-2" style="display: none;">
                            <small class="text-muted">Current file: <span id="current_file_name"></span></small>
                        </div>
                    </div>

                    <!-- Resource Link (for Link type) -->
                    <div class="mb-3" id="item_link_container" style="display: none;">
                        <label for="item_link" class="form-label">Link URL <span class="text-danger">*</span></label>
                        <input type="url" class="form-control" id="item_link" name="resource_link" placeholder="https://example.com">
                    </div>

                    <!-- Order -->
                    <div class="mb-3">
                        <label for="item_order" class="form-label">Order <span class="text-muted">(Optional)</span></label>
                        <input type="number" class="form-control" id="item_order" name="order" value="0" min="0">
                    </div>

                    <!-- Is Active -->
                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="item_is_active" name="is_active" value="1" checked>
                            <label class="form-check-label" for="item_is_active">Active</label>
                        </div>
                    </div>

                    <!-- Is Downloadable -->
                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="item_is_downloadable" name="is_downloadable" value="1" checked>
                            <label class="form-check-label" for="item_is_downloadable">Allow Download</label>
                        </div>
                        <small class="form-text text-muted d-block mt-1">
                            <i class="ri-information-line"></i> If unchecked, visitors cannot download this item.
                        </small>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="save_item_btn">
                    <i class="ri-save-line me-1"></i> Save Item
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Thumbnail Cropper Modal -->
<div class="modal fade" id="thumbnailCropperModal" tabindex="-1" aria-labelledby="thumbnailCropperModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="thumbnailCropperModalLabel">Crop Thumbnail Image (16:9 Ratio)</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-8">
                        <div class="border rounded p-2 bg-white" style="min-height: 400px;">
                            <img id="cropperThumbnailImage" class="img-fluid" style="max-width: 100%; display: block;" />
                        </div>
                        <div class="d-flex gap-2 mt-3">
                            <button type="button" class="btn btn-sm btn-outline-primary" id="set_aspect_ratio_btn">Set 16:9 Ratio</button>
                            <button type="button" class="btn btn-sm btn-outline-secondary" id="reset_cropper_btn">Reset</button>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Preview</label>
                        <div class="ratio ratio-16x9 bg-light rounded border mb-2">
                            <img id="previewThumbnailImage" class="cropper-preview" style="width: 100%; height: 100%; object-fit: cover;" />
                        </div>
                        <p class="text-muted small mb-0">
                            This preview shows how the cropped image will appear on the homepage.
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
#cropperThumbnailImage {
    max-width: 100%;
    display: block;
}
</style>
@endpush

@push('scripts')
<script src="{{ asset('admin-assets/js/vendor/cropper.min.js') }}"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Thumbnail cropper variables
    let thumbnailCropper = null;
    const thumbnailInput = document.getElementById('thumbnail_image_input');
    const thumbnailHiddenInput = document.getElementById('thumbnail_image');
    const thumbnailPreview = document.getElementById('thumbnail_preview');
    const thumbnailPreviewContainer = document.getElementById('thumbnail_preview_container');
    const openCropperBtn = document.getElementById('open_thumbnail_cropper_btn');
    const removeThumbnailBtn = document.getElementById('remove_thumbnail_btn');
    const cropperModal = new bootstrap.Modal(document.getElementById('thumbnailCropperModal'));
    const cropperImage = document.getElementById('cropperThumbnailImage');
    const previewImage = document.getElementById('previewThumbnailImage');
    const applyCropBtn = document.getElementById('applyCropBtn');
    const setAspectRatioBtn = document.getElementById('set_aspect_ratio_btn');
    const resetCropperBtn = document.getElementById('reset_cropper_btn');
    
    // Thumbnail cropper functionality
    if (thumbnailInput) {
        thumbnailInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    cropperImage.src = e.target.result;
                    cropperModal.show();
                };
                reader.readAsDataURL(file);
            }
        });
    }

    // Initialize cropper when modal is shown
    document.getElementById('thumbnailCropperModal').addEventListener('shown.bs.modal', function() {
        if (cropperImage.src) {
            setTimeout(function() {
                initThumbnailCropper();
            }, 100);
        }
    });

    // Destroy cropper when modal is hidden
    document.getElementById('thumbnailCropperModal').addEventListener('hidden.bs.modal', function() {
        destroyThumbnailCropper();
    });

    function initThumbnailCropper() {
        destroyThumbnailCropper();
        
        if (!cropperImage || !cropperImage.src) return;
        
        if (typeof Cropper === 'undefined') {
            console.error('CropperJS library not available');
            return;
        }

        thumbnailCropper = new Cropper(cropperImage, {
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
                updateThumbnailPreview();
            },
            crop: function() {
                updateThumbnailPreview();
            }
        });
    }

    function destroyThumbnailCropper() {
        if (thumbnailCropper) {
            thumbnailCropper.destroy();
            thumbnailCropper = null;
        }
    }

    function updateThumbnailPreview() {
        if (thumbnailCropper && previewImage) {
            const canvas = thumbnailCropper.getCroppedCanvas({
                width: 1280,
                height: 720,
            });
            if (canvas) {
                previewImage.src = canvas.toDataURL();
            }
        }
    }

    // Apply crop
    if (applyCropBtn) {
        applyCropBtn.addEventListener('click', function() {
            if (thumbnailCropper) {
                const canvas = thumbnailCropper.getCroppedCanvas({
                    width: 1280,
                    height: 720,
                });
                
                if (canvas) {
                    const imageData = canvas.toDataURL('image/jpeg', 0.9);
                    
                    fetch('{{ route("admin.free-resources.upload-cropped-thumbnail") }}', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Content-Type': 'application/json',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({ image: imageData })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            thumbnailHiddenInput.value = data.path;
                            thumbnailPreview.src = data.url;
                            thumbnailPreviewContainer.style.display = 'block';
                            openCropperBtn.style.display = 'inline-block';
                            if (document.getElementById('current_thumbnail_container')) {
                                document.getElementById('current_thumbnail_container').style.display = 'none';
                            }
                            cropperModal.hide();
                        } else {
                            alert('Error uploading thumbnail: ' + (data.message || 'Unknown error'));
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Error uploading thumbnail');
                    });
                }
            }
        });
    }

    // Set aspect ratio
    if (setAspectRatioBtn) {
        setAspectRatioBtn.addEventListener('click', function() {
            if (thumbnailCropper) {
                thumbnailCropper.setAspectRatio(16 / 9);
            }
        });
    }

    // Reset cropper
    if (resetCropperBtn) {
        resetCropperBtn.addEventListener('click', function() {
            if (thumbnailCropper) {
                thumbnailCropper.reset();
            }
        });
    }

    // Open cropper button
    if (openCropperBtn) {
        openCropperBtn.addEventListener('click', function() {
            if (thumbnailPreview.src) {
                cropperImage.src = thumbnailPreview.src;
                cropperModal.show();
            } else {
                thumbnailInput.click();
            }
        });
    }

    // Remove thumbnail
    if (removeThumbnailBtn) {
        removeThumbnailBtn.addEventListener('click', function() {
            thumbnailHiddenInput.value = '';
            thumbnailPreview.src = '';
            thumbnailPreviewContainer.style.display = 'none';
            openCropperBtn.style.display = 'none';
            thumbnailInput.value = '';
            if (document.getElementById('current_thumbnail_container')) {
                document.getElementById('current_thumbnail_container').style.display = 'block';
            }
        });
    }

    // Resource Items Management
    const itemsContainer = document.getElementById('resource_items_container');
    const addItemBtn = document.getElementById('add_resource_item_btn');
    const itemModal = new bootstrap.Modal(document.getElementById('resourceItemModal'));
    const itemForm = document.getElementById('resource_item_form');
    const itemTypeSelect = document.getElementById('item_type');
    const itemFileContainer = document.getElementById('item_file_container');
    const itemLinkContainer = document.getElementById('item_link_container');
    const itemFileInput = document.getElementById('item_file');
    const saveItemBtn = document.getElementById('save_item_btn');
    const currentFileInfo = document.getElementById('current_file_info');
    const currentFileName = document.getElementById('current_file_name');
    const fileRequiredLabel = document.getElementById('file_required_label');
    const resourceId = {{ $freeResource->id }};

    // Show/hide fields based on item type
    if (itemTypeSelect) {
        itemTypeSelect.addEventListener('change', function() {
            const type = this.value;
            if (type === 'link') {
                itemFileContainer.style.display = 'none';
                itemLinkContainer.style.display = 'block';
                itemFileInput.removeAttribute('required');
                if (fileRequiredLabel) fileRequiredLabel.style.display = 'none';
                document.getElementById('item_link').setAttribute('required', 'required');
            } else if (type === 'pdf' || type === 'image' || type === 'audio') {
                itemFileContainer.style.display = 'block';
                itemLinkContainer.style.display = 'none';
                // Only require file if it's a new item (no item_id)
                const itemId = document.getElementById('item_id').value;
                if (!itemId) {
                    itemFileInput.setAttribute('required', 'required');
                    if (fileRequiredLabel) fileRequiredLabel.style.display = 'inline';
                } else {
                    itemFileInput.removeAttribute('required');
                    if (fileRequiredLabel) fileRequiredLabel.style.display = 'none';
                }
                document.getElementById('item_link').removeAttribute('required');
                
                // Set accept attribute based on type
                if (type === 'pdf') {
                    itemFileInput.setAttribute('accept', '.pdf');
                } else if (type === 'image') {
                    itemFileInput.setAttribute('accept', 'image/*');
                } else if (type === 'audio') {
                    itemFileInput.setAttribute('accept', 'audio/*');
                }
            } else {
                itemFileContainer.style.display = 'none';
                itemLinkContainer.style.display = 'none';
            }
        });
    }

    // Add Item Button
    if (addItemBtn) {
        addItemBtn.addEventListener('click', function() {
            document.getElementById('resourceItemModalLabel').textContent = 'Add Resource Item';
            itemForm.reset();
            document.getElementById('item_id').value = '';
            itemFileContainer.style.display = 'none';
            itemLinkContainer.style.display = 'none';
            if (currentFileInfo) currentFileInfo.style.display = 'none';
            itemModal.show();
        });
    }

    // Edit Item Button
    if (itemsContainer) {
        itemsContainer.addEventListener('click', function(e) {
            if (e.target.closest('.edit-item-btn')) {
                const btn = e.target.closest('.edit-item-btn');
                const itemId = btn.dataset.itemId;
                
                // Fetch item data
                fetch(`/admin/free-resources/${resourceId}/items/${itemId}`, {
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success && data.item) {
                        const item = data.item;
                        document.getElementById('resourceItemModalLabel').textContent = 'Edit Resource Item';
                        document.getElementById('item_id').value = item.id;
                        document.getElementById('item_type').value = item.item_type;
                        document.getElementById('item_title').value = item.title || '';
                        document.getElementById('item_description').value = item.description || '';
                        document.getElementById('item_order').value = item.order || 0;
                        document.getElementById('item_is_active').checked = item.is_active;
                        document.getElementById('item_is_downloadable').checked = item.is_downloadable !== false;
                        document.getElementById('item_link').value = item.resource_link || '';
                        
                        // Show current file info if exists
                        if (item.file_path && currentFileInfo && currentFileName) {
                            const fileName = item.file_path.split('/').pop();
                            currentFileName.textContent = fileName;
                            currentFileInfo.style.display = 'block';
                        } else if (currentFileInfo) {
                            currentFileInfo.style.display = 'none';
                        }
                        
                        // Trigger change event to show/hide fields
                        if (itemTypeSelect) {
                            itemTypeSelect.dispatchEvent(new Event('change'));
                        }
                        
                        itemModal.show();
                    } else {
                        alert('Error loading item data');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error loading item data');
                });
            }
        });

        // Delete Item Button
        itemsContainer.addEventListener('click', function(e) {
            if (e.target.closest('.delete-item-btn')) {
                const btn = e.target.closest('.delete-item-btn');
                const itemId = btn.dataset.itemId;
                
                if (confirm('Are you sure you want to delete this item? This action cannot be undone.')) {
                    fetch(`/admin/free-resources/${resourceId}/items/${itemId}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json'
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            // Remove item card from DOM
                            btn.closest('.resource-item-card').remove();
                            
                            // Show message if no items left
                            if (itemsContainer.querySelectorAll('.resource-item-card').length === 0) {
                                itemsContainer.innerHTML = '<p class="text-muted">No items added yet. Click "Add Item" to add resource items.</p>';
                            }
                        } else {
                            alert('Error deleting item: ' + (data.message || 'Unknown error'));
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Error deleting item');
                    });
                }
            }
        });
    }

    // Save Item
    if (saveItemBtn) {
        saveItemBtn.addEventListener('click', function() {
            const itemId = document.getElementById('item_id').value;
            const formData = new FormData(itemForm);
            const itemType = formData.get('item_type');
            
            // Validate required fields
            if (!itemType) {
                alert('Please select an item type');
                return;
            }
            
            if (itemType === 'link' && !formData.get('resource_link')) {
                alert('Please enter a link URL');
                return;
            }
            
            // For new items, file is required for pdf/image/audio
            if (!itemId && (itemType === 'pdf' || itemType === 'image' || itemType === 'audio') && !itemFileInput.files[0]) {
                alert('Please select a file');
                return;
            }

            const url = itemId 
                ? `/admin/free-resources/${resourceId}/items/${itemId}`
                : `/admin/free-resources/${resourceId}/items`;
            
            const method = itemId ? 'PUT' : 'POST';

            // Add CSRF token
            formData.append('_token', '{{ csrf_token() }}');
            if (itemId) {
                formData.append('_method', 'PUT');
            }

            saveItemBtn.disabled = true;
            saveItemBtn.innerHTML = '<i class="ri-loader-4-line me-1 animate-spin"></i> Saving...';

            fetch(url, {
                method: method,
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                saveItemBtn.disabled = false;
                saveItemBtn.innerHTML = '<i class="ri-save-line me-1"></i> Save Item';
                
                if (data.success) {
                    itemModal.hide();
                    // Reload page to show updated items
                    window.location.reload();
                } else {
                    alert('Error saving item: ' + (data.message || 'Unknown error'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                saveItemBtn.disabled = false;
                saveItemBtn.innerHTML = '<i class="ri-save-line me-1"></i> Save Item';
                alert('Error saving item');
            });
        });
    }
});
</script>
@endpush
@endsection

