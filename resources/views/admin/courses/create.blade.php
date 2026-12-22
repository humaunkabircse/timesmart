@extends('layouts.admin')

@section('title', 'Create Course')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Add New Course</h4>
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.courses.index') }}">Courses</a></li>
                            <li class="breadcrumb-item active">Create</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-primary text-white">
                        <div class="d-flex align-items-center">
                            <i class="ri-book-open-line me-2 fs-4"></i>
                            <h4 class="card-title mb-0">Add New Course</h4>
                        </div>
                    </div>
                    <div class="card-body p-4">
                        <!-- Validation Errors Summary -->
                        @if($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                                <div class="d-flex align-items-center mb-2">
                                    <i class="ri-error-warning-line me-2 fs-4"></i>
                                    <h5 class="mb-0 fw-bold">Please fix the following errors:</h5>
                                </div>
                                <ul class="mb-0 ps-4">
                                    @foreach($errors->all() as $error)
                                        <li class="mb-1">{{ $error }}</li>
                                    @endforeach
                                </ul>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        <form action="{{ route('admin.courses.store') }}" method="POST" enctype="multipart/form-data"
                            id="courseForm">
                            @csrf

                            <!-- Basic Information -->
                            <div class="row mb-4">
                                <div class="col-12">
                                    <div class="d-flex align-items-center mb-4 pb-3 border-bottom border-2">
                                        <div class="icon-wrapper bg-primary-subtle rounded-circle p-2 me-3">
                                            <i class="ri-information-line text-primary fs-5"></i>
                                        </div>
                                        <div>
                                            <h5 class="mb-0 fw-bold">Basic Information</h5>
                                            <small class="text-muted">Enter the fundamental details about your
                                                course</small>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-8 mb-3">
                                    <label for="title" class="form-label fw-semibold">
                                        <i class="ri-file-text-line me-1 text-primary"></i>Course Title <span
                                            class="text-danger">*</span>
                                    </label>
                                    <input type="text"
                                        class="form-control form-control-lg @error('title') is-invalid @enderror" id="title"
                                        name="title" value="{{ old('title') }}" placeholder="Enter course title" required>
                                    @error('title')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                    <small class="text-muted d-block mt-1">
                                        <i class="ri-information-line me-1"></i>Enter a clear and descriptive title for your
                                        course
                                    </small>
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label for="type" class="form-label fw-semibold">
                                        <i class="ri-settings-3-line me-1 text-primary"></i>Course Type <span
                                            class="text-danger">*</span>
                                    </label>
                                    <select class="form-select form-select-lg @error('type') is-invalid @enderror" id="type"
                                        name="type" required>
                                        <option value="">Select Course Type</option>
                                        <option value="with_subjects" {{ old('type') == 'with_subjects' ? 'selected' : '' }}>
                                            Course with Subjects</option>
                                        <option value="without_subjects" {{ old('type') == 'without_subjects' ? 'selected' : '' }}>Course without Subjects</option>
                                    </select>
                                    @error('type')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                    <small class="text-muted d-block mt-1">
                                        <i class="ri-information-line me-1"></i>Choose the course structure type
                                    </small>
                                </div>


                                <div class="col-md-12 mb-4">
                                    <label for="description" class="form-label fw-semibold">
                                        <i class="ri-file-list-3-line me-1 text-primary"></i>Description
                                    </label>
                                    <textarea class="form-control @error('description') is-invalid @enderror"
                                        id="description" name="description" rows="5"
                                        placeholder="Enter a detailed description of your course...">{{ old('description') }}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                    <small class="text-muted d-block mt-1">
                                        <i class="ri-information-line me-1"></i>Provide a comprehensive overview of what
                                        students will learn
                                    </small>
                                </div>

                                <div class="col-md-12 mb-4">
                                    <label class="form-label fw-semibold">
                                        <i class="ri-book-2-line me-1 text-primary"></i>Course Curriculum
                                    </label>
                                    <div id="curriculumContainer" class="mb-3">
                                        <!-- Modules will be added here dynamically -->
                                    </div>
                                    <button type="button" class="btn btn-primary" onclick="addCurriculumModule()">
                                        <i class="ri-add-circle-line me-1"></i> Add Module
                                    </button>
                                    <input type="hidden" name="course_curriculum" id="course_curriculum"
                                        value="{{ is_array(old('course_curriculum')) ? json_encode(old('course_curriculum')) : (old('course_curriculum') ?? '[]') }}">
                                    @error('course_curriculum')
                                        <div class="invalid-feedback d-block mt-2">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted d-block mt-2">
                                        <i class="ri-information-line me-1"></i>Add curriculum modules. Each module will
                                        appear as an accordion item on the frontend.
                                    </small>
                                </div>

                                <div class="col-md-12 mb-4">
                                    <label for="features" class="form-label fw-semibold">
                                        <i class="ri-star-line me-1 text-primary"></i>Features
                                    </label>
                                    <div id="featuresContainer" class="mb-3">
                                        <div class="input-group mb-2 shadow-sm">
                                            <span class="input-group-text bg-primary-subtle border-primary-subtle"><i
                                                    class="ri-checkbox-circle-line text-primary"></i></span>
                                            <input type="text" class="form-control feature-input border-start-0"
                                                placeholder="Enter a feature (e.g., Live Classes, Study Materials)">
                                            <button type="button" class="btn btn-outline-danger border-start-0"
                                                onclick="removeFeature(this)">
                                                <i class="ri-delete-bin-line"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <button type="button" class="btn btn-primary" onclick="addFeature()">
                                        <i class="ri-add-circle-line me-1"></i> Add Feature
                                    </button>
                                    <input type="hidden" name="features" id="featuresInput"
                                        value="{{ is_array(old('features')) ? json_encode(old('features')) : old('features', '[]') }}">
                                    @error('features')
                                        <div class="invalid-feedback d-block mt-2">{{ $message }}</div>
                                    @enderror
                                    <small class="text-muted d-block mt-2">
                                        <i class="ri-information-line me-1"></i>Highlight key features that make your course
                                        stand out
                                    </small>
                                </div>

                                <div class="col-md-12 mb-4">
                                    <label for="what_you_will_learn" class="form-label fw-semibold">
                                        <i class="ri-lightbulb-line me-1 text-primary"></i>What You Will Learn
                                    </label>
                                    <div id="learningsContainer" class="mb-3">
                                        <div class="input-group mb-2 shadow-sm">
                                            <span class="input-group-text bg-success-subtle border-success-subtle"><i
                                                    class="ri-check-line text-success"></i></span>
                                            <input type="text" class="form-control learning-input border-start-0"
                                                placeholder="Enter what students will learn (e.g., Banking Fundamentals)">
                                            <button type="button" class="btn btn-outline-danger border-start-0"
                                                onclick="removeLearning(this)">
                                                <i class="ri-delete-bin-line"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <button type="button" class="btn btn-primary" onclick="addLearning()">
                                        <i class="ri-add-circle-line me-1"></i> Add Learning Point
                                    </button>
                                    <input type="hidden" name="what_you_will_learn" id="learningsInput"
                                        value="{{ is_array(old('what_you_will_learn')) ? json_encode(old('what_you_will_learn')) : old('what_you_will_learn', '[]') }}">
                                    @error('what_you_will_learn')
                                        <div class="invalid-feedback d-block mt-2">{{ $message }}</div>
                                    @enderror
                                    <small class="text-muted d-block mt-2">
                                        <i class="ri-information-line me-1"></i>List the key learning outcomes students will
                                        achieve
                                    </small>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="tag" class="form-label fw-semibold">
                                        <i class="ri-price-tag-line me-1 text-primary"></i>Tag
                                    </label>
                                    <input type="text" class="form-control @error('tag') is-invalid @enderror" id="tag"
                                        name="tag" value="{{ old('tag') }}" placeholder="e.g., Premium, Popular, New">
                                    @error('tag')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                    <small class="text-muted d-block mt-1">
                                        <i class="ri-information-line me-1"></i>Add a tag to highlight your course
                                    </small>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="tag_color" class="form-label fw-semibold">
                                        <i class="ri-palette-line me-1 text-primary"></i>Tag Color
                                    </label>
                                    <select class="form-select @error('tag_color') is-invalid @enderror" id="tag_color"
                                        name="tag_color">
                                        <option value="">Select Color</option>
                                        <option value="bg-primary" {{ old('tag_color', 'bg-primary') == 'bg-primary' ? 'selected' : '' }}>Primary (Blue)</option>
                                        <option value="bg-secondary" {{ old('tag_color') == 'bg-secondary' ? 'selected' : '' }}>Secondary (Gray)</option>
                                        <option value="bg-success" {{ old('tag_color') == 'bg-success' ? 'selected' : '' }}>
                                            Success (Green)</option>
                                        <option value="bg-danger" {{ old('tag_color') == 'bg-danger' ? 'selected' : '' }}>
                                            Danger (Red)</option>
                                        <option value="bg-warning" {{ old('tag_color') == 'bg-warning' ? 'selected' : '' }}>
                                            Warning (Yellow)</option>
                                        <option value="bg-info" {{ old('tag_color') == 'bg-info' ? 'selected' : '' }}>Info
                                            (Cyan)</option>
                                        <option value="bg-dark" {{ old('tag_color') == 'bg-dark' ? 'selected' : '' }}>Dark
                                            (Black)</option>
                                        <option value="bg-light" {{ old('tag_color') == 'bg-light' ? 'selected' : '' }}>Light
                                            (White)</option>
                                        <option value="bg-primary-subtle" {{ old('tag_color') == 'bg-primary-subtle' ? 'selected' : '' }}>Primary Subtle</option>
                                        <option value="bg-success-subtle" {{ old('tag_color') == 'bg-success-subtle' ? 'selected' : '' }}>Success Subtle</option>
                                        <option value="bg-danger-subtle" {{ old('tag_color') == 'bg-danger-subtle' ? 'selected' : '' }}>Danger Subtle</option>
                                        <option value="bg-warning-subtle" {{ old('tag_color') == 'bg-warning-subtle' ? 'selected' : '' }}>Warning Subtle</option>
                                        <option value="bg-info-subtle" {{ old('tag_color') == 'bg-info-subtle' ? 'selected' : '' }}>Info Subtle</option>
                                    </select>
                                    @error('tag_color')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                    <div class="mt-2">
                                        <span id="color_preview" class="badge fs-6 px-3 py-2 mt-2"
                                            style="display: none;">Preview</span>
                                    </div>
                                </div>

                                <div class="col-md-12 mb-4">
                                    <label for="image" class="form-label fw-semibold">
                                        <i class="ri-image-line me-1 text-primary"></i>Course Image
                                    </label>
                                    <div class="mb-3">
                                        <input type="file" class="form-control @error('image') is-invalid @enderror"
                                            id="imageInput" accept="image/*" style="display: none;">
                                        <div class="d-flex gap-2 flex-wrap">
                                            <button type="button" class="btn btn-primary"
                                                onclick="document.getElementById('imageInput').click()">
                                                <i class="ri-upload-cloud-line me-1"></i> Choose Image
                                            </button>
                                            <button type="button" class="btn btn-outline-danger" id="removeImageBtn"
                                                style="display: none;" onclick="removeImage()">
                                                <i class="ri-delete-bin-line me-1"></i> Remove
                                            </button>
                                        </div>
                                    </div>
                                    <div id="imagePreview" class="mt-3 mb-3" style="display: none;">
                                        <div class="border rounded p-3 bg-light d-inline-block shadow-sm">
                                            <img id="previewImg" src="" alt="Preview" class="img-thumbnail rounded"
                                                style="max-width: 300px; max-height: 200px; border: 2px dashed #dee2e6;">
                                        </div>
                                    </div>
                                    <input type="hidden" name="image" id="image" value="">
                                    @error('image')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted d-block mt-2">
                                        <i class="ri-information-line me-1"></i>Recommended aspect ratio: 4:3 (e.g.,
                                        800×600px) for the two-column course grid. Maximum file size: 5MB
                                    </small>
                                </div>

                                <div class="col-md-6 mb-4">
                                    <label for="duration" class="form-label fw-semibold">
                                        <i class="ri-time-line me-1 text-primary"></i>Duration
                                    </label>
                                    <input type="text" class="form-control @error('duration') is-invalid @enderror"
                                        id="duration" name="duration" value="{{ old('duration') }}"
                                        placeholder="e.g., 6 Months, 1 Year">
                                    @error('duration')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                    <small class="text-muted d-block mt-1">
                                        <i class="ri-information-line me-1"></i>Enter the course duration
                                    </small>
                                </div>

                                <div class="col-md-6 mb-4">
                                    <label for="order" class="form-label fw-semibold">
                                        <i class="ri-sort-asc me-1 text-primary"></i>Display Order
                                    </label>
                                    <input type="number" class="form-control @error('order') is-invalid @enderror"
                                        id="order" name="order" value="{{ old('order', 0) }}" min="0" placeholder="0">
                                    @error('order')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                    <small class="text-muted d-block mt-1">
                                        <i class="ri-information-line me-1"></i>Lower numbers appear first. Default: 0
                                    </small>
                                </div>

                                <div class="col-md-6 mb-4">
                                    <label for="button_text" class="form-label fw-semibold">
                                        <i class="ri-cursor-line me-1 text-primary"></i>Button Text
                                    </label>
                                    <input type="text" class="form-control @error('button_text') is-invalid @enderror"
                                        id="button_text" name="button_text" value="{{ old('button_text') }}"
                                        placeholder="e.g., View Details, Enroll Now">
                                    @error('button_text')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                    <small class="text-muted d-block mt-1">
                                        <i class="ri-information-line me-1"></i>Custom button text for course cards.
                                        Default: "Enroll Now"
                                    </small>
                                </div>

                                <div class="col-md-6 mb-4">
                                    <label for="students" class="form-label fw-semibold">
                                        <i class="ri-user-line me-1 text-primary"></i>Student Count
                                    </label>
                                    <input type="number" class="form-control @error('students') is-invalid @enderror"
                                        id="students" name="students" value="{{ old('students', 0) }}" min="0"
                                        placeholder="0">
                                    @error('students')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                    <small class="text-muted d-block mt-1">
                                        <i class="ri-information-line me-1"></i>Initial student count. This will
                                        automatically increase with enrollments.
                                    </small>
                                </div>

                                <div class="col-md-12 mb-4 d-flex align-items-end">
                                    <div class="form-check form-switch form-switch-lg">
                                        <input class="form-check-input" type="checkbox" id="is_active" name="is_active"
                                            value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                                        <label class="form-check-label fw-semibold ms-2" for="is_active">
                                            <i class="ri-eye-line me-1 text-success"></i>Active (Course will be visible on
                                            frontend)
                                        </label>
                                    </div>
                                </div>

                                <div class="col-md-12 mb-4 d-flex align-items-end">
                                    <div class="form-check form-switch form-switch-lg">
                                        <input class="form-check-input" type="checkbox" id="show_hero_section"
                                            name="show_hero_section" value="1" {{ old('show_hero_section', true) ? 'checked' : '' }}>
                                        <label class="form-check-label fw-semibold ms-2" for="show_hero_section">
                                            <i class="ri-image-line me-1 text-primary"></i>Show Hero Section (Course
                                            thumbnail, pricing, and stats on course details page)
                                        </label>
                                    </div>
                                </div>

                                <div class="col-md-12 mb-4 d-flex align-items-end">
                                    <div class="form-check form-switch form-switch-lg">
                                        <input class="form-check-input" type="checkbox" id="show_price" name="show_price"
                                            value="1" {{ old('show_price', true) ? 'checked' : '' }}>
                                        <label class="form-check-label fw-semibold ms-2" for="show_price">
                                            <i class="ri-price-tag-3-line me-1 text-success"></i>Show Price (Display price
                                            on course cards)
                                        </label>
                                    </div>
                                </div>
                            </div>

                            @include('admin.partials.seo_fields', ['model' => null])
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Fixed Action Buttons -->
    <div class="fixed-bottom-action-bar bg-light">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="d-flex gap-2 flex-wrap justify-content-center align-items-center">
                        <a href="{{ route('admin.courses.index') }}" class="btn btn-secondary px-3">
                            <i class="ri-close-line me-1"></i> Cancel
                        </a>
                        <button type="submit" form="courseForm" class="btn btn-primary px-3">
                            <i class="ri-save-line me-1"></i> Create Course
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Image Cropper Modal -->
    <div class="modal fade" id="imageCropperModal" tabindex="-1" role="dialog" aria-labelledby="imageCropperModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="imageCropperModalLabel">
                        <i class="ri-crop-line me-1"></i> Crop Course Image
                    </h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-info mb-3">
                        <p class="mb-2 small">Adjust the crop area below. Use a 4:3 ratio (e.g., 800×600px) so the image fits the two-column course cards on mobile and desktop.
                        </p>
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
                                <img id="previewImage" class="cropper-preview"
                                    style="width: 100%; height: 100%; object-fit: cover;" />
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

            /* Enhanced UI/UX Styles */
            .icon-wrapper {
                width: 48px;
                height: 48px;
                display: flex;
                align-items: center;
                justify-content: center;
            }

            .subject-item,
            .batch-item,
            .book-item,
            .curriculum-module {
                transition: all 0.3s ease;
                border-radius: 0.5rem;
            }

            .subject-item:hover,
            .batch-item:hover {
                transform: translateY(-2px);
                box-shadow: 0 4px 16px rgba(0, 0, 0, 0.12) !important;
            }

            .book-item {
                transition: all 0.2s ease;
                border-radius: 0.375rem;
            }

            .book-item:hover {
                border-left-color: #0dcaf0 !important;
                box-shadow: 0 2px 12px rgba(13, 202, 240, 0.25);
                transform: translateX(4px);
            }

            .form-label {
                margin-bottom: 0.5rem;
                color: #495057;
            }

            .input-group-text {
                border-right: none;
            }

            .form-control:focus,
            .form-select:focus {
                border-color: #0d6efd;
                box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.15);
            }

            .form-control-lg:focus,
            .form-select-lg:focus {
                border-color: #0d6efd;
                box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.2);
            }

            .btn {
                transition: all 0.2s ease;
                border-radius: 0.375rem;
            }

            .btn:hover {
                transform: translateY(-1px);
                box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
            }

            .btn:active {
                transform: translateY(0);
            }

            .card-header {
                font-weight: 600;
                border-radius: 0.5rem 0.5rem 0 0 !important;
            }

            .border-bottom {
                border-color: #e9ecef !important;
            }

            .card {
                border-radius: 0.5rem;
                overflow: hidden;
            }

            .card.shadow-sm {
                box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075) !important;
            }

            .card.shadow-sm:hover {
                box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
            }

            /* Feature and Learning Input Groups */
            .input-group.shadow-sm {
                border-radius: 0.375rem;
            }

            .input-group.shadow-sm:focus-within {
                box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075), 0 0 0 0.25rem rgba(13, 110, 253, 0.15) !important;
            }

            /* Curriculum Module Styling */
            .curriculum-module {
                border-radius: 0.5rem;
            }

            .curriculum-module .card-header {
                background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%);
            }

            /* Form Switch Enhancement */
            .form-switch-lg .form-check-input {
                width: 3rem;
                height: 1.5rem;
            }

            .form-switch-lg .form-check-input:checked {
                background-color: #198754;
                border-color: #198754;
            }

            /* Badge Preview Enhancement */
            #color_preview {
                transition: all 0.3s ease;
                animation: fadeIn 0.3s ease;
            }

            @keyframes fadeIn {
                from {
                    opacity: 0;
                    transform: translateY(-10px);
                }

                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            /* Responsive Improvements */
            @media (max-width: 768px) {
                .icon-wrapper {
                    width: 40px;
                    height: 40px;
                }

                .btn-lg {
                    padding: 0.5rem 1rem;
                    font-size: 0.875rem;
                }
            }

            /* Loading State */
            .btn:disabled {
                opacity: 0.6;
                cursor: not-allowed;
            }

            /* Smooth Scroll */
            html {
                scroll-behavior: smooth;
            }

            /* Focus Visible */
            .form-control:focus-visible,
            .form-select:focus-visible,
            .btn:focus-visible {
                outline: 2px solid #0d6efd;
                outline-offset: 2px;
            }

            /* Validation Error Styles */
            .alert-sm {
                padding: 0.5rem 1rem;
                font-size: 0.875rem;
            }

            .is-invalid {
                border-color: #dc3545;
                padding-right: calc(1.5em + 0.75rem);
                background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 12 12' width='12' height='12' fill='none' stroke='%23dc3545'%3e%3ccircle cx='6' cy='6' r='4.5'/%3e%3cpath d='m5.8 3.6 .4.4.4-.4m0 4.8-.4-.4-.4.4'/%3e%3c/svg%3e");
                background-repeat: no-repeat;
                background-position: right calc(0.375em + 0.1875rem) center;
                background-size: calc(0.75em + 0.375rem) calc(0.75em + 0.375rem);
            }

            .invalid-feedback {
                display: block;
                width: 100%;
                margin-top: 0.25rem;
                font-size: 0.875rem;
                color: #dc3545;
            }

            .batch-item.has-error {
                border-color: #dc3545;
                box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25);
            }

            .batch-item.has-error .card-header {
                background-color: #f8d7da !important;
                border-color: #dc3545;
            }

            /* Scroll to error animation */
            @keyframes highlightError {
                0% {
                    background-color: rgba(220, 53, 69, 0.3);
                }

                100% {
                    background-color: transparent;
                }
            }

            .batch-item.highlight-error {
                animation: highlightError 2s ease-out;
            }

            /* Fixed Bottom Action Bar */
            .fixed-bottom-action-bar {
                position: fixed;
                bottom: 0;
                left: 0;
                right: 0;
                background: #fff;
                border-top: 2px solid #e9ecef;
                box-shadow: 0 -2px 8px rgba(0, 0, 0, 0.1);
                z-index: 1000;
                padding: 0;
            }

            .fixed-bottom-action-bar .d-flex {
                padding: 0.5rem 1rem;
            }

            /* Add padding to main container to prevent content from being hidden behind fixed bar */

            @media (max-width: 768px) {
                .fixed-bottom-action-bar .d-flex {
                    padding: 0.4rem 0.75rem;
                }

                .fixed-bottom-action-bar .btn {
                    padding: 0.4rem 0.75rem;
                    font-size: 0.875rem;
                }

                .container-fluid {
                    padding-bottom: 65px;
                }
            }
        </style>
    @endpush

    @push('scripts')
        <script src="{{ asset('admin-assets/js/vendor/cropper.min.js') }}"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                'use strict';

                const typeSelect = document.getElementById('type');

                // Tag Color Preview
                const tagColorSelect = document.getElementById('tag_color');
                const colorPreview = document.getElementById('color_preview');

                if (tagColorSelect && colorPreview) {
                    updateColorPreview();
                    tagColorSelect.addEventListener('change', function () {
                        updateColorPreview();
                    });

                    function updateColorPreview() {
                        const selectedColor = tagColorSelect.value;
                        if (selectedColor) {
                            colorPreview.className = 'badge mt-2 ' + selectedColor;
                            colorPreview.textContent = selectedColor.replace('bg-', '').replace('-subtle', ' Subtle').replace(/-/g, ' ');
                            colorPreview.style.display = 'inline-block';
                        } else {
                            colorPreview.style.display = 'none';
                        }
                    }
                }

                // Features and Learnings Management
                window.addFeature = function () {
                    const container = document.getElementById('featuresContainer');
                    const div = document.createElement('div');
                    div.className = 'input-group mb-2 shadow-sm';
                    div.innerHTML = `
                                                    <span class="input-group-text bg-primary-subtle border-primary-subtle"><i class="ri-checkbox-circle-line text-primary"></i></span>
                                                    <input type="text" class="form-control feature-input border-start-0" placeholder="Enter a feature (e.g., Live Classes, Study Materials)">
                                                    <button type="button" class="btn btn-outline-danger border-start-0" onclick="removeFeature(this)">
                                                        <i class="ri-delete-bin-line"></i>
                                                    </button>
                                                `;
                    container.appendChild(div);
                    updateFeaturesInput();
                };

                window.removeFeature = function (btn) {
                    btn.closest('.input-group').remove();
                    updateFeaturesInput();
                };

                function updateFeaturesInput() {
                    const features = Array.from(document.querySelectorAll('.feature-input'))
                        .map(input => input.value.trim())
                        .filter(val => val !== '');
                    document.getElementById('featuresInput').value = JSON.stringify(features);
                }

                window.addLearning = function () {
                    const container = document.getElementById('learningsContainer');
                    const div = document.createElement('div');
                    div.className = 'input-group mb-2 shadow-sm';
                    div.innerHTML = `
                                                    <span class="input-group-text bg-success-subtle border-success-subtle"><i class="ri-check-line text-success"></i></span>
                                                    <input type="text" class="form-control learning-input border-start-0" placeholder="Enter what students will learn (e.g., Banking Fundamentals)">
                                                    <button type="button" class="btn btn-outline-danger border-start-0" onclick="removeLearning(this)">
                                                        <i class="ri-delete-bin-line"></i>
                                                    </button>
                                                `;
                    container.appendChild(div);
                    updateLearningsInput();
                };

                window.removeLearning = function (btn) {
                    btn.closest('.input-group').remove();
                    updateLearningsInput();
                };

                function updateLearningsInput() {
                    const learnings = Array.from(document.querySelectorAll('.learning-input'))
                        .map(input => input.value.trim())
                        .filter(val => val !== '');
                    document.getElementById('learningsInput').value = JSON.stringify(learnings);
                }

                // Add event listeners for dynamic inputs
                document.addEventListener('input', function (e) {
                    if (e.target.classList.contains('feature-input')) {
                        updateFeaturesInput();
                    } else if (e.target.classList.contains('learning-input')) {
                        updateLearningsInput();
                    }
                });

                // Curriculum Modules Management
                let curriculumModuleIndex = 0;

                window.addCurriculumModule = function () {
                    const container = document.getElementById('curriculumContainer');
                    const moduleDiv = document.createElement('div');
                    moduleDiv.className = 'card mb-3 curriculum-module border shadow-sm';
                    moduleDiv.dataset.moduleIndex = curriculumModuleIndex;
                    moduleDiv.innerHTML = `
                                                    <div class="card-header text-white" style="background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%);">
                                                        <div class="d-flex justify-content-between align-items-center">
                                                            <div class="d-flex align-items-center">
                                                                <div class="icon-wrapper bg-white bg-opacity-25 rounded-circle p-1 me-2">
                                                                    <i class="ri-folder-line text-white"></i>
                                                                </div>
                                                                <h6 class="mb-0 fw-bold">Module <span class="module-number">${curriculumModuleIndex + 1}</span></h6>
                                                            </div>
                                                            <button type="button" class="btn btn-sm btn-light" onclick="removeCurriculumModule(this)">
                                                                <i class="ri-delete-bin-line me-1"></i> Remove
                                                            </button>
                                                        </div>
                                                    </div>
                                                    <div class="card-body p-3">
                                                        <div class="row mb-3">
                                                            <div class="col-md-8">
                                                                <label class="form-label">Module Title <span class="text-danger">*</span></label>
                                                                <input type="text" class="form-control module-title" placeholder="e.g., Banking Operations" oninput="updateCurriculumInput()">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label class="form-label">Duration (Optional)</label>
                                                                <input type="text" class="form-control module-duration" placeholder="e.g., 3 weeks" oninput="updateCurriculumInput()">
                                                            </div>
                                                        </div>
                                                            <div class="mb-2">
                                                            <label class="form-label fw-semibold">
                                                                <i class="ri-list-check me-1 text-primary"></i>Module Items/Points
                                                            </label>
                                                            <div class="module-items-container">
                                                                <div class="input-group mb-2">
                                                                    <span class="input-group-text bg-light"><i class="ri-checkbox-circle-line text-primary"></i></span>
                                                                    <input type="text" class="form-control module-item" placeholder="Enter a curriculum point" oninput="updateCurriculumInput()">
                                                                    <button type="button" class="btn btn-outline-danger btn-sm" onclick="removeCurriculumItem(this)">
                                                                        <i class="ri-delete-bin-line"></i>
                                                                    </button>
                                                                </div>
                                                            </div>
                                                            <button type="button" class="btn btn-sm btn-primary" onclick="addCurriculumItem(this)">
                                                                <i class="ri-add-circle-line me-1"></i> Add Item
                                                            </button>
                                                        </div>
                                                    </div>
                                                `;
                    container.appendChild(moduleDiv);
                    curriculumModuleIndex++;
                    updateCurriculumInput();
                };

                window.removeCurriculumModule = function (btn) {
                    btn.closest('.curriculum-module').remove();
                    updateModuleNumbers();
                    updateCurriculumInput();
                };

                window.addCurriculumItem = function (btn) {
                    const container = btn.previousElementSibling;
                    const div = document.createElement('div');
                    div.className = 'input-group mb-2';
                    div.innerHTML = `
                                                    <span class="input-group-text bg-light"><i class="ri-checkbox-circle-line text-primary"></i></span>
                                                    <input type="text" class="form-control module-item" placeholder="Enter a curriculum point" oninput="updateCurriculumInput()">
                                                    <button type="button" class="btn btn-outline-danger btn-sm" onclick="removeCurriculumItem(this)">
                                                        <i class="ri-delete-bin-line"></i>
                                                    </button>
                                                `;
                    container.appendChild(div);
                    updateCurriculumInput();
                };

                window.removeCurriculumItem = function (btn) {
                    btn.closest('.input-group').remove();
                    updateCurriculumInput();
                };

                function updateModuleNumbers() {
                    const modules = document.querySelectorAll('.curriculum-module');
                    modules.forEach((module, index) => {
                        module.querySelector('.module-number').textContent = index + 1;
                    });
                }

                function updateCurriculumInput() {
                    const modules = [];
                    document.querySelectorAll('.curriculum-module').forEach(module => {
                        const title = module.querySelector('.module-title').value.trim();
                        const duration = module.querySelector('.module-duration').value.trim();
                        const items = Array.from(module.querySelectorAll('.module-item'))
                            .map(input => input.value.trim())
                            .filter(val => val !== '');

                        if (title || items.length > 0) {
                            modules.push({
                                title: title || '',
                                items: items,
                                duration: duration || null
                            });
                        }
                    });
                    document.getElementById('course_curriculum').value = JSON.stringify(modules);
                }

                // Initialize curriculum from old values
                const oldCurriculum = @json(old('course_curriculum', []));

                if (oldCurriculum && oldCurriculum.length > 0) {
                    oldCurriculum.forEach((module, index) => {
                        addCurriculumModule();
                        const modules = document.querySelectorAll('.curriculum-module');
                        const currentModule = modules[modules.length - 1];

                        if (module.title) {
                            currentModule.querySelector('.module-title').value = module.title;
                        }
                        if (module.duration) {
                            currentModule.querySelector('.module-duration').value = module.duration;
                        }
                        if (module.items && module.items.length > 0) {
                            const itemsContainer = currentModule.querySelector('.module-items-container');
                            // Clear the first empty item
                            itemsContainer.innerHTML = '';
                            module.items.forEach(item => {
                                addCurriculumItem(itemsContainer.nextElementSibling);
                                const itemInputs = currentModule.querySelectorAll('.module-item');
                                itemInputs[itemInputs.length - 1].value = item;
                            });
                        }
                    });
                }

                // Initialize features and learnings from old values
                const oldFeatures = @json(old('features', []));
                const oldLearnings = @json(old('what_you_will_learn', []));

                if (oldFeatures.length > 0) {
                    oldFeatures.forEach(feature => {
                        addFeature();
                        const inputs = document.querySelectorAll('.feature-input');
                        inputs[inputs.length - 1].value = feature;
                    });
                }

                if (oldLearnings.length > 0) {
                    oldLearnings.forEach(learning => {
                        addLearning();
                        const inputs = document.querySelectorAll('.learning-input');
                        inputs[inputs.length - 1].value = learning;
                    });
                }

                // Image Cropper
                let cropper = null;
                let currentImageSrc = null;
                const imageInput = document.getElementById('imageInput');
                const imagePreview = document.getElementById('imagePreview');
                const previewImg = document.getElementById('previewImg');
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
                    imageInput.addEventListener('change', function (e) {
                        const file = e.target.files[0];
                        if (file) {
                            const reader = new FileReader();
                            reader.onload = function (e) {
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
                    imageCropperModal.addEventListener('shown.bs.modal', function () {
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

                    // Set onload before src to ensure we don't miss the load event
                    cropperImage.onload = function () {
                        try {
                            if (typeof Cropper !== 'undefined') {
                                cropper = new Cropper(cropperImage, {
                                    aspectRatio: 4 / 3,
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
                                    ready: function () {
                                        updatePreview();
                                    },
                                    crop: function () {
                                        updatePreview();
                                    }
                                });
                            } else {
                                console.error('CropperJS library not available');
                            }
                        } catch (error) {
                            console.error('Error initializing image cropper:', error);
                        }
                    };

                    cropperImage.src = imageSrc;

                    const cropperImageEl = cropperImage;
                    if (cropperImageEl.complete && cropperImageEl.naturalWidth > 0) {
                        cropperImageEl.dispatchEvent(new Event('load'));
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
                    setAspectRatioBtn.addEventListener('click', function () {
                        if (cropper) {
                            cropper.setAspectRatio(4 / 3);
                        }
                    });
                }

                // Reset cropper
                if (resetCropperBtn) {
                    resetCropperBtn.addEventListener('click', function () {
                        if (cropper) {
                            cropper.reset();
                        }
                    });
                }

                // Apply crop
                if (applyCropBtn) {
                    applyCropBtn.addEventListener('click', function () {

                        if (!cropper) {
                            alert('Please wait for the cropper to initialize or try re-selecting the image.');
                            return;
                        }

                        const canvas = cropper.getCroppedCanvas({
                            width: 800,
                            height: 600,
                            imageSmoothingEnabled: true,
                            imageSmoothingQuality: 'high',
                        });

                        if (canvas) {
                            canvas.toBlob(function (blob) {
                                const formData = new FormData();
                                formData.append('cropped_image', blob, 'course-image.jpg');
                                formData.append('_token', '{{ csrf_token() }}');

                                // Upload cropped image
                                fetch('{{ route("admin.courses.upload-cropped-image") }}', {
                                    method: 'POST',
                                    body: formData
                                })
                                    .then(response => response.json())
                                    .then(data => {
                                        if (data.success && data.path) {
                                            imageHiddenInput.value = data.path;
                                            previewImg.src = canvas.toDataURL();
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
                window.removeImage = function () {
                    imageHiddenInput.value = '';
                    imagePreview.style.display = 'none';
                    removeImageBtn.style.display = 'none';
                    previewImg.src = '';
                    imageInput.value = '';
                };

                // Destroy cropper
                function destroyCropper() {
                    if (cropper) {
                        cropper.destroy();
                    }
                    cropper = null;
                }

                if (imageCropperModal) {
                    imageCropperModal.addEventListener('hidden.bs.modal', function () {
                        destroyCropper();
                    });
                }

            });
        </script>
    @endpush
@endsection