@extends('layouts.admin')

@section('title', 'Marquee Settings')

@section('content')
<div class="container-fluid">
    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Marquee Settings</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                        <li class="breadcrumb-item"><a href="javascript: void(0);">Settings</a></li>
                        <li class="breadcrumb-item active">Marquee Settings</li>
                    </ol>
                </div>
            </div>
            <p class="text-muted">Configure the appearance and behavior of the marquee notification bar.</p>
        </div>
    </div>
    <!-- end page title -->

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">Marquee Configuration</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.marquee-settings.update') }}" method="POST" id="marqueeSettingsForm">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <!-- Enable/Disable Marquee -->
                            <div class="col-md-12 mb-4">
                                <div class="form-check form-switch form-switch-lg">
                                    <input 
                                        class="form-check-input" 
                                        type="checkbox" 
                                        id="marquee_is_enabled" 
                                        name="marquee_is_enabled" 
                                        value="1"
                                        {{ old('marquee_is_enabled', $settings['marquee_is_enabled'] ?? '1') == '1' ? 'checked' : '' }}
                                    >
                                    <label class="form-check-label" for="marquee_is_enabled">
                                        <strong>Enable Marquee</strong>
                                    </label>
                                    <small class="form-text text-muted d-block mt-1">
                                        <i class="ri-information-line"></i> Toggle to show or hide the marquee notification bar.
                                    </small>
                                </div>
                            </div>

                            <!-- Sticky Marquee -->
                            <div class="col-md-12 mb-4">
                                <div class="form-check form-switch form-switch-lg">
                                    <input 
                                        class="form-check-input" 
                                        type="checkbox" 
                                        id="marquee_is_sticky" 
                                        name="marquee_is_sticky" 
                                        value="1"
                                        {{ old('marquee_is_sticky', $settings['marquee_is_sticky'] ?? '0') == '1' ? 'checked' : '' }}
                                    >
                                    <label class="form-check-label" for="marquee_is_sticky">
                                        <strong>Sticky Marquee</strong>
                                    </label>
                                    <small class="form-text text-muted d-block mt-1">
                                        <i class="ri-information-line"></i> When enabled, the marquee will stick below the navigation bar when scrolling.
                                    </small>
                                </div>
                            </div>

                            <!-- Speed -->
                            <div class="col-md-6 mb-3">
                                <label for="marquee_speed" class="form-label">
                                    Animation Speed <span class="text-danger">*</span>
                                </label>
                                <input
                                    id="marquee_speed"
                                    name="marquee_speed"
                                    type="range"
                                    min="10"
                                    max="300"
                                    step="5"
                                    class="form-range"
                                    value="{{ old('marquee_speed', $settings['marquee_speed'] ?? '50') }}"
                                    oninput="document.getElementById('speedValue').textContent = this.value"
                                />
                                <div class="d-flex justify-content-between">
                                    <small class="text-muted">Slow (10)</small>
                                    <strong id="speedValue">{{ old('marquee_speed', $settings['marquee_speed'] ?? '50') }}</strong>
                                    <small class="text-muted">Fast (300)</small>
                                </div>
                                <small class="form-text text-muted d-block mt-1">
                                    <i class="ri-information-line"></i> Lower values = slower animation, Higher values = faster animation.
                                </small>
                                @error('marquee_speed')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Text Color -->
                            <div class="col-md-6 mb-3">
                                <label for="marquee_text_color" class="form-label">
                                    Text Color <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <input
                                        id="marquee_text_color"
                                        name="marquee_text_color"
                                        type="color"
                                        class="form-control form-control-color"
                                        value="{{ old('marquee_text_color', $settings['marquee_text_color'] ?? '#ffffff') }}"
                                        title="Choose text color"
                                    />
                                    <input
                                        type="text"
                                        class="form-control"
                                        value="{{ old('marquee_text_color', $settings['marquee_text_color'] ?? '#ffffff') }}"
                                        oninput="document.getElementById('marquee_text_color').value = this.value"
                                        placeholder="#ffffff"
                                    />
                                </div>
                                <small class="form-text text-muted d-block mt-1">
                                    <i class="ri-information-line"></i> Color of the marquee text.
                                </small>
                                @error('marquee_text_color')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Background Type -->
                            <div class="col-md-12 mb-3">
                                <label class="form-label">
                                    Background Type <span class="text-danger">*</span>
                                </label>
                                <div class="btn-group w-100" role="group">
                                    <input type="radio" class="btn-check" name="marquee_background_type" id="bg_solid" value="solid" 
                                        {{ old('marquee_background_type', $settings['marquee_background_type'] ?? 'gradient') == 'solid' ? 'checked' : '' }}>
                                    <label class="btn btn-outline-primary" for="bg_solid">
                                        <i class="ri-paint-fill me-1"></i> Solid Color
                                    </label>

                                    <input type="radio" class="btn-check" name="marquee_background_type" id="bg_gradient" value="gradient"
                                        {{ old('marquee_background_type', $settings['marquee_background_type'] ?? 'gradient') == 'gradient' ? 'checked' : '' }}>
                                    <label class="btn btn-outline-primary" for="bg_gradient">
                                        <i class="ri-gradienter-line me-1"></i> Gradient
                                    </label>
                                </div>
                                <small class="form-text text-muted d-block mt-1">
                                    <i class="ri-information-line"></i> Choose between a solid color or gradient background.
                                </small>
                                @error('marquee_background_type')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Solid Background Color -->
                            <div class="col-md-6 mb-3" id="solidColorSection">
                                <label for="marquee_background_color" class="form-label">
                                    Background Color <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <input
                                        id="marquee_background_color"
                                        name="marquee_background_color"
                                        type="color"
                                        class="form-control form-control-color"
                                        value="{{ old('marquee_background_color', $settings['marquee_background_color'] ?? '#1ab69d') }}"
                                        title="Choose background color"
                                    />
                                    <input
                                        type="text"
                                        class="form-control"
                                        value="{{ old('marquee_background_color', $settings['marquee_background_color'] ?? '#1ab69d') }}"
                                        oninput="document.getElementById('marquee_background_color').value = this.value"
                                        placeholder="#1ab69d"
                                    />
                                </div>
                                <small class="form-text text-muted d-block mt-1">
                                    <i class="ri-information-line"></i> Background color when using solid color mode.
                                </small>
                                @error('marquee_background_color')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Gradient Color 1 -->
                            <div class="col-md-6 mb-3" id="gradientColor1Section">
                                <label for="marquee_gradient_color_1" class="form-label">
                                    Gradient Color 1 <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <input
                                        id="marquee_gradient_color_1"
                                        name="marquee_gradient_color_1"
                                        type="color"
                                        class="form-control form-control-color"
                                        value="{{ old('marquee_gradient_color_1', $settings['marquee_gradient_color_1'] ?? '#1ab69d') }}"
                                        title="Choose first gradient color"
                                    />
                                    <input
                                        type="text"
                                        class="form-control"
                                        value="{{ old('marquee_gradient_color_1', $settings['marquee_gradient_color_1'] ?? '#1ab69d') }}"
                                        oninput="document.getElementById('marquee_gradient_color_1').value = this.value"
                                        placeholder="#1ab69d"
                                    />
                                </div>
                                <small class="form-text text-muted d-block mt-1">
                                    <i class="ri-information-line"></i> First color of the gradient (left side).
                                </small>
                                @error('marquee_gradient_color_1')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Gradient Color 2 -->
                            <div class="col-md-6 mb-3" id="gradientColor2Section">
                                <label for="marquee_gradient_color_2" class="form-label">
                                    Gradient Color 2 <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <input
                                        id="marquee_gradient_color_2"
                                        name="marquee_gradient_color_2"
                                        type="color"
                                        class="form-control form-control-color"
                                        value="{{ old('marquee_gradient_color_2', $settings['marquee_gradient_color_2'] ?? '#ee4a62') }}"
                                        title="Choose second gradient color"
                                    />
                                    <input
                                        type="text"
                                        class="form-control"
                                        value="{{ old('marquee_gradient_color_2', $settings['marquee_gradient_color_2'] ?? '#ee4a62') }}"
                                        oninput="document.getElementById('marquee_gradient_color_2').value = this.value"
                                        placeholder="#ee4a62"
                                    />
                                </div>
                                <small class="form-text text-muted d-block mt-1">
                                    <i class="ri-information-line"></i> Second color of the gradient (right side).
                                </small>
                                @error('marquee_gradient_color_2')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mt-4 pt-3 border-top d-flex justify-content-between align-items-center">
                            <div>
                                <button type="submit" class="btn btn-primary">
                                    <i class="ri-save-line me-1"></i> Update Settings
                                </button>
                                <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
                                    <i class="ri-close-line me-1"></i> Cancel
                                </a>
                            </div>
                            <form action="{{ route('admin.marquee-settings.restore-defaults') }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to restore default settings? This will overwrite your current settings.');">
                                @csrf
                                <button type="submit" class="btn btn-outline-warning">
                                    <i class="ri-refresh-line me-1"></i> Restore Defaults
                                </button>
                            </form>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const bgTypeRadios = document.querySelectorAll('input[name="marquee_background_type"]');
    const solidColorSection = document.getElementById('solidColorSection');
    const gradientColor1Section = document.getElementById('gradientColor1Section');
    const gradientColor2Section = document.getElementById('gradientColor2Section');

    function toggleBackgroundSections() {
        const selectedType = document.querySelector('input[name="marquee_background_type"]:checked').value;
        
        if (selectedType === 'solid') {
            solidColorSection.style.display = 'block';
            gradientColor1Section.style.display = 'none';
            gradientColor2Section.style.display = 'none';
        } else {
            solidColorSection.style.display = 'none';
            gradientColor1Section.style.display = 'block';
            gradientColor2Section.style.display = 'block';
        }
    }

    // Initial toggle
    toggleBackgroundSections();

    // Add event listeners
    bgTypeRadios.forEach(radio => {
        radio.addEventListener('change', toggleBackgroundSections);
    });

    // Sync color inputs
    document.getElementById('marquee_text_color').addEventListener('input', function() {
        this.nextElementSibling.value = this.value;
    });
    document.getElementById('marquee_text_color').nextElementSibling.addEventListener('input', function() {
        document.getElementById('marquee_text_color').value = this.value;
    });

    document.getElementById('marquee_background_color').addEventListener('input', function() {
        this.nextElementSibling.value = this.value;
    });
    document.getElementById('marquee_background_color').nextElementSibling.addEventListener('input', function() {
        document.getElementById('marquee_background_color').value = this.value;
    });

    document.getElementById('marquee_gradient_color_1').addEventListener('input', function() {
        this.nextElementSibling.value = this.value;
    });
    document.getElementById('marquee_gradient_color_1').nextElementSibling.addEventListener('input', function() {
        document.getElementById('marquee_gradient_color_1').value = this.value;
    });

    document.getElementById('marquee_gradient_color_2').addEventListener('input', function() {
        this.nextElementSibling.value = this.value;
    });
    document.getElementById('marquee_gradient_color_2').nextElementSibling.addEventListener('input', function() {
        document.getElementById('marquee_gradient_color_2').value = this.value;
    });
});
</script>
@endpush
@endsection

