@extends('layouts.admin')

@section('title', 'Manage Routines')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Manage Class Routines - {{ $batch->name }}</h4>
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                            <li class="breadcrumb-item"><a
                                    href="{{ route('admin.batches.index', ['course' => $batch->course_id]) }}">Batches</a>
                            </li>
                            <li class="breadcrumb-item active">Routines</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-12">
                <a href="{{ route('admin.batches.show', $batch) }}" class="btn btn-secondary">
                    <i class="ri-arrow-left-line me-1"></i> Back to Batch
                </a>
                <a href="{{ route('admin.batches.routines.create', $batch) }}" class="btn btn-primary ms-2">
                    <i class="ri-add-line me-1"></i> Add Single Routine
                </a>
                <a href="{{ route('admin.batches.routines.create', ['batch' => $batch->id, 'prefill_type' => 'week']) }}"
                    class="btn btn-info ms-2">
                    <i class="ri-calendar-todo-line me-1"></i> Add/Update Weekly Routine
                </a>
            </div>
        </div>

        @php
            $routineSettings = \App\Models\BatchRoutineSetting::where('batch_id', $batch->id)->with('subject')->get();
        @endphp

        @if($routineSettings->count() > 0)
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card bg-light border-info">
                        <div class="card-header bg-info text-white">
                            <h5 class="card-title mb-0"><i class="ri-settings-3-line me-1"></i> Active Weekly Routine Settings
                            </h5>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-sm table-bordered mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Subject</th>
                                            <th>Period</th>
                                            <th>Days</th>
                                            <th>Time</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($routineSettings as $setting)
                                            <tr>
                                                <td>{{ $setting->subject ? $setting->subject->name : 'Batch Level' }}</td>
                                                <td>{{ $setting->start_date->format('M d, Y') }} -
                                                    {{ $setting->end_date->format('M d, Y') }}</td>
                                                <td>
                                                    @foreach($setting->days as $day)
                                                        <span class="badge bg-soft-primary text-primary">{{ $day }}</span>
                                                    @endforeach
                                                </td>
                                                <td>
                                                    {{ \Carbon\Carbon::parse($setting->start_time)->format('h:i A') }}
                                                    @if($setting->end_time) -
                                                    {{ \Carbon\Carbon::parse($setting->end_time)->format('h:i A') }} @endif
                                                </td>
                                                <td>
                                                    <a href="{{ route('admin.batches.routines.create', ['batch' => $batch->id, 'prefill_type' => 'week', 'setting_id' => $setting->id]) }}"
                                                        class="btn btn-sm btn-primary">
                                                        <i class="ri-edit-line"></i> Update
                                                    </a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title mb-0">Class Routines for Batch: {{ $batch->name }}</h4>
                    </div>
                    <div class="card-body">
                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Time</th>
                                        <th>Subject</th>
                                        <th>Instructions</th>
                                        <th>Class Link</th>
                                        <th>Video Link</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($routines as $routine)
                                        <tr>
                                            <td>{{ $routine->class_date->format('l, M d, Y') }}</td>
                                            <td>
                                                {{ \Carbon\Carbon::parse($routine->start_time)->format('h:i A') }}
                                                @if($routine->end_time)
                                                    - {{ \Carbon\Carbon::parse($routine->end_time)->format('h:i A') }}
                                                @endif
                                            </td>
                                            <td>
                                                @if($routine->subject)
                                                    <span class="badge bg-info">{{ $routine->subject->name }}</span>
                                                @else
                                                    <span class="badge bg-secondary">Batch Level</span>
                                                @endif
                                            </td>
                                            <td>{{ $routine->instructions ?: 'N/A' }}</td>
                                            <td>
                                                @if($routine->class_link)
                                                    <a href="{{ $routine->class_link }}" target="_blank"
                                                        class="btn btn-sm btn-info">
                                                        <i class="ri-external-link-line"></i> Join
                                                    </a>
                                                @else
                                                    <span class="text-muted">N/A</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($routine->video_link)
                                                    <a href="{{ $routine->video_link }}" target="_blank"
                                                        class="btn btn-sm btn-success">
                                                        <i class="ri-video-line"></i> Watch
                                                    </a>
                                                @else
                                                    <span class="text-muted">N/A</span>
                                                @endif
                                            </td>
                                            <td>
                                                <span class="badge 
                                                                @if($routine->status === 'completed') bg-success
                                                                @elseif($routine->status === 'ongoing') bg-warning
                                                                @elseif($routine->status === 'cancelled') bg-danger
                                                                @else bg-primary
                                                                @endif">
                                                    {{ ucfirst($routine->status) }}
                                                </span>
                                            </td>
                                            <td>
                                                <a href="{{ route('admin.batches.routines.edit', [$batch, $routine]) }}"
                                                    class="btn btn-sm btn-primary">
                                                    <i class="ri-edit-line"></i>
                                                </a>
                                                <form action="{{ route('admin.batches.routines.destroy', [$batch, $routine]) }}"
                                                    method="POST" class="d-inline" onsubmit="return confirm('Are you sure?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger">
                                                        <i class="ri-delete-bin-line"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="8" class="text-center text-muted">
                                                No routines found. <a
                                                    href="{{ route('admin.batches.routines.create', $batch) }}">Add your first
                                                    routine!</a>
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
        .table-responsive {
            position: relative;
            overflow: visible !important;
        }
    </style>
@endpush