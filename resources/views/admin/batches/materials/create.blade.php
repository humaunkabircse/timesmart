@extends('layouts.admin')

@section('title', 'Add Material')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Add Material</h4>
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                            <li class="breadcrumb-item"><a
                                    href="{{ route('admin.batches.index', ['course' => $batch->course_id]) }}">Batches</a>
                            </li>
                            <li class="breadcrumb-item"><a
                                    href="{{ route('admin.batches.materials.index', $batch) }}">Materials</a></li>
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
                        <h4 class="card-title mb-0">Add Material for Subject: {{ $subject->code }} - {{ $subject->name }}
                        </h4>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('admin.batches.materials.store', [$batch, $subject]) }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf

                            <div class="row mb-3">
                                <div class="col-md-12">
                                    <label for="book_version" class="form-label">Book Version <span
                                            class="text-danger">*</span></label>
                                    <select class="form-select @error('book_version') is-invalid @enderror"
                                        id="book_version" name="book_version" required>
                                        <option value="">Select Book Version</option>
                                        <option value="no_book" {{ old('book_version') == 'no_book' ? 'selected' : '' }}>No
                                            Book</option>
                                        <option value="english_book" {{ old('book_version') == 'english_book' ? 'selected' : '' }}>English Book</option>
                                        <option value="bangla_book" {{ old('book_version') == 'bangla_book' ? 'selected' : '' }}>Bangla Book</option>
                                    </select>
                                    @error('book_version')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">Each subject can have one material per book
                                        version</small>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-12">
                                    <label for="title" class="form-label">Title</label>
                                    <input type="text" class="form-control @error('title') is-invalid @enderror" id="title"
                                        name="title" value="{{ old('title') }}">
                                    @error('title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-12">
                                    <label for="description" class="form-label">Description</label>
                                    <textarea class="form-control @error('description') is-invalid @enderror"
                                        id="description" name="description" rows="3">{{ old('description') }}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="file" class="form-label">Book File</label>
                                    <input type="file" class="form-control @error('file') is-invalid @enderror" id="file"
                                        name="file" accept=".pdf,.doc,.docx">
                                    @error('file')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">PDF, DOC, DOCX (Max 10MB)</small>
                                </div>

                                <div class="col-md-6">
                                    <label for="price" class="form-label">Price <span class="text-danger">*</span></label>
                                    <input type="number" step="0.01" min="0"
                                        class="form-control @error('price') is-invalid @enderror" id="price" name="price"
                                        value="{{ old('price', 0) }}" required>
                                    @error('price')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="order" class="form-label">Order</label>
                                    <input type="number" min="0" class="form-control @error('order') is-invalid @enderror"
                                        id="order" name="order" value="{{ old('order', 0) }}">
                                    @error('order')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <div class="form-check form-switch mt-4">
                                        <input class="form-check-input" type="checkbox" id="is_active" name="is_active"
                                            value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="is_active">Active</label>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-3">
                                <button type="submit" class="btn btn-primary">
                                    <i class="ri-save-line me-1"></i> Create Material
                                </button>
                                <a href="{{ route('admin.batches.materials.index', $batch) }}" class="btn btn-secondary">
                                    <i class="ri-close-line me-1"></i> Cancel
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection