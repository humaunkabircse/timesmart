@extends('layouts.admin')

@php
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
@endphp

@section('title', 'Course Details')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Course Details</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.courses.index') }}">Courses</a></li>
                        <li class="breadcrumb-item active">View</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center">
                        <i class="ri-book-open-line me-2 fs-4"></i>
                    <div>
                        <h4 class="card-title mb-0">{{ $course->title }}</h4>
                        @if($course->tag)
                                <span class="badge bg-light text-dark mt-2">{{ $course->tag }}</span>
                        @endif
                        </div>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.batches.index', ['course' => $course->id]) }}" class="btn btn-light">
                            <i class="ri-group-line me-1"></i> Manage Batches
                        </a>
                        <a href="{{ route('admin.courses.edit', $course) }}" class="btn btn-light">
                            <i class="ri-edit-line me-1"></i> Edit
                        </a>
                        <a href="{{ route('admin.courses.index') }}" class="btn btn-light">
                            <i class="ri-arrow-left-line me-1"></i> Back
                        </a>
                    </div>
                </div>
                <div class="card-body p-4">
                    <!-- Hero Section with Image and Basic Info -->
                    <div class="row mb-4">
                        @if($course->image)
                        <div class="col-md-4 mb-3">
                            <div class="card border-0 shadow-sm">
                                <img src="{{ Storage::url($course->image) }}" alt="{{ $course->title }}" class="card-img-top" style="height: 300px; object-fit: cover;">
                            </div>
                        </div>
                        @endif
                        <div class="{{ $course->image ? 'col-md-8' : 'col-md-12' }}">
                            <div class="card border-0 shadow-sm h-100">
                                <div class="card-body">
                                    <div class="d-flex align-items-center mb-3 pb-2 border-bottom">
                                        <i class="ri-information-line text-primary me-2 fs-5"></i>
                                        <h5 class="mb-0 fw-semibold">Basic Information</h5>
                                    </div>
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <div class="d-flex align-items-start">
                                                <i class="ri-file-text-line text-primary me-2 mt-1"></i>
                                                <div>
                                                    <small class="text-muted d-block">Title</small>
                                                    <strong>{{ $course->title }}</strong>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="d-flex align-items-start">
                                                <i class="ri-link text-primary me-2 mt-1"></i>
                                                <div>
                                                    <small class="text-muted d-block">Slug</small>
                                                    <code class="text-primary">{{ $course->slug }}</code>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="d-flex align-items-start">
                                                <i class="ri-settings-3-line text-primary me-2 mt-1"></i>
                                                <div>
                                                    <small class="text-muted d-block">Type</small>
                                        @if($course->type === 'with_subjects')
                                            <span class="badge bg-info">With Subjects</span>
                                        @else
                                            <span class="badge bg-secondary">Without Subjects</span>
                                        @endif
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="d-flex align-items-start">
                                                <i class="ri-time-line text-primary me-2 mt-1"></i>
                                                <div>
                                                    <small class="text-muted d-block">Duration</small>
                                                    <strong>{{ $course->duration ?? 'N/A' }}</strong>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="d-flex align-items-start">
                                                <i class="ri-eye-line text-primary me-2 mt-1"></i>
                                                <div>
                                                    <small class="text-muted d-block">Status</small>
                                        <span class="badge {{ $course->is_active ? 'bg-success' : 'bg-secondary' }}">
                                            {{ $course->is_active ? 'Active' : 'Inactive' }}
                                        </span>
                                                </div>
                                            </div>
                                        </div>
                                @if($course->tag)
                                        <div class="col-md-6">
                                            <div class="d-flex align-items-start">
                                                <i class="ri-price-tag-line text-primary me-2 mt-1"></i>
                                                <div>
                                                    <small class="text-muted d-block">Tag</small>
                                        <span class="badge {{ $course->tag_color ?? 'bg-primary' }}">{{ $course->tag }}</span>
                                                </div>
                                            </div>
                                        </div>
                                @endif
                                    </div>
                                </div>
                        </div>
                        </div>
                    </div>

                    <!-- Description -->
                    @if($course->description)
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="card border-0 shadow-sm">
                                <div class="card-body">
                                    <div class="d-flex align-items-center mb-3 pb-2 border-bottom">
                                        <i class="ri-file-list-3-line text-primary me-2 fs-5"></i>
                                        <h5 class="mb-0 fw-semibold">Description</h5>
                                    </div>
                                    <div class="text-muted">
                                {!! nl2br(e($course->description)) !!}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Course Curriculum -->
                    @if($course->course_curriculum && count($course->course_curriculum) > 0)
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="card border-0 shadow-sm">
                                <div class="card-header bg-light">
                                    <div class="d-flex align-items-center">
                                        <i class="ri-book-2-line text-primary me-2 fs-5"></i>
                                        <h5 class="mb-0 fw-semibold">Course Curriculum</h5>
                                    </div>
                                </div>
                                <div class="card-body">
                            <div class="accordion" id="curriculumAccordion">
                                @foreach($course->course_curriculum as $index => $module)
                                        <div class="accordion-item border mb-2">
                                    <h2 class="accordion-header" id="heading{{ $index }}">
                                                <button class="accordion-button {{ $index === 0 ? '' : 'collapsed' }} fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#collapse{{ $index }}" aria-expanded="{{ $index === 0 ? 'true' : 'false' }}" aria-controls="collapse{{ $index }}">
                                                    <i class="ri-folder-line text-primary me-2"></i>
                                            <span class="fw-bold text-primary me-3">Module {{ $index + 1 }}</span>
                                            {{ $module['title'] ?? 'Untitled Module' }}
                                            @if(isset($module['duration']) && $module['duration'])
                                                <span class="badge bg-info ms-2">{{ $module['duration'] }}</span>
                                            @endif
                                        </button>
                                    </h2>
                                    <div id="collapse{{ $index }}" class="accordion-collapse collapse {{ $index === 0 ? 'show' : '' }}" aria-labelledby="heading{{ $index }}" data-bs-parent="#curriculumAccordion">
                                                <div class="accordion-body bg-light">
                                            @if(isset($module['items']) && count($module['items']) > 0)
                                                        <div class="row g-2">
                                                    @foreach($module['items'] as $item)
                                                            <div class="col-md-6">
                                                                <div class="d-flex align-items-start p-2 bg-white rounded">
                                                                    <i class="ri-checkbox-circle-line text-success me-2 mt-1"></i>
                                                                    <span>{{ $item }}</span>
                                                                </div>
                                                            </div>
                                                    @endforeach
                                                        </div>
                                            @else
                                                        <p class="text-muted mb-0 text-center py-3">
                                                            <i class="ri-information-line me-1"></i>No items added for this module.
                                                        </p>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Features -->
                    @if($course->features && count($course->features) > 0)
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="card border-0 shadow-sm">
                                <div class="card-header bg-light">
                                    <div class="d-flex align-items-center">
                                        <i class="ri-star-line text-primary me-2 fs-5"></i>
                                        <h5 class="mb-0 fw-semibold">Features</h5>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="row g-2">
                                @foreach($course->features as $feature)
                                        <div class="col-md-6">
                                            <div class="d-flex align-items-start p-2 bg-light rounded">
                                        <i class="ri-checkbox-circle-fill text-success me-2 mt-1"></i>
                                        <span>{{ $feature }}</span>
                                    </div>
                                </div>
                                @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- What You Will Learn -->
                    @if($course->what_you_will_learn && count($course->what_you_will_learn) > 0)
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="card border-0 shadow-sm">
                                <div class="card-header bg-light">
                                    <div class="d-flex align-items-center">
                                        <i class="ri-lightbulb-line text-primary me-2 fs-5"></i>
                                        <h5 class="mb-0 fw-semibold">What You Will Learn</h5>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="row g-2">
                                @foreach($course->what_you_will_learn as $learning)
                                        <div class="col-md-6">
                                            <div class="d-flex align-items-start p-2 bg-light rounded">
                                                <i class="ri-check-line text-primary me-2 mt-1"></i>
                                        <span>{{ $learning }}</span>
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Subjects & Books (for courses with subjects) -->
                    @if($course->type === 'with_subjects')
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="card border-0 shadow-sm">
                                <div class="card-header bg-light">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div class="d-flex align-items-center">
                                            <i class="ri-book-open-line text-primary me-2 fs-5"></i>
                                            <h5 class="mb-0 fw-semibold">Subjects & Books</h5>
                                        </div>
                                        <span class="badge bg-primary">{{ $course->batches->sum(fn($b) => $b->subjects->count()) }} Total Subjects</span>
                                    </div>
                                </div>
                                <div class="card-body">
                                    @php
                                        $hasSubjects = false;
                                        foreach($course->batches as $batch) {
                                            if($batch->subjects->count() > 0) {
                                                $hasSubjects = true;
                                                break;
                                            }
                                        }
                                    @endphp

                                    @if($hasSubjects)
                                        <div class="row g-3">
                                            @foreach($course->batches as $batch)
                                                @if($batch->subjects->count() > 0)
                                                    @foreach($batch->subjects as $subject)
                                                        <div class="col-md-6 col-lg-4">
                                                            <div class="card border shadow-sm h-100">
                                                                <div class="card-header bg-primary text-white">
                                                                    <div class="d-flex justify-content-between align-items-center">
                                                                        <div class="d-flex align-items-center">
                                                                            <i class="ri-book-2-line me-2"></i>
                                                                            <strong>{{ $subject->name }}</strong>
                                                                        </div>
                                                                        <span class="badge bg-light text-dark">৳{{ number_format($subject->price, 2) }}</span>
                                                                    </div>
                                                                    @if($subject->description)
                                                                        <small class="d-block mt-1 opacity-75">{{ Str::limit($subject->description, 60) }}</small>
                                                                    @endif
                                                                </div>
                                                                <div class="card-body">
                                                                    @php
                                                                        $materials = $subject->materials;
                                                                    @endphp
                                                                    @if($materials->count() > 0)
                                                                        <div class="mb-2">
                                                                            <small class="text-muted fw-semibold">
                                                                                <i class="ri-file-paper-line me-1"></i>Books ({{ $materials->count() }}):
                                                                            </small>
                                                                        </div>
                                                                        <div class="list-group list-group-flush">
                                                                            @foreach($materials as $material)
                                                                                <div class="list-group-item px-0 py-2 border-0 border-bottom">
                                                                                    <div class="d-flex justify-content-between align-items-center">
                                                                                        <div class="flex-grow-1">
                                                                                            <div class="d-flex align-items-center">
                                                                                                <i class="ri-file-text-line text-info me-2"></i>
                                                                                                <div>
                                                                                                    <strong class="d-block">
                                                                                                        @if($material->book_version === 'bangla_book')
                                                                                                            বাংলা Book
                                                                                                        @elseif($material->book_version === 'english_book')
                                                                                                            English Book
                                                                                                        @else
                                                                                                            No Book
                                                                                                        @endif
                                                                                                    </strong>
                                                                                                    @if($material->title)
                                                                                                        <small class="text-muted">{{ $material->title }}</small>
                                                                                                    @endif
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="text-end">
                                                                                            <div class="fw-bold text-primary">৳{{ number_format($material->price, 2) }}</div>
                                                                                            @if($material->file_path)
                                                                                                <a href="{{ Storage::url($material->file_path) }}" target="_blank" class="btn btn-sm btn-outline-info mt-1">
                                                                                                    <i class="ri-download-line"></i>
                                                                                                </a>
                                                                                            @endif
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            @endforeach
                                                                        </div>
                                                                    @else
                                                                        <div class="text-center text-muted py-3">
                                                                            <i class="ri-file-line fs-3 d-block mb-2"></i>
                                                                            <small>No books added</small>
                                                                        </div>
                                                                    @endif
                                                                    <div class="mt-2">
                                                                        <span class="badge {{ $subject->is_active ? 'bg-success' : 'bg-secondary' }}">
                                                                            {{ $subject->is_active ? 'Active' : 'Inactive' }}
                                                                        </span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                @endif
                                @endforeach
                                        </div>
                                    @else
                                        <div class="alert alert-info mb-0">
                                            <i class="ri-information-line me-2"></i>
                                            No subjects added yet. Add subjects from the <a href="{{ route('admin.batches.index', ['course' => $course->id]) }}" class="alert-link">Manage Batches</a> page.
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Batches -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="card border-0 shadow-sm">
                                <div class="card-header bg-light">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div class="d-flex align-items-center">
                                            <i class="ri-group-line text-primary me-2 fs-5"></i>
                                            <h5 class="mb-0 fw-semibold">Batches</h5>
                                            <span class="badge bg-primary ms-2">{{ $course->batches->count() }}</span>
                                        </div>
                                        <a href="{{ route('admin.batches.index', ['course' => $course->id]) }}" class="btn btn-primary btn-sm">
                                            <i class="ri-add-circle-line me-1"></i> Manage Batches
                                </a>
                            </div>
                                </div>
                                <div class="card-body">
                            @if($course->batches->count() > 0)
                                        <div class="row g-3">
                                            @foreach($course->batches as $batch)
                                                <div class="col-md-6 col-lg-4">
                                                    <div class="card border shadow-sm h-100">
                                                        <div class="card-header bg-success text-white">
                                                            <div class="d-flex justify-content-between align-items-center">
                                                                <div class="d-flex align-items-center">
                                                                    <i class="ri-group-line me-2"></i>
                                                    <strong>{{ $batch->name }}</strong>
                                                                </div>
                                                                <span class="badge bg-light text-dark">
                                                                    {{ $batch->is_active ? 'Active' : 'Inactive' }}
                                                                </span>
                                                            </div>
                                                    @if($batch->description)
                                                                <small class="d-block mt-1 opacity-75">{{ Str::limit($batch->description, 60) }}</small>
                                                            @endif
                                                        </div>
                                                        <div class="card-body">
                                                            <div class="mb-3">
                                                                <div class="row g-2">
                                                                    <div class="col-6">
                                                                        <small class="text-muted d-block">Students</small>
                                                                        <strong>{{ $batch->current_students ?? 0 }} / {{ $batch->max_students ?? '∞' }}</strong>
                                                                    </div>
                                                                    @if($course->type === 'with_subjects')
                                                                    <div class="col-6">
                                                                        <small class="text-muted d-block">Subjects</small>
                                                                        <strong class="text-info">{{ $batch->subjects->count() }}</strong>
                                                                    </div>
                                                    @endif
                                                                </div>
                                                            </div>

                                                            @if($batch->admin_open_date || $batch->admin_closing_date)
                                                                <div class="mb-2 pb-2 border-bottom">
                                                                    <small class="text-muted d-block mb-1">
                                                                        <i class="ri-calendar-check-line me-1"></i>Admission Dates
                                                                    </small>
                                                    @if($batch->admin_open_date)
                                                                        <div class="small"><strong>Open:</strong> {{ $batch->admin_open_date->format('M d, Y') }}</div>
                                                    @endif
                                                    @if($batch->admin_closing_date)
                                                                        <div class="small"><strong>Close:</strong> {{ $batch->admin_closing_date->format('M d, Y') }}</div>
                                                    @endif
                                                                </div>
                                                    @endif

                                                            @if($batch->class_start_date || $batch->class_end_date)
                                                                <div class="mb-3">
                                                                    <small class="text-muted d-block mb-1">
                                                                        <i class="ri-calendar-line me-1"></i>Class Dates
                                                                    </small>
                                                    @if($batch->class_start_date)
                                                                        <div class="small"><strong>Start:</strong> {{ $batch->class_start_date->format('M d, Y') }}</div>
                                                    @endif
                                                    @if($batch->class_end_date)
                                                                        <div class="small"><strong>End:</strong> {{ $batch->class_end_date->format('M d, Y') }}</div>
                                                    @endif
                                                                </div>
                                                    @endif

                                                            <div class="d-flex gap-2">
                                                                <a href="{{ route('admin.batches.show', $batch) }}" class="btn btn-sm btn-info flex-fill">
                                                                    <i class="ri-eye-line me-1"></i> View
                                                                </a>
                                                                <a href="{{ route('admin.batches.edit', $batch) }}" class="btn btn-sm btn-primary flex-fill">
                                                                    <i class="ri-edit-line me-1"></i> Edit
                                                                </a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                </div>
                            @else
                                        <div class="alert alert-info mb-0">
                                            <i class="ri-information-line me-2"></i>
                                    No batches created yet.
                                    <a href="{{ route('admin.batches.create', ['course' => $course->id]) }}" class="alert-link">Create the first batch</a> for this course.
                                </div>
                            @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Timestamps -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card border-0 bg-light">
                                <div class="card-body">
                                    <div class="row text-muted small">
                                    <div class="col-md-6">
                                            <i class="ri-time-line me-1"></i>
                                        <strong>Created:</strong> {{ $course->created_at->format('F d, Y h:i A') }}
                                    </div>
                                    <div class="col-md-6">
                                            <i class="ri-refresh-line me-1"></i>
                                        <strong>Last Updated:</strong> {{ $course->updated_at->format('F d, Y h:i A') }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .card {
        transition: all 0.3s ease;
    }

    .card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.1) !important;
    }

    .accordion-button:not(.collapsed) {
        background-color: #0d6efd;
        color: white;
    }

    .accordion-button:not(.collapsed) i,
    .accordion-button:not(.collapsed) .badge {
        color: white !important;
    }

    .list-group-item:last-child {
        border-bottom: none !important;
    }

    .badge {
        font-weight: 500;
    }
</style>
@endpush
@endsection
