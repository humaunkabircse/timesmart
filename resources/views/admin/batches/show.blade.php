@extends('layouts.admin')

@section('title', 'Batch Details')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Batch Details</h4>
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.courses.index') }}">Courses</a></li>
                            <li class="breadcrumb-item"><a
                                    href="{{ route('admin.batches.index', ['course' => $batch->course_id]) }}">Batches</a>
                            </li>
                            <li class="breadcrumb-item active">View</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <h4 class="card-title mb-0">Batch: {{ $batch->name }}</h4>
                            <div>
                                <a href="{{ route('admin.batches.edit', $batch) }}" class="btn btn-primary btn-sm">
                                    <i class="ri-edit-line me-1"></i> Edit
                                </a>
                                <a href="{{ route('admin.batches.index', ['course' => $batch->course_id]) }}"
                                    class="btn btn-secondary btn-sm">
                                    <i class="ri-arrow-left-line me-1"></i> Back
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h5 class="mb-3">Basic Information</h5>
                                <table class="table table-borderless">
                                    <tr>
                                        <th width="40%">Batch Name:</th>
                                        <td>{{ $batch->name }}</td>
                                    </tr>
                                    <tr>
                                        <th>Course:</th>
                                        <td>
                                            <a href="{{ route('admin.courses.show', $batch->course) }}"
                                                class="text-primary">
                                                {{ $batch->course->title }}
                                            </a>
                                            @if($batch->course->type === 'with_subjects')
                                                <span class="badge bg-info ms-2">With Subjects</span>
                                            @else
                                                <span class="badge bg-secondary ms-2">Without Subjects</span>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Description:</th>
                                        <td>{{ $batch->description ?: 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Status:</th>
                                        <td>
                                            <span class="badge {{ $batch->is_active ? 'bg-success' : 'bg-secondary' }}">
                                                {{ $batch->is_active ? 'Active' : 'Inactive' }}
                                            </span>
                                        </td>
                                    </tr>
                                </table>
                            </div>

                            <div class="col-md-6">
                                <h5 class="mb-3">Dates & Enrollment</h5>
                                <table class="table table-borderless">
                                    <tr>
                                        <th width="40%">Admission Open:</th>
                                        <td>{{ $batch->admin_open_date ? $batch->admin_open_date->format('M d, Y') : 'N/A' }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Admission Close:</th>
                                        <td>{{ $batch->admin_closing_date ? $batch->admin_closing_date->format('M d, Y') : 'N/A' }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Class Start:</th>
                                        <td>{{ $batch->class_start_date ? $batch->class_start_date->format('M d, Y') : 'N/A' }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Class End:</th>
                                        <td>{{ $batch->class_end_date ? $batch->class_end_date->format('M d, Y') : 'N/A' }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Students:</th>
                                        <td>{{ $batch->current_students ?? 0 }} / {{ $batch->max_students ?? '∞' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Order:</th>
                                        <td>{{ $batch->order }}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>

                        <div class="row mt-4">
                            <div class="col-12">
                                <h5 class="mb-3">Batch Management</h5>
                                <div class="d-flex flex-wrap gap-2">
                                    @if($batch->course->type === 'with_subjects')
                                        <a href="{{ route('admin.batches.materials.index', $batch) }}"
                                            class="btn btn-outline-info">
                                            <i class="ri-file-line me-1"></i> Manage Materials
                                        </a>
                                    @endif
                                    <a href="{{ route('admin.batches.videos.index', $batch) }}"
                                        class="btn btn-outline-primary">
                                        <i class="ri-video-line me-1"></i> Manage Videos
                                    </a>
                                    <a href="{{ route('admin.batches.routines.index', $batch) }}"
                                        class="btn btn-outline-success">
                                        <i class="ri-calendar-line me-1"></i> Manage Routines
                                    </a>
                                </div>
                            </div>
                        </div>

                        @if($batch->course->type === 'with_subjects')
                            <div class="row mt-4">
                                <div class="col-12">
                                    <h5 class="mb-3">Subjects</h5>
                                    @if($batch->subjects->count() > 0)
                                        <div class="table-responsive">
                                            <table class="table table-bordered">
                                                <thead>
                                                    <tr>
                                                        <th>Image</th>
                                                        <th>Name</th>
                                                        <th>Price</th>
                                                        <th>Status</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($batch->subjects as $subject)
                                                        <tr>
                                                            <td>
                                                                @php
                                                                    $displayImage = $subject->pivot->image ?: $subject->image;
                                                                @endphp
                                                                @if($displayImage)
                                                                    <img src="{{ asset('storage/' . $displayImage) }}"
                                                                        alt="{{ $subject->name }}" class="img-thumbnail"
                                                                        style="height: 50px; width: 50px; object-fit: cover;">
                                                                @else
                                                                    <div class="bg-light d-flex align-items-center justify-content-center border rounded"
                                                                        style="height: 50px; width: 50px;"><i
                                                                            class="ri-image-line text-muted"></i></div>
                                                                @endif
                                                            </td>
                                                            <td>{{ $subject->code }} - {{ $subject->name }}</td>
                                                            <td>৳{{ number_format($subject->pivot->price, 2) }}</td>
                                                            <td>
                                                                <span
                                                                    class="badge {{ $subject->pivot->is_active ? 'bg-success' : 'bg-secondary' }}">
                                                                    {{ $subject->pivot->is_active ? 'Active' : 'Inactive' }}
                                                                </span>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    @else
                                        <p class="text-muted">No subjects added yet.</p>
                                    @endif
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection