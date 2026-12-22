@extends('layouts.admin')

@section('title', 'Edit Page SEO - ' . $pageName)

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

        .cropper-image {
            max-width: 100%;
            display: block;
        }

        .image-preview-section {
            display: none;
        }

        .image-preview-section.show {
            display: block;
        }

        .seo-field-hint {
            font-size: .78rem;
        }

        .section-badge {
            font-size: .7rem;
            font-weight: 600;
            letter-spacing: .04em;
            text-transform: uppercase;
            padding: 4px 10px;
            border-radius: 20px;
        }
    </style>
@endpush

@section('content')
    <div class="container-fluid">
        <!-- Page Title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <div>
                        <h4 class="mb-sm-0">Edit Page SEO</h4>
                        <p class="text-muted mb-0 mt-1">
                            Customise SEO for <code>{{ $path }}</code> — <strong>{{ $pageName }}</strong>
                        </p>
                    </div>
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.seo.pages') }}">Page SEO</a></li>
                            <li class="breadcrumb-item active">Edit SEO</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <form action="{{ route('admin.seo.pages.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <input type="hidden" name="path" value="{{ $path }}">

            <div class="row g-3">

                <!-- ── GENERAL SEO ─────────────────────────────────────────── -->
                <div class="col-12">
                    <div class="card">
                        <div class="card-header d-flex align-items-center gap-2">
                            <span class="section-badge bg-primary-subtle text-primary">General</span>
                            <h5 class="card-title mb-0">General SEO Info</h5>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <!-- Meta Title -->
                                <div class="col-12">
                                    <label for="title" class="form-label fw-semibold">Meta Title</label>
                                    <input id="title" name="title" type="text" maxlength="255" class="form-control"
                                        placeholder="Page meta title (overrides global site title)…"
                                        value="{{ old('title', $seo->title) }}" />
                                    <small class="text-muted seo-field-hint">
                                        <i class="ri-information-line"></i> Recommended: 50–60 characters.
                                        Leave blank to use the global site title.
                                    </small>
                                    @error('title')<div class="text-danger small">{{ $message }}</div>@enderror
                                </div>

                                <!-- Meta Description -->
                                <div class="col-12">
                                    <label for="description" class="form-label fw-semibold">Meta Description</label>
                                    <textarea id="description" name="description" rows="3" maxlength="500"
                                        class="form-control"
                                        placeholder="Brief description of this page for search engine results…">{{ old('description', $seo->description) }}</textarea>
                                    <small class="text-muted seo-field-hint">
                                        <i class="ri-information-line"></i> Recommended: 150–160 characters.
                                    </small>
                                    @error('description')<div class="text-danger small">{{ $message }}</div>@enderror
                                </div>

                                <!-- Meta Keywords -->
                                <div class="col-12">
                                    <label for="keywords" class="form-label fw-semibold">Meta Keywords</label>
                                    <input id="keywords" name="keywords" type="text" maxlength="500" class="form-control"
                                        placeholder="keyword1, keyword2, keyword3…"
                                        value="{{ old('keywords', $seo->keywords) }}" />
                                    <small class="text-muted seo-field-hint">
                                        <i class="ri-information-line"></i> Comma-separated keywords relevant to this page.
                                    </small>
                                    @error('keywords')<div class="text-danger small">{{ $message }}</div>@enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ── OPEN GRAPH ──────────────────────────────────────────── -->
                <div class="col-12">
                    <div class="card">
                        <div class="card-header d-flex align-items-center gap-2">
                            <span class="section-badge bg-success-subtle text-success">OG</span>
                            <h5 class="card-title mb-0">Open Graph (Facebook / LinkedIn sharing)</h5>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <!-- OG Title -->
                                <div class="col-md-8">
                                    <label for="og_title" class="form-label fw-semibold">OG Title</label>
                                    <input id="og_title" name="og_title" type="text" maxlength="255" class="form-control"
                                        placeholder="Title shown when sharing on social media…"
                                        value="{{ old('og_title', $seo->og_title) }}" />
                                    <small class="text-muted seo-field-hint">Falls back to Meta Title.</small>
                                </div>

                                <!-- OG Type -->
                                <div class="col-md-4">
                                    <label for="og_type" class="form-label fw-semibold">OG Type</label>
                                    <select id="og_type" name="og_type" class="form-select">
                                        @foreach(['website' => 'website', 'article' => 'article', 'product' => 'product', 'profile' => 'profile'] as $val => $label)
                                            <option value="{{ $val }}" {{ old('og_type', $seo->og_type ?? 'website') == $val ? 'selected' : '' }}>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- OG Description -->
                                <div class="col-12">
                                    <label for="og_description" class="form-label fw-semibold">OG Description</label>
                                    <textarea id="og_description" name="og_description" rows="3" maxlength="500"
                                        class="form-control"
                                        placeholder="Description shown when sharing on social media…">{{ old('og_description', $seo->og_description) }}</textarea>
                                    <small class="text-muted seo-field-hint">Falls back to Meta Description.</small>
                                </div>

                                <!-- OG URL -->
                                <div class="col-md-8">
                                    <label for="og_url" class="form-label fw-semibold">OG URL</label>
                                    <input id="og_url" name="og_url" type="url" maxlength="500" class="form-control"
                                        placeholder="https://yourwebsite.com{{ $path }}"
                                        value="{{ old('og_url', $seo->og_url) }}" />
                                    <small class="text-muted seo-field-hint">Falls back to the current page URL.</small>
                                </div>

                                <!-- OG Site Name -->
                                <div class="col-md-4">
                                    <label for="og_site_name" class="form-label fw-semibold">OG Site Name</label>
                                    <input id="og_site_name" name="og_site_name" type="text" maxlength="255"
                                        class="form-control" placeholder="e.g., Smart Bankers"
                                        value="{{ old('og_site_name', $seo->og_site_name) }}" />
                                    <small class="text-muted seo-field-hint">Falls back to global setting.</small>
                                </div>

                                <!-- OG Image -->
                                <div class="col-12">
                                    <label class="form-label fw-semibold">OG Image</label>
                                    <div class="mb-2">
                                        <input id="og_image_file_input" type="file"
                                            accept="image/jpeg,image/png,image/jpg,image/webp" class="form-control" />
                                        <input type="hidden" id="og_image_data" name="og_image_data" />
                                    </div>
                                    <small class="text-muted seo-field-hint">
                                        <i class="ri-information-line"></i>
                                        Recommended: <strong>1200 × 630 px</strong> (1.91:1 ratio).
                                        Saved as compressed WebP automatically.
                                    </small>

                                    <!-- Preview after crop -->
                                    <div id="og_image_preview_section" class="image-preview-section mt-3">
                                        <div class="border rounded p-3 bg-light">
                                            <div class="d-flex align-items-center gap-3">
                                                <img id="og_image_preview" src="" alt="OG preview" class="img-thumbnail"
                                                    style="max-width:280px; max-height:150px;">
                                                <div class="d-flex flex-column gap-2">
                                                    <button type="button" id="og_change_image_btn"
                                                        class="btn btn-sm btn-primary">
                                                        <i class="ri-image-edit-line me-1"></i>Change / Re-crop
                                                    </button>
                                                    <button type="button" id="og_remove_image_btn"
                                                        class="btn btn-sm btn-danger">
                                                        <i class="ri-delete-bin-line me-1"></i>Remove
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Existing stored image -->
                                    @if($seo->og_image)
                                        <div class="mt-2" id="og_existing_image_wrapper">
                                            <p class="text-muted small mb-1">Current OG image:</p>
                                            <img src="{{ asset('storage/' . $seo->og_image) }}" alt="OG Image"
                                                class="img-thumbnail" style="max-width:280px; max-height:150px;">
                                            <div class="mt-2">
                                                <a href="{{ route('admin.seo.pages.delete-og-image', $seo) }}"
                                                    class="btn btn-sm btn-danger"
                                                    onclick="return confirm('Delete this OG image?')">
                                                    <i class="ri-delete-bin-line"></i> Delete Image
                                                </a>
                                            </div>
                                        </div>
                                    @endif
                                    @error('og_image_data')<div class="text-danger small">{{ $message }}</div>@enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ── TWITTER CARD ────────────────────────────────────────── -->
                <div class="col-12">
                    <div class="card">
                        <div class="card-header d-flex align-items-center gap-2">
                            <span class="section-badge bg-info-subtle text-info">Twitter / X</span>
                            <h5 class="card-title mb-0">Twitter Card (X sharing)</h5>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <!-- Twitter Card Type -->
                                <div class="col-md-4">
                                    <label for="twitter_card" class="form-label fw-semibold">Card Type</label>
                                    <select id="twitter_card" name="twitter_card" class="form-select">
                                        @foreach(['summary' => 'summary', 'summary_large_image' => 'summary_large_image', 'app' => 'app', 'player' => 'player'] as $val => $label)
                                            <option value="{{ $val }}" {{ old('twitter_card', $seo->twitter_card ?? 'summary_large_image') == $val ? 'selected' : '' }}>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Twitter Site -->
                                <div class="col-md-4">
                                    <label for="twitter_site" class="form-label fw-semibold">Twitter Site (@handle)</label>
                                    <input id="twitter_site" name="twitter_site" type="text" maxlength="100"
                                        class="form-control" placeholder="@yourhandle"
                                        value="{{ old('twitter_site', $seo->twitter_site) }}" />
                                    <small class="text-muted seo-field-hint">Falls back to global setting.</small>
                                </div>

                                <!-- Twitter Creator -->
                                <div class="col-md-4">
                                    <label for="twitter_creator" class="form-label fw-semibold">Twitter Creator
                                        (@handle)</label>
                                    <input id="twitter_creator" name="twitter_creator" type="text" maxlength="100"
                                        class="form-control" placeholder="@authorhandle"
                                        value="{{ old('twitter_creator', $seo->twitter_creator) }}" />
                                    <small class="text-muted seo-field-hint">Falls back to global setting.</small>
                                </div>

                                <!-- Twitter Title -->
                                <div class="col-12">
                                    <label for="twitter_title" class="form-label fw-semibold">Twitter Title</label>
                                    <input id="twitter_title" name="twitter_title" type="text" maxlength="255"
                                        class="form-control" placeholder="Title shown on Twitter card…"
                                        value="{{ old('twitter_title', $seo->twitter_title) }}" />
                                    <small class="text-muted seo-field-hint">Falls back to OG Title → Meta Title.</small>
                                </div>

                                <!-- Twitter Description -->
                                <div class="col-12">
                                    <label for="twitter_description" class="form-label fw-semibold">Twitter
                                        Description</label>
                                    <textarea id="twitter_description" name="twitter_description" rows="3" maxlength="500"
                                        class="form-control"
                                        placeholder="Description shown on Twitter card…">{{ old('twitter_description', $seo->twitter_description) }}</textarea>
                                    <small class="text-muted seo-field-hint">Falls back to OG Description → Meta
                                        Description.</small>
                                </div>

                                <!-- Twitter Image -->
                                <div class="col-12">
                                    <label class="form-label fw-semibold">Twitter Image</label>
                                    <div class="mb-2">
                                        <input id="twitter_image_file_input" type="file"
                                            accept="image/jpeg,image/png,image/jpg,image/webp" class="form-control" />
                                        <input type="hidden" id="twitter_image_data" name="twitter_image_data" />
                                    </div>
                                    <small class="text-muted seo-field-hint">
                                        <i class="ri-information-line"></i>
                                        <strong>summary_large_image</strong>: 1200 × 675 px (16:9) &nbsp;|&nbsp;
                                        <strong>summary</strong>: 120 × 120 px (1:1).
                                        Saved as compressed WebP automatically.
                                    </small>

                                    <!-- Preview after crop -->
                                    <div id="twitter_image_preview_section" class="image-preview-section mt-3">
                                        <div class="border rounded p-3 bg-light">
                                            <div class="d-flex align-items-center gap-3">
                                                <img id="twitter_image_preview" src="" alt="Twitter preview"
                                                    class="img-thumbnail" style="max-width:280px; max-height:160px;">
                                                <div class="d-flex flex-column gap-2">
                                                    <button type="button" id="twitter_change_image_btn"
                                                        class="btn btn-sm btn-primary">
                                                        <i class="ri-image-edit-line me-1"></i>Change / Re-crop
                                                    </button>
                                                    <button type="button" id="twitter_remove_image_btn"
                                                        class="btn btn-sm btn-danger">
                                                        <i class="ri-delete-bin-line me-1"></i>Remove
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Existing stored image -->
                                    @if($seo->twitter_image)
                                        <div class="mt-2" id="twitter_existing_image_wrapper">
                                            <p class="text-muted small mb-1">Current Twitter image:</p>
                                            <img src="{{ asset('storage/' . $seo->twitter_image) }}" alt="Twitter Image"
                                                class="img-thumbnail" style="max-width:280px; max-height:160px;">
                                            <div class="mt-2">
                                                <a href="{{ route('admin.seo.pages.delete-twitter-image', $seo) }}"
                                                    class="btn btn-sm btn-danger"
                                                    onclick="return confirm('Delete this Twitter image?')">
                                                    <i class="ri-delete-bin-line"></i> Delete Image
                                                </a>
                                            </div>
                                        </div>
                                    @endif
                                    @error('twitter_image_data')<div class="text-danger small">{{ $message }}</div>@enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ── ACTIONS ──────────────────────────────────────────────── -->
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ route('admin.seo.pages') }}" class="btn btn-secondary">
                                    <i class="ri-close-line me-1"></i>Cancel
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="ri-save-line me-1"></i>Update Page SEO
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div><!-- /row -->
        </form>
    </div>

    <!-- OG Image Cropper Modal -->
    <div class="modal fade" id="ogImageCropperModal" tabindex="-1" role="dialog" aria-labelledby="ogImageCropperModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="ogImageCropperModalLabel">
                        <i class="ri-crop-line me-1"></i> Crop OG Image (1200 × 630)
                    </h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-info mb-3">
                        <p class="mb-2 small">Recommended ratio <strong>1.91:1</strong> (1200 × 630 px). Saved as compressed
                            WebP.</p>
                        <div class="d-flex gap-2">
                            <button type="button" id="og_set_ratio_btn" class="btn btn-sm btn-primary">
                                <i class="ri-aspect-ratio-line me-1"></i> Set 1.91:1
                            </button>
                            <button type="button" id="og_set_ratio_free_btn" class="btn btn-sm btn-secondary">
                                <i class="ri-crop-2-line me-1"></i> Free
                            </button>
                            <button type="button" id="og_reset_btn" class="btn btn-sm btn-secondary">
                                <i class="ri-refresh-line me-1"></i> Reset
                            </button>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-8">
                            <div class="border rounded p-2 bg-white" style="min-height:380px;">
                                <img id="og_cropper_img" class="cropper-image" style="max-width:100%; display:block;" />
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Live Preview</label>
                            <div
                                style="padding-bottom:52.5%; position:relative; background:#f8f9fa; border-radius:4px; border:1px solid #dee2e6;">
                                <img id="og_preview_img" class="cropper-preview"
                                    style="width:100%;height:100%;object-fit:cover;position:absolute;top:0;left:0;" />
                            </div>
                            <p class="text-muted small mt-2">This preview shows how the image looks when shared.</p>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" id="og_apply_crop_btn" class="btn btn-primary">
                        <i class="ri-check-line me-1"></i> Apply Crop
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Twitter Image Cropper Modal -->
    <div class="modal fade" id="twitterImageCropperModal" tabindex="-1" role="dialog"
        aria-labelledby="twitterImageCropperModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="twitterImageCropperModalLabel">
                        <i class="ri-crop-line me-1"></i> Crop Twitter / X Image
                    </h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-info mb-3">
                        <p class="mb-2 small">Choose ratio to match your Twitter Card type. Saved as compressed WebP.</p>
                        <div class="d-flex gap-2 flex-wrap">
                            <button type="button" id="tw_set_ratio_16_9_btn" class="btn btn-sm btn-primary">
                                <i class="ri-aspect-ratio-line me-1"></i> 16:9 (large image)
                            </button>
                            <button type="button" id="tw_set_ratio_1_1_btn" class="btn btn-sm btn-secondary">
                                <i class="ri-aspect-ratio-line me-1"></i> 1:1 (summary)
                            </button>
                            <button type="button" id="tw_set_ratio_free_btn" class="btn btn-sm btn-secondary">
                                <i class="ri-crop-2-line me-1"></i> Free
                            </button>
                            <button type="button" id="tw_reset_btn" class="btn btn-sm btn-secondary">
                                <i class="ri-refresh-line me-1"></i> Reset
                            </button>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-8">
                            <div class="border rounded p-2 bg-white" style="min-height:380px;">
                                <img id="tw_cropper_img" class="cropper-image" style="max-width:100%; display:block;" />
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Live Preview</label>
                            <div class="ratio ratio-16x9 bg-light rounded border mb-2">
                                <img id="tw_preview_img" class="cropper-preview"
                                    style="width:100%;height:100%;object-fit:cover;" />
                            </div>
                            <p class="text-muted small">How the image will appear on Twitter/X.</p>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" id="tw_apply_crop_btn" class="btn btn-primary">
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
        // jQuery CropperJS wrapper if not present
        if (typeof jQuery !== 'undefined' && typeof Cropper !== 'undefined' && typeof jQuery.fn.cropper === 'undefined') {
            jQuery.fn.cropper = function (options) {
                var args = Array.prototype.slice.call(arguments, 1);
                var result = null;
                this.each(function () {
                    var $el = jQuery(this);
                    var cropper = $el.data('cropper');
                    if (typeof options === 'string') {
                        if (cropper && typeof cropper[options] === 'function') {
                            result = cropper[options].apply(cropper, args);
                            if (options === 'destroy') $el.data('cropper', null);
                        }
                    } else {
                        if (!cropper) {
                            cropper = new Cropper(this, options || {});
                            $el.data('cropper', cropper);
                            result = cropper;
                        }
                    }
                });
                return (typeof options === 'string' && result !== null) ? result : this;
            };
        }

        $(document).ready(function () {
            'use strict';
            if (typeof $.fn.cropper === 'undefined') {
                console.error('CropperJS failed to load.');
                return;
            }
            initOgCropperWidget();
            initTwitterCropperWidget();
        });

        /* ========================================================
           OG IMAGE CROPPER
           ======================================================== */
        function initOgCropperWidget() {
            var ogCropper = null;
            var ogSrc = null;

            var $fileInput = $('#og_image_file_input');
            var $hiddenInput = $('#og_image_data');
            var $previewSec = $('#og_image_preview_section');
            var $previewImg = $('#og_image_preview');
            var $changeBtn = $('#og_change_image_btn');
            var $removeBtn = $('#og_remove_image_btn');
            var $cropperImg = $('#og_cropper_img');
            var $previewCrop = $('#og_preview_img');
            var $modal = $('#ogImageCropperModal');
            var $existingWrap = $('#og_existing_image_wrapper');
            var bsModal = typeof bootstrap !== 'undefined' ? new bootstrap.Modal($modal[0]) : null;

            var showModal = function () { bsModal ? bsModal.show() : $modal.modal('show'); };
            var hideModal = function () { bsModal ? bsModal.hide() : $modal.modal('hide'); };

            $fileInput.on('change', function (e) {
                var file = e.target.files[0];
                if (!file || !file.type.match('image.*')) { alert('Please select an image file.'); return; }
                if (file.size > 10 * 1024 * 1024) { alert('Max file size is 10 MB.'); return; }
                var reader = new FileReader();
                reader.onload = function (ev) { ogSrc = ev.target.result; showModal(); };
                reader.readAsDataURL(file);
            });

            $changeBtn.on('click', function () { $fileInput.click(); });
            $removeBtn.on('click', function () {
                $hiddenInput.val('');
                $previewSec.removeClass('show');
                $previewImg.attr('src', '');
                $fileInput.val('');
                if ($existingWrap.length) $existingWrap.show();
            });

            $modal.on('shown.bs.modal', function () {
                if (ogSrc) setTimeout(function () { initOgCropper(ogSrc); }, 100);
            });

            function initOgCropper(src) {
                destroyOgCropper();
                $cropperImg.attr('src', src);
                $cropperImg.off('load').on('load', function () {
                    try {
                        $cropperImg.cropper({
                            aspectRatio: 1.91 / 1,
                            viewMode: 1, dragMode: 'move', autoCropArea: 1,
                            restore: false, guides: true, center: true,
                            highlight: false, cropBoxMovable: true, cropBoxResizable: true,
                            ready: updateOgPreview, crop: updateOgPreview
                        });
                        ogCropper = $cropperImg.data('cropper');
                    } catch (err) { alert('Cropper error: ' + err.message); }
                });
                if ($cropperImg[0].complete && $cropperImg[0].naturalWidth > 0) $cropperImg.trigger('load');
            }

            function updateOgPreview() {
                if (!ogCropper) return;
                var c = ogCropper.getCroppedCanvas({ width: 1200, height: 630 });
                if (c) $previewCrop.attr('src', c.toDataURL());
            }

            function destroyOgCropper() {
                if ($cropperImg.data('cropper')) $cropperImg.cropper('destroy');
                ogCropper = null;
            }

            $('#og_set_ratio_btn').on('click', function () { if (ogCropper) ogCropper.setAspectRatio(1.91 / 1); });
            $('#og_set_ratio_free_btn').on('click', function () { if (ogCropper) ogCropper.setAspectRatio(NaN); });
            $('#og_reset_btn').on('click', function () { if (ogCropper) ogCropper.reset(); });

            $('#og_apply_crop_btn').on('click', function () {
                if (!ogCropper) { alert('Cropper not ready.'); return; }
                var c = ogCropper.getCroppedCanvas({ width: 1200, height: 630, imageSmoothingQuality: 'high' });
                if (!c) { alert('Failed to get cropped canvas.'); return; }
                var dataUrl = c.toDataURL('image/jpeg', 0.85);
                $hiddenInput.val(dataUrl);
                $previewImg.attr('src', dataUrl);
                $previewSec.addClass('show');
                if ($existingWrap.length) $existingWrap.hide();
                hideModal();
                destroyOgCropper();
            });

            $modal.on('hidden.bs.modal', function () { destroyOgCropper(); });
        }

        /* ========================================================
           TWITTER IMAGE CROPPER
           ======================================================== */
        function initTwitterCropperWidget() {
            var twCropper = null;
            var twSrc = null;
            var twAspect = 16 / 9;

            var $fileInput = $('#twitter_image_file_input');
            var $hiddenInput = $('#twitter_image_data');
            var $previewSec = $('#twitter_image_preview_section');
            var $previewImg = $('#twitter_image_preview');
            var $changeBtn = $('#twitter_change_image_btn');
            var $removeBtn = $('#twitter_remove_image_btn');
            var $cropperImg = $('#tw_cropper_img');
            var $previewCrop = $('#tw_preview_img');
            var $modal = $('#twitterImageCropperModal');
            var $existingWrap = $('#twitter_existing_image_wrapper');
            var bsModal = typeof bootstrap !== 'undefined' ? new bootstrap.Modal($modal[0]) : null;

            var showModal = function () { bsModal ? bsModal.show() : $modal.modal('show'); };
            var hideModal = function () { bsModal ? bsModal.hide() : $modal.modal('hide'); };

            $fileInput.on('change', function (e) {
                var file = e.target.files[0];
                if (!file || !file.type.match('image.*')) { alert('Please select an image file.'); return; }
                if (file.size > 10 * 1024 * 1024) { alert('Max file size is 10 MB.'); return; }
                var reader = new FileReader();
                reader.onload = function (ev) { twSrc = ev.target.result; showModal(); };
                reader.readAsDataURL(file);
            });

            $changeBtn.on('click', function () { $fileInput.click(); });
            $removeBtn.on('click', function () {
                $hiddenInput.val('');
                $previewSec.removeClass('show');
                $previewImg.attr('src', '');
                $fileInput.val('');
                if ($existingWrap.length) $existingWrap.show();
            });

            $modal.on('shown.bs.modal', function () {
                if (twSrc) setTimeout(function () { initTwCropper(twSrc); }, 100);
            });

            function initTwCropper(src) {
                destroyTwCropper();
                $cropperImg.attr('src', src);
                $cropperImg.off('load').on('load', function () {
                    try {
                        $cropperImg.cropper({
                            aspectRatio: twAspect,
                            viewMode: 1, dragMode: 'move', autoCropArea: 1,
                            restore: false, guides: true, center: true,
                            highlight: false, cropBoxMovable: true, cropBoxResizable: true,
                            ready: updateTwPreview, crop: updateTwPreview
                        });
                        twCropper = $cropperImg.data('cropper');
                    } catch (err) { alert('Cropper error: ' + err.message); }
                });
                if ($cropperImg[0].complete && $cropperImg[0].naturalWidth > 0) $cropperImg.trigger('load');
            }

            function getOutputDimensions() {
                if (twAspect === 16 / 9) return { w: 1200, h: 675 };
                if (twAspect === 1) return { w: 120, h: 120 };
                return { w: 1200, h: 675 };
            }

            function updateTwPreview() {
                if (!twCropper) return;
                var dim = getOutputDimensions();
                var c = twCropper.getCroppedCanvas({ width: dim.w, height: dim.h });
                if (c) $previewCrop.attr('src', c.toDataURL());
            }

            function destroyTwCropper() {
                if ($cropperImg.data('cropper')) $cropperImg.cropper('destroy');
                twCropper = null;
            }

            $('#tw_set_ratio_16_9_btn').on('click', function () {
                twAspect = 16 / 9; if (twCropper) { twCropper.setAspectRatio(twAspect); updateTwPreview(); }
            });
            $('#tw_set_ratio_1_1_btn').on('click', function () {
                twAspect = 1; if (twCropper) { twCropper.setAspectRatio(twAspect); updateTwPreview(); }
            });
            $('#tw_set_ratio_free_btn').on('click', function () {
                twAspect = NaN; if (twCropper) { twCropper.setAspectRatio(NaN); }
            });
            $('#tw_reset_btn').on('click', function () { if (twCropper) twCropper.reset(); });

            $('#tw_apply_crop_btn').on('click', function () {
                if (!twCropper) { alert('Cropper not ready.'); return; }
                var dim = getOutputDimensions();
                var c = twCropper.getCroppedCanvas({ width: dim.w, height: dim.h, imageSmoothingQuality: 'high' });
                if (!c) { alert('Failed to get cropped canvas.'); return; }
                var dataUrl = c.toDataURL('image/jpeg', 0.85);
                $hiddenInput.val(dataUrl);
                $previewImg.attr('src', dataUrl);
                $previewSec.addClass('show');
                if ($existingWrap.length) $existingWrap.hide();
                hideModal();
                destroyTwCropper();
            });

            $modal.on('hidden.bs.modal', function () { destroyTwCropper(); });
        }
    </script>
@endpush