@extends('layouts.admin')

@section('title', 'Create Batch')

@push('styles')
    <!-- CropperJS CSS -->
    <link href="{{ asset('admin-assets/css/vendor/cropper.min.css') }}" rel="stylesheet" type="text/css" />
    <!-- Select2 CSS -->
    <link href="{{ asset('admin-assets/css/vendor/select2.min.css') }}" rel="stylesheet" type="text/css" />
@endpush

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Add New Batch</h4>
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.courses.index') }}">Courses</a></li>
                            <li class="breadcrumb-item"><a
                                    href="{{ route('admin.batches.index', $course ? ['course' => $course->id] : []) }}">Batches</a>
                            </li>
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
                        <h4 class="card-title mb-0">Add New Batch</h4>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('admin.batches.store') }}" method="POST" id="batchForm">
                            @csrf
                            @if(!empty($copyBatch))
                                <input type="hidden" name="copy_batch_id" value="{{ $copyBatch->id }}">
                            @endif

                            <!-- Course Information -->
                            <div class="row mb-4">
                                <div class="col-12">
                                    <h5 class="mb-3">Course Information</h5>
                                </div>

                                @if($course)
                                    <!-- Show course as read-only when coming from a specific course -->
                                    <div class="col-md-12 mb-3">
                                        <label class="form-label">Course</label>
                                        <div class="form-control-plaintext fw-semibold">
                                            {{ $course->title }}
                                            @if($course->type === 'with_subjects')
                                                <span class="badge bg-info ms-2">With Subjects</span>
                                            @else
                                                <span class="badge bg-secondary ms-2">Without Subjects</span>
                                            @endif
                                        </div>
                                        <input type="hidden" name="course_id" value="{{ $course->id }}">

                                    </div>
                                @else
                                    <!-- Show course dropdown when creating batch from all batches page -->
                                    <div class="col-md-12 mb-3">
                                        <label for="course_id" class="form-label">Course <span
                                                class="text-danger">*</span></label>
                                        <select class="form-select @error('course_id') is-invalid @enderror" id="course_id"
                                            name="course_id" required>
                                            <option value="">Select Course</option>
                                            @foreach($courses as $c)
                                                <option value="{{ $c->id }}" {{ old('course_id', $prefillCourseId ?? '') == $c->id ? 'selected' : '' }}>
                                                    {{ $c->title }}
                                                    @if($c->type === 'with_subjects')
                                                        (With Subjects)
                                                    @else
                                                        (Without Subjects)
                                                    @endif
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('course_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                @endif
                            </div>

                            <!-- Batch Information -->
                            <div class="row mb-4">
                                <div class="col-12">
                                    <h5 class="mb-3">Batch Information</h5>
                                </div>

                                <div class="col-md-12 mb-3">
                                    <label for="name" class="form-label">Batch Name <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" id="name"
                                        name="name" value="{{ old('name', $prefillData['name'] ?? '') }}" required
                                        placeholder="e.g., Batch 1, January 2024 Batch">
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-12 mb-3">
                                    <label for="description" class="form-label">Description</label>
                                    <textarea class="form-control @error('description') is-invalid @enderror"
                                        id="description" name="description" rows="3">{{ old('description', $prefillData['description'] ?? '') }}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Admin Dates -->
                            <div class="row mb-4">
                                <div class="col-12">
                                    <h5 class="mb-3">Admission Dates</h5>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="admin_open_date" class="form-label">Admission Open Date</label>
                                    <input type="date" class="form-control @error('admin_open_date') is-invalid @enderror"
                                        id="admin_open_date" name="admin_open_date" value="{{ old('admin_open_date', $prefillData['admin_open_date'] ?? '') }}">
                                    @error('admin_open_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="admin_closing_date" class="form-label">Admission Closing Date</label>
                                    <input type="date"
                                        class="form-control @error('admin_closing_date') is-invalid @enderror"
                                        id="admin_closing_date" name="admin_closing_date"
                                        value="{{ old('admin_closing_date', $prefillData['admin_closing_date'] ?? '') }}">
                                    @error('admin_closing_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Class Dates -->
                            <div class="row mb-4">
                                <div class="col-12">
                                    <h5 class="mb-3">Class Dates</h5>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="class_start_date" class="form-label">Class Start Date</label>
                                    <input type="date" class="form-control @error('class_start_date') is-invalid @enderror"
                                        id="class_start_date" name="class_start_date" value="{{ old('class_start_date', $prefillData['class_start_date'] ?? '') }}">
                                    @error('class_start_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="class_end_date" class="form-label">Class End Date</label>
                                    <input type="date" class="form-control @error('class_end_date') is-invalid @enderror"
                                        id="class_end_date" name="class_end_date" value="{{ old('class_end_date', $prefillData['class_end_date'] ?? '') }}">
                                    @error('class_end_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Student Capacity -->
                            <div class="row mb-4">
                                <div class="col-12">
                                    <h5 class="mb-3">Student Capacity</h5>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="max_students" class="form-label">Max Students</label>
                                    <input type="number" class="form-control @error('max_students') is-invalid @enderror"
                                        id="max_students" name="max_students" value="{{ old('max_students', $prefillData['max_students'] ?? '') }}" min="1"
                                        placeholder="Leave empty for unlimited">
                                    @error('max_students')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">Leave empty for unlimited students</small>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="order" class="form-label">Order</label>
                                    <input type="number" class="form-control @error('order') is-invalid @enderror"
                                        id="order" name="order" value="{{ old('order', $prefillData['order'] ?? 0) }}" min="0">
                                    @error('order')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">Lower numbers appear first</small>
                                </div>
                            </div>

                            <!-- Subjects Section -->
                            <div class="row mb-4" id="subjects-section" style="display: none;">
                                <div class="col-12">
                                    <h5 class="mb-3">Subjects</h5>
                                    <p class="text-muted">Add subjects for this batch. You can add more subjects later.</p>
                                </div>

                                <div class="col-12">
                                    <div id="subjects-container">
                                        <!-- Subject fields will be added here dynamically -->
                                    </div>

                                    <button type="button" class="btn btn-outline-primary btn-sm" id="add-subject-btn">
                                        <i class="ri-add-line me-1"></i> Add Subject
                                    </button>
                                </div>
                            </div>

                            <!-- Status -->
                            <div class="row mb-4">
                                <div class="col-12">
                                    <h5 class="mb-3">Status</h5>
                                </div>

                                <div class="col-md-12 mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="is_active" name="is_active"
                                            value="1" {{ old('is_active', $prefillData['is_active'] ?? true) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="is_active">
                                            Active (Batch will be visible and available for enrollment)
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-3">
                                <button type="submit" class="btn btn-primary">
                                    <i class="ri-save-line me-1"></i> Create Batch
                                </button>
                                <a href="{{ route('admin.batches.index', $course ? ['course' => $course->id] : []) }}"
                                    class="btn btn-secondary">
                                    <i class="ri-close-line me-1"></i> Cancel
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <!-- CropperJS JS - Must be loaded after jQuery -->
    <script src="{{ asset('admin-assets/js/vendor/cropper.min.js') }}"></script>
    <!-- Select2 JS -->
    <script src="{{ asset('admin-assets/js/vendor/select2.min.js') }}"></script>
    <script>
        // Ensure CropperJS jQuery plugin is available
        if (typeof jQuery !== 'undefined' && typeof jQuery.fn.cropper === 'undefined') {
            console.warn('CropperJS jQuery plugin not found. Attempting to load...');
        }
    </script>

    <!-- Image Cropper Modal -->
    <div class="modal fade" id="subjectImageCropperModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Crop Subject Image</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="img-container" style="max-height: 500px; overflow: hidden;">
                                <img id="subjectCropperImage" src="" alt="Crop Image" style="max-width: 100%;">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="preview-container">
                                <h6>Preview</h6>
                                <div class="preview"
                                    style="width: 100%; height: 200px; overflow: hidden; border: 1px solid #ddd; margin-bottom: 10px;">
                                    <img id="subjectPreviewImage" src="" alt="Preview" style="max-width: 100%;">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="cropSubjectImageBtn">Crop & Save</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function () {
            let subjectIndex = 0;
            const subjectsContainer = document.getElementById('subjects-container');
            const addSubjectBtn = document.getElementById('add-subject-btn');
            const subjectsSection = document.getElementById('subjects-section');
            const courseSelect = document.getElementById('course_id');
            const prefillSubjects = @json(old('subjects', $prefillSubjects ?? []));

            // CropperJS variables
            let subjectCropper = null;
            let currentSubjectIndex = null;
            const cropperModal = new bootstrap.Modal(document.getElementById('subjectImageCropperModal'));
            const $cropperImage = $('#subjectCropperImage');
            const previewImage = document.getElementById('subjectPreviewImage');
            const cropBtn = document.getElementById('cropSubjectImageBtn');

            // Show/hide subjects section based on course selection
            function toggleSubjectsSection() {
                const selectedCourseId = courseSelect ? courseSelect.value : '{{ $course->id ?? "" }}';
                const courseType = getCourseType(selectedCourseId);

                if (courseType === 'with_subjects') {
                    subjectsSection.style.display = 'block';
                } else {
                    subjectsSection.style.display = 'none';
                    // Clear all subjects when hiding
                    subjectsContainer.innerHTML = '';
                    subjectIndex = 0;
                }
            }

            function getCourseType(courseId) {
                @if($course)
                    return '{{ $course->type }}';
                @else
                                                            const courses = @json($courses->pluck('type', 'id'));
                    return courses[courseId] || 'without_subjects';
                @endif
                            }

            // Initial check
            toggleSubjectsSection();

            // Listen for course selection changes (only if course dropdown exists)
            if (courseSelect) {
                courseSelect.addEventListener('change', toggleSubjectsSection);
            }

            // Add subject field
            addSubjectBtn.addEventListener('click', function () {
                addSubjectField();
            });

            function addSubjectField(selectedSubjectId = '', price = '', description = '') {
                const subjectHtml = `
                                    <div class="card mb-3 subject-item" data-index="${subjectIndex}">
                                        <div class="card-body">
                                            <div class="d-flex justify-content-between align-items-center mb-3">
                                                <h6 class="card-title mb-0">Subject ${subjectIndex + 1}</h6>
                                                <button type="button" class="btn btn-sm btn-outline-danger remove-subject-btn">
                                                    <i class="ri-delete-bin-line"></i>
                                                </button>
                                            </div>

                                            <div class="row">
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label">Select Subject <span class="text-danger">*</span></label>
                                                    <select class="form-select subject-select" name="subjects[${subjectIndex}][subject_id]" required>
                                                        <option value="">Select Subject</option>
                                                        @foreach($allSubjects as $s)
                                                            <option value="{{ $s->id }}" ${selectedSubjectId == '{{ $s->id }}' ? 'selected' : ''} 
                                                                    data-price="{{ $s->price }}" data-description="{{ $s->description }}">
                                                                {{ $s->code }} - {{ $s->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label">Price (৳)</label>
                                                    <input type="number" class="form-control subject-price-input" name="subjects[${subjectIndex}][price]"
                                                           value="${price}" min="0" step="0.01" placeholder="0.00">
                                                    <small class="text-muted">Overriding subject's default price for this batch</small>
                                                </div>

                                                <div class="col-12 mb-3">
                                                    <label class="form-label">Subject Image (Batch Specific)</label>
                                                    <div class="subject-image-upload-container" data-subject-index="${subjectIndex}">
                                                        <input type="file" class="form-control subject-image-input" 
                                                               data-subject-index="${subjectIndex}" 
                                                               accept="image/*" style="display: none;">
                                                        <input type="hidden" class="subject-image-data" 
                                                               name="subjects[${subjectIndex}][image]" 
                                                               data-subject-index="${subjectIndex}">
                                                        <div class="subject-image-preview-container" data-subject-index="${subjectIndex}">
                                                            <div class="text-center p-3 border rounded">
                                                                <i class="ri-image-add-line fs-1 text-muted"></i>
                                                                <p class="text-muted mb-2">No specific image for this batch (stays default)</p>
                                                                <button type="button" class="btn btn-sm btn-primary change-subject-image-btn" 
                                                                        data-subject-index="${subjectIndex}">
                                                                    <i class="ri-upload-line me-1"></i> Upload Image
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <small class="text-muted">Recommended size: 400x300px. If not set, subject's default image will be used.</small>
                                                </div>

                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label">Order</label>
                                                    <input type="number" class="form-control" name="subjects[${subjectIndex}][order]"
                                                           value="${subjectIndex}" min="0">
                                                </div>

                                                <div class="col-md-6 mb-3">
                                                    <div class="form-check mt-4">
                                                        <input class="form-check-input" type="checkbox"
                                                               name="subjects[${subjectIndex}][is_active]" value="1" checked>
                                                        <label class="form-check-label">Active in this batch</label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                `;

                subjectsContainer.insertAdjacentHTML('beforeend', subjectHtml);

                // Setup change listener for subject select to auto-fill price
                const newSubjectItem = subjectsContainer.lastElementChild;
                const subjectSelect = newSubjectItem.querySelector('.subject-select');
                const priceInput = newSubjectItem.querySelector('.subject-price-input');

                $(subjectSelect).on('select2:select', function (e) {
                    const data = e.params.data;
                    const selectedOption = this.options[this.selectedIndex];
                    if (selectedOption && selectedOption.dataset.price) {
                        if (priceInput.value === '' || priceInput.value === '0') {
                            priceInput.value = selectedOption.dataset.price;
                        }
                    }
                });

                // setupSelect2(newSubjectItem.querySelector('.subject-select')); // We'll use a better way
                $(newSubjectItem.querySelector('.subject-select')).select2({
                    placeholder: 'Select Subject',
                    allowClear: true,
                    width: '100%',
                    dropdownParent: $(newSubjectItem)
                });

                const currentIdx = subjectIndex;
                subjectIndex++;

                // Add remove functionality to the new subject
                const removeBtn = newSubjectItem.querySelector('.remove-subject-btn');
                removeBtn.addEventListener('click', function () {
                    newSubjectItem.remove();
                    updateSubjectNumbers();
                });

                // Add image upload functionality
                setupSubjectImageUpload(currentIdx);
            }

            // Setup image upload for a subject
            function setupSubjectImageUpload(subjectIdx) {
                const container = document.querySelector(`.subject-image-upload-container[data-subject-index="${subjectIdx}"]`);
                if (!container) return;

                const imageInput = container.querySelector('.subject-image-input');
                const imageDataInput = container.querySelector('.subject-image-data');
                const previewContainer = container.querySelector('.subject-image-preview-container');
                const changeBtn = container.querySelector('.change-subject-image-btn');

                if (changeBtn) {
                    changeBtn.addEventListener('click', function () {
                        imageInput.click();
                    });
                }

                if (imageInput) {
                    imageInput.addEventListener('change', function (e) {
                        const file = e.target.files[0];
                        if (file) {
                            if (file.size > 5 * 1024 * 1024) {
                                alert('Image size should be less than 5MB');
                                return;
                            }

                            const reader = new FileReader();
                            reader.onload = function (e) {
                                currentSubjectIndex = subjectIdx;
                                openSubjectCropper(e.target.result);
                            };
                            reader.readAsDataURL(file);
                        }
                    });
                }
            }

            // Open cropper modal
            function openSubjectCropper(imageSrc) {
                if ($cropperImage.length > 0) {
                    $cropperImage.attr('src', imageSrc);
                    cropperModal.show();
                }
            }

            // Initialize cropper when modal is shown
            $('#subjectImageCropperModal').on('shown.bs.modal', function () {
                if ($cropperImage.length > 0 && $cropperImage.attr('src')) {
                    setTimeout(function () {
                        initSubjectCropper();
                    }, 100);
                }
            });

            // Destroy cropper when modal is hidden
            $('#subjectImageCropperModal').on('hidden.bs.modal', function () {
                destroySubjectCropper();
            });

            // Initialize CropperJS
            function initSubjectCropper() {
                destroySubjectCropper();

                const cropperImageEl = document.getElementById('subjectCropperImage');
                if (!cropperImageEl || !cropperImageEl.src) return;

                // Wait for image to load
                $(cropperImageEl).one('load', function () {
                    try {
                        subjectCropper = new Cropper(cropperImageEl, {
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
                            ready: function () {
                                updateSubjectPreview();
                            },
                            crop: function () {
                                updateSubjectPreview();
                            }
                        });
                    } catch (error) {
                        console.error('Error initializing cropper:', error);
                        alert('Error initializing image cropper: ' + error.message);
                    }
                });

                // If image is already loaded
                if (cropperImageEl.complete && cropperImageEl.naturalWidth > 0) {
                    $(cropperImageEl).trigger('load');
                }
            }

            // Update preview
            function updateSubjectPreview() {
                if (subjectCropper && previewImage) {
                    const canvas = subjectCropper.getCroppedCanvas({
                        width: 400,
                        height: 300,
                    });
                    if (canvas) {
                        previewImage.src = canvas.toDataURL();
                    }
                }
            }

            // Destroy cropper
            function destroySubjectCropper() {
                if (subjectCropper) {
                    subjectCropper.destroy();
                    subjectCropper = null;
                }
            }

            // Crop and save button
            if (cropBtn) {
                cropBtn.addEventListener('click', function () {
                    if (subjectCropper && currentSubjectIndex !== null) {
                        const canvas = subjectCropper.getCroppedCanvas({
                            width: 800,
                            height: 600,
                            imageSmoothingEnabled: true,
                            imageSmoothingQuality: 'high'
                        });

                        if (canvas) {
                            const croppedImageData = canvas.toDataURL('image/jpeg', 0.9);

                            // Update hidden input
                            const imageDataInput = document.querySelector(`.subject-image-data[data-subject-index="${currentSubjectIndex}"]`);
                            if (imageDataInput) {
                                imageDataInput.value = croppedImageData;
                            }

                            // Update preview
                            const previewContainer = document.querySelector(`.subject-image-preview-container[data-subject-index="${currentSubjectIndex}"]`);
                            if (previewContainer) {
                                previewContainer.innerHTML = `
                                                    <div class="position-relative">
                                                        <img src="${croppedImageData}" alt="Preview" class="img-thumbnail" style="max-width: 100%; max-height: 200px;">
                                                        <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 m-2 remove-subject-image-btn" 
                                                                data-subject-index="${currentSubjectIndex}">
                                                            <i class="ri-delete-bin-line"></i>
                                                        </button>
                                                    </div>
                                                `;

                                // Add remove button functionality
                                const removeBtn = previewContainer.querySelector('.remove-subject-image-btn');
                                if (removeBtn) {
                                    removeBtn.addEventListener('click', function () {
                                        const idx = this.dataset.subjectIndex;
                                        const container = document.querySelector(`.subject-image-upload-container[data-subject-index="${idx}"]`);
                                        const imageInput = container.querySelector('.subject-image-input');
                                        const imageDataInput = container.querySelector('.subject-image-data');
                                        const previewContainer = container.querySelector('.subject-image-preview-container');

                                        if (imageInput) imageInput.value = '';
                                        if (imageDataInput) imageDataInput.value = '';
                                        if (previewContainer) {
                                            previewContainer.innerHTML = `
                                                                <div class="text-center p-3 border rounded">
                                                                    <i class="ri-image-add-line fs-1 text-muted"></i>
                                                                    <p class="text-muted mb-2">No image selected</p>
                                                                    <button type="button" class="btn btn-sm btn-primary change-subject-image-btn" 
                                                                            data-subject-index="${idx}">
                                                                        <i class="ri-upload-line me-1"></i> Upload Image
                                                                    </button>
                                                                </div>
                                                            `;
                                            setupSubjectImageUpload(idx);
                                        }
                                    });
                                }
                            }

                            cropperModal.hide();
                        }
                    }
                });
            }

            function updateSubjectNumbers() {
                const subjects = subjectsContainer.querySelectorAll('.subject-item');
                subjects.forEach((subject, index) => {
                    const title = subject.querySelector('.card-title');
                    title.textContent = `Subject ${index + 1}`;
                });
            }

            // Add initial subject if course supports subjects
            @if($course && $course->type === 'with_subjects')
                addSubjectField();
            @endif

            if (Array.isArray(prefillSubjects) && prefillSubjects.length > 0) {
                subjectsContainer.innerHTML = '';
                subjectIndex = 0;

                prefillSubjects.forEach(function (subject) {
                    const subjectPrice = subject.price !== undefined && subject.price !== null ? subject.price : '';
                    addSubjectField(subject.subject_id || '', subjectPrice);

                    const addedSubject = subjectsContainer.lastElementChild;
                    if (!addedSubject) {
                        return;
                    }

                    const orderInput = addedSubject.querySelector('input[name$="[order]"]');
                    const activeCheckbox = addedSubject.querySelector('input[name$="[is_active]"]');

                    if (orderInput) {
                        orderInput.value = subject.order !== undefined && subject.order !== null ? subject.order : 0;
                    }

                    if (activeCheckbox) {
                        activeCheckbox.checked = !!subject.is_active;
                    }
                });
            }
                        });
    </script>
@endpush