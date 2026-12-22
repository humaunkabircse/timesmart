@extends('layouts.admin')

@section('title', 'Courses Management')

@section('content')
<div class="container-fluid">
    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Courses Management</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                        <li class="breadcrumb-item"><a href="javascript: void(0);">Content</a></li>
                        <li class="breadcrumb-item active">Courses</li>
                    </ol>
                </div>
            </div>
            <p class="text-muted">Manage your courses. You can create courses with subjects or batch-based courses.</p>
        </div>
    </div>
    <!-- end page title -->

    <!-- Create New Course Button -->
    <div class="row mb-3">
        <div class="col-12">
            <a href="{{ route('admin.courses.create') }}" class="btn btn-primary">
                <i class="ri-add-line me-1"></i> Add New Course
            </a>
        </div>
    </div>

    <!-- Courses List -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Title</th>
                                    <th>Type</th>
                                    <th>Duration</th>
                                    <th>Batches</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($courses as $course)
                                    <tr>
                                        <td>
                                            <div class="fw-semibold">
                                                {{ $course->title }}
                                            </div>
                                            @if($course->description)
                                                <div class="text-muted small">
                                                    {{ Str::limit($course->description, 60) }}
                                                </div>
                                            @endif
                                        </td>
                                        <td>
                                            @if($course->type === 'with_subjects')
                                                <span class="badge bg-info">With Subjects</span>
                                            @else
                                                <span class="badge bg-secondary">Without Subjects</span>
                                            @endif
                                        </td>
                                        <td>
                                            {{ $course->duration ?? 'N/A' }}
                                        </td>
                                        <td>
                                            <span class="badge bg-success">{{ $course->batches_count ?? 0 }} Batch(es)</span>
                                            @if($course->type === 'with_subjects')
                                                <span class="badge bg-info ms-1">With Subjects</span>
                                            @else
                                                <span class="badge bg-secondary ms-1">Without Subjects</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge {{ $course->is_active ? 'bg-success' : 'bg-secondary' }}">
                                                {{ $course->is_active ? 'Active' : 'Inactive' }}
                                            </span>
                                        </td>
                                        <td>
                                            <a href="{{ route('admin.batches.index', ['course' => $course->id]) }}" class="btn btn-sm btn-success me-1" title="Manage Batches">
                                                <i class="ri-calendar-line"></i> Batches
                                            </a>
                                            <a href="{{ route('admin.courses.show', $course) }}" class="btn btn-sm btn-info me-1">
                                                <i class="ri-eye-line"></i> View
                                            </a>
                                            <a href="{{ route('admin.courses.edit', $course) }}" class="btn btn-sm btn-primary me-1">
                                                <i class="ri-edit-line"></i> Edit
                                            </a>
                                            <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deleteCourseModal" data-course-id="{{ $course->id }}" data-course-title="{{ $course->title }}">
                                                <i class="ri-delete-bin-line"></i> Delete
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted">
                                            No courses found. <a href="{{ route('admin.courses.create') }}">Add your first course!</a>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteCourseModal" tabindex="-1" aria-labelledby="deleteCourseModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-bottom-0">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center p-4">
                <div class="mb-4">
                    <div class="avatar-md mx-auto mb-4">
                        <div class="avatar-title bg-danger-subtle text-danger rounded-circle display-5">
                            <i class="ri-delete-bin-line"></i>
                        </div>
                    </div>
                    <h4 class="mb-2">Delete Course</h4>
                    <p class="text-muted mb-4">Are you sure you want to delete this course? This action cannot be undone.</p>
                    <div class="alert alert-warning mb-0" role="alert">
                        <strong id="courseItemTitle"></strong>
                    </div>
                </div>
            </div>
            <div class="modal-footer justify-content-center border-top-0 pt-0">
                <form id="deleteCourseForm" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                        <i class="ri-close-line me-1"></i> Cancel
                    </button>
                    <button type="submit" class="btn btn-danger">
                        <i class="ri-delete-bin-line me-1"></i> Yes, Delete It
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const deleteModal = document.getElementById('deleteCourseModal');
    const deleteForm = document.getElementById('deleteCourseForm');
    const courseItemTitle = document.getElementById('courseItemTitle');
    
    if (deleteModal) {
        deleteModal.addEventListener('show.bs.modal', function(event) {
            const button = event.relatedTarget;
            const courseId = button.getAttribute('data-course-id');
            const courseTitle = button.getAttribute('data-course-title');
            
            courseItemTitle.textContent = courseTitle;
            deleteForm.action = '{{ url("admin/courses") }}/' + courseId;
        });
    }
});
</script>
@endpush
@endsection

