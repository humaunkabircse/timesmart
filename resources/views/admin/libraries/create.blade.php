@extends('layouts.admin')

@section('title', 'Create Library')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Create New Library</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.libraries.index') }}">Libraries</a></li>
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
                    <h4 class="card-title mb-0">Create New Library</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.libraries.store') }}" method="POST">
                        @csrf
                        <div class="row">
                            <!-- Name -->
                            <div class="col-md-12 mb-3">
                                <label for="name" class="form-label">
                                    Library Name <span class="text-danger">*</span>
                                </label>
                                <input
                                    id="name"
                                    name="name"
                                    type="text"
                                    required
                                    maxlength="255"
                                    class="form-control @error('name') is-invalid @enderror"
                                    placeholder="e.g., Central Library, Public Library"
                                    value="{{ old('name') }}"
                                />
                                @error('name')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Contact -->
                            <div class="col-md-12 mb-3">
                                <label for="contact" class="form-label">
                                    Contact
                                </label>
                                <textarea
                                    id="contact"
                                    name="contact"
                                    rows="3"
                                    class="form-control @error('contact') is-invalid @enderror"
                                    placeholder="Enter contact information (name and numbers or only numbers)"
                                >{{ old('contact') }}</textarea>
                                <small class="form-text text-muted d-block mt-1">
                                    <i class="ri-information-line"></i> You can add name and numbers or only numbers, whatever you need.
                                </small>
                                @error('contact')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Location Address -->
                            <div class="col-md-12 mb-3">
                                <label for="location_address" class="form-label">
                                    Location Address
                                </label>
                                <textarea
                                    id="location_address"
                                    name="location_address"
                                    rows="3"
                                    class="form-control @error('location_address') is-invalid @enderror"
                                    placeholder="Enter full location address"
                                >{{ old('location_address') }}</textarea>
                                @error('location_address')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- District -->
                            <div class="col-md-6 mb-3">
                                <label for="district_id" class="form-label">
                                    District
                                </label>
                                <select id="district_id" name="district_id" class="form-select @error('district_id') is-invalid @enderror">
                                    <option value="">Select District</option>
                                    @foreach($districts as $district)
                                        <option value="{{ $district->id }}" {{ old('district_id') == $district->id ? 'selected' : '' }}>
                                            {{ $district->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('district_id')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Thana -->
                            <div class="col-md-6 mb-3">
                                <label for="thana_id" class="form-label">
                                    Thana
                                </label>
                                <select id="thana_id" name="thana_id" class="form-select @error('thana_id') is-invalid @enderror" disabled>
                                    <option value="">Select Thana</option>
                                </select>
                                <small class="form-text text-muted d-block mt-1">
                                    <i class="ri-information-line"></i> Please select a district first.
                                </small>
                                @error('thana_id')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Status -->
                            <div class="col-md-12 mb-3">
                                <label class="form-label d-block">Status</label>
                                <input type="hidden" name="is_active" value="0">
                                <div class="form-check form-switch">
                                    <input
                                        type="checkbox"
                                        id="is_active"
                                        name="is_active"
                                        value="1"
                                        class="form-check-input"
                                        {{ old('is_active', true) ? 'checked' : '' }}
                                    />
                                    <label for="is_active" class="form-check-label">
                                        <strong>Active</strong>
                                    </label>
                                </div>
                                <small class="form-text text-muted d-block mt-1">
                                    <i class="ri-information-line"></i> Only active libraries will be displayed on the frontend.
                                </small>
                            </div>
                        </div>

                        <div class="mt-4 pt-3 border-top">
                            <button type="submit" class="btn btn-primary">
                                <i class="ri-save-line me-1"></i> Create Library
                            </button>
                            <a href="{{ route('admin.libraries.index') }}" class="btn btn-secondary ms-2">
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
<script>
$(document).ready(function() {
    // Load thanas when district changes
    $('#district_id').on('change', function() {
        const districtId = $(this).val();
        const thanaSelect = $('#thana_id');
        
        thanaSelect.prop('disabled', !districtId).html('<option value="">Select Thana</option>');

        if (districtId) {
            $.get(`/api/districts/${districtId}/thanas`)
                .done(function(data) {
                    let options = '<option value="">Select Thana</option>';
                    data.forEach(function(thana) {
                        options += `<option value="${thana.id}">${thana.name}</option>`;
                    });
                    thanaSelect.html(options).prop('disabled', false);
                })
                .fail(function() {
                    alert('Failed to load thanas');
                });
        }
    });

    // If district is pre-selected (from old input), load thanas
    @if(old('district_id'))
        $('#district_id').trigger('change');
        setTimeout(function() {
            $('#thana_id').val('{{ old('thana_id') }}');
        }, 500);
    @endif
});
</script>
@endpush
@endsection
