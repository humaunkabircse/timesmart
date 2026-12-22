@extends('layouts.admin')

@section('title', 'Edit Social Link')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Edit Social Link</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.social-links.index') }}">Social Links</a></li>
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
                    <h4 class="card-title mb-0">Edit Social Link</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.social-links.update', $socialLink) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <!-- Platform -->
                            <div class="col-md-6 mb-3">
                                <label for="platform" class="form-label">
                                    Platform <span class="text-danger">*</span>
                                </label>
                                <select id="platform" name="platform" class="form-select" required>
                                    <option value="">Select Platform</option>
                                    <option value="facebook" {{ old('platform', $socialLink->platform) == 'facebook' ? 'selected' : '' }}>Facebook</option>
                                    <option value="twitter" {{ old('platform', $socialLink->platform) == 'twitter' ? 'selected' : '' }}>Twitter</option>
                                    <option value="linkedin" {{ old('platform', $socialLink->platform) == 'linkedin' ? 'selected' : '' }}>LinkedIn</option>
                                    <option value="pinterest" {{ old('platform', $socialLink->platform) == 'pinterest' ? 'selected' : '' }}>Pinterest</option>
                                    <option value="instagram" {{ old('platform', $socialLink->platform) == 'instagram' ? 'selected' : '' }}>Instagram</option>
                                    <option value="youtube" {{ old('platform', $socialLink->platform) == 'youtube' ? 'selected' : '' }}>YouTube</option>
                                    <option value="whatsapp" {{ old('platform', $socialLink->platform) == 'whatsapp' ? 'selected' : '' }}>WhatsApp</option>
                                    <option value="telegram" {{ old('platform', $socialLink->platform) == 'telegram' ? 'selected' : '' }}>Telegram</option>
                                    <option value="messenger" {{ old('platform', $socialLink->platform) == 'messenger' ? 'selected' : '' }}>Facebook Messenger</option>
                                    <option value="discord" {{ old('platform', $socialLink->platform) == 'discord' ? 'selected' : '' }}>Discord</option>
                                    <option value="viber" {{ old('platform', $socialLink->platform) == 'viber' ? 'selected' : '' }}>Viber</option>
                                    <option value="signal" {{ old('platform', $socialLink->platform) == 'signal' ? 'selected' : '' }}>Signal</option>
                                    <option value="other" {{ old('platform', $socialLink->platform) == 'other' ? 'selected' : '' }}>Other</option>
                                </select>
                                @error('platform')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Name -->
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label">
                                    Display Name <span class="text-danger">*</span>
                                </label>
                                <input
                                    id="name"
                                    name="name"
                                    type="text"
                                    required
                                    maxlength="255"
                                    class="form-control"
                                    placeholder="e.g., Facebook Page"
                                    value="{{ old('name', $socialLink->name) }}"
                                />
                                @error('name')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- URL -->
                            <div class="col-md-12 mb-3">
                                <label for="url" class="form-label">
                                    URL <span class="text-danger">*</span>
                                </label>
                                <input
                                    id="url"
                                    name="url"
                                    type="url"
                                    required
                                    maxlength="255"
                                    class="form-control"
                                    placeholder="https://facebook.com/yourpage"
                                    value="{{ old('url', $socialLink->url) }}"
                                />
                                @error('url')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Icon Preview and Field -->
                            <div class="col-md-6 mb-3">
                                <label for="icon" class="form-label">
                                    Icon Preview
                                </label>
                                <div class="d-flex align-items-center gap-3">
                                    <div id="iconPreview" class="border rounded p-2 bg-light" style="width: 50px; height: 50px; display: flex; align-items: center; justify-content: center; background-color: #f8f9fa;">
                                        <svg id="previewSvg" fill="currentColor" viewBox="0 0 24 24" style="width: 32px; height: 32px; color: #495057;"></svg>
                                        <span id="noIconText" class="text-muted small">No icon</span>
                                    </div>
                                    <div class="flex-grow-1">
                                        <input
                                            id="icon"
                                            name="icon"
                                            type="hidden"
                                            value="{{ old('icon', $socialLink->icon) }}"
                                        />
                                        <div class="alert alert-info mb-0 py-2">
                                            <small class="d-block">
                                                <i class="ri-information-line"></i> Icon will be automatically set based on the selected platform.
                                            </small>
                                        </div>
                                    </div>
                                </div>
                                @error('icon')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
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
                                    value="{{ old('order', $socialLink->order) }}"
                                />
                                <small class="form-text text-muted d-block mt-1">
                                    <i class="ri-information-line"></i> Lower numbers appear first.
                                </small>
                                @error('order')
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
                                        {{ old('is_active', $socialLink->is_active) ? 'checked' : '' }}
                                    />
                                    <label for="is_active" class="form-check-label">
                                        <strong>Active</strong>
                                    </label>
                                </div>
                                <small class="form-text text-muted d-block mt-1">
                                    <i class="ri-information-line"></i> Only active links will be displayed on the frontend.
                                </small>
                            </div>
                        </div>

                        <div class="mt-4 pt-3 border-top">
                            <button type="submit" class="btn btn-primary">
                                <i class="ri-save-line me-1"></i> Update Social Link
                            </button>
                            <a href="{{ route('admin.social-links.index') }}" class="btn btn-secondary ms-2">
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
document.addEventListener('DOMContentLoaded', function() {
    const platformSelect = document.getElementById('platform');
    const iconInput = document.getElementById('icon');
    const previewSvg = document.getElementById('previewSvg');
    const noIconText = document.getElementById('noIconText');
    
    // Social media icon SVG paths
    const socialIcons = {
        facebook: '<path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>',
        twitter: '<path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/>',
        linkedin: '<path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>',
        pinterest: '<path d="M12.017 0C5.396 0 .029 5.367.029 11.987c0 5.079 3.158 9.417 7.618 11.174-.105-.949-.199-2.403.041-3.439.219-.937 1.406-5.957 1.406-5.957s-.359-.72-.359-1.781c0-1.663.967-2.911 2.168-2.911 1.024 0 1.518.769 1.518 1.688 0 1.029-.653 2.567-.992 3.992-.285 1.193.6 2.165 1.775 2.165 2.128 0 3.768-2.245 3.768-5.487 0-2.861-2.063-4.869-5.008-4.869-3.41 0-5.409 2.562-5.409 5.199 0 1.033.394 2.143.889 2.741.099.12.112.225.085.345-.09.375-.293 1.199-.334 1.363-.053.225-.172.271-.402.165-1.495-.69-2.433-2.878-2.433-4.646 0-3.776 2.748-7.252 7.92-7.252 4.158 0 7.392 2.967 7.392 6.923 0 4.135-2.607 7.462-6.233 7.462-1.214 0-2.357-.629-2.746-1.378l-.748 2.853c-.271 1.043-1.002 2.35-1.492 3.146C9.57 23.812 10.763 24.009 12.017 24.009c6.624 0 11.99-5.367 11.99-11.988C24.007 5.367 18.641.001 12.017.001z"/>',
        instagram: '<path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>',
        youtube: '<path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/>',
        whatsapp: '<path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>',
        telegram: '<path d="M11.944 0A12 12 0 0 0 0 12a12 12 0 0 0 12 12 12 12 0 0 0 12-12A12 12 0 0 0 12 0a12 12 0 0 0-.056 0zm4.962 7.224c.1-.002.321.023.465.14a.506.506 0 0 1 .171.325c.016.093.036.306.02.472-.18 1.898-.962 6.502-1.36 8.627-.168.9-.499 1.201-.82 1.23-.696.065-1.225-.46-1.9-.902-1.056-.693-1.653-1.124-2.678-1.8-1.185-.78-.417-1.21.258-1.91.177-.184 3.247-2.977 3.307-3.23.007-.032.014-.15-.056-.212s-.174-.041-.249-.024c-.106.024-1.793 1.14-5.061 3.345-.48.33-.913.49-1.302.48-.428-.008-1.252-.241-1.865-.44-.752-.245-1.349-.374-1.297-.789.027-.216.325-.437.893-.663 3.498-1.524 5.83-2.529 6.998-3.014 3.332-1.386 4.025-1.627 4.476-1.635z"/>',
        messenger: '<path d="M12 0C5.373 0 0 4.925 0 11c0 3.584 1.948 6.748 4.91 8.466-.07.633-.265 2.24-.303 2.58-.05.424-.164.514-.38.31-.188-.177-2.662-3.28-3.615-4.45C.302 16.966 0 14.7 0 11 0 4.925 5.373 0 12 0s12 4.925 12 11c0 6.076-5.373 11-12 11-2.116 0-4.1-.576-5.787-1.588-2.27 1.99-5.692 2.714-5.692 2.714-.28.08-.7.08-.97 0-.17-.05-.3-.15-.39-.3-.09-.15-.07-.35.02-.5.09-.15.23-.25.4-.3.17-.05 3.6-.8 5.692-2.714C7.9 21.424 9.884 22 12 22c6.627 0 12-4.925 12-11S18.627 0 12 0z"/>',
        discord: '<path d="M20.317 4.37a19.791 19.791 0 0 0-4.885-1.515.074.074 0 0 0-.079.037c-.21.375-.444.864-.608 1.25a18.27 18.27 0 0 0-5.487 0 12.64 12.64 0 0 0-.617-1.25.077.077 0 0 0-.079-.037A19.736 19.736 0 0 0 3.677 4.37a.07.07 0 0 0-.032.027C.533 9.046-.32 13.58.099 18.057a.082.082 0 0 0 .031.057 19.9 19.9 0 0 0 5.993 3.03.078.078 0 0 0 .084-.028c.462-.63.874-1.295 1.226-1.994a.076.076 0 0 0-.041-.106 13.107 13.107 0 0 1-1.872-.892.077.077 0 0 1-.008-.128 10.2 10.2 0 0 0 .372-.292.074.074 0 0 1 .077-.01c3.928 1.793 8.18 1.793 12.062 0a.074.074 0 0 1 .078.01c.12.098.246.198.373.292a.077.077 0 0 1-.006.127 12.299 12.299 0 0 1-1.873.892.077.077 0 0 0-.041.107c.36.698.772 1.362 1.225 1.993a.076.076 0 0 0 .084.028 19.839 19.839 0 0 0 6.002-3.03.077.077 0 0 0 .032-.054c.5-5.177-.838-9.674-3.549-13.66a.061.061 0 0 0-.031-.03zM8.02 15.33c-1.183 0-2.157-1.085-2.157-2.419 0-1.333.956-2.419 2.157-2.419 1.21 0 2.176 1.096 2.157 2.42 0 1.333-.956 2.418-2.157 2.418zm7.975 0c-1.183 0-2.157-1.085-2.157-2.419 0-1.333.955-2.419 2.157-2.419 1.21 0 2.176 1.096 2.157 2.42 0 1.333-.946 2.418-2.157 2.418z"/>',
        viber: '<path d="M21.63,5.4a3.62,3.62,0,0,0-3.06-3,45.84,45.84,0,0,0-13.13,0,3.64,3.64,0,0,0-3.07,3,30.62,30.62,0,0,0,0,9.46,3.64,3.64,0,0,0,3.06,3q1,.14,2,.24v3l4.12-2.74a45.91,45.91,0,0,0,7-.47,3.62,3.62,0,0,0,3.07-3A30.62,30.62,0,0,0,21.63,5.4Z"/><path d="M13.39,11.76,15.65,14s-3,3-6.78-.75-.76-6.78-.76-6.78l2.26,2.26,0,.07a2.24,2.24,0,0,0,.42,2.56h0a2.22,2.22,0,0,0,2.56,.42Z"/><path d="M12,7.4a2.73,2.73,0,0,1,2.73,2.73"/><path d="M12,4.66a5.47,5.47,0,0,1,5.47,5.47"/>',
        signal: '<path d="M15.502 0h-7.004c-.83 0-1.498.668-1.498 1.498v21.004c0 .83.668 1.498 1.498 1.498h7.004c.83 0 1.498-.668 1.498-1.498V1.498C17 0.668 16.332 0 15.502 0zm-3.502 22c-1.105 0-2-.895-2-2s.895-2 2-2 2 .895 2 2-.895 2-2 2zm3-8H9V4h6v10z"/>'
    };
    
    const nameInput = document.getElementById('name');
    const originalName = nameInput.value.trim();
    
    // Platform display names
    const platformNames = {
        facebook: 'Facebook',
        twitter: 'Twitter',
        linkedin: 'LinkedIn',
        pinterest: 'Pinterest',
        instagram: 'Instagram',
        youtube: 'YouTube',
        whatsapp: 'WhatsApp',
        telegram: 'Telegram',
        messenger: 'Facebook Messenger',
        discord: 'Discord',
        viber: 'Viber',
        signal: 'Signal',
        other: 'Other'
    };
    
    function updateIconPreview(platform) {
        if (platform && platform !== '' && platform !== 'other' && socialIcons[platform]) {
            // Show preview - set innerHTML on SVG element itself
            previewSvg.innerHTML = socialIcons[platform];
            previewSvg.style.display = 'inline-block';
            noIconText.style.display = 'none';
            iconInput.value = socialIcons[platform];
        } else {
            // Hide preview
            previewSvg.style.display = 'none';
            previewSvg.innerHTML = '';
            noIconText.style.display = 'block';
            iconInput.value = '';
        }
    }
    
    function updateNameField(platform) {
        // Auto-fill name when platform changes
        if (platform && platform !== '' && platform !== 'other') {
            const currentName = nameInput.value.trim();
            const platformName = platformNames[platform];
            
            // Check if current name matches any platform name (meaning it was auto-filled)
            const isAutoFilled = Object.values(platformNames).some(name => 
                currentName === name || currentName.toLowerCase() === name.toLowerCase()
            );
            
            // Auto-fill if name matches original (was auto-filled) or matches any platform name
            if (currentName === originalName || isAutoFilled) {
                nameInput.value = platformName;
            }
        }
    }
    
    // Handle platform change
    platformSelect.addEventListener('change', function() {
        const selectedPlatform = this.value;
        updateIconPreview(selectedPlatform);
        updateNameField(selectedPlatform);
    });
    
    // Initialize preview based on current platform or existing icon
    const currentPlatform = platformSelect.value;
    const existingIcon = iconInput.value;
    
    // Hide SVG initially if no existing icon
    if (!existingIcon || existingIcon === '') {
        previewSvg.style.display = 'none';
    }
    
    if (currentPlatform && currentPlatform !== '' && currentPlatform !== 'other') {
        updateIconPreview(currentPlatform);
    } else if (existingIcon) {
        // If there's an existing icon, try to find matching platform or show it
        previewSvg.innerHTML = existingIcon;
        previewSvg.style.display = 'inline-block';
        noIconText.style.display = 'none';
    }
});
</script>
@endpush
@endsection

