@extends('layouts.admin')

@section('title', 'Edit Marquee Item')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Edit Marquee Item</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.marquees.index') }}">Marquee</a></li>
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
                    <h4 class="card-title mb-0">Edit Marquee Item</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.marquees.update', $marquee) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <!-- Text -->
                            <div class="col-md-12 mb-3">
                                <label for="text" class="form-label">
                                    Marquee Text <span class="text-danger">*</span>
                                </label>
                                <textarea
                                    id="text"
                                    name="text"
                                    rows="3"
                                    required
                                    maxlength="500"
                                    class="form-control"
                                    placeholder="e.g., New course on Advanced Banking Strategies starting next week!"
                                >{{ old('text', $marquee->text) }}</textarea>
                                <small class="form-text text-muted d-block mt-1">
                                    <i class="ri-information-line"></i> The text that will be displayed in the marquee. Keep it concise and engaging.
                                </small>
                                @error('text')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Link -->
                            <div class="col-md-12 mb-3">
                                <label for="link" class="form-label">
                                    Link <span class="text-muted">(Optional)</span>
                                </label>
                                <input
                                    id="link"
                                    name="link"
                                    type="url"
                                    maxlength="255"
                                    class="form-control"
                                    placeholder="e.g., https://example.com/course or /courses"
                                    value="{{ old('link', $marquee->link) }}"
                                />
                                <small class="form-text text-muted d-block mt-1">
                                    <i class="ri-information-line"></i> Optional URL where users will be redirected when clicking the marquee text. Can be relative or full URL.
                                </small>
                                @error('link')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Order -->
                            <div class="col-md-6 mb-3">
                                <label for="order" class="form-label">
                                    Display Order
                                </label>
                                <input
                                    id="order"
                                    name="order"
                                    type="number"
                                    min="0"
                                    class="form-control"
                                    placeholder="0"
                                    value="{{ old('order', $marquee->order) }}"
                                />
                                <small class="form-text text-muted d-block mt-1">
                                    <i class="ri-information-line"></i> Lower numbers appear first. Use 0, 1, 2, etc. to control sequence.
                                </small>
                                @error('order')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Status -->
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
                                        {{ old('is_active', $marquee->is_active) ? 'checked' : '' }}
                                    />
                                    <label for="is_active" class="form-check-label">
                                        <strong>Active</strong>
                                    </label>
                                </div>
                                <small class="form-text text-muted d-block mt-1">
                                    <i class="ri-information-line"></i> Only active marquee items will be displayed on the homepage.
                                </small>
                            </div>
                        </div>

                        <div class="mt-4 pt-3 border-top">
                            <button type="submit" class="btn btn-primary">
                                <i class="ri-save-line me-1"></i> Update Marquee Item
                            </button>
                            <a href="{{ route('admin.marquees.index') }}" class="btn btn-secondary ms-2">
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

