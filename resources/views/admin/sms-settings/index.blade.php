@extends('layouts.admin')

@section('title', 'SMS Settings')

@section('content')
@php
    $templateKeys = [
        'sms_template_registration',
        'sms_template_password_reset',
        'sms_template_admin_password',
        'sms_template_course',
        'sms_template_soft_downloadable',
        'sms_template_soft_non_downloadable',
        'sms_template_print',
        'sms_template_video',
        'sms_template_order',
    ];
    $templates = [];
    foreach ($templateKeys as $key) {
        $templates[$key] = old($key, $settings[$key] ?? ($defaultTemplates[$key] ?? ''));
    }
@endphp

<div class="container-fluid">
    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">SMS Settings</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                        <li class="breadcrumb-item"><a href="javascript: void(0);">Settings</a></li>
                        <li class="breadcrumb-item active">SMS Settings</li>
                    </ol>
                </div>
            </div>
            <p class="text-muted">Configure SMS gateway settings and editable message templates for customer notifications.</p>
        </div>
    </div>
    <!-- end page title -->

    @if(session('success'))
        <div class="row">
            <div class="col-12">
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="ri-check-line me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            </div>
        </div>
    @endif

    @if($errors->any())
        <div class="row">
            <div class="col-12">
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="ri-error-warning-line me-2"></i>
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            </div>
        </div>
    @endif

    <form action="{{ route('admin.sms-settings.update') }}" method="POST">
        @csrf
        @method('PUT')

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title mb-0">SMS Gateway Configuration</h4>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <!-- Enable/Disable SMS -->
                            <div class="col-md-12 mb-4">
                                <div class="form-check form-switch form-switch-lg">
                                    <input type="hidden" name="sms_enabled" value="0">
                                    <input
                                        class="form-check-input"
                                        type="checkbox"
                                        id="sms_enabled"
                                        name="sms_enabled"
                                        value="1"
                                        {{ old('sms_enabled', $settings['sms_enabled'] ?? '0') == '1' ? 'checked' : '' }}
                                    >
                                    <label class="form-check-label" for="sms_enabled">
                                        <strong>Enable SMS Notifications</strong>
                                    </label>
                                    <small class="form-text text-muted d-block mt-1">
                                        <i class="ri-information-line"></i> Toggle to enable or disable SMS notifications. When disabled, SMS will be logged only.
                                    </small>
                                </div>
                            </div>

                            <!-- SMS Gateway Selection -->
                            <div class="col-md-12 mb-3">
                                <label for="sms_gateway" class="form-label">
                                    SMS Gateway <span class="text-danger">*</span>
                                </label>
                                <select
                                    id="sms_gateway"
                                    name="sms_gateway"
                                    class="form-select"
                                    onchange="toggleGatewayFields()"
                                >
                                    <option value="log" {{ old('sms_gateway', $settings['sms_gateway'] ?? 'log') == 'log' ? 'selected' : '' }}>Log Only (Development)</option>
                                    <option value="custom" {{ old('sms_gateway', $settings['sms_gateway'] ?? 'log') == 'custom' ? 'selected' : '' }}>Custom API</option>
                                    <option value="twilio" {{ old('sms_gateway', $settings['sms_gateway'] ?? 'log') == 'twilio' ? 'selected' : '' }}>Twilio</option>
                                    <option value="nexmo" {{ old('sms_gateway', $settings['sms_gateway'] ?? 'log') == 'nexmo' ? 'selected' : '' }}>Nexmo/Vonage</option>
                                </select>
                                <small class="form-text text-muted d-block mt-1">
                                    <i class="ri-information-line"></i> Select the SMS gateway provider to use for sending SMS.
                                </small>
                                @error('sms_gateway')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Custom SMS API Settings -->
                            <div id="custom_gateway_fields" class="gateway-fields" style="display: {{ old('sms_gateway', $settings['sms_gateway'] ?? 'log') == 'custom' ? 'block' : 'none' }};">
                                <div class="col-md-12 mb-3">
                                    <h5 class="mb-3">Custom SMS API Configuration</h5>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="sms_api_url" class="form-label">
                                        API URL <span class="text-danger">*</span>
                                    </label>
                                    <input
                                        id="sms_api_url"
                                        name="sms_api_url"
                                        type="text"
                                        maxlength="500"
                                        class="form-control"
                                        placeholder="http://45.120.38.242/api/sendsms"
                                        value="{{ old('sms_api_url', $settings['sms_api_url'] ?? 'http://45.120.38.242/api/sendsms') }}"
                                    />
                                    <small class="form-text text-muted d-block mt-1">
                                        <i class="ri-information-line"></i> The API endpoint URL for sending SMS.
                                    </small>
                                    @error('sms_api_url')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="sms_api_key" class="form-label">
                                        API Key <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <input
                                            id="sms_api_key"
                                            name="sms_api_key"
                                            type="password"
                                            maxlength="255"
                                            class="form-control"
                                            placeholder="Enter your API key"
                                            value="{{ old('sms_api_key', $settings['sms_api_key'] ?? '') }}"
                                        />
                                        <button
                                            class="btn btn-outline-secondary"
                                            type="button"
                                            onclick="togglePasswordVisibility('sms_api_key')"
                                        >
                                            <i class="ri-eye-line" id="sms_api_key_icon"></i>
                                        </button>
                                    </div>
                                    <small class="form-text text-muted d-block mt-1">
                                        <i class="ri-information-line"></i> Your SMS API key provided by the service provider.
                                    </small>
                                    @error('sms_api_key')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="sms_sender_id" class="form-label">
                                        Sender ID <span class="text-danger">*</span>
                                    </label>
                                    <input
                                        id="sms_sender_id"
                                        name="sms_sender_id"
                                        type="text"
                                        maxlength="255"
                                        class="form-control"
                                        placeholder="Your sender ID"
                                        value="{{ old('sms_sender_id', $settings['sms_sender_id'] ?? '') }}"
                                    />
                                    <small class="form-text text-muted d-block mt-1">
                                        <i class="ri-information-line"></i> The sender ID that will appear in SMS messages.
                                    </small>
                                    @error('sms_sender_id')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="sms_type" class="form-label">
                                        SMS Type <span class="text-danger">*</span>
                                    </label>
                                    <select
                                        id="sms_type"
                                        name="sms_type"
                                        class="form-select"
                                    >
                                        <option value="text" {{ old('sms_type', $settings['sms_type'] ?? 'text') == 'text' ? 'selected' : '' }}>Text</option>
                                        <option value="unicode" {{ old('sms_type', $settings['sms_type'] ?? 'text') == 'unicode' ? 'selected' : '' }}>Unicode</option>
                                    </select>
                                    <small class="form-text text-muted d-block mt-1">
                                        <i class="ri-information-line"></i> Select 'text' for English messages, 'unicode' for messages with special characters or Bengali text.
                                    </small>
                                    @error('sms_type')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Twilio Settings -->
                            <div id="twilio_gateway_fields" class="gateway-fields" style="display: {{ old('sms_gateway', $settings['sms_gateway'] ?? 'log') == 'twilio' ? 'block' : 'none' }};">
                                <div class="col-md-12 mb-3">
                                    <h5 class="mb-3">Twilio Configuration</h5>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label for="twilio_account_sid" class="form-label">Account SID</label>
                                    <input type="text" class="form-control" id="twilio_account_sid" name="twilio_account_sid" value="{{ old('twilio_account_sid', $settings['twilio_account_sid'] ?? '') }}">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label for="twilio_auth_token" class="form-label">Auth Token</label>
                                    <input type="password" class="form-control" id="twilio_auth_token" name="twilio_auth_token" value="{{ old('twilio_auth_token', $settings['twilio_auth_token'] ?? '') }}">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label for="twilio_from_number" class="form-label">From Number</label>
                                    <input type="text" class="form-control" id="twilio_from_number" name="twilio_from_number" value="{{ old('twilio_from_number', $settings['twilio_from_number'] ?? '') }}">
                                </div>
                            </div>

                            <!-- Nexmo Settings -->
                            <div id="nexmo_gateway_fields" class="gateway-fields" style="display: {{ old('sms_gateway', $settings['sms_gateway'] ?? 'log') == 'nexmo' ? 'block' : 'none' }};">
                                <div class="col-md-12 mb-3">
                                    <h5 class="mb-3">Nexmo/Vonage Configuration</h5>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label for="nexmo_api_key" class="form-label">API Key</label>
                                    <input type="text" class="form-control" id="nexmo_api_key" name="nexmo_api_key" value="{{ old('nexmo_api_key', $settings['nexmo_api_key'] ?? '') }}">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label for="nexmo_api_secret" class="form-label">API Secret</label>
                                    <input type="password" class="form-control" id="nexmo_api_secret" name="nexmo_api_secret" value="{{ old('nexmo_api_secret', $settings['nexmo_api_secret'] ?? '') }}">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label for="nexmo_from_number" class="form-label">From Number</label>
                                    <input type="text" class="form-control" id="nexmo_from_number" name="nexmo_from_number" value="{{ old('nexmo_from_number', $settings['nexmo_from_number'] ?? '') }}">
                                </div>
                            </div>
                        </div>

                        <div class="alert alert-info mt-4 mb-0">
                            <h5 class="alert-heading"><i class="ri-information-line me-2"></i>Important Information</h5>
                            <ul class="mb-0">
                                <li>SMS will be sent to customers after successful course purchase with their login credentials and course details.</li>
                                <li>Make sure to test SMS functionality after configuration.</li>
                                <li>Keep your API credentials secure and never share them publicly.</li>
                                <li>When SMS is disabled, messages will be logged only for testing purposes.</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title mb-0">SMS Message Templates</h4>
                    </div>
                    <div class="card-body">
                        <p class="text-muted mb-4">
                            Edit the SMS body for each event. Use placeholders in curly braces (for example <code>{password}</code>).
                            Empty label lines such as <code>ID: </code> or <code>Password: </code> are removed automatically when the value is blank.
                            Mixed orders send <strong>one SMS per product kind</strong> present in the purchase.
                        </p>

                        <div class="mb-4">
                            <label for="sms_template_registration" class="form-label fw-semibold">Registration Password SMS</label>
                            <textarea
                                id="sms_template_registration"
                                name="sms_template_registration"
                                rows="4"
                                maxlength="2000"
                                class="form-control font-monospace"
                            >{{ $templates['sms_template_registration'] }}</textarea>
                            <div class="form-text mt-2">
                                <strong>How to make this dynamic:</strong> use
                                <code>{password}</code>, <code>{phone}</code>, <code>{cell}</code>, <code>{website}</code>.
                                <br>
                                <strong>When it fires:</strong> phone-only registration (no email), non-enroll flow.
                            </div>
                            @error('sms_template_registration')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="sms_template_password_reset" class="form-label fw-semibold">Password Reset OTP SMS</label>
                            <textarea
                                id="sms_template_password_reset"
                                name="sms_template_password_reset"
                                rows="5"
                                maxlength="2000"
                                class="form-control font-monospace"
                            >{{ $templates['sms_template_password_reset'] }}</textarea>
                            <div class="form-text mt-2">
                                <strong>How to make this dynamic:</strong> use
                                <code>{otp}</code>, <code>{cell}</code>, <code>{website}</code>.
                                <br>
                                <strong>When it fires:</strong> user requests a password-reset OTP.
                            </div>
                            @error('sms_template_password_reset')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="sms_template_admin_password" class="form-label fw-semibold">Admin Password Update SMS</label>
                            <textarea
                                id="sms_template_admin_password"
                                name="sms_template_admin_password"
                                rows="6"
                                maxlength="2000"
                                class="form-control font-monospace"
                            >{{ $templates['sms_template_admin_password'] }}</textarea>
                            <div class="form-text mt-2">
                                <strong>How to make this dynamic:</strong> use
                                <code>{id}</code>, <code>{password}</code>, <code>{cell}</code>, <code>{website}</code>.
                                <br>
                                <strong>When it fires:</strong> admin updates a student password with “Send SMS” checked.
                            </div>
                            @error('sms_template_admin_password')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>

                        <hr class="my-4">
                        <h5 class="mb-3">Product / Order Templates</h5>
                        <p class="text-muted small mb-4">
                            Shared placeholders:
                            <code>{payment_line}</code>, <code>{mode}</code>, <code>{amount}</code>, <code>{cod_due}</code>,
                            <code>{id}</code>, <code>{password}</code>, <code>{name}</code>,
                            <code>{items_short}</code>, <code>{items_count}</code>,
                            <code>{cell}</code>, <code>{website}</code>.
                            Video template also supports <code>{video_link}</code> / <code>{drive_link}</code>.
                            <code>{items_short}</code> uses the same courier-slip short naming (<code>generateSubjectShortName</code>).
                        </p>

                        <div class="mb-4">
                            <label for="sms_template_course" class="form-label fw-semibold">Course / Admission SMS</label>
                            <textarea
                                id="sms_template_course"
                                name="sms_template_course"
                                rows="8"
                                maxlength="2000"
                                class="form-control font-monospace"
                            >{{ $templates['sms_template_course'] }}</textarea>
                            <div class="form-text mt-2">
                                <strong>How to make this dynamic:</strong> include <code>{items_short}</code> for course short names;
                                use <code>ID: {id}</code> / <code>Password: {password}</code> for login credentials.
                                <br>
                                <strong>When it fires:</strong> course purchase / admin custom admission (and the course part of mixed orders).
                            </div>
                            @error('sms_template_course')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="sms_template_soft_downloadable" class="form-label fw-semibold">Soft Copy (Downloadable) SMS</label>
                            <textarea
                                id="sms_template_soft_downloadable"
                                name="sms_template_soft_downloadable"
                                rows="8"
                                maxlength="2000"
                                class="form-control font-monospace"
                            >{{ $templates['sms_template_soft_downloadable'] }}</textarea>
                            <div class="form-text mt-2">
                                <strong>How to make this dynamic:</strong> use <code>{items_short}</code> for book short names;
                                credentials via <code>{id}</code> / <code>{password}</code>.
                                <br>
                                <strong>When it fires:</strong> soft-copy handnote/book items whose live version has download enabled.
                            </div>
                            @error('sms_template_soft_downloadable')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="sms_template_soft_non_downloadable" class="form-label fw-semibold">Soft Copy (Non-Downloadable) SMS</label>
                            <textarea
                                id="sms_template_soft_non_downloadable"
                                name="sms_template_soft_non_downloadable"
                                rows="8"
                                maxlength="2000"
                                class="form-control font-monospace"
                            >{{ $templates['sms_template_soft_non_downloadable'] }}</textarea>
                            <div class="form-text mt-2">
                                <strong>How to make this dynamic:</strong> use <code>{items_short}</code> for book short names;
                                credentials via <code>{id}</code> / <code>{password}</code>.
                                <br>
                                <strong>When it fires:</strong> soft-copy handnote/book items that are view-only (download disabled).
                            </div>
                            @error('sms_template_soft_non_downloadable')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="sms_template_print" class="form-label fw-semibold">Print Copy SMS</label>
                            <textarea
                                id="sms_template_print"
                                name="sms_template_print"
                                rows="8"
                                maxlength="2000"
                                class="form-control font-monospace"
                            >{{ $templates['sms_template_print'] }}</textarea>
                            <div class="form-text mt-2">
                                <strong>How to make this dynamic:</strong> use <code>{items_short}</code> for book short names and <code>{payment_line}</code> for amount/COD.
                                Login credentials are not included for print-only SMS.
                                <br>
                                <strong>When it fires:</strong> print-copy handnote/book purchases (and the print part of mixed orders).
                            </div>
                            @error('sms_template_print')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="sms_template_video" class="form-label fw-semibold">Video Lecture SMS</label>
                            <textarea
                                id="sms_template_video"
                                name="sms_template_video"
                                rows="8"
                                maxlength="2000"
                                class="form-control font-monospace"
                            >{{ $templates['sms_template_video'] }}</textarea>
                            <div class="form-text mt-2">
                                <strong>How to make this dynamic:</strong> use <code>{items_short}</code> for lecture short names;
                                <code>{video_link}</code> (or <code>{drive_link}</code>) for the Drive/video URL from the purchased version;
                                credentials via <code>{id}</code> / <code>{password}</code>.
                                Multiple links are listed on separate lines. Empty <code>Link: </code> lines are removed automatically.
                                <br>
                                <strong>When it fires:</strong> video lecture purchases / admin custom video orders.
                            </div>
                            @error('sms_template_video')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="sms_template_order" class="form-label fw-semibold">Fallback Order SMS (legacy / unknown)</label>
                            <textarea
                                id="sms_template_order"
                                name="sms_template_order"
                                rows="6"
                                maxlength="2000"
                                class="form-control font-monospace"
                            >{{ $templates['sms_template_order'] }}</textarea>
                            <div class="form-text mt-2">
                                <strong>When it fires:</strong> only as a fallback for unrecognized product kinds. Prefer the product templates above.
                            </div>
                            @error('sms_template_order')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mt-4 pt-3 border-top">
                            <button type="submit" class="btn btn-primary">
                                <i class="ri-save-line me-1"></i> Update Settings
                            </button>
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
                                <i class="ri-close-line me-1"></i> Cancel
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

@push('scripts')
<script>
function togglePasswordVisibility(inputId) {
    const input = document.getElementById(inputId);
    const icon = document.getElementById(inputId + '_icon');

    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.remove('ri-eye-line');
        icon.classList.add('ri-eye-off-line');
    } else {
        input.type = 'password';
        icon.classList.remove('ri-eye-off-line');
        icon.classList.add('ri-eye-line');
    }
}

function toggleGatewayFields() {
    const gateway = document.getElementById('sms_gateway').value;

    document.querySelectorAll('.gateway-fields').forEach(field => {
        field.style.display = 'none';
    });

    if (gateway === 'custom') {
        document.getElementById('custom_gateway_fields').style.display = 'block';
    } else if (gateway === 'twilio') {
        document.getElementById('twilio_gateway_fields').style.display = 'block';
    } else if (gateway === 'nexmo') {
        document.getElementById('nexmo_gateway_fields').style.display = 'block';
    }
}
</script>
@endpush
@endsection
