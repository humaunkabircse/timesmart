@extends('layouts.admin')

@section('title', 'Create Video Lecture')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Create Video Lecture</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.video-lectures.index') }}">Video Lectures</a></li>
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
                    <h4 class="card-title mb-0">Create New Video Lecture</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.video-lectures.store') }}" method="POST" enctype="multipart/form-data" id="videoLectureForm">
                        @csrf
                        @include('admin.video-lectures._form', [
                            'lecture' => null,
                            'subjects' => $subjects,
                            'existingSubjects' => [],
                        ])
                        <div class="row mt-4">
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary">
                                    <i class="ri-save-line me-1"></i> Create Video Lecture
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
