@extends('layouts.admin')

@section('title', $videoLecture->title)

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">{{ $videoLecture->title }}</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.video-lectures.index') }}">Video Lectures</a></li>
                        <li class="breadcrumb-item active">View</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4">
            <div class="card">
                <div class="card-body text-center">
                    @if($videoLecture->thumbnail)
                        <img src="{{ Storage::url($videoLecture->thumbnail) }}" class="img-fluid rounded mb-3" alt="">
                    @endif
                    <h4>{{ $videoLecture->title }}</h4>
                    <span class="badge {{ $videoLecture->is_active ? 'bg-success' : 'bg-secondary' }}">
                        {{ $videoLecture->is_active ? 'Active' : 'Inactive' }}
                    </span>
                    <div class="mt-3">
                        <a href="{{ route('admin.video-lectures.edit', $videoLecture) }}" class="btn btn-primary btn-sm">
                            <i class="ri-edit-line"></i> Edit
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-8">
            <div class="card">
                <div class="card-header"><h5 class="mb-0">Details</h5></div>
                <div class="card-body">
                    <p>{{ $videoLecture->description }}</p>
                    @if($videoLecture->features)
                        <ul>
                            @foreach($videoLecture->features as $feature)
                                <li>{{ $feature }}</li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>

            <div class="card">
                <div class="card-header"><h5 class="mb-0">Subjects & Versions</h5></div>
                <div class="card-body">
                    @forelse($videoLecture->lectureSubjects as $ls)
                        <div class="border rounded p-3 mb-3">
                            <div class="d-flex justify-content-between">
                                <strong>{{ $ls->subject->code ?? '' }} {{ $ls->subject->name ?? 'Subject' }}</strong>
                                <span class="badge {{ $ls->is_active ? 'bg-success' : 'bg-secondary' }}">
                                    {{ $ls->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </div>
                            @if($ls->sample_youtube_url)
                                <div class="small text-muted mt-1">Sample: <a href="{{ $ls->sample_youtube_url }}" target="_blank">{{ $ls->sample_youtube_url }}</a></div>
                            @endif
                            <div class="row mt-2">
                                @foreach($ls->versions as $version)
                                    <div class="col-md-6">
                                        <div class="bg-light rounded p-2">
                                            <strong>{{ ucfirst($version->version_type) }}</strong>
                                            <span class="badge {{ $version->is_active ? 'bg-success' : 'bg-secondary' }} ms-1">
                                                {{ $version->is_active ? 'On' : 'Off' }}
                                            </span>
                                            <div>৳{{ number_format($version->price, 2) }}</div>
                                            @if($version->drive_link)
                                                <a href="{{ $version->drive_link }}" target="_blank" class="small">Drive link</a>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @empty
                        <p class="text-muted mb-0">No subjects attached.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
