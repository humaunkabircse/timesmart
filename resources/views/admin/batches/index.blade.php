@extends('layouts.admin')

@section('title', 'Batches Management')

@section('content')
<div class="container-fluid">
    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Batches Management</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.courses.index') }}">Courses</a></li>
                        <li class="breadcrumb-item active">Batches</li>
                    </ol>
                </div>
            </div>
            @if($course)
                <p class="text-muted">Batches for: <strong>{{ $course->title }}</strong></p>
            @else
                <p class="text-muted">All batches listed in descending order.</p>
            @endif
        </div>
    </div>
    <!-- end page title -->

    <!-- Back to Courses Button -->
    <div class="row mb-3">
        <div class="col-12">
            <a href="{{ route('admin.courses.index') }}" class="btn btn-secondary">
                <i class="ri-arrow-left-line me-1"></i> Back to Courses
            </a>
            @if($course)
                <a href="{{ route('admin.batches.create', ['course' => $course->id]) }}" class="btn btn-primary ms-2">
                    <i class="ri-add-line me-1"></i> Add Batch
                </a>
            @else
                <a href="{{ route('admin.batches.create') }}" class="btn btn-primary ms-2">
                    <i class="ri-add-line me-1"></i> Add Batch
                </a>
            @endif
        </div>
    </div>

    <!-- Batches List -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-hover mb-0">
                            <thead>
                                <tr>
                                    <th style="width: 15%;">Batch Name</th>
                                    <th style="width: 12%;">Course</th>
                                    <th style="width: 15%;">Admission Dates</th>
                                    <th style="width: 15%;">Class Dates</th>
                                    <th style="width: 8%;">Students</th>
                                    <th style="width: 20%;">Subjects</th>
                                    <th style="width: 8%;">Status</th>
                                    <th style="width: 7%;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($batches as $batch)
                                    <tr>
                                        <td>
                                            <div class="fw-semibold">
                                                {{ $batch->name }}
                                            </div>
                                            @if($batch->description)
                                                <div class="text-muted small">
                                                    {{ Str::limit($batch->description, 60) }}
                                                </div>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('admin.courses.show', $batch->course) }}" class="text-primary">
                                                {{ $batch->course->title }}
                                            </a>
                                        </td>
                                        <td>
                                            @if($batch->admin_open_date)
                                                <div><strong>Open:</strong> {{ $batch->admin_open_date->format('M d, Y') }}</div>
                                            @endif
                                            @if($batch->admin_closing_date)
                                                <div><strong>Close:</strong> {{ $batch->admin_closing_date->format('M d, Y') }}</div>
                                            @endif
                                        </td>
                                        <td>
                                            @if($batch->class_start_date)
                                                <div><strong>Start:</strong> {{ $batch->class_start_date->format('M d, Y') }}</div>
                                            @endif
                                            @if($batch->class_end_date)
                                                <div><strong>End:</strong> {{ $batch->class_end_date->format('M d, Y') }}</div>
                                            @endif
                                        </td>
                                        <td>
                                            {{ $batch->current_students ?? 0 }} / {{ $batch->max_students ?? '∞' }}
                                        </td>
                                        <td>
                                            @if($batch->course->type === 'with_subjects')
                                                <div>
                                                    <span class="badge bg-info mb-1">{{ $batch->subjects->count() }} Subject(s)</span>
                                                    @if($batch->subjects->count() > 0)
                                                        <div class="small text-muted">
                                                            @foreach($batch->subjects->take(3) as $subject)
                                                                <div>• {{ $subject->code }} - {{ $subject->name }}
                                                                    @if($subject->pivot->price > 0)
                                                                        <span class="text-success">(৳{{ number_format($subject->pivot->price, 0) }})</span>
                                                                    @else
                                                                        <span class="text-muted">(Free)</span>
                                                                    @endif
                                                                </div>
                                                            @endforeach
                                                            @if($batch->subjects->count() > 3)
                                                                <div class="text-muted">... and {{ $batch->subjects->count() - 3 }} more</div>
                                                            @endif
                                                        </div>
                                                    @endif
                                                </div>
                                            @else
                                                <span class="badge bg-secondary">No Subjects</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge {{ $batch->is_active ? 'bg-success' : 'bg-secondary' }}">
                                                {{ $batch->is_active ? 'Active' : 'Inactive' }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <button type="button" class="btn btn-sm btn-info dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class="ri-settings-3-line"></i> Actions
                                                </button>
                                                <ul class="dropdown-menu">
                                                    <li><a class="dropdown-item" href="{{ route('admin.batches.show', $batch) }}"><i class="ri-eye-line me-1"></i> View</a></li>
                                                    <li><a class="dropdown-item" href="{{ route('admin.batches.edit', $batch) }}"><i class="ri-edit-line me-1"></i> Edit</a></li>
                                                    <li><a class="dropdown-item" href="{{ route('admin.batches.create', ['course' => $batch->course_id, 'copy_batch' => $batch->id]) }}"><i class="ri-file-copy-line me-1"></i> Copy</a></li>
                                                    @if($batch->course->type === 'with_subjects')
                                                        <li><a class="dropdown-item" href="{{ route('admin.batches.materials.index', $batch) }}"><i class="ri-file-line me-1"></i> Materials</a></li>
                                                    @endif
                                                    <li><a class="dropdown-item" href="{{ route('admin.batches.routines.index', $batch) }}"><i class="ri-calendar-line me-1"></i> Routines</a></li>
                                                    <li><a class="dropdown-item" href="{{ route('admin.batches.videos.index', $batch) }}"><i class="ri-video-line me-1"></i> Videos</a></li>
                                                    <li><hr class="dropdown-divider"></li>
                                                    <li>
                                                        <form action="{{ route('admin.batches.destroy', $batch) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this batch?');">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="dropdown-item text-danger" style="border: none; background: none; width: 100%; text-align: left;">
                                                                <i class="ri-delete-bin-line me-1"></i> Delete
                                                            </button>
                                                        </form>
                                                    </li>
                                                </ul>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center text-muted">
                                            No batches found.
                                            @if($course)
                                                <a href="{{ route('admin.batches.create', ['course' => $course->id]) }}">Add your first batch for this course</a>
                                            @else
                                                <a href="{{ route('admin.courses.index') }}">Go to courses</a>
                                            @endif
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
@endsection

@push('styles')
<style>
    /* Allow action dropdowns to overflow the table/card without being clipped */
    .table-responsive,
    .card,
    .card-body {
        overflow: visible !important;
    }

    .table-responsive table tbody tr {
        position: relative;
    }

    /* Lift the row whose action dropdown is currently open above all other rows
       so its menu is never covered by the next row's action button. */
    .table-responsive table tbody tr.dropdown-row-active {
        z-index: 1055;
    }

    .btn-group .dropdown-menu {
        z-index: 1055;
    }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('table tbody tr .btn-group').forEach(function (group) {
            group.addEventListener('show.bs.dropdown', function () {
                const row = group.closest('tr');
                if (row) row.classList.add('dropdown-row-active');
            });
            group.addEventListener('hide.bs.dropdown', function () {
                const row = group.closest('tr');
                if (row) row.classList.remove('dropdown-row-active');
            });
        });
    });
</script>
@endpush

