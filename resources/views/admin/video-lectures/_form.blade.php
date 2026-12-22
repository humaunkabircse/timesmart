@php
    $lecture = $lecture ?? null;
    $thumbnailUrl = $lecture && $lecture->thumbnail ? Storage::url($lecture->thumbnail) : null;
@endphp

<div class="row">
    <div class="col-md-12 mb-3">
        <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
        <input id="title" name="title" type="text" required maxlength="255" class="form-control"
            value="{{ old('title', $lecture->title ?? '') }}" placeholder="e.g., BCS Written Recorded Lectures">
        @error('title')<div class="text-danger small">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-12 mb-3">
        <label for="description" class="form-label">Description</label>
        <textarea id="description" name="description" rows="5" class="form-control"
            placeholder="Detailed description shown on the lecture page and homepage.">{{ old('description', $lecture->description ?? '') }}</textarea>
        @error('description')<div class="text-danger small">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-12 mb-3">
        <label class="form-label fw-semibold">Features</label>
        <div id="featuresContainer" class="mb-2"></div>
        <button type="button" class="btn btn-primary btn-sm" onclick="addFeature()">
            <i class="ri-add-line me-1"></i> Add Feature
        </button>
        <input type="hidden" name="features" id="featuresInput"
            value='@json(is_string(old("features")) ? json_decode(old("features"), true) : old("features", $lecture->features ?? []))'>
        <small class="form-text text-muted d-block mt-1">Highlight key selling points for this video lecture.</small>
    </div>

    <div class="col-md-12 mb-3">
        <label class="form-label">Thumbnail</label>
        <div class="mb-3">
            <input type="file" class="form-control" id="thumbnailInput" accept="image/*" style="display: none;">
            <div class="d-flex gap-2 flex-wrap">
                <button type="button" class="btn btn-primary" onclick="document.getElementById('thumbnailInput').click()">
                    <i class="ri-upload-cloud-line me-1"></i> Choose Image
                </button>
                <button type="button" class="btn btn-outline-danger" id="removeThumbnailBtn"
                    style="display: {{ $thumbnailUrl ? 'inline-block' : 'none' }};" onclick="removeThumbnail()">
                    <i class="ri-delete-bin-line me-1"></i> Remove
                </button>
            </div>
        </div>
        <div id="thumbnailPreview" class="mt-3 mb-3" style="display: {{ $thumbnailUrl ? 'block' : 'none' }};">
            <div class="border rounded p-3 bg-light d-inline-block shadow-sm">
                <img id="previewThumbnailImg" src="{{ $thumbnailUrl }}" alt="Preview" class="img-thumbnail rounded"
                    style="max-width: 300px; max-height: 200px; border: 2px dashed #dee2e6;">
            </div>
        </div>
        <input type="hidden" name="thumbnail" id="thumbnail" value="{{ old('thumbnail', $lecture->thumbnail ?? '') }}">
        <small class="form-text text-muted d-block mt-2">
            Recommended size: 800×600px (4:3). Max 2MB. Cropped with CropperJS.
        </small>
    </div>

    <div class="col-md-4 mb-3">
        <label for="order" class="form-label">Display Order</label>
        <input id="order" name="order" type="number" min="0" class="form-control"
            value="{{ old('order', $lecture->order ?? 0) }}">
    </div>

    <div class="col-md-4 mb-3">
        <label for="button_text" class="form-label">Button Text</label>
        <input id="button_text" name="button_text" type="text" class="form-control"
            value="{{ old('button_text', $lecture->button_text ?? 'Buy Now') }}">
    </div>

    <div class="col-md-12 mb-2">
        <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1"
                {{ old('is_active', $lecture->is_active ?? true) ? 'checked' : '' }}>
            <label class="form-check-label" for="is_active">Active (show publicly)</label>
        </div>
    </div>

    <div class="col-md-12 mb-2">
        <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" id="show_hero_section" name="show_hero_section" value="1"
                {{ old('show_hero_section', $lecture->show_hero_section ?? true) ? 'checked' : '' }}>
            <label class="form-check-label" for="show_hero_section">Show hero section on details page</label>
        </div>
    </div>

    <div class="col-md-12 mb-3">
        <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" id="show_price_on_homepage" name="show_price_on_homepage" value="1"
                {{ old('show_price_on_homepage', $lecture->show_price_on_homepage ?? true) ? 'checked' : '' }}>
            <label class="form-check-label" for="show_price_on_homepage">Show price on homepage</label>
        </div>
    </div>
</div>

@include('admin.partials.seo_fields', ['model' => $lecture])

{{-- Subjects --}}
<div class="row mt-4">
    <div class="col-12">
        <div class="card border">
            <div class="card-header bg-light">
                <h5 class="card-title mb-0">Subjects</h5>
            </div>
            <div class="card-body">
                <p class="text-muted small">
                    Select subjects for this lecture. Each subject can have a YouTube sample video plus Ongoing and Completed Drive links with separate prices.
                </p>
                <div id="subjectsContainer"></div>
                <input type="hidden" name="subjects" id="subjectsInput" value="[]">
                <div class="mt-3">
                    <button type="button" class="btn btn-sm btn-primary" id="addSubjectBtn">
                        <i class="ri-add-line me-1"></i> Add Subject
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="{{ asset('admin-assets/js/vendor/cropper.min.js') }}"></script>
<script>
    if (typeof jQuery !== 'undefined' && typeof Cropper !== 'undefined' && typeof jQuery.fn.cropper === 'undefined') {
        jQuery.fn.cropper = function (options) {
            var args = Array.prototype.slice.call(arguments, 1);
            var result = null;
            this.each(function () {
                var $this = jQuery(this);
                var cropper = $this.data('cropper');
                if (typeof options === 'string') {
                    if (cropper && typeof cropper[options] === 'function') {
                        result = cropper[options].apply(cropper, args);
                        if (options === 'destroy') $this.data('cropper', null);
                    }
                } else if (!cropper) {
                    cropper = new Cropper(this, options || {});
                    $this.data('cropper', cropper);
                    result = cropper;
                }
            });
            return (typeof options === 'string' && result !== null) ? result : this;
        };
    }

    const availableSubjects = @json($subjects->map(fn ($s) => ['id' => $s->id, 'label' => ($s->code ? $s->code . ' - ' : '') . $s->name]));
    let subjectRows = @json($existingSubjects ?? []);
    let subjectCounter = subjectRows.length;

    document.addEventListener('DOMContentLoaded', function () {
        initFeatures();
        initCropperHandlers();
        initSubjects();
    });

    // Features
    window.addFeature = function (value = '') {
        const container = document.getElementById('featuresContainer');
        const wrap = document.createElement('div');
        wrap.className = 'input-group mb-2 feature-row';
        wrap.innerHTML = `
            <input type="text" class="form-control feature-input" placeholder="Feature" value="${value.replace(/"/g, '&quot;')}">
            <button type="button" class="btn btn-outline-danger" onclick="this.closest('.feature-row').remove(); syncFeatures();">
                <i class="ri-delete-bin-line"></i>
            </button>`;
        wrap.querySelector('.feature-input').addEventListener('input', syncFeatures);
        container.appendChild(wrap);
        syncFeatures();
    };

    function syncFeatures() {
        const features = Array.from(document.querySelectorAll('.feature-input'))
            .map(i => i.value.trim()).filter(Boolean);
        document.getElementById('featuresInput').value = JSON.stringify(features);
    }

    function initFeatures() {
        let initial = [];
        try {
            initial = JSON.parse(document.getElementById('featuresInput').value || '[]');
        } catch (e) { initial = []; }
        if (!Array.isArray(initial) || initial.length === 0) {
            addFeature();
        } else {
            initial.forEach(f => addFeature(typeof f === 'string' ? f : ''));
        }
    }

    // Subjects UI
    function initSubjects() {
        document.getElementById('addSubjectBtn').addEventListener('click', () => addSubjectRow());
        if (subjectRows.length === 0) {
            // start empty
        } else {
            subjectRows.forEach(row => renderSubjectRow(row));
        }
        syncSubjectsInput();

        document.getElementById('videoLectureForm').addEventListener('submit', function () {
            syncFeatures();
            syncSubjectsInput();
        });
    }

    function addSubjectRow(data = null) {
        const row = data || {
            id: null,
            subject_id: '',
            sample_youtube_url: '',
            order: subjectCounter,
            is_active: true,
            versions: {
                ongoing: { drive_link: '', price: '', is_active: true },
                completed: { drive_link: '', price: '', is_active: true },
            },
        };
        if (!data) {
            row._key = 'new_' + (subjectCounter++);
            subjectRows.push(row);
        }
        renderSubjectRow(row);
        syncSubjectsInput();
    }

    function subjectOptionsHtml(selectedId) {
        let html = '<option value="">Select subject</option>';
        availableSubjects.forEach(s => {
            html += `<option value="${s.id}" ${String(s.id) === String(selectedId) ? 'selected' : ''}>${s.label}</option>`;
        });
        return html;
    }

    function renderSubjectRow(row) {
        const key = row.id || row._key || ('tmp_' + Math.random());
        row._key = key;
        const container = document.getElementById('subjectsContainer');
        const existing = container.querySelector(`[data-key="${key}"]`);
        if (existing) existing.remove();

        const ongoing = row.versions?.ongoing || {};
        const completed = row.versions?.completed || {};

        const html = `
        <div class="card mb-3 subject-item" data-key="${key}">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="mb-0">Subject</h6>
                    <button type="button" class="btn btn-sm btn-danger remove-subject-btn"><i class="ri-delete-bin-line"></i> Remove</button>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Subject <span class="text-danger">*</span></label>
                        <select class="form-select subject-select">${subjectOptionsHtml(row.subject_id)}</select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Sample YouTube URL</label>
                        <input type="url" class="form-control sample-youtube" placeholder="https://www.youtube.com/watch?v=..." value="${row.sample_youtube_url || ''}">
                        <small class="text-muted">Embedded as sample preview for this subject</small>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Order</label>
                        <input type="number" min="0" class="form-control subject-order" value="${row.order ?? 0}">
                    </div>
                    <div class="col-md-4 mb-3 d-flex align-items-end">
                        <div class="form-check form-switch">
                            <input class="form-check-input subject-active" type="checkbox" ${row.is_active !== false ? 'checked' : ''}>
                            <label class="form-check-label">Subject Active</label>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="border rounded p-3 mb-2">
                            <h6 class="mb-3">Ongoing Video</h6>
                            <div class="mb-2">
                                <label class="form-label">Google Drive Link</label>
                                <input type="url" class="form-control version-drive" data-version="ongoing" value="${ongoing.drive_link || ''}" placeholder="https://drive.google.com/...">
                            </div>
                            <div class="mb-2">
                                <label class="form-label">Price (৳)</label>
                                <input type="number" step="0.01" min="0" class="form-control version-price" data-version="ongoing" value="${ongoing.price ?? ''}">
                            </div>
                            <div class="form-check form-switch">
                                <input class="form-check-input version-active" data-version="ongoing" type="checkbox" ${ongoing.is_active !== false ? 'checked' : ''}>
                                <label class="form-check-label">Enable Ongoing</label>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="border rounded p-3 mb-2">
                            <h6 class="mb-3">Completed Video</h6>
                            <div class="mb-2">
                                <label class="form-label">Google Drive Link</label>
                                <input type="url" class="form-control version-drive" data-version="completed" value="${completed.drive_link || ''}" placeholder="https://drive.google.com/...">
                            </div>
                            <div class="mb-2">
                                <label class="form-label">Price (৳)</label>
                                <input type="number" step="0.01" min="0" class="form-control version-price" data-version="completed" value="${completed.price ?? ''}">
                            </div>
                            <div class="form-check form-switch">
                                <input class="form-check-input version-active" data-version="completed" type="checkbox" ${completed.is_active !== false ? 'checked' : ''}>
                                <label class="form-check-label">Enable Completed</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>`;

        container.insertAdjacentHTML('beforeend', html);
        const el = container.querySelector(`[data-key="${key}"]`);

        const bind = () => {
            const idx = subjectRows.findIndex(r => (r.id || r._key) == key || r._key === key);
            const target = idx >= 0 ? subjectRows[idx] : row;
            target.subject_id = el.querySelector('.subject-select').value;
            target.sample_youtube_url = el.querySelector('.sample-youtube').value;
            target.order = parseInt(el.querySelector('.subject-order').value || '0', 10);
            target.is_active = el.querySelector('.subject-active').checked;
            target.versions = target.versions || {};
            ['ongoing', 'completed'].forEach(v => {
                target.versions[v] = {
                    drive_link: el.querySelector(`.version-drive[data-version="${v}"]`).value,
                    price: el.querySelector(`.version-price[data-version="${v}"]`).value,
                    is_active: el.querySelector(`.version-active[data-version="${v}"]`).checked,
                };
            });
            syncSubjectsInput();
        };

        el.querySelectorAll('input, select').forEach(input => input.addEventListener('input', bind));
        el.querySelectorAll('input[type=checkbox]').forEach(input => input.addEventListener('change', bind));
        el.querySelector('.remove-subject-btn').addEventListener('click', () => {
            subjectRows = subjectRows.filter(r => (r.id || r._key) !== key && r._key !== key);
            el.remove();
            syncSubjectsInput();
        });
    }

    function syncSubjectsInput() {
        document.getElementById('subjectsInput').value = JSON.stringify(subjectRows.map(r => ({
            id: r.id || null,
            subject_id: r.subject_id,
            sample_youtube_url: r.sample_youtube_url,
            order: r.order,
            is_active: !!r.is_active,
            versions: {
                ongoing: {
                    drive_link: r.versions?.ongoing?.drive_link || '',
                    price: r.versions?.ongoing?.price || 0,
                    is_active: !!r.versions?.ongoing?.is_active,
                },
                completed: {
                    drive_link: r.versions?.completed?.drive_link || '',
                    price: r.versions?.completed?.price || 0,
                    is_active: !!r.versions?.completed?.is_active,
                },
            },
        })));
    }

    // Cropper
    function initCropperHandlers() {
        let cropper = null;
        let currentImageSrc = null;
        const thumbnailInput = document.getElementById('thumbnailInput');
        const thumbnailPreview = document.getElementById('thumbnailPreview');
        const previewThumbnailImg = document.getElementById('previewThumbnailImg');
        const removeThumbnailBtn = document.getElementById('removeThumbnailBtn');
        const cropperThumbnailImage = document.getElementById('cropperThumbnailImage');
        const previewThumbnailImage = document.getElementById('previewThumbnailImage');
        const thumbnailCropperModal = document.getElementById('thumbnailCropperModal');
        const thumbnailHiddenInput = document.getElementById('thumbnail');
        let modal = thumbnailCropperModal ? new bootstrap.Modal(thumbnailCropperModal) : null;

        if (thumbnailInput) {
            thumbnailInput.addEventListener('change', function (e) {
                const file = e.target.files[0];
                if (!file) return;
                const reader = new FileReader();
                reader.onload = function (ev) {
                    currentImageSrc = ev.target.result;
                    if (modal) modal.show();
                };
                reader.readAsDataURL(file);
            });
        }

        if (thumbnailCropperModal) {
            thumbnailCropperModal.addEventListener('shown.bs.modal', function () {
                if (currentImageSrc) initCropper(currentImageSrc);
            });
            thumbnailCropperModal.addEventListener('hidden.bs.modal', destroyCropper);
        }

        function initCropper(imageSrc) {
            destroyCropper();
            if (!cropperThumbnailImage || typeof jQuery === 'undefined' || typeof jQuery.fn.cropper === 'undefined') {
                alert('Image cropper is not available. Please refresh the page.');
                return;
            }
            cropperThumbnailImage.src = imageSrc;
            cropperThumbnailImage.onload = function () {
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
                    ready: updatePreview,
                    crop: updatePreview,
                });
                cropper = $(cropperThumbnailImage).data('cropper');
            };
            if (cropperThumbnailImage.complete && cropperThumbnailImage.naturalWidth > 0) {
                cropperThumbnailImage.dispatchEvent(new Event('load'));
            }
        }

        function updatePreview() {
            if (cropper && previewThumbnailImage) {
                const canvas = cropper.getCroppedCanvas({ width: 800, height: 600 });
                if (canvas) previewThumbnailImage.src = canvas.toDataURL();
            }
        }

        function destroyCropper() {
            if (cropperThumbnailImage && $(cropperThumbnailImage).data('cropper')) {
                $(cropperThumbnailImage).cropper('destroy');
            }
            cropper = null;
        }

        document.getElementById('setAspectRatioBtn')?.addEventListener('click', () => cropper?.setAspectRatio(4 / 3));
        document.getElementById('resetCropperBtn')?.addEventListener('click', () => cropper?.reset());

        document.getElementById('applyCropBtn')?.addEventListener('click', function () {
            if (!cropper) {
                alert('Please wait for the cropper to initialize');
                return;
            }
            const canvas = cropper.getCroppedCanvas({
                width: 800, height: 600,
                imageSmoothingEnabled: true, imageSmoothingQuality: 'high',
            });
            if (!canvas) return;
            canvas.toBlob(function (blob) {
                const formData = new FormData();
                formData.append('cropped_image', blob, 'video-lecture-thumbnail.jpg');
                formData.append('_token', '{{ csrf_token() }}');
                fetch('{{ route("admin.video-lectures.upload-cropped-image") }}', { method: 'POST', body: formData })
                    .then(r => r.json())
                    .then(data => {
                        if (data.success && data.path) {
                            thumbnailHiddenInput.value = data.path;
                            previewThumbnailImg.src = canvas.toDataURL();
                            thumbnailPreview.style.display = 'block';
                            removeThumbnailBtn.style.display = 'inline-block';
                            thumbnailInput.value = '';
                            modal?.hide();
                        } else {
                            alert('Error uploading cropped image: ' + (data.message || 'Unknown error'));
                        }
                    })
                    .catch(() => alert('Error uploading cropped image. Please try again.'));
            }, 'image/jpeg', 0.9);
        });

        window.removeThumbnail = function () {
            thumbnailHiddenInput.value = '';
            thumbnailPreview.style.display = 'none';
            removeThumbnailBtn.style.display = 'none';
            previewThumbnailImg.src = '';
            thumbnailInput.value = '';
        };
    }
</script>
@endpush

@push('styles')
<style>
    .cropper-container { direction: ltr; }
    .cropper-preview { width: 100%; height: 100%; object-fit: cover; }
    #cropperThumbnailImage { max-width: 100%; display: block; }
</style>
@endpush
