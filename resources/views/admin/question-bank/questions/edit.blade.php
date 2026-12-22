@extends('layouts.admin')

@section('title', 'Edit Question Bank Question')

@push('styles')
    <link href="{{ asset('admin-assets/css/vendor/select2.min.css') }}" rel="stylesheet" type="text/css" />
    <style>
        .select2-container .select2-selection--single {
            height: 38px !important;
            border: 1px solid #dee2e6 !important;
        }
        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 36px !important;
        }
        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 36px !important;
        }
    </style>
@endpush

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Edit Question</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.question-bank-questions.index') }}">Questions</a></li>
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
                    <h4 class="card-title mb-0">Edit Question</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.question-bank-questions.update', $questionBankQuestion) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="category_id" class="form-label">
                                    Category <span class="text-danger">*</span>
                                </label>
                                <select id="category_id" name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                                    <option value="">Select Category</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ old('category_id', $questionBankQuestion->category_id) == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('category_id')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="subject_id" class="form-label">
                                    Subject <span class="text-danger">*</span>
                                </label>
                                <select id="subject_id" name="subject_id" class="form-select @error('subject_id') is-invalid @enderror" required>
                                    <option value="">Select Subject</option>
                                    @foreach($subjects as $subject)
                                        <option value="{{ $subject->id }}" {{ old('subject_id', $questionBankQuestion->subject_id) == $subject->id ? 'selected' : '' }}>
                                            {{ $subject->code }} - {{ $subject->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('subject_id')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="year" class="form-label">
                                    Year <span class="text-danger">*</span>
                                </label>
                                <input
                                    id="year"
                                    name="year"
                                    type="number"
                                    required
                                    min="1900"
                                    max="{{ date('Y') + 1 }}"
                                    class="form-control @error('year') is-invalid @enderror"
                                    placeholder="e.g., 2024"
                                    value="{{ old('year', $questionBankQuestion->year) }}"
                                />
                                @error('year')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="question_file" class="form-label">
                                    Question File
                                </label>
                                <input
                                    id="question_file"
                                    name="question_file"
                                    type="file"
                                    accept="image/*,application/pdf"
                                    class="form-control @error('question_file') is-invalid @enderror"
                                />
                                <small class="form-text text-muted d-block mt-1">
                                    <i class="ri-information-line"></i> Accepted formats: JPG, JPEG, PNG, GIF, WEBP, PDF. Max size: 10MB. Leave empty to keep current file.
                                </small>
                                @if($questionBankQuestion->file_path)
                                    <div class="mt-2">
                                        <a href="{{ asset('storage/' . $questionBankQuestion->file_path) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                            <i class="ri-file-line me-1"></i> View Current File
                                        </a>
                                    </div>
                                @endif
                                @error('question_file')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label d-block">Status</label>
                                <input type="hidden" name="is_active" value="0">
                                <div class="form-check form-switch">
                                    <input
                                        type="checkbox"
                                        id="is_active"
                                        name="is_active"
                                        value="1"
                                        class="form-check-input"
                                        {{ old('is_active', $questionBankQuestion->is_active) ? 'checked' : '' }}
                                    />
                                    <label for="is_active" class="form-check-label">
                                        <strong>Active</strong>
                                    </label>
                                </div>
                                <small class="form-text text-muted d-block mt-1">
                                    <i class="ri-information-line"></i> Only active questions will be displayed.
                                </small>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label d-block">Downloadable</label>
                                <input type="hidden" name="is_downloadable" value="0">
                                <div class="form-check form-switch">
                                    <input
                                        type="checkbox"
                                        id="is_downloadable"
                                        name="is_downloadable"
                                        value="1"
                                        class="form-check-input"
                                        {{ old('is_downloadable', $questionBankQuestion->is_downloadable ?? true) ? 'checked' : '' }}
                                    />
                                    <label for="is_downloadable" class="form-check-label">
                                        <strong>Allow Download</strong>
                                    </label>
                                </div>
                                <small class="form-text text-muted d-block mt-1">
                                    <i class="ri-information-line"></i> If unchecked, visitors cannot download this question file.
                                </small>
                            </div>
                        </div>

                        <div class="mt-4 pt-3 border-top">
                            <button type="submit" class="btn btn-primary">
                                <i class="ri-save-line me-1"></i> Update Question
                            </button>
                            <a href="{{ route('admin.question-bank-questions.index') }}" class="btn btn-secondary ms-2">
                                <i class="ri-close-line me-1"></i> Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script src="{{ asset('admin-assets/js/vendor/select2.min.js') }}"></script>
    <script>
        $(document).ready(function() {
            $('#subject_id').select2({
                placeholder: "Select Subject",
                allowClear: true
            });
        });
    </script>
@endpush
@endsection
