@extends('layouts.admin')

@section('title', 'Edit Video Lecture')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Edit Video Lecture</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.video-lectures.index') }}">Video Lectures</a></li>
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
                    <h4 class="card-title mb-0">Edit: {{ $videoLecture->title }}</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.video-lectures.update', $videoLecture) }}" method="POST" enctype="multipart/form-data" id="videoLectureForm">
                        @csrf
                        @method('PUT')
                        @php
                            $existingSubjects = $videoLecture->lectureSubjects->map(function ($ls) {
                                $ongoing = $ls->versions->firstWhere('version_type', 'ongoing');
                                $completed = $ls->versions->firstWhere('version_type', 'completed');
                                return [
                                    'id' => $ls->id,
                                    'subject_id' => $ls->subject_id,
                                    'sample_youtube_url' => $ls->sample_youtube_url,
                                    'order' => $ls->order,
                                    'is_active' => $ls->is_active,
                                    'versions' => [
                                        'ongoing' => [
                                            'drive_link' => $ongoing->drive_link ?? '',
                                            'price' => $ongoing->price ?? '',
                                            'is_active' => $ongoing->is_active ?? false,
                                        ],
                                        'completed' => [
                                            'drive_link' => $completed->drive_link ?? '',
                                            'price' => $completed->price ?? '',
                                            'is_active' => $completed->is_active ?? false,
                                        ],
                                    ],
                                ];
                            })->values()->all();
                        @endphp
                        @include('admin.video-lectures._form', [
                            'lecture' => $videoLecture,
                            'subjects' => $subjects,
                            'existingSubjects' => $existingSubjects,
                        ])
                        <div class="row mt-4">
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary">
                                    <i class="ri-save-line me-1"></i> Update Video Lecture
                                </button>
                                <a href="{{ route('admin.video-lectures.index') }}" class="btn btn-light">Cancel</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@include('admin.video-lectures._cropper_modal')
@endsection
