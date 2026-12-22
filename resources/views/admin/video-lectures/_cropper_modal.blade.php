<!-- Image Cropper Modal -->
<div class="modal fade" id="thumbnailCropperModal" tabindex="-1" role="dialog"
    aria-labelledby="thumbnailCropperModalLabel" aria-hidden="true">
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
                    <p class="mb-2 small">Adjust the crop area. Recommended: 800×600px (4:3 for two-column cards)</p>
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
                            <img id="previewThumbnailImage" class="cropper-preview"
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
