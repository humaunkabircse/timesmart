@extends('layouts.auth')

@section('title', 'Select Batch')

@section('content')
<div class="row justify-content-center">
    <div class="col-xxl-8 col-lg-10">
        <div class="card overflow-hidden">
            <div class="row g-0">
                <div class="col-lg-6 d-none d-lg-block p-2">
                    <img src="{{ asset('admin-assets/images/auth-img.jpg') }}" alt="" class="img-fluid rounded h-100">
                </div>
                <div class="col-lg-6">
                    <div class="d-flex flex-column h-100">
                        <div class="auth-brand p-4">
                            @php
                                $siteSettings = \App\Models\SiteSetting::getAll();
                                $logo = isset($siteSettings['logo']) && $siteSettings['logo'] ? asset('storage/' . $siteSettings['logo']) : asset('admin-assets/images/logo.png');
                                $logoDark = isset($siteSettings['logo_dark']) && $siteSettings['logo_dark'] ? asset('storage/' . $siteSettings['logo_dark']) : asset('admin-assets/images/logo-dark.png');
                            @endphp
                            <a href="{{ route('home') }}" class="logo-light">
                                <img src="{{ $logo }}" alt="logo" height="22">
                            </a>
                            <a href="{{ route('home') }}" class="logo-dark">
                                <img src="{{ $logoDark }}" alt="dark logo" height="22">
                            </a>
                        </div>
                        <div class="p-4 my-auto">
                            <h4 class="fs-20">Select Your Batch</h4>
                            <p class="text-muted mb-3">You are enrolled in multiple batches. Please select the batch you want to access.</p>

                            @if(session('error'))
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    <i class="ri-error-warning-line me-2"></i>
                                    {{ session('error') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            @endif

                            @if(session('success'))
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                    <i class="ri-check-line me-2"></i>
                                    {{ session('success') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            @endif

                            <form method="POST" action="{{ route('student.select-batch.store') }}" data-no-inertia="true" data-normal-submit="true">
                                @csrf
                                
                                @if(count($batches) > 0)
                                    <div class="mb-3">
                                        <label class="form-label">Select Batch</label>
                                        <div class="list-group">
                                            @foreach($batches as $batch)
                                                <label class="list-group-item list-group-item-action cursor-pointer" style="cursor: pointer;" for="batch_{{ $batch['id'] }}">
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="radio" name="batch_id" id="batch_{{ $batch['id'] }}" value="{{ $batch['id'] }}" {{ old('batch_id') == $batch['id'] ? 'checked' : (count($batches) == 1 ? 'checked' : '') }} required>
                                                        <label class="form-check-label w-100" for="batch_{{ $batch['id'] }}">
                                                            <div class="d-flex justify-content-between align-items-center">
                                                                <div>
                                                                    <h6 class="mb-1">{{ $batch['name'] }}</h6>
                                                                    <p class="mb-1 text-muted small">{{ $batch['course_name'] }}</p>
                                                                    @if($batch['description'])
                                                                        <p class="mb-0 text-muted small">{{ Str::limit($batch['description'], 100) }}</p>
                                                                    @endif
                                                                </div>
                                                            </div>
                                                            @if($batch['class_start_date'] || $batch['class_end_date'])
                                                                <small class="text-muted">
                                                                    @if($batch['class_start_date'])
                                                                        Start: {{ \Carbon\Carbon::parse($batch['class_start_date'])->format('M d, Y') }}
                                                                    @endif
                                                                    @if($batch['class_end_date'])
                                                                        @if($batch['class_start_date']) | @endif
                                                                        End: {{ \Carbon\Carbon::parse($batch['class_end_date'])->format('M d, Y') }}
                                                                    @endif
                                                                </small>
                                                            @endif
                                                        </label>
                                                    </div>
                                                </label>
                                            @endforeach
                                        </div>
                                        @error('batch_id')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                @endif

                                <div class="mb-3 text-start">
                                    <button class="btn btn-soft-primary w-100" type="submit">
                                        <i class="ri-check-line me-1"></i> 
                                        <span class="fw-bold">Continue</span>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

