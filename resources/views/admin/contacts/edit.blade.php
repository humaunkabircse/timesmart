@extends('layouts.admin')

@section('title', 'Edit Contact')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Edit Contact</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.contacts.index') }}">Contacts</a></li>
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
                    <h4 class="card-title mb-0">Edit Contact</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.contacts.update', $contact) }}" method="POST">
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
                                    <option value="phone" {{ old('platform', $contact->platform) == 'phone' ? 'selected' : '' }}>Phone</option>
                                    <option value="whatsapp" {{ old('platform', $contact->platform) == 'whatsapp' ? 'selected' : '' }}>WhatsApp</option>
                                    <option value="messenger" {{ old('platform', $contact->platform) == 'messenger' ? 'selected' : '' }}>Facebook Messenger</option>
                                    <option value="telegram" {{ old('platform', $contact->platform) == 'telegram' ? 'selected' : '' }}>Telegram</option>
                                    <option value="email" {{ old('platform', $contact->platform) == 'email' ? 'selected' : '' }}>Email</option>
                                    <option value="viber" {{ old('platform', $contact->platform) == 'viber' ? 'selected' : '' }}>Viber</option>
                                    <option value="skype" {{ old('platform', $contact->platform) == 'skype' ? 'selected' : '' }}>Skype</option>
                                    <option value="line" {{ old('platform', $contact->platform) == 'line' ? 'selected' : '' }}>Line</option>
                                    <option value="wechat" {{ old('platform', $contact->platform) == 'wechat' ? 'selected' : '' }}>WeChat</option>
                                    <option value="sms" {{ old('platform', $contact->platform) == 'sms' ? 'selected' : '' }}>SMS</option>
                                    <option value="other" {{ old('platform', $contact->platform) == 'other' ? 'selected' : '' }}>Other</option>
                                </select>
                                @error('platform')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Label -->
                            <div class="col-md-6 mb-3">
                                <label for="label" class="form-label">
                                    Display Label <span class="text-danger">*</span>
                                </label>
                                <input
                                    id="label"
                                    name="label"
                                    type="text"
                                    required
                                    maxlength="255"
                                    class="form-control"
                                    placeholder="e.g., Main Office, Support Line"
                                    value="{{ old('label', $contact->label) }}"
                                />
                                @error('label')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Value -->
                            <div class="col-md-12 mb-3">
                                <label for="value" class="form-label">
                                    Contact Value <span class="text-danger">*</span>
                                </label>
                                <input
                                    id="value"
                                    name="value"
                                    type="text"
                                    required
                                    maxlength="255"
                                    class="form-control"
                                    placeholder="Phone number, URL, or email address"
                                    value="{{ old('value', $contact->value) }}"
                                />
                                <small class="form-text text-muted d-block mt-1">
                                    <i class="ri-information-line"></i> For phone: +1234567890, For WhatsApp: +1234567890, For URLs: https://..., For email: email@example.com
                                </small>
                                @error('value')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Message (Optional) -->
                            <div class="col-md-12 mb-3">
                                <label for="message" class="form-label">
                                    Pre-filled Message (Optional)
                                </label>
                                <textarea
                                    id="message"
                                    name="message"
                                    rows="3"
                                    class="form-control"
                                    placeholder="Optional pre-filled message for WhatsApp, etc."
                                >{{ old('message', $contact->message) }}</textarea>
                                <small class="form-text text-muted d-block mt-1">
                                    <i class="ri-information-line"></i> This message will be pre-filled when users click WhatsApp or similar platforms.
                                </small>
                                @error('message')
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
                                            value="{{ old('icon', $contact->icon) }}"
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

                            <!-- Color -->
                            <div class="col-md-6 mb-3">
                                <label for="color" class="form-label">
                                    Color (Optional)
                                </label>
                                <input
                                    id="color"
                                    name="color"
                                    type="color"
                                    class="form-control form-control-color"
                                    value="{{ old('color', $contact->color ?: '#3b82f6') }}"
                                />
                                <small class="form-text text-muted d-block mt-1">
                                    <i class="ri-information-line"></i> Color for UI styling (defaults to platform color).
                                </small>
                                @error('color')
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
                                    value="{{ old('order', $contact->order) }}"
                                />
                                <small class="form-text text-muted d-block mt-1">
                                    <i class="ri-information-line"></i> Lower numbers appear first.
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
                                        {{ old('is_active', $contact->is_active) ? 'checked' : '' }}
                                    />
                                    <label for="is_active" class="form-check-label">
                                        <strong>Active</strong>
                                    </label>
                                </div>
                                <small class="form-text text-muted d-block mt-1">
                                    <i class="ri-information-line"></i> Only active contacts will be displayed on the frontend.
                                </small>
                            </div>
                        </div>

                        <div class="mt-4 pt-3 border-top">
                            <button type="submit" class="btn btn-primary">
                                <i class="ri-save-line me-1"></i> Update Contact
                            </button>
                            <a href="{{ route('admin.contacts.index') }}" class="btn btn-secondary ms-2">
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
    const colorInput = document.getElementById('color');
    const labelInput = document.getElementById('label');
    
    // Contact platform icon SVG paths
    const contactIcons = {
        phone: '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>',
        whatsapp: '<path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>',
        messenger: '<path d="M12 0C5.373 0 0 4.925 0 11c0 3.584 1.948 6.748 4.891 8.488L3.5 24l5.029-1.238C9.548 23.36 10.729 23.5 12 23.5c6.627 0 12-4.925 12-11S18.627 0 12 0zm1.252 15.5c-.374 0-.718-.12-1.001-.325l-2.75-1.65-2.75 1.65c-.283.205-.627.325-1.001.325-.374 0-.718-.12-1.001-.325-.283-.205-.47-.49-.53-.81-.06-.32.012-.65.202-.94l1.35-2.1-1.35-2.1c-.19-.29-.262-.62-.202-.94.06-.32.247-.605.53-.81.283-.205.627-.325 1.001-.325.374 0 .718.12 1.001.325l2.75 1.65 2.75-1.65c.283-.205.627-.325 1.001-.325.374 0 .718.12 1.001.325.283.205.47.49.53.81.06.32-.012.65-.202.94l-1.35 2.1 1.35 2.1c.19.29.262.62.202.94-.06.32-.247.605-.53.81-.283.205-.627.325-1.001.325z"/>',
        telegram: '<path d="M11.944 0A12 12 0 0 0 0 12a12 12 0 0 0 12 12 12 12 0 0 0 12-12A12 12 0 0 0 12 0a12 12 0 0 0-.056 0zm4.962 7.224c.1-.002.321.023.465.14a.506.506 0 0 1 .171.325c.016.093.036.306.02.472-.18 1.898-.962 6.502-1.36 8.627-.168.9-.499 1.201-.82 1.23-.696.065-1.225-.46-1.9-.902-1.056-.693-1.653-1.124-2.678-1.8-1.185-.78-.417-1.21.258-1.91.177-.184 3.247-2.977 3.307-3.23.007-.032.014-.15-.056-.212s-.174-.041-.249-.024c-.106.024-1.793 1.14-5.061 3.345-.48.33-.913.49-1.302.48-.428-.008-1.252-.241-1.865-.44-.752-.245-1.349-.374-1.297-.789.027-.216.325-.437.893-.663 3.498-1.524 5.83-2.529 6.998-3.014 3.332-1.386 4.025-1.627 4.476-1.635z"/>',
        email: '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>',
        viber: '<circle cx="12" cy="12" r="10" fill="currentColor"/><path d="M7 9h10v6H7z" fill="white"/>',
        skype: '<path d="M12.015 0C5.396 0 .029 5.367.029 11.987c0 2.65.86 5.1 2.31 7.08L.028 24l5.05-2.31c1.98 1.45 4.43 2.31 7.08 2.31 6.619 0 11.987-5.367 11.987-11.987C24.002 5.367 18.634.001 12.015.001zm5.704 15.716c-.19.44-.45.84-.78 1.18-.33.33-.73.59-1.17.78-.44.19-.92.29-1.42.29-.5 0-.98-.1-1.42-.29-.44-.19-.84-.45-1.17-.78-.33-.33-.59-.73-.78-1.17-.19-.44-.29-.92-.29-1.42 0-.5.1-.98.29-1.42.19-.44.45-.84.78-1.17.33-.33.73-.59 1.17-.78.44-.19.92-.29 1.42-.29.5 0 .98.1 1.42.29.44.19.84.45 1.17.78.33.33.59.73.78 1.17.19.44.29.92.29 1.42 0 .5-.1.98-.29 1.42z"/>',
        line: '<path d="M19.365 9.863c.349 0 .63.285.63.631 0 .345-.281.63-.63.63H17.61v1.125h1.755c.349 0 .63.283.63.63 0 .344-.281.629-.63.629h-2.386c-.345 0-.627-.285-.627-.629V8.108c0-.345.282-.63.63-.63h2.386c.346 0 .627.285.627.63 0 .349-.281.63-.63.63H17.61v1.125h1.755zm-3.855 3.016c0 .27-.174.51-.432.596-.064.021-.133.031-.199.031-.211 0-.391-.09-.51-.25l-2.443-3.317v2.94c0 .344-.279.629-.631.629-.346 0-.626-.285-.626-.629V8.108c0-.27.173-.51.43-.595.06-.023.136-.033.194-.033.195 0 .375.104.495.27l2.462 3.33V8.108c0-.345.282-.63.63-.63.345 0 .63.285.63.63v4.771zm-5.741 0c0 .344-.282.629-.631.629-.345 0-.627-.285-.627-.629V8.108c0-.345.282-.63.63-.63.346 0 .628.285.628.63v4.771zm-2.466.629H4.917c-.345 0-.63-.285-.63-.629V8.108c0-.345.285-.63.63-.63.348 0 .63.285.63.63v4.141h1.756c.348 0 .629.283.629.63 0 .344-.282.629-.629.629M24 10.314C24 4.943 18.615.572 12 .572S0 4.943 0 10.314c0 4.811 4.27 8.842 10.035 9.608.391.082.923.258 1.058.59.12.301.079.766.028 1.08l-.164 1.02c-.045.301-.24 1.186 1.049.645 1.291-.539 6.916-4.078 9.436-6.975C23.176 14.393 24 12.458 24 10.314"/>',
        wechat: '<path d="M8.691 2.188C3.891 2.188 0 5.476 0 9.53c0 2.212 1.17 4.203 3.002 5.55a.59.59 0 01.213.665l-.39 1.48c-.019.07-.048.141-.048.213 0 .163.13.295.29.295a.326.326 0 00.167-.054l1.903-1.114a.864.864 0 01.717-.098 10.16 10.16 0 002.837.403c.276 0 .543-.027.811-.05-.857-2.578.157-4.972 1.932-6.446 1.703-1.415 3.882-1.98 5.853-1.838-.576-3.583-4.196-6.35-8.598-6.35zm-5.25 5.804c-.642 0-1.162-.532-1.162-1.188 0-.656.52-1.188 1.162-1.188.642 0 1.162.532 1.162 1.188 0 .656-.52 1.188-1.162 1.188zm5.315 0c-.642 0-1.162-.532-1.162-1.188 0-.656.52-1.188 1.162-1.188.642 0 1.162.532 1.162 1.188 0 .656-.52 1.188-1.162 1.188zm8.281 3.912c1.551-1.287 3.811-1.834 5.853-1.838C21.891 8.966 18 5.678 13.2 5.678c-.276 0-.543.027-.811.05.857-2.578-.157-4.972-1.932-6.446-1.703-1.415-3.882-1.98-5.853-1.838.576-3.583 4.196-6.35 8.598-6.35 4.8 0 8.691 3.288 8.691 7.342 0 2.212-1.17 4.203-3.002 5.55a.59.59 0 00-.213.665l.39 1.48c.019.07.048.141.048.213 0 .163-.13.295-.29.295a.326.326 0 01-.167-.054l-1.903-1.114a.864.864 0 00-.717-.098c-.91.244-1.893.4-2.837.403zm-2.508 2.776c.642 0 1.162.532 1.162 1.188 0 .656-.52 1.188-1.162 1.188-.642 0-1.162-.532-1.162-1.188 0-.656.52-1.188 1.162-1.188zm5.315 0c.642 0 1.162.532 1.162 1.188 0 .656-.52 1.188-1.162 1.188-.642 0-1.162-.532-1.162-1.188 0-.656.52-1.188 1.162-1.188z"/>',
        sms: '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>'
    };
    
    // Platform colors
    const platformColors = {
        phone: '#3b82f6',
        whatsapp: '#25D366',
        messenger: '#0084FF',
        telegram: '#0088cc',
        email: '#6366f1',
        viber: '#665CAC',
        skype: '#00AFF0',
        line: '#00C300',
        wechat: '#09B83E',
        sms: '#3b82f6'
    };
    
    // Platform display names
    const platformNames = {
        phone: 'Phone',
        whatsapp: 'WhatsApp',
        messenger: 'Facebook Messenger',
        telegram: 'Telegram',
        email: 'Email',
        viber: 'Viber',
        skype: 'Skype',
        line: 'Line',
        wechat: 'WeChat',
        sms: 'SMS',
        other: 'Other'
    };
    
    function updateIconPreview(platform) {
        if (platform && platform !== '' && platform !== 'other' && contactIcons[platform]) {
            previewSvg.innerHTML = contactIcons[platform];
            previewSvg.style.display = 'inline-block';
            noIconText.style.display = 'none';
            iconInput.value = contactIcons[platform];
            
            // Update color
            if (platformColors[platform]) {
                colorInput.value = platformColors[platform];
            }
        } else {
            previewSvg.style.display = 'none';
            previewSvg.innerHTML = '';
            noIconText.style.display = 'block';
            iconInput.value = '';
        }
    }
    
    // Initialize - hide SVG initially
    previewSvg.style.display = 'none';
    
    function updateLabelField(platform) {
        if (platform && platform !== '' && platform !== 'other') {
            const currentLabel = labelInput.value.trim();
            const platformName = platformNames[platform];
            
            const isAutoFilled = Object.values(platformNames).some(name => 
                currentLabel === name || currentLabel.toLowerCase() === name.toLowerCase()
            );
            
            if (!currentLabel || isAutoFilled) {
                labelInput.value = platformName;
            }
        }
    }
    
    // Handle platform change
    platformSelect.addEventListener('change', function() {
        const selectedPlatform = this.value;
        updateIconPreview(selectedPlatform);
        updateLabelField(selectedPlatform);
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
        // If there's an existing icon, show it
        previewSvg.innerHTML = existingIcon;
        previewSvg.style.display = 'inline-block';
        noIconText.style.display = 'none';
    }
});
</script>
@endpush
@endsection

