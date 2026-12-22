@extends('layouts.admin')

@section('title', 'Edit Batch')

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
                <h4 class="mb-sm-0">Edit Batch</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.courses.index') }}">Courses</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.batches.index', ['course' => $batch->course_id]) }}">Batches</a></li>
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
                    <h4 class="card-title mb-0">Edit Batch: {{ $batch->name }}</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.batches.update', $batch) }}" method="POST" id="batchForm">
                        @csrf
                        @method('PUT')

                        <!-- Course Information -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h5 class="mb-3">Course Information</h5>
                            </div>

                            <div class="col-md-12 mb-3">
                                <label class="form-label">Course</label>
                                <div class="form-control-plaintext fw-semibold">
                                    {{ $batch->course->title }}
                                    @if($batch->course->type === 'with_subjects')
                                        <span class="badge bg-info ms-2">With Subjects</span>
                                    @else
                                        <span class="badge bg-secondary ms-2">Without Subjects</span>
                                    @endif
                                </div>
                                <input type="hidden" name="course_id" value="{{ $batch->course_id }}">
                                <small class="form-text text-muted">Course cannot be changed after batch creation.</small>

                            </div>
                        </div>

                        <!-- Batch Information -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h5 class="mb-3">Batch Information</h5>
                            </div>

                            <div class="col-md-12 mb-3">
                                <label for="name" class="form-label">Batch Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $batch->name) }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-12 mb-3">
                                <label for="description" class="form-label">Description</label>
                                <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="3">{{ old('description', $batch->description) }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Admission Dates -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h5 class="mb-3">Admission Dates</h5>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="admin_open_date" class="form-label">Admission Open Date</label>
                                <input type="date" class="form-control @error('admin_open_date') is-invalid @enderror" id="admin_open_date" name="admin_open_date" value="{{ old('admin_open_date', $batch->admin_open_date ? $batch->admin_open_date->format('Y-m-d') : '') }}">
                                @error('admin_open_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="admin_closing_date" class="form-label">Admission Closing Date</label>
                                <input type="date" class="form-control @error('admin_closing_date') is-invalid @enderror" id="admin_closing_date" name="admin_closing_date" value="{{ old('admin_closing_date', $batch->admin_closing_date ? $batch->admin_closing_date->format('Y-m-d') : '') }}">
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
                                <input type="date" class="form-control @error('class_start_date') is-invalid @enderror" id="class_start_date" name="class_start_date" value="{{ old('class_start_date', $batch->class_start_date ? $batch->class_start_date->format('Y-m-d') : '') }}">
                                @error('class_start_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="class_end_date" class="form-label">Class End Date</label>
                                <input type="date" class="form-control @error('class_end_date') is-invalid @enderror" id="class_end_date" name="class_end_date" value="{{ old('class_end_date', $batch->class_end_date ? $batch->class_end_date->format('Y-m-d') : '') }}">
                                @error('class_end_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Subjects Section -->
                        @if($batch->course->type === 'with_subjects')
                        <div class="row mb-4">
                            <div class="col-12">
                                <h5 class="mb-3">Subjects</h5>
                                <p class="text-muted">Manage subjects for this batch.</p>
                            </div>

                            <div class="col-12">
                                <div id="subjects-container">
                                    @foreach($batch->subjects as $index => $subject)
                                        <div class="card mb-3 subject-item" data-index="{{ $index }}" data-subject-id="{{ $subject->id }}">
                                            <div class="card-body">
                                                <div class="d-flex justify-content-between align-items-center mb-3">
                                                    <h6 class="card-title mb-0">Subject {{ $index + 1 }}</h6>
                                                    <button type="button" class="btn btn-sm btn-outline-danger remove-subject-btn">
                                                        <i class="ri-delete-bin-line"></i>
                                                    </button>
                                                </div>

                                                 <div class="row">
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Select Subject <span class="text-danger">*</span></label>
                                                        <select class="form-select subject-select" name="subjects[{{ $index }}][subject_id]" required>
                                                            <option value="">Select Subject</option>
                                                            @foreach($allSubjects as $s)
                                                                <option value="{{ $s->id }}" {{ $subject->id == $s->id ? 'selected' : '' }}>
                                                                    {{ $s->code }} - {{ $s->name }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                        <small class="text-muted">Search and select subject.</small>
                                                    </div>

                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Price (৳)</label>
                                                        <input type="number" class="form-control" name="subjects[{{ $index }}][price]"
                                                               value="{{ old('subjects.'.$index.'.price', $subject->pivot->price) }}" min="0" step="0.01">
                                                        <small class="text-muted">Overriding subject's default price for this batch</small>
                                                    </div>

                                                    <div class="col-12 mb-3">
                                                        <label class="form-label">Subject Image (Batch Specific)</label>
                                                        <div class="subject-image-upload-container" data-subject-index="{{ $index }}">
                                                            <input type="file" class="form-control subject-image-input" 
                                                                   data-subject-index="{{ $index }}" 
                                                                   accept="image/*" style="display: none;">
                                                            <input type="hidden" class="subject-image-data" 
                                                                   name="subjects[{{ $index }}][image]" 
                                                                   data-subject-index="{{ $index }}">
                                                            <div class="subject-image-preview-container" data-subject-index="{{ $index }}">
                                                                @if($subject->pivot->image)
                                                                    <div class="position-relative">
                                                                        <img src="{{ asset('storage/' . $subject->pivot->image) }}" alt="Preview" class="img-thumbnail" style="max-width: 100%; max-height: 200px;">
                                                                        <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 m-2 remove-subject-image-btn" 
                                                                                data-subject-index="{{ $index }}">
                                                                            <i class="ri-delete-bin-line"></i>
                                                                        </button>
                                                                    </div>
                                                                @else
                                                                    <div class="text-center p-3 border rounded">
                                                                        <i class="ri-image-add-line fs-1 text-muted"></i>
                                                                        <p class="text-muted mb-2">Using subject's default image (No specific image for this batch)</p>
                                                                        <button type="button" class="btn btn-sm btn-primary change-subject-image-btn" 
                                                                                data-subject-index="{{ $index }}">
                                                                            <i class="ri-upload-line me-1"></i> Upload Image
                                                                        </button>
                                                                    </div>
                                                                @endif
                                                            </div>
                                                        </div>
                                                        <small class="text-muted">Recommended size: 400x300px. If not set, subject's default image will be used.</small>
                                                    </div>

                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Order</label>
                                                        <input type="number" class="form-control" name="subjects[{{ $index }}][order]"
                                                               value="{{ old('subjects.'.$index.'.order', $subject->pivot->order) }}" min="0">
                                                    </div>

                                                    <div class="col-md-6 mb-3">
                                                        <div class="form-check mt-4">
                                                            <input class="form-check-input" type="checkbox"
                                                                   name="subjects[{{ $index }}][is_active]" value="1"
                                                                   {{ old('subjects.'.$index.'.is_active', $subject->pivot->is_active) ? 'checked' : '' }}>
                                                            <label class="form-check-label">Active in this batch</label>
                                                        </div>
                                                    </div>

                                                    <!-- Books Section -->
                                                    <div class="col-12 mt-3 pt-3 border-top">
                                                        <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                                                            <label class="form-label mb-0 fw-semibold">
                                                                <i class="ri-file-paper-line me-1 text-info"></i>Books
                                                            </label>
                                                            <button type="button" class="btn btn-sm btn-info add-book-btn" data-subject-index="{{ $index }}">
                                                                <i class="ri-add-circle-line me-1"></i> Add Book
                                                            </button>
                                                        </div>
                                                        <div class="books-container" data-subject-index="{{ $index }}">
                                                            @php
                                                                $bookIndex = 0;
                                                            @endphp
                                                            @foreach($subject->materials as $book)
                                                                <div class="card mb-2 book-item border-start border-info border-3 shadow-sm" data-book-id="{{ $book->id }}">
                                                                    <div class="card-body p-3">
                                                                        <div class="row">
                                                                            <div class="col-md-4 mb-2">
                                                                                <label class="form-label">Book Version <span class="text-danger">*</span></label>
                                                                                <select class="form-select" name="subjects[{{ $index }}][books][{{ $bookIndex }}][book_version]" required>
                                                                                    <option value="">Select Version</option>
                                                                                    <option value="bangla_book" {{ old('subjects.'.$index.'.books.'.$bookIndex.'.book_version', $book->book_version) === 'bangla_book' ? 'selected' : '' }}>Bangla</option>
                                                                                    <option value="english_book" {{ old('subjects.'.$index.'.books.'.$bookIndex.'.book_version', $book->book_version) === 'english_book' ? 'selected' : '' }}>English</option>
                                                                                </select>
                                                                                <input type="hidden" name="subjects[{{ $index }}][books][{{ $bookIndex }}][id]" value="{{ $book->id }}">
                                                                            </div>
                                                                            <div class="col-md-4 mb-2">
                                                                                <label class="form-label">Book Title</label>
                                                                                <input type="text" class="form-control" name="subjects[{{ $index }}][books][{{ $bookIndex }}][title]" value="{{ old('subjects.'.$index.'.books.'.$bookIndex.'.title', $book->title) }}">
                                                                            </div>
                                                                            <div class="col-md-4 mb-2">
                                                                                <label class="form-label">Book Price (৳)</label>
                                                                                <input type="number" step="0.01" class="form-control" name="subjects[{{ $index }}][books][{{ $bookIndex }}][price]" value="{{ old('subjects.'.$index.'.books.'.$bookIndex.'.price', $book->price) }}" min="0">
                                                                            </div>
                                                                            <div class="col-md-12 mb-2">
                                                                                <label class="form-label">Description</label>
                                                                                <textarea class="form-control" name="subjects[{{ $index }}][books][{{ $bookIndex }}][description]" rows="2">{{ old('subjects.'.$index.'.books.'.$bookIndex.'.description', $book->description) }}</textarea>
                                                                            </div>
                                                                            <div class="col-md-12">
                                                                                <div class="form-check">
                                                                                    <input class="form-check-input" type="checkbox" name="subjects[{{ $index }}][books][{{ $bookIndex }}][is_active]" value="1" {{ old('subjects.'.$index.'.books.'.$bookIndex.'.is_active', $book->is_active) ? 'checked' : '' }}>
                                                                                    <label class="form-check-label">Active</label>
                                                                                </div>
                                                                                <button type="button" class="btn btn-sm btn-danger mt-2 remove-book-btn">
                                                                                    <i class="ri-delete-bin-line"></i> Remove Book
                                                                                </button>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                @php
                                                                    $bookIndex++;
                                                                @endphp
                                                            @endforeach
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>

                                <button type="button" class="btn btn-outline-primary btn-sm" id="add-subject-btn">
                                    <i class="ri-add-line me-1"></i> Add Subject
                                </button>
                            </div>
                        </div>
                        @endif

                        <!-- Additional Settings -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h5 class="mb-3">Additional Settings</h5>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="max_students" class="form-label">Maximum Students</label>
                                <input type="number" class="form-control @error('max_students') is-invalid @enderror" id="max_students" name="max_students" value="{{ old('max_students', $batch->max_students) }}" min="1">
                                @error('max_students')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="order" class="form-label">Order</label>
                                <input type="number" class="form-control @error('order') is-invalid @enderror" id="order" name="order" value="{{ old('order', $batch->order) }}" min="0">
                                @error('order')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="form-text text-muted">Lower numbers appear first</small>
                            </div>

                            <div class="col-md-12 mb-3">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', $batch->is_active) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="is_active">Active</label>
                                </div>
                            </div>
                        </div>

                        <!-- Form Actions -->
                        <div class="row">
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary">
                                    <i class="ri-save-line me-1"></i> Update Batch
                                </button>
                                <a href="{{ route('admin.batches.index', ['course' => $batch->course_id]) }}" class="btn btn-secondary">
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
@endsection

@push('scripts')
<!-- CropperJS JS -->
<script src="{{ asset('admin-assets/js/vendor/cropper.min.js') }}"></script>
<!-- Select2 JS -->
<script src="{{ asset('admin-assets/js/vendor/select2.min.js') }}"></script>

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
                            <div class="preview" style="width: 100%; height: 200px; overflow: hidden; border: 1px solid #ddd; margin-bottom: 10px;">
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
$(document).ready(function() {
    let subjectIndex = {{ $batch->subjects->count() }};
    let bookIndexes = {};
    
    // Initialize book indexes for existing subjects
    @foreach($batch->subjects as $index => $subject)
        bookIndexes[{{ $index }}] = {{ $subject->materials->count() }};
    @endforeach
    
    const subjectsContainer = document.getElementById('subjects-container');
    const addSubjectBtn = document.getElementById('add-subject-btn');
    
    // CropperJS variables
    let subjectCropper = null;
    let currentSubjectIndex = null;
    const cropperModal = new bootstrap.Modal(document.getElementById('subjectImageCropperModal'));
    const $cropperImage = $('#subjectCropperImage');
    const previewImage = document.getElementById('subjectPreviewImage');
    const cropBtn = document.getElementById('cropSubjectImageBtn');
    
    // Setup image upload for existing subjects
    @foreach($batch->subjects as $index => $subject)
        setupSubjectImageUpload({{ $index }});
    @endforeach

    // Add subject field
    if (addSubjectBtn) {
        addSubjectBtn.addEventListener('click', function() {
            addSubjectField();
        });
    }

    function addSubjectField(selectedSubjectId = '', price = '', description = '') {
        const currentIdx = subjectIndex;
        bookIndexes[currentIdx] = 0;
        
        const subjectHtml = `
            <div class="card mb-3 subject-item" data-index="${currentIdx}">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="card-title mb-0">Subject ${currentIdx + 1}</h6>
                        <button type="button" class="btn btn-sm btn-outline-danger remove-subject-btn">
                            <i class="ri-delete-bin-line"></i>
                        </button>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Select Subject <span class="text-danger">*</span></label>
                            <select class="form-select subject-select" name="subjects[${currentIdx}][subject_id]" required>
                                <option value="">Select Subject</option>
                                @foreach($allSubjects as $s)
                                    <option value="{{ $s->id }}" ${selectedSubjectId == '{{ $s->id }}' ? 'selected' : ''} 
                                            data-price="{{ $s->price }}">
                                        {{ $s->code }} - {{ $s->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Price (৳)</label>
                            <input type="number" class="form-control subject-price-input" name="subjects[${currentIdx}][price]"
                                   value="${price}" min="0" step="0.01" placeholder="0.00">
                            <small class="text-muted">Overriding subject's default price for this batch</small>
                        </div>

                        <div class="col-12 mb-3">
                            <label class="form-label">Subject Image (Batch Specific)</label>
                            <div class="subject-image-upload-container" data-subject-index="${currentIdx}">
                                <input type="file" class="form-control subject-image-input" 
                                       data-subject-index="${currentIdx}" 
                                       accept="image/*" style="display: none;">
                                <input type="hidden" class="subject-image-data" 
                                       name="subjects[${currentIdx}][image]" 
                                       data-subject-index="${currentIdx}">
                                <div class="subject-image-preview-container" data-subject-index="${currentIdx}">
                                    <div class="text-center p-3 border rounded">
                                        <i class="ri-image-add-line fs-1 text-muted"></i>
                                        <p class="text-muted mb-2">Using subject's default image (No specific image for this batch)</p>
                                        <button type="button" class="btn btn-sm btn-primary change-subject-image-btn" 
                                                data-subject-index="${currentIdx}">
                                            <i class="ri-upload-line me-1"></i> Upload Image
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <small class="text-muted">Recommended size: 400x300px. If not set, subject's default image will be used.</small>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Order</label>
                            <input type="number" class="form-control" name="subjects[${currentIdx}][order]"
                                   value="${currentIdx}" min="0">
                        </div>

                        <div class="col-md-6 mb-3">
                            <div class="form-check mt-4">
                                <input class="form-check-input" type="checkbox"
                                       name="subjects[${currentIdx}][is_active]" value="1" checked>
                                <label class="form-check-label">Active in this batch</label>
                            </div>
                        </div>

                        <!-- Books Section -->
                        <div class="col-12 mt-3 pt-3 border-top">
                            <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                                <label class="form-label mb-0 fw-semibold">
                                    <i class="ri-file-paper-line me-1 text-info"></i>Books
                                </label>
                                <button type="button" class="btn btn-sm btn-info add-book-btn" data-subject-index="${currentIdx}">
                                    <i class="ri-add-circle-line me-1"></i> Add Book
                                </button>
                            </div>
                            <div class="books-container" data-subject-index="${currentIdx}">
                                <!-- Books will be added here -->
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
            const selectedOption = this.options[this.selectedIndex];
            if (selectedOption && selectedOption.dataset.price) {
                if (priceInput.value === '' || priceInput.value === '0') {
                    priceInput.value = selectedOption.dataset.price;
                }
            }
        });

        $(newSubjectItem.querySelector('.subject-select')).select2({
            placeholder: 'Select Subject',
            allowClear: true,
            width: '100%',
            dropdownParent: $(newSubjectItem)
        });

        subjectIndex++;

        // Add remove functionality to the new subject
        const newSubject = subjectsContainer.lastElementChild;
        const removeBtn = newSubject.querySelector('.remove-subject-btn');
        removeBtn.addEventListener('click', function() {
            newSubject.remove();
            updateSubjectNumbers();
        });

        // Add book button functionality
        const addBookBtn = newSubject.querySelector('.add-book-btn');
        addBookBtn.addEventListener('click', function() {
            addBookField(currentSubjectIndex);
        });
        
        // Add image upload functionality
        setupSubjectImageUpload(currentSubjectIndex);
    }
    
    // Setup image upload for a subject
    function setupSubjectImageUpload(subjectIdx) {
        const container = document.querySelector(`.subject-image-upload-container[data-subject-index="${subjectIdx}"]`);
        if (!container) return;
        
        const imageInput = container.querySelector('.subject-image-input');
        const imageDataInput = container.querySelector('.subject-image-data');
        const previewContainer = container.querySelector('.subject-image-preview-container');
        const changeBtn = container.querySelector('.change-subject-image-btn');
        const removeBtn = container.querySelector('.remove-subject-image-btn');
        
        if (changeBtn) {
            changeBtn.addEventListener('click', function() {
                imageInput.click();
            });
        }
        
        if (removeBtn) {
            removeBtn.addEventListener('click', function() {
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
        
        if (imageInput) {
            imageInput.addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    if (file.size > 5 * 1024 * 1024) {
                        alert('Image size should be less than 5MB');
                        return;
                    }
                    
                    const reader = new FileReader();
                    reader.onload = function(e) {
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
    $('#subjectImageCropperModal').on('shown.bs.modal', function() {
        if ($cropperImage.length > 0 && $cropperImage.attr('src')) {
            setTimeout(function() {
                initSubjectCropper();
            }, 100);
        }
    });
    
    // Destroy cropper when modal is hidden
    $('#subjectImageCropperModal').on('hidden.bs.modal', function() {
        destroySubjectCropper();
    });
    
    // Initialize CropperJS
    function initSubjectCropper() {
        destroySubjectCropper();
        
        const cropperImageEl = document.getElementById('subjectCropperImage');
        if (!cropperImageEl || !cropperImageEl.src) return;
        
        // Wait for image to load
        $(cropperImageEl).one('load', function() {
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
                    ready: function() {
                        updateSubjectPreview();
                    },
                    crop: function() {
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
        cropBtn.addEventListener('click', function() {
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
                            removeBtn.addEventListener('click', function() {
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

    function addBookField(subjectIndex) {
        if (!bookIndexes[subjectIndex]) {
            bookIndexes[subjectIndex] = 0;
        }
        const currentBookIndex = bookIndexes[subjectIndex]++;
        const container = document.querySelector(`.books-container[data-subject-index="${subjectIndex}"]`);

        if (!container) return;

        const bookHtml = `
            <div class="card mb-2 book-item border-start border-info border-3 shadow-sm">
                <div class="card-body p-3">
                    <div class="row">
                        <div class="col-md-4 mb-2">
                            <label class="form-label">Book Version <span class="text-danger">*</span></label>
                            <select class="form-select" name="subjects[${subjectIndex}][books][${currentBookIndex}][book_version]" required>
                                <option value="">Select Version</option>
                                <option value="bangla_book">Bangla</option>
                                <option value="english_book">English</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-2">
                            <label class="form-label">Book Title</label>
                            <input type="text" class="form-control" name="subjects[${subjectIndex}][books][${currentBookIndex}][title]">
                        </div>
                        <div class="col-md-4 mb-2">
                            <label class="form-label">Book Price (৳)</label>
                            <input type="number" step="0.01" class="form-control" name="subjects[${subjectIndex}][books][${currentBookIndex}][price]" value="0" min="0">
                        </div>
                        <div class="col-md-12 mb-2">
                            <label class="form-label">Description</label>
                            <textarea class="form-control" name="subjects[${subjectIndex}][books][${currentBookIndex}][description]" rows="2"></textarea>
                        </div>
                        <div class="col-md-12">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="subjects[${subjectIndex}][books][${currentBookIndex}][is_active]" value="1" checked>
                                <label class="form-check-label">Active</label>
                            </div>
                            <button type="button" class="btn btn-sm btn-danger mt-2 remove-book-btn">
                                <i class="ri-delete-bin-line"></i> Remove Book
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        `;

        container.insertAdjacentHTML('beforeend', bookHtml);

        // Add remove functionality to the new book
        const newBook = container.lastElementChild;
        const removeBookBtn = newBook.querySelector('.remove-book-btn');
        removeBookBtn.addEventListener('click', function() {
            const bookId = newBook.dataset.bookId;
            if (bookId) {
                // Mark for deletion by adding a hidden input
                const deleteInput = document.createElement('input');
                deleteInput.type = 'hidden';
                deleteInput.name = 'deleted_books[]';
                deleteInput.value = bookId;
                document.querySelector('form').appendChild(deleteInput);
            }
            newBook.remove();
        });
    }

    function updateSubjectNumbers() {
        const subjects = subjectsContainer.querySelectorAll('.subject-item');
        subjects.forEach((subject, index) => {
            const title = subject.querySelector('.card-title');
            title.textContent = `Subject ${index + 1}`;
        });
    }

    // Add book button functionality for existing subjects
    document.querySelectorAll('.add-book-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const subjectIndex = parseInt(this.dataset.subjectIndex);
            addBookField(subjectIndex);
        });
    });

    // Add remove functionality for existing books
    document.querySelectorAll('.remove-book-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const bookItem = btn.closest('.book-item');
            const bookId = bookItem.dataset.bookId;
            if (bookId) {
                // Mark for deletion by adding a hidden input
                const deleteInput = document.createElement('input');
                deleteInput.type = 'hidden';
                deleteInput.name = 'deleted_books[]';
                deleteInput.value = bookId;
                document.querySelector('form').appendChild(deleteInput);
            }
            bookItem.remove();
        });
    });

    // Add remove functionality to existing subjects
    document.querySelectorAll('.remove-subject-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const subjectItem = btn.closest('.subject-item');
            subjectItem.remove();
            updateSubjectNumbers();
        });
    });

    $(document).ready(function() {
        // Initialize existing select2 fields
        $('.subject-select').each(function() {
            const select = $(this);
            const parent = select.closest('.subject-item');
            const priceInput = parent.find('.subject-price-input');

            select.select2({
                placeholder: 'Select Subject',
                allowClear: true,
                width: '100%',
                dropdownParent: $(this).closest('.card-body')
            });

            // Auto-fill price on change for existing fields
            select.on('select2:select', function(e) {
                const selectedOption = this.options[this.selectedIndex];
                if (selectedOption && selectedOption.dataset.price) {
                    if (priceInput.val() === '' || priceInput.val() === '0') {
                        priceInput.val(selectedOption.dataset.price);
                    }
                }
            });
        });
    });
});
</script>
@endpush
