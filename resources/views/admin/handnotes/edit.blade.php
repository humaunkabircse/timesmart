@extends('layouts.admin')

@section('title', 'Edit Handnote')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Edit Handnote</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.handnotes.index') }}">Handnotes</a></li>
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
                    <h4 class="card-title mb-0">Edit Handnote</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.handnotes.update', $handnote) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <!-- Title -->
                            <div class="col-md-12 mb-3">
                                <label for="title" class="form-label">
                                    Title <span class="text-danger">*</span>
                                </label>
                                <input
                                    id="title"
                                    name="title"
                                    type="text"
                                    required
                                    maxlength="255"
                                    class="form-control"
                                    placeholder="e.g., Banking Fundamentals"
                                    value="{{ old('title', $handnote->title) }}"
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
                                    placeholder="Enter a detailed description for this handnote. A portion of this description will be shown on the homepage."
                                >{{ old('description', $handnote->description) }}</textarea>
                                @error('description')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                                <small class="form-text text-muted d-block mt-1">
                                    <i class="ri-information-line"></i> A portion of this description will be displayed on the homepage handnote section.
                                </small>
                            </div>

                            <!-- Type -->
                            <div class="col-md-12 mb-3">
                                <label for="type" class="form-label">
                                    Type <span class="text-danger">*</span>
                                </label>
                                <select id="type" name="type" class="form-select" required>
                                    <option value="">Select Type</option>
                                    <option value="print_copy" {{ old('type', $handnote->type) == 'print_copy' ? 'selected' : '' }}>Print Copy</option>
                                    <option value="soft_copy" {{ old('type', $handnote->type) == 'soft_copy' ? 'selected' : '' }}>Soft Copy</option>
                                </select>
                                @error('type')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                                <small class="form-text text-muted d-block mt-1">
                                    <i class="ri-information-line"></i> For Soft Copy, PDFs must be uploaded for each book (English and Bangla versions). Use <strong>Allow PDF Download</strong> per version to let students download purchased PDFs (off by default).
                                </small>
                            </div>

                            <div id="softCopyDownloadInfo" class="col-md-12 mb-3 alert alert-info {{ old('type', $handnote->type) === 'soft_copy' ? '' : 'd-none' }}">
                                <i class="ri-download-cloud-line me-1"></i>
                                <strong>Student download access:</strong> In the Books section below, each Bangla/English version has an <strong>Allow PDF Download</strong> switch.
                                When off (default), students can read online only. You can also toggle downloads from
                                <a href="{{ route('admin.handnotes.books.index', $handnote) }}" class="alert-link">Manage Books</a>.
                            </div>

                            <!-- Thumbnail -->
                            <div class="col-md-12 mb-3">
                                <label for="thumbnail" class="form-label">
                                    Thumbnail <span class="text-muted">(Optional)</span>
                                </label>
                                <div class="mb-3">
                                    <input type="file" class="form-control" id="thumbnailInput" accept="image/*" style="display: none;">
                                    <div class="d-flex gap-2 flex-wrap">
                                        <button type="button" class="btn btn-primary" onclick="document.getElementById('thumbnailInput').click()">
                                            <i class="ri-upload-cloud-line me-1"></i> {{ $handnote->thumbnail ? 'Change Image' : 'Choose Image' }}
                                        </button>
                                        @if($handnote->thumbnail)
                                        <button type="button" class="btn btn-outline-danger" id="removeThumbnailBtn" onclick="removeThumbnail()">
                                            <i class="ri-delete-bin-line me-1"></i> Remove
                                        </button>
                                        @endif
                                    </div>
                                </div>
                                <div id="thumbnailPreview" class="mt-3 mb-3" style="{{ $handnote->thumbnail ? 'display: block;' : 'display: none;' }}">
                                    <div class="border rounded p-3 bg-light d-inline-block shadow-sm">
                                        <img id="previewThumbnailImg" src="{{ $handnote->thumbnail ? Storage::url($handnote->thumbnail) : '' }}" alt="Preview" class="img-thumbnail rounded" style="max-width: 300px; max-height: 200px; border: 2px dashed #dee2e6;">
                                    </div>
                                </div>
                                <input type="hidden" name="thumbnail" id="thumbnail" value="{{ $handnote->thumbnail ?? '' }}">
                                @error('thumbnail')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                                <small class="form-text text-muted d-block mt-2">
                                    <i class="ri-information-line me-1"></i>Recommended size: 800×600px (4:3 ratio). Maximum file size: 2MB. Leave empty to keep current thumbnail.
                                </small>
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
                                    value="{{ old('order', $handnote->order) }}"
                                />
                                <small class="form-text text-muted d-block mt-1">
                                    <i class="ri-information-line"></i> Lower numbers appear first.
                                </small>
                                @error('order')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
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
                                        {{ old('is_active', $handnote->is_active) ? 'checked' : '' }}
                                    />
                                    <label class="form-check-label" for="is_active">
                                        Active (Show on homepage)
                                    </label>
                                </div>
                                <small class="form-text text-muted d-block mt-1">
                                    <i class="ri-information-line"></i> Only active handnotes will be displayed on the homepage.
                                </small>
                            </div>

                            <!-- Show Hero Section -->
                            <div class="col-md-12 mb-3 d-flex align-items-end">
                                <div class="form-check form-switch form-switch-lg">
                                    <input class="form-check-input" type="checkbox" id="show_hero_section" name="show_hero_section" value="1" {{ old('show_hero_section', $handnote->show_hero_section ?? true) ? 'checked' : '' }}>
                                    <label class="form-check-label fw-semibold ms-2" for="show_hero_section">
                                        <i class="ri-image-line me-1 text-primary"></i>Show Hero Section (Handnote thumbnail, pricing, and info on handnote details page)
                                    </label>
                                </div>
                            </div>

                            <!-- Show Price on Homepage -->
                            <div class="col-md-12 mb-4 d-flex align-items-end">
                                <div class="form-check form-switch form-switch-lg">
                                    <input class="form-check-input" type="checkbox" id="show_price_on_homepage" name="show_price_on_homepage" value="1" {{ old('show_price_on_homepage', $handnote->show_price_on_homepage ?? true) ? 'checked' : '' }}>
                                    <label class="form-check-label fw-semibold ms-2" for="show_price_on_homepage">
                                        <i class="ri-price-tag-3-line me-1 text-primary"></i>Show Price on Homepage
                                    </label>
                                </div>
                                <small class="form-text text-muted d-block ms-3">
                                    <i class="ri-information-line"></i> Toggle to show or hide price on the homepage handnote section.
                                </small>
                            </div>
                        </div>

                        @include('admin.partials.seo_fields', ['model' => $handnote])

                        <!-- Books Section -->
                        <div class="row mt-4">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-header d-flex justify-content-between align-items-center">
                                        <h5 class="card-title mb-0">Books</h5>
                                        <button type="button" class="btn btn-sm btn-primary" id="addBookBtn">
                                            <i class="ri-add-line me-1"></i> Add Book
                                        </button>
                                    </div>
                                    <div class="card-body">
                                        <div id="booksContainer">
                                            <!-- Books will be added here dynamically -->
                                        </div>
                                        <input type="hidden" name="books" id="booksInput" value="[]">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Form Actions -->
                        <div class="row mt-4">
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary">
                                    <i class="ri-save-line me-1"></i> Update Handnote
                                </button>
                                <a href="{{ route('admin.handnotes.index') }}" class="btn btn-light">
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
<div class="modal fade" id="thumbnailCropperModal" tabindex="-1" role="dialog" aria-labelledby="thumbnailCropperModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="thumbnailCropperModalLabel">
                    <i class="ri-crop-line me-1"></i> Crop Thumbnail
                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-info mb-3">
                    <p class="mb-2 small">Adjust the crop area below. Recommended size: 800×600px (4:3 ratio for two-column cards)</p>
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
                            <img id="cropperThumbnailImage" class="img-fluid" style="max-width: 100%; display: block;" />
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Preview</label>
                        <div class="ratio ratio-4x3 bg-light rounded border mb-2">
                            <img id="previewThumbnailImage" class="cropper-preview" style="width: 100%; height: 100%; object-fit: cover;" />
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
#cropperThumbnailImage {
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
        
        // Return the cropper instance for method calls, or jQuery object for chaining
        return (typeof options === 'string' && result !== null) ? result : this;
    };
}

document.addEventListener('DOMContentLoaded', function() {
    // Image Cropper
    let cropper = null;
    let currentImageSrc = null;
    const thumbnailInput = document.getElementById('thumbnailInput');
    const thumbnailPreview = document.getElementById('thumbnailPreview');
    const previewThumbnailImg = document.getElementById('previewThumbnailImg');
    const removeThumbnailBtn = document.getElementById('removeThumbnailBtn');
    const cropperThumbnailImage = document.getElementById('cropperThumbnailImage');
    const previewThumbnailImage = document.getElementById('previewThumbnailImage');
    const thumbnailCropperModal = document.getElementById('thumbnailCropperModal');
    const setAspectRatioBtn = document.getElementById('setAspectRatioBtn');
    const resetCropperBtn = document.getElementById('resetCropperBtn');
    const applyCropBtn = document.getElementById('applyCropBtn');
    const thumbnailHiddenInput = document.getElementById('thumbnail');
    let modal = null;

    if (thumbnailCropperModal) {
        modal = new bootstrap.Modal(thumbnailCropperModal);
    }

    // Handle file input change
    if (thumbnailInput) {
        thumbnailInput.addEventListener('change', function(e) {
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
    if (thumbnailCropperModal) {
        thumbnailCropperModal.addEventListener('shown.bs.modal', function() {
            if (currentImageSrc) {
                initCropper(currentImageSrc);
            }
        });
    }

    // Initialize CropperJS
    function initCropper(imageSrc) {
        destroyCropper();

        if (!cropperThumbnailImage) {
            return;
        }

        // Check if jQuery cropper plugin is available
        if (typeof jQuery === 'undefined' || typeof jQuery.fn.cropper === 'undefined') {
            console.error('CropperJS jQuery plugin not available');
            alert('Image cropper is not available. Please refresh the page.');
            return;
        }

        cropperThumbnailImage.src = imageSrc;

        cropperThumbnailImage.onload = function() {
            try {
                $(cropperThumbnailImage).cropper({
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

                cropper = $(cropperThumbnailImage).data('cropper');
            } catch (error) {
                console.error('Error initializing image cropper:', error);
                alert('Error initializing image cropper: ' + error.message);
            }
        };

        const cropperImageEl = cropperThumbnailImage;
        if (cropperImageEl.complete && cropperImageEl.naturalWidth > 0) {
            cropperImageEl.dispatchEvent(new Event('load'));
        }
    }

    // Update preview image
    function updatePreview() {
        if (cropper && previewThumbnailImage) {
            const canvas = cropper.getCroppedCanvas({
                width: 800,
                height: 600,
            });
            if (canvas) {
                previewThumbnailImage.src = canvas.toDataURL();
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
                    formData.append('cropped_image', blob, 'handnote-thumbnail.jpg');
                    formData.append('_token', '{{ csrf_token() }}');

                    // Upload cropped image
                    fetch('{{ route("admin.handnotes.upload-cropped-image") }}', {
                        method: 'POST',
                        body: formData
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success && data.path) {
                            thumbnailHiddenInput.value = data.path;
                            previewThumbnailImg.src = canvas.toDataURL();
                            thumbnailPreview.style.display = 'block';
                            if (removeThumbnailBtn) {
                                removeThumbnailBtn.style.display = 'inline-block';
                            }
                            thumbnailInput.value = '';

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

    // Remove thumbnail
    window.removeThumbnail = function() {
        thumbnailHiddenInput.value = '';
        thumbnailPreview.style.display = 'none';
        if (removeThumbnailBtn) {
            removeThumbnailBtn.style.display = 'none';
        }
        previewThumbnailImg.src = '';
        thumbnailInput.value = '';
    };

    // Destroy cropper
    function destroyCropper() {
        if (cropperThumbnailImage && $(cropperThumbnailImage).data('cropper')) {
            $(cropperThumbnailImage).cropper('destroy');
        }
        cropper = null;
    }

    if (thumbnailCropperModal) {
        thumbnailCropperModal.addEventListener('hidden.bs.modal', function() {
            destroyCropper();
        });
    }

    // Handle type change - update book PDF visibility
    const typeSelect = document.getElementById('type');
    
    if (typeSelect) {
        typeSelect.addEventListener('change', function() {
            updateBooksPDFVisibility();
            const info = document.getElementById('softCopyDownloadInfo');
            if (info) {
                info.classList.toggle('d-none', typeSelect.value !== 'soft_copy');
            }
        });
    }

    // Books management
    let bookCounter = 0;
    const booksContainer = document.getElementById('booksContainer');
    const booksInput = document.getElementById('booksInput');
    const addBookBtn = document.getElementById('addBookBtn');
    let books = [];

    // Load existing books
    @php
        $booksData = [];
        if ($handnote->books && $handnote->books->count() > 0) {
            foreach ($handnote->books as $book) {
                $versions = [];
                foreach ($book->versions as $version) {
                    $versions[$version->version] = [
                        'id' => $version->id,
                        'price' => $version->price,
                        'pdf_path' => $version->pdf_path,
                        'pdf_preview_url' => $version->pdf_path
                            ? route('admin.books.versions.pdf', ['book' => $book, 'version' => $version->version])
                            : null,
                        'sample_copy_path' => $version->sample_copy_path,
                        'is_active' => $version->is_active,
                        'is_downloadable' => (bool) ($version->is_downloadable ?? false),
                        'purchase_instruction' => $version->purchase_instruction ?? '',
                    ];
                }
                $booksData[] = [
                    'id' => $book->id,
                    'name' => $book->name,
                    'versions' => $versions,
                    'is_active' => $book->is_active,
                ];
            }
        }
    @endphp
    @if(count($booksData) > 0)
        const existingBooks = @json($booksData);
        books = existingBooks;
        if (books.length > 0) {
            bookCounter = Math.max(...books.map(b => b.id || 0)) + 1;
        } else {
            bookCounter = 1;
        }
    @endif

    function updateBooksInput() {
        booksInput.value = JSON.stringify(books);
    }

    function updateBooksPDFVisibility() {
        const isSoftCopy = typeSelect && typeSelect.value === 'soft_copy';
        const pdfInputs = document.querySelectorAll('.book-version-pdf-input');
        pdfInputs.forEach(input => {
            const container = input.closest('.book-version-pdf-container');
            if (container) {
                container.style.display = isSoftCopy ? 'block' : 'none';
                if (isSoftCopy && !input.closest('.book-item').querySelector('.current-pdf-link')) {
                    input.setAttribute('required', 'required');
                } else {
                    input.removeAttribute('required');
                }
            }
        });

        document.querySelectorAll('.book-version-downloadable-container').forEach(container => {
            container.style.display = isSoftCopy ? 'block' : 'none';
            if (!isSoftCopy) {
                const checkbox = container.querySelector('.book-version-downloadable');
                if (checkbox) checkbox.checked = false;
            }
        });

        document.querySelectorAll('.book-version-instruction-container').forEach(container => {
            container.style.display = isSoftCopy ? 'block' : 'none';
            if (!isSoftCopy) {
                const textarea = container.querySelector('.book-version-instruction');
                if (textarea) textarea.value = '';
            }
        });

        if (!isSoftCopy) {
            books.forEach(book => {
                ['bangla', 'english'].forEach(version => {
                    if (book.versions && book.versions[version]) {
                        book.versions[version].is_downloadable = false;
                        book.versions[version].purchase_instruction = '';
                    }
                });
            });
            updateBooksInput();
        }
    }

    function addBook(bookData = null) {
        const isSoftCopy = typeSelect && typeSelect.value === 'soft_copy';
        
        let book;
        if (bookData) {
            book = bookData;
            // Ensure downloadable defaults to false for existing books without the field
            ['bangla', 'english'].forEach(version => {
                if (book.versions && book.versions[version] && typeof book.versions[version].is_downloadable === 'undefined') {
                    book.versions[version].is_downloadable = false;
                }
                if (book.versions && book.versions[version] && typeof book.versions[version].purchase_instruction === 'undefined') {
                    book.versions[version].purchase_instruction = '';
                }
            });
        } else {
            const bookId = bookCounter++;
            book = {
                id: bookId,
                name: '',
                versions: {
                    bangla: { price: '', is_active: true, is_downloadable: false, purchase_instruction: '' },
                    english: { price: '', is_active: true, is_downloadable: false, purchase_instruction: '' }
                },
                is_active: true
            };
            books.push(book);
        }
        
        const banglaVersion = book.versions?.bangla || {};
        const englishVersion = book.versions?.english || {};
        
        const bookHtml = `
            <div class="card mb-3 book-item" data-book-id="${book.id}">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="mb-0">Book #${books.length}</h6>
                        <button type="button" class="btn btn-sm btn-danger remove-book-btn">
                            <i class="ri-delete-bin-line"></i> Remove
                        </button>
                    </div>
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Book Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control book-name" placeholder="Enter book name" value="${book.name || ''}" required>
                        </div>
                    </div>
                    
                    <!-- Bangla Version -->
                    <div class="border rounded p-3 mb-3">
                        <h6 class="mb-3">Bangla Version</h6>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Price <span class="text-danger version-price-required" style="display: ${banglaVersion.is_active !== false ? 'inline' : 'none'};">*</span></label>
                                <input type="number" class="form-control book-version-price" data-version="bangla" placeholder="0.00" step="0.01" min="0" value="${banglaVersion.price || ''}">
                            </div>
                            <div class="col-md-6 mb-3 book-version-pdf-container" style="display: ${isSoftCopy ? 'block' : 'none'};">
                                <label class="form-label">PDF File <span class="text-danger version-pdf-required" style="display: ${isSoftCopy && banglaVersion.is_active !== false && !banglaVersion.pdf_path ? 'inline' : 'none'};">*</span></label>
                                ${banglaVersion.pdf_path ? `<div class="mb-2 current-pdf-link"><a href="${banglaVersion.pdf_preview_url || '#'}" target="_blank" class="btn btn-sm btn-info"><i class="ri-file-pdf-line me-1"></i> View Current PDF</a></div>` : ''}
                                <input type="file" name="book_version_pdf[${book.id}_bangla]" class="form-control book-version-pdf-input" data-version="bangla" accept=".pdf">
                                <small class="form-text text-muted">Upload PDF for Bangla version (required if active). Leave empty to keep current PDF.</small>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Sample Copy <span class="text-muted">(Optional)</span></label>
                                ${banglaVersion.sample_copy_path ? `<div class="mb-2 current-sample-link"><a href="{{ Storage::url('') }}${banglaVersion.sample_copy_path}" target="_blank" class="btn btn-sm btn-outline-success"><i class="ri-file-pdf-line me-1"></i> View Current Sample</a></div>` : ''}
                                <input type="file" name="book_version_sample[${book.id}_bangla]" class="form-control book-version-sample-input" data-version="bangla" accept=".pdf">
                                <small class="form-text text-muted">Preview PDF shown to customers. Leave empty to keep current sample.</small>
                            </div>
                            <div class="col-md-12">
                                <div class="form-check form-switch">
                                    <input class="form-check-input book-version-active" data-version="bangla" type="checkbox" ${banglaVersion.is_active !== false ? 'checked' : ''}>
                                    <label class="form-check-label">Active</label>
                                </div>
                            </div>
                            <div class="col-md-12 mt-2 book-version-downloadable-container" style="display: ${isSoftCopy ? 'block' : 'none'};">
                                <div class="border border-primary border-opacity-25 rounded p-2 bg-primary-subtle">
                                    <div class="form-check form-switch form-switch-lg">
                                        <input class="form-check-input book-version-downloadable" data-version="bangla" type="checkbox" ${banglaVersion.is_downloadable ? 'checked' : ''}>
                                        <label class="form-check-label fw-semibold">Allow PDF Download</label>
                                    </div>
                                    <small class="form-text text-muted">Students can download this Bangla PDF from their panel when enabled. Off by default.</small>
                                </div>
                            </div>
                            <div class="col-md-12 mt-2 book-version-instruction-container" style="display: ${isSoftCopy ? 'block' : 'none'};">
                                <label class="form-label">Purchase instruction <span class="text-muted">(Optional)</span></label>
                                <textarea class="form-control book-version-instruction" data-version="bangla" rows="2" placeholder="e.g. PDF password: abc123">${banglaVersion.purchase_instruction || ''}</textarea>
                                <small class="form-text text-muted">Shown only to purchasers; snapshotted at purchase time.</small>
                            </div>
                        </div>
                    </div>
                    
                    <!-- English Version -->
                    <div class="border rounded p-3 mb-3">
                        <h6 class="mb-3">English Version</h6>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Price <span class="text-danger version-price-required" style="display: ${englishVersion.is_active !== false ? 'inline' : 'none'};">*</span></label>
                                <input type="number" class="form-control book-version-price" data-version="english" placeholder="0.00" step="0.01" min="0" value="${englishVersion.price || ''}">
                            </div>
                            <div class="col-md-6 mb-3 book-version-pdf-container" style="display: ${isSoftCopy ? 'block' : 'none'};">
                                <label class="form-label">PDF File <span class="text-danger version-pdf-required" style="display: ${isSoftCopy && englishVersion.is_active !== false && !englishVersion.pdf_path ? 'inline' : 'none'};">*</span></label>
                                ${englishVersion.pdf_path ? `<div class="mb-2 current-pdf-link"><a href="${englishVersion.pdf_preview_url || '#'}" target="_blank" class="btn btn-sm btn-info"><i class="ri-file-pdf-line me-1"></i> View Current PDF</a></div>` : ''}
                                <input type="file" name="book_version_pdf[${book.id}_english]" class="form-control book-version-pdf-input" data-version="english" accept=".pdf">
                                <small class="form-text text-muted">Upload PDF for English version (required if active). Leave empty to keep current PDF.</small>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Sample Copy <span class="text-muted">(Optional)</span></label>
                                ${englishVersion.sample_copy_path ? `<div class="mb-2 current-sample-link"><a href="{{ Storage::url('') }}${englishVersion.sample_copy_path}" target="_blank" class="btn btn-sm btn-outline-success"><i class="ri-file-pdf-line me-1"></i> View Current Sample</a></div>` : ''}
                                <input type="file" name="book_version_sample[${book.id}_english]" class="form-control book-version-sample-input" data-version="english" accept=".pdf">
                                <small class="form-text text-muted">Preview PDF shown to customers. Leave empty to keep current sample.</small>
                            </div>
                            <div class="col-md-12">
                                <div class="form-check form-switch">
                                    <input class="form-check-input book-version-active" data-version="english" type="checkbox" ${englishVersion.is_active !== false ? 'checked' : ''}>
                                    <label class="form-check-label">Active</label>
                                </div>
                            </div>
                            <div class="col-md-12 mt-2 book-version-downloadable-container" style="display: ${isSoftCopy ? 'block' : 'none'};">
                                <div class="border border-primary border-opacity-25 rounded p-2 bg-primary-subtle">
                                    <div class="form-check form-switch form-switch-lg">
                                        <input class="form-check-input book-version-downloadable" data-version="english" type="checkbox" ${englishVersion.is_downloadable ? 'checked' : ''}>
                                        <label class="form-check-label fw-semibold">Allow PDF Download</label>
                                    </div>
                                    <small class="form-text text-muted">Students can download this English PDF from their panel when enabled. Off by default.</small>
                                </div>
                            </div>
                            <div class="col-md-12 mt-2 book-version-instruction-container" style="display: ${isSoftCopy ? 'block' : 'none'};">
                                <label class="form-label">Purchase instruction <span class="text-muted">(Optional)</span></label>
                                <textarea class="form-control book-version-instruction" data-version="english" rows="2" placeholder="e.g. PDF password: abc123">${englishVersion.purchase_instruction || ''}</textarea>
                                <small class="form-text text-muted">Shown only to purchasers; snapshotted at purchase time.</small>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Book Active Status -->
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-check form-switch">
                                <input class="form-check-input book-active" type="checkbox" ${book.is_active !== false ? 'checked' : ''}>
                                <label class="form-check-label">Book Active</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        `;

        booksContainer.insertAdjacentHTML('beforeend', bookHtml);
        updateBooksInput();

        // Attach event listeners
        const bookItem = booksContainer.querySelector(`[data-book-id="${book.id}"]`);
        if (bookItem) {
            const nameInput = bookItem.querySelector('.book-name');
            const priceInputs = bookItem.querySelectorAll('.book-version-price');
            const pdfInputs = bookItem.querySelectorAll('.book-version-pdf-input');
            const versionActiveCheckboxes = bookItem.querySelectorAll('.book-version-active');
            const versionDownloadableCheckboxes = bookItem.querySelectorAll('.book-version-downloadable');
            const versionInstructionInputs = bookItem.querySelectorAll('.book-version-instruction');
            const bookActiveCheckbox = bookItem.querySelector('.book-active');
            const removeBtn = bookItem.querySelector('.remove-book-btn');

            nameInput.addEventListener('input', function() {
                book.name = this.value;
                updateBooksInput();
            });

            priceInputs.forEach(input => {
                const version = input.getAttribute('data-version');
                input.addEventListener('input', function() {
                    if (!book.versions) book.versions = {};
                    if (!book.versions[version]) book.versions[version] = {};
                    book.versions[version].price = this.value;
                    updateBooksInput();
                });
            });

            pdfInputs.forEach(input => {
                input.addEventListener('change', function() {
                    // PDF files are handled via form submission
                });
            });

            versionDownloadableCheckboxes.forEach(checkbox => {
                const version = checkbox.getAttribute('data-version');
                checkbox.addEventListener('change', function() {
                    if (!book.versions) book.versions = {};
                    if (!book.versions[version]) book.versions[version] = {};
                    book.versions[version].is_downloadable = this.checked;
                    updateBooksInput();
                });
            });

            versionInstructionInputs.forEach(input => {
                const version = input.getAttribute('data-version');
                input.addEventListener('input', function() {
                    if (!book.versions) book.versions = {};
                    if (!book.versions[version]) book.versions[version] = {};
                    book.versions[version].purchase_instruction = this.value;
                    updateBooksInput();
                });
            });

            versionActiveCheckboxes.forEach(checkbox => {
                const version = checkbox.getAttribute('data-version');
                checkbox.addEventListener('change', function() {
                    if (!book.versions) book.versions = {};
                    if (!book.versions[version]) book.versions[version] = {};
                    book.versions[version].is_active = this.checked;
                    
                    // Toggle required attributes based on active status
                    const versionContainer = checkbox.closest('.border.rounded');
                    const priceInput = versionContainer.querySelector(`.book-version-price[data-version="${version}"]`);
                    const pdfInput = versionContainer.querySelector(`.book-version-pdf-input[data-version="${version}"]`);
                    const priceRequired = versionContainer.querySelector('.version-price-required');
                    const pdfRequired = versionContainer.querySelector('.version-pdf-required');
                    const currentPdfLink = versionContainer.querySelector('.current-pdf-link');
                    const isSoftCopy = typeSelect && typeSelect.value === 'soft_copy';
                    
                    if (this.checked) {
                        // Version is active - make fields required
                        if (priceInput) priceInput.setAttribute('required', 'required');
                        if (isSoftCopy && pdfInput && !currentPdfLink) {
                            pdfInput.setAttribute('required', 'required');
                        }
                        if (priceRequired) priceRequired.style.display = 'inline';
                        if (isSoftCopy && pdfRequired && !currentPdfLink) {
                            pdfRequired.style.display = 'inline';
                        }
                    } else {
                        // Version is inactive - make fields optional
                        if (priceInput) priceInput.removeAttribute('required');
                        if (pdfInput) pdfInput.removeAttribute('required');
                        if (priceRequired) priceRequired.style.display = 'none';
                        if (pdfRequired) pdfRequired.style.display = 'none';
                    }
                    
                    updateBooksInput();
                });
                
                // Trigger change event on page load to set initial state
                checkbox.dispatchEvent(new Event('change'));
            });

            bookActiveCheckbox.addEventListener('change', function() {
                book.is_active = this.checked;
                updateBooksInput();
            });

            removeBtn.addEventListener('click', function() {
                books = books.filter(b => b.id !== book.id);
                bookItem.remove();
                updateBooksInput();
            });
        }
    }

    if (addBookBtn) {
        addBookBtn.addEventListener('click', function() {
            addBook();
        });
    }

    // Load existing books on page load
    @if($handnote->books && $handnote->books->count() > 0)
        setTimeout(function() {
            existingBooks.forEach(function(book) {
                addBook(book);
            });
            updateBooksInput();
            updateBooksPDFVisibility();
        }, 100);
    @endif

    // Initialize type visibility
    if (typeSelect) {
        updateBooksPDFVisibility();
    }
});
</script>
@endpush
@endsection


