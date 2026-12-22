@extends('layouts.admin')

@section('title', 'Site Settings')

@section('content')
<div class="container-fluid">
    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Site Settings</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                        <li class="breadcrumb-item"><a href="javascript: void(0);">Settings</a></li>
                        <li class="breadcrumb-item active">Site Settings</li>
                    </ol>
                </div>
            </div>
            <p class="text-muted">Manage contact information displayed in the top address bar of your website.</p>
        </div>
    </div>
    <!-- end page title -->

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">Contact Information</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.site-settings.update') }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <!-- Address -->
                            <div class="col-md-12 mb-3">
                                <label for="address" class="form-label">
                                    Address
                                </label>
                                <textarea
                                    id="address"
                                    name="address"
                                    rows="2"
                                    class="form-control"
                                    placeholder="e.g., 123 Financial Street, Banking District"
                                >{{ old('address', $settings['address'] ?? '') }}</textarea>
                                <small class="form-text text-muted d-block mt-1">
                                    <i class="ri-information-line"></i> This will be displayed in the top address bar.
                                </small>
                                @error('address')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Phone -->
                            <div class="col-md-6 mb-3">
                                <label for="phone" class="form-label">
                                    Phone Number 1
                                </label>
                                <input
                                    id="phone"
                                    name="phone"
                                    type="text"
                                    maxlength="255"
                                    class="form-control"
                                    placeholder="e.g., +1 (555) 123-4567"
                                    value="{{ old('phone', $settings['phone'] ?? '') }}"
                                />
                                <small class="form-text text-muted d-block mt-1">
                                    <i class="ri-information-line"></i> This will be displayed in the top address bar.
                                </small>
                                @error('phone')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Phone 2 -->
                            <div class="col-md-6 mb-3">
                                <label for="phone_2" class="form-label">
                                    Phone Number 2
                                </label>
                                <input
                                    id="phone_2"
                                    name="phone_2"
                                    type="text"
                                    maxlength="255"
                                    class="form-control"
                                    placeholder="e.g., +1 (555) 987-6543"
                                    value="{{ old('phone_2', $settings['phone_2'] ?? '') }}"
                                />
                                <small class="form-text text-muted d-block mt-1">
                                    <i class="ri-information-line"></i> This will be displayed in the top address bar.
                                </small>
                                @error('phone_2')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Email -->
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">
                                    Email Address
                                </label>
                                <input
                                    id="email"
                                    name="email"
                                    type="email"
                                    maxlength="255"
                                    class="form-control"
                                    placeholder="e.g., info@bankingcoaching.com"
                                    value="{{ old('email', $settings['email'] ?? '') }}"
                                />
                                <small class="form-text text-muted d-block mt-1">
                                    <i class="ri-information-line"></i> This will be displayed in the top address bar.
                                </small>
                                @error('email')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mt-4 pt-3 border-top">
                            <button type="submit" class="btn btn-primary">
                                <i class="ri-save-line me-1"></i> Update Settings
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer Settings -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">Footer Settings</h4>
                    <p class="text-muted mb-0">Manage footer content including site name, tagline, and description.</p>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.site-settings.update') }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <!-- Site Name -->
                            <div class="col-md-6 mb-3">
                                <label for="site_name" class="form-label">
                                    Site Name
                                </label>
                                <input
                                    id="site_name"
                                    name="site_name"
                                    type="text"
                                    maxlength="255"
                                    class="form-control"
                                    placeholder="e.g., BankingCoaching"
                                    value="{{ old('site_name', $settings['site_name'] ?? '') }}"
                                />
                                <small class="form-text text-muted d-block mt-1">
                                    <i class="ri-information-line"></i> This will be displayed in the footer and copyright text.
                                </small>
                                @error('site_name')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Site Tagline -->
                            <div class="col-md-6 mb-3">
                                <label for="site_tagline" class="form-label">
                                    Site Tagline
                                </label>
                                <input
                                    id="site_tagline"
                                    name="site_tagline"
                                    type="text"
                                    maxlength="255"
                                    class="form-control"
                                    placeholder="e.g., Financial Excellence"
                                    value="{{ old('site_tagline', $settings['site_tagline'] ?? '') }}"
                                />
                                <small class="form-text text-muted d-block mt-1">
                                    <i class="ri-information-line"></i> A short tagline displayed below the site name in the footer.
                                </small>
                                @error('site_tagline')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Footer Description -->
                            <div class="col-md-12 mb-3">
                                <label for="footer_description" class="form-label">
                                    Footer Description
                                </label>
                                <textarea
                                    id="footer_description"
                                    name="footer_description"
                                    rows="4"
                                    maxlength="1000"
                                    class="form-control"
                                    placeholder="e.g., Empowering banking professionals with world-class education and training. Join thousands of students advancing their careers."
                                >{{ old('footer_description', $settings['footer_description'] ?? '') }}</textarea>
                                <small class="form-text text-muted d-block mt-1">
                                    <i class="ri-information-line"></i> This description will be displayed in the footer below the logo. Maximum 1000 characters.
                                </small>
                                @error('footer_description')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Trade License Number -->
                            <div class="col-md-12 mb-3">
                                <label for="trade_license_number" class="form-label">
                                    Trade License Number
                                </label>
                                <input
                                    id="trade_license_number"
                                    name="trade_license_number"
                                    type="text"
                                    maxlength="255"
                                    class="form-control"
                                    placeholder="e.g., TRAD/DSCC/123456/2024"
                                    value="{{ old('trade_license_number', $settings['trade_license_number'] ?? '') }}"
                                />
                                <small class="form-text text-muted d-block mt-1">
                                    <i class="ri-information-line"></i> This will be displayed below the footer description in the footer.
                                </small>
                                @error('trade_license_number')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- DBID -->
                            <div class="col-md-12 mb-3">
                                <label for="dbid" class="form-label">
                                    DBID (Digital Business ID)
                                </label>
                                <input
                                    id="dbid"
                                    name="dbid"
                                    type="text"
                                    maxlength="255"
                                    class="form-control"
                                    placeholder="e.g., DBID-123456789"
                                    value="{{ old('dbid', $settings['dbid'] ?? '') }}"
                                />
                                <small class="form-text text-muted d-block mt-1">
                                    <i class="ri-information-line"></i> This will be displayed below the trade license number in the footer.
                                </small>
                                @error('dbid')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Footer Copyright -->
                            <div class="col-md-12 mb-3">
                                <label for="footer_copyright" class="form-label">
                                    Footer Copyright Text
                                </label>
                                <input
                                    id="footer_copyright"
                                    name="footer_copyright"
                                    type="text"
                                    maxlength="255"
                                    class="form-control"
                                    placeholder="e.g., BankingCoaching. All rights reserved."
                                    value="{{ old('footer_copyright', $settings['footer_copyright'] ?? '') }}"
                                />
                                <small class="form-text text-muted d-block mt-1">
                                    <i class="ri-information-line"></i> Text displayed after the copyright symbol and year. The format will be: "© {current year} {your text}". Leave empty to use default: "{site_name}. All rights reserved."
                                </small>
                                @error('footer_copyright')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Footer Contact Information -->
                        <div class="mt-4 pt-3 border-top">
                            <h5 class="mb-3">Footer Contact Information</h5>
                            <p class="text-muted mb-3">These contact details will be displayed in the footer. Leave empty to hide them.</p>
                            <div class="row">
                                <!-- Footer Phone -->
                                <div class="col-md-4 mb-3">
                                    <label for="footer_phone" class="form-label">
                                        Footer Phone Number
                                    </label>
                                    <input
                                        id="footer_phone"
                                        name="footer_phone"
                                        type="text"
                                        maxlength="255"
                                        class="form-control"
                                        placeholder="e.g., +1 (555) 123-4567"
                                        value="{{ old('footer_phone', $settings['footer_phone'] ?? '') }}"
                                    />
                                    <small class="form-text text-muted d-block mt-1">
                                        <i class="ri-information-line"></i> Phone number displayed in footer contact section.
                                    </small>
                                    @error('footer_phone')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Footer Email -->
                                <div class="col-md-4 mb-3">
                                    <label for="footer_email" class="form-label">
                                        Footer Email Address
                                    </label>
                                    <input
                                        id="footer_email"
                                        name="footer_email"
                                        type="email"
                                        maxlength="255"
                                        class="form-control"
                                        placeholder="e.g., info@bankingcoaching.com"
                                        value="{{ old('footer_email', $settings['footer_email'] ?? '') }}"
                                    />
                                    <small class="form-text text-muted d-block mt-1">
                                        <i class="ri-information-line"></i> Email address displayed in footer contact section.
                                    </small>
                                    @error('footer_email')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Footer Address -->
                                <div class="col-md-4 mb-3">
                                    <label for="footer_address" class="form-label">
                                        Footer Address
                                    </label>
                                    <textarea
                                        id="footer_address"
                                        name="footer_address"
                                        rows="3"
                                        maxlength="500"
                                        class="form-control"
                                        placeholder="e.g., 123 Financial Street, Banking District"
                                    >{{ old('footer_address', $settings['footer_address'] ?? '') }}</textarea>
                                    <small class="form-text text-muted d-block mt-1">
                                        <i class="ri-information-line"></i> Address displayed in footer contact section.
                                    </small>
                                    @error('footer_address')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mt-4 pt-3 border-top">
                            <button type="submit" class="btn btn-primary">
                                <i class="ri-save-line me-1"></i> Update Footer Settings
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Address Bar Customization -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">Address Bar Customization</h4>
                    <p class="text-muted mb-0">Customize the appearance of the top address bar including background colors, entry styles, and animations.</p>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.site-settings.update') }}" method="POST" id="addressBarCustomizationForm">
                        @csrf
                        @method('PUT')
                        
                        <!-- Address Bar Background -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h5 class="mb-3">Address Bar Background</h5>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="address_bar_background" class="form-label">Background Color</label>
                                        <div class="input-group">
                                            <input
                                                type="color"
                                                id="address_bar_background"
                                                name="address_bar_background"
                                                class="form-control form-control-color"
                                                value="{{ old('address_bar_background', $settings['address_bar_background'] ?? '#111212') }}"
                                                title="Choose background color"
                                            />
                                            <input
                                                type="text"
                                                class="form-control"
                                                value="{{ old('address_bar_background', $settings['address_bar_background'] ?? '#111212') }}"
                                                id="address_bar_background_text"
                                                placeholder="#111212"
                                            />
                                        </div>
                                        <small class="form-text text-muted">Set the background color for the entire address bar</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Font Size -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h5 class="mb-3">Font Size</h5>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="address_bar_font_size" class="form-label">Font Size (px)</label>
                                        <input
                                            type="number"
                                            id="address_bar_font_size"
                                            name="address_bar_font_size"
                                            class="form-control"
                                            min="10"
                                            max="24"
                                            value="{{ old('address_bar_font_size', $settings['address_bar_font_size'] ?? '14') }}"
                                        />
                                        <small class="form-text text-muted">Font size for all entries in the address bar (10-24px)</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Entry Customization -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h5 class="mb-3">Entry Customization</h5>
                                <p class="text-muted mb-3">Customize individual entries (Facebook, Twitter, Phone, Email, Address)</p>
                                
                                <!-- Facebook -->
                                <div class="card mb-3">
                                    <div class="card-body">
                                        <h6 class="mb-3">Facebook</h6>
                                        <div class="row">
                                            <div class="col-md-4 mb-3">
                                                <label class="form-label">Background Color</label>
                                                <div class="input-group">
                                                    <input
                                                        type="color"
                                                        name="address_bar_entry_facebook_bg"
                                                        class="form-control form-control-color"
                                                        value="{{ old('address_bar_entry_facebook_bg', $settings['address_bar_entry_facebook_bg'] ?? '#000000') }}"
                                                    />
                                                    <input
                                                        type="text"
                                                        class="form-control"
                                                        value="{{ old('address_bar_entry_facebook_bg', $settings['address_bar_entry_facebook_bg'] ?? '') }}"
                                                        placeholder="Leave empty for transparent"
                                                    />
                                                </div>
                                            </div>
                                            <div class="col-md-4 mb-3">
                                                <label class="form-label">Blinking Animation</label>
                                                <div class="form-check form-switch">
                                                    <input
                                                        type="hidden"
                                                        name="address_bar_entry_facebook_blink"
                                                        value="0"
                                                    />
                                                    <input
                                                        type="checkbox"
                                                        name="address_bar_entry_facebook_blink"
                                                        value="1"
                                                        class="form-check-input"
                                                        {{ old('address_bar_entry_facebook_blink', $settings['address_bar_entry_facebook_blink'] ?? '0') === '1' ? 'checked' : '' }}
                                                    />
                                                    <label class="form-check-label">Enable Blinking</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Twitter -->
                                <div class="card mb-3">
                                    <div class="card-body">
                                        <h6 class="mb-3">Twitter</h6>
                                        <div class="row">
                                            <div class="col-md-4 mb-3">
                                                <label class="form-label">Background Color</label>
                                                <div class="input-group">
                                                    <input
                                                        type="color"
                                                        name="address_bar_entry_twitter_bg"
                                                        class="form-control form-control-color"
                                                        value="{{ old('address_bar_entry_twitter_bg', $settings['address_bar_entry_twitter_bg'] ?? '#000000') }}"
                                                    />
                                                    <input
                                                        type="text"
                                                        class="form-control"
                                                        value="{{ old('address_bar_entry_twitter_bg', $settings['address_bar_entry_twitter_bg'] ?? '') }}"
                                                        placeholder="Leave empty for transparent"
                                                    />
                                                </div>
                                            </div>
                                            <div class="col-md-4 mb-3">
                                                <label class="form-label">Blinking Animation</label>
                                                <div class="form-check form-switch">
                                                    <input
                                                        type="hidden"
                                                        name="address_bar_entry_twitter_blink"
                                                        value="0"
                                                    />
                                                    <input
                                                        type="checkbox"
                                                        name="address_bar_entry_twitter_blink"
                                                        value="1"
                                                        class="form-check-input"
                                                        {{ old('address_bar_entry_twitter_blink', $settings['address_bar_entry_twitter_blink'] ?? '0') === '1' ? 'checked' : '' }}
                                                    />
                                                    <label class="form-check-label">Enable Blinking</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Phone -->
                                <div class="card mb-3">
                                    <div class="card-body">
                                        <h6 class="mb-3">Phone Number</h6>
                                        <div class="row">
                                            <div class="col-md-4 mb-3">
                                                <label class="form-label">Background Color</label>
                                                <div class="input-group">
                                                    <input
                                                        type="color"
                                                        name="address_bar_entry_phone_bg"
                                                        class="form-control form-control-color"
                                                        value="{{ old('address_bar_entry_phone_bg', $settings['address_bar_entry_phone_bg'] ?? '#000000') }}"
                                                    />
                                                    <input
                                                        type="text"
                                                        class="form-control"
                                                        value="{{ old('address_bar_entry_phone_bg', $settings['address_bar_entry_phone_bg'] ?? '') }}"
                                                        placeholder="Leave empty for transparent"
                                                    />
                                                </div>
                                            </div>
                                            <div class="col-md-4 mb-3">
                                                <label class="form-label">Blinking Animation</label>
                                                <div class="form-check form-switch">
                                                    <input
                                                        type="hidden"
                                                        name="address_bar_entry_phone_blink"
                                                        value="0"
                                                    />
                                                    <input
                                                        type="checkbox"
                                                        name="address_bar_entry_phone_blink"
                                                        value="1"
                                                        class="form-check-input"
                                                        {{ old('address_bar_entry_phone_blink', $settings['address_bar_entry_phone_blink'] ?? '0') === '1' ? 'checked' : '' }}
                                                    />
                                                    <label class="form-check-label">Enable Blinking</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Email -->
                                <div class="card mb-3">
                                    <div class="card-body">
                                        <h6 class="mb-3">Email</h6>
                                        <div class="row">
                                            <div class="col-md-4 mb-3">
                                                <label class="form-label">Background Color</label>
                                                <div class="input-group">
                                                    <input
                                                        type="color"
                                                        name="address_bar_entry_email_bg"
                                                        class="form-control form-control-color"
                                                        value="{{ old('address_bar_entry_email_bg', $settings['address_bar_entry_email_bg'] ?? '#000000') }}"
                                                    />
                                                    <input
                                                        type="text"
                                                        class="form-control"
                                                        value="{{ old('address_bar_entry_email_bg', $settings['address_bar_entry_email_bg'] ?? '') }}"
                                                        placeholder="Leave empty for transparent"
                                                    />
                                                </div>
                                            </div>
                                            <div class="col-md-4 mb-3">
                                                <label class="form-label">Blinking Animation</label>
                                                <div class="form-check form-switch">
                                                    <input
                                                        type="hidden"
                                                        name="address_bar_entry_email_blink"
                                                        value="0"
                                                    />
                                                    <input
                                                        type="checkbox"
                                                        name="address_bar_entry_email_blink"
                                                        value="1"
                                                        class="form-check-input"
                                                        {{ old('address_bar_entry_email_blink', $settings['address_bar_entry_email_blink'] ?? '0') === '1' ? 'checked' : '' }}
                                                    />
                                                    <label class="form-check-label">Enable Blinking</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Address -->
                                <div class="card mb-3">
                                    <div class="card-body">
                                        <h6 class="mb-3">Address</h6>
                                        <div class="row">
                                            <div class="col-md-4 mb-3">
                                                <label class="form-label">Background Color</label>
                                                <div class="input-group">
                                                    <input
                                                        type="color"
                                                        name="address_bar_entry_address_bg"
                                                        class="form-control form-control-color"
                                                        value="{{ old('address_bar_entry_address_bg', $settings['address_bar_entry_address_bg'] ?? '#000000') }}"
                                                    />
                                                    <input
                                                        type="text"
                                                        class="form-control"
                                                        value="{{ old('address_bar_entry_address_bg', $settings['address_bar_entry_address_bg'] ?? '') }}"
                                                        placeholder="Leave empty for transparent"
                                                    />
                                                </div>
                                            </div>
                                            <div class="col-md-4 mb-3">
                                                <label class="form-label">Blinking Animation</label>
                                                <div class="form-check form-switch">
                                                    <input
                                                        type="hidden"
                                                        name="address_bar_entry_address_blink"
                                                        value="0"
                                                    />
                                                    <input
                                                        type="checkbox"
                                                        name="address_bar_entry_address_blink"
                                                        value="1"
                                                        class="form-check-input"
                                                        {{ old('address_bar_entry_address_blink', $settings['address_bar_entry_address_blink'] ?? '0') === '1' ? 'checked' : '' }}
                                                    />
                                                    <label class="form-check-label">Enable Blinking</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- LinkedIn -->
                                <div class="card mb-3">
                                    <div class="card-body">
                                        <h6 class="mb-3">LinkedIn</h6>
                                        <div class="row">
                                            <div class="col-md-4 mb-3">
                                                <label class="form-label">Background Color</label>
                                                <div class="input-group">
                                                    <input
                                                        type="color"
                                                        name="address_bar_entry_linkedin_bg"
                                                        class="form-control form-control-color"
                                                        value="{{ old('address_bar_entry_linkedin_bg', $settings['address_bar_entry_linkedin_bg'] ?? '#000000') }}"
                                                    />
                                                    <input
                                                        type="text"
                                                        class="form-control"
                                                        value="{{ old('address_bar_entry_linkedin_bg', $settings['address_bar_entry_linkedin_bg'] ?? '') }}"
                                                        placeholder="Leave empty for transparent"
                                                    />
                                                </div>
                                            </div>
                                            <div class="col-md-4 mb-3">
                                                <label class="form-label">Blinking Animation</label>
                                                <div class="form-check form-switch">
                                                    <input
                                                        type="hidden"
                                                        name="address_bar_entry_linkedin_blink"
                                                        value="0"
                                                    />
                                                    <input
                                                        type="checkbox"
                                                        name="address_bar_entry_linkedin_blink"
                                                        value="1"
                                                        class="form-check-input"
                                                        {{ old('address_bar_entry_linkedin_blink', $settings['address_bar_entry_linkedin_blink'] ?? '0') === '1' ? 'checked' : '' }}
                                                    />
                                                    <label class="form-check-label">Enable Blinking</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Instagram -->
                                <div class="card mb-3">
                                    <div class="card-body">
                                        <h6 class="mb-3">Instagram</h6>
                                        <div class="row">
                                            <div class="col-md-4 mb-3">
                                                <label class="form-label">Background Color</label>
                                                <div class="input-group">
                                                    <input
                                                        type="color"
                                                        name="address_bar_entry_instagram_bg"
                                                        class="form-control form-control-color"
                                                        value="{{ old('address_bar_entry_instagram_bg', $settings['address_bar_entry_instagram_bg'] ?? '#000000') }}"
                                                    />
                                                    <input
                                                        type="text"
                                                        class="form-control"
                                                        value="{{ old('address_bar_entry_instagram_bg', $settings['address_bar_entry_instagram_bg'] ?? '') }}"
                                                        placeholder="Leave empty for transparent"
                                                    />
                                                </div>
                                            </div>
                                            <div class="col-md-4 mb-3">
                                                <label class="form-label">Blinking Animation</label>
                                                <div class="form-check form-switch">
                                                    <input
                                                        type="hidden"
                                                        name="address_bar_entry_instagram_blink"
                                                        value="0"
                                                    />
                                                    <input
                                                        type="checkbox"
                                                        name="address_bar_entry_instagram_blink"
                                                        value="1"
                                                        class="form-check-input"
                                                        {{ old('address_bar_entry_instagram_blink', $settings['address_bar_entry_instagram_blink'] ?? '0') === '1' ? 'checked' : '' }}
                                                    />
                                                    <label class="form-check-label">Enable Blinking</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- YouTube -->
                                <div class="card mb-3">
                                    <div class="card-body">
                                        <h6 class="mb-3">YouTube</h6>
                                        <div class="row">
                                            <div class="col-md-4 mb-3">
                                                <label class="form-label">Background Color</label>
                                                <div class="input-group">
                                                    <input
                                                        type="color"
                                                        name="address_bar_entry_youtube_bg"
                                                        class="form-control form-control-color"
                                                        value="{{ old('address_bar_entry_youtube_bg', $settings['address_bar_entry_youtube_bg'] ?? '#000000') }}"
                                                    />
                                                    <input
                                                        type="text"
                                                        class="form-control"
                                                        value="{{ old('address_bar_entry_youtube_bg', $settings['address_bar_entry_youtube_bg'] ?? '') }}"
                                                        placeholder="Leave empty for transparent"
                                                    />
                                                </div>
                                            </div>
                                            <div class="col-md-4 mb-3">
                                                <label class="form-label">Blinking Animation</label>
                                                <div class="form-check form-switch">
                                                    <input
                                                        type="hidden"
                                                        name="address_bar_entry_youtube_blink"
                                                        value="0"
                                                    />
                                                    <input
                                                        type="checkbox"
                                                        name="address_bar_entry_youtube_blink"
                                                        value="1"
                                                        class="form-check-input"
                                                        {{ old('address_bar_entry_youtube_blink', $settings['address_bar_entry_youtube_blink'] ?? '0') === '1' ? 'checked' : '' }}
                                                    />
                                                    <label class="form-check-label">Enable Blinking</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Pinterest -->
                                <div class="card mb-3">
                                    <div class="card-body">
                                        <h6 class="mb-3">Pinterest</h6>
                                        <div class="row">
                                            <div class="col-md-4 mb-3">
                                                <label class="form-label">Background Color</label>
                                                <div class="input-group">
                                                    <input
                                                        type="color"
                                                        name="address_bar_entry_pinterest_bg"
                                                        class="form-control form-control-color"
                                                        value="{{ old('address_bar_entry_pinterest_bg', $settings['address_bar_entry_pinterest_bg'] ?? '#000000') }}"
                                                    />
                                                    <input
                                                        type="text"
                                                        class="form-control"
                                                        value="{{ old('address_bar_entry_pinterest_bg', $settings['address_bar_entry_pinterest_bg'] ?? '') }}"
                                                        placeholder="Leave empty for transparent"
                                                    />
                                                </div>
                                            </div>
                                            <div class="col-md-4 mb-3">
                                                <label class="form-label">Blinking Animation</label>
                                                <div class="form-check form-switch">
                                                    <input
                                                        type="hidden"
                                                        name="address_bar_entry_pinterest_blink"
                                                        value="0"
                                                    />
                                                    <input
                                                        type="checkbox"
                                                        name="address_bar_entry_pinterest_blink"
                                                        value="1"
                                                        class="form-check-input"
                                                        {{ old('address_bar_entry_pinterest_blink', $settings['address_bar_entry_pinterest_blink'] ?? '0') === '1' ? 'checked' : '' }}
                                                    />
                                                    <label class="form-check-label">Enable Blinking</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Other Social Media (for any other platforms) -->
                                <div class="card mb-3">
                                    <div class="card-body">
                                        <h6 class="mb-3">Other Social Media (for any other platforms not listed above)</h6>
                                        <div class="row">
                                            <div class="col-md-4 mb-3">
                                                <label class="form-label">Background Color</label>
                                                <div class="input-group">
                                                    <input
                                                        type="color"
                                                        name="address_bar_entry_social_bg"
                                                        class="form-control form-control-color"
                                                        value="{{ old('address_bar_entry_social_bg', $settings['address_bar_entry_social_bg'] ?? '#000000') }}"
                                                    />
                                                    <input
                                                        type="text"
                                                        class="form-control"
                                                        value="{{ old('address_bar_entry_social_bg', $settings['address_bar_entry_social_bg'] ?? '') }}"
                                                        placeholder="Leave empty for transparent"
                                                    />
                                                </div>
                                            </div>
                                            <div class="col-md-4 mb-3">
                                                <label class="form-label">Blinking Animation</label>
                                                <div class="form-check form-switch">
                                                    <input
                                                        type="hidden"
                                                        name="address_bar_entry_social_blink"
                                                        value="0"
                                                    />
                                                    <input
                                                        type="checkbox"
                                                        name="address_bar_entry_social_blink"
                                                        value="1"
                                                        class="form-check-input"
                                                        {{ old('address_bar_entry_social_blink', $settings['address_bar_entry_social_blink'] ?? '0') === '1' ? 'checked' : '' }}
                                                    />
                                                    <label class="form-check-label">Enable Blinking</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4 pt-3 border-top">
                            <button type="submit" class="btn btn-primary">
                                <i class="ri-save-line me-1"></i> Save Customization Settings
                            </button>
                            <button type="button" class="btn btn-outline-secondary" id="restoreDefaultsBtn">
                                <i class="ri-refresh-line me-1"></i> Restore Defaults
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Logo & Favicon Settings -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">Logo & Favicon Settings</h4>
                    <p class="text-muted mb-0">Upload and manage your website logo and favicon. Use the cropper to adjust images to the recommended aspect ratios.</p>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.site-settings.update') }}" method="POST" id="logoFaviconForm" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <!-- Logo (Light) -->
                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-semibold">Logo (Light) - For Light Backgrounds</label>
                                <p class="text-muted small mb-2">
                                    <i class="ri-information-line"></i> Recommended: 3:1 aspect ratio (e.g., 300x100px). Used in admin sidebar and topbar on light backgrounds.
                                </p>
                                <div class="mb-2">
                                    <input type="file" id="logo_input" accept="image/*" class="d-none">
                                    <input type="hidden" id="logo" name="logo" value="{{ old('logo', $settings['logo'] ?? '') }}">
                                    <div id="logo_preview_section" class="{{ isset($settings['logo']) && $settings['logo'] ? 'show' : '' }}" style="display: {{ isset($settings['logo']) && $settings['logo'] ? 'block' : 'none' }};">
                                        <div class="border rounded p-2 mb-2" style="background: #f8f9fa;">
                                            <img id="logo_preview" src="{{ isset($settings['logo']) && $settings['logo'] ? asset('storage/' . $settings['logo']) : '' }}" alt="Logo Preview" style="max-width: 200px; max-height: 100px; object-fit: contain;">
                                        </div>
                                        <div class="d-flex gap-2">
                                            <button type="button" class="btn btn-sm btn-primary" id="logo_change_btn">
                                                <i class="ri-image-edit-line me-1"></i> Change Logo
                                            </button>
                                            <button type="button" class="btn btn-sm btn-danger" id="logo_remove_btn">
                                                <i class="ri-delete-bin-line me-1"></i> Remove
                                            </button>
                                        </div>
                                    </div>
                                    <div id="logo_existing_image" style="display: {{ isset($settings['logo']) && $settings['logo'] ? 'none' : 'block' }};">
                                        <button type="button" class="btn btn-primary" id="logo_upload_btn">
                                            <i class="ri-upload-cloud-line me-1"></i> Upload Logo
                                        </button>
                                        @if(isset($settings['logo']) && $settings['logo'])
                                            <small class="text-muted d-block mt-2">Current: <a href="{{ asset('storage/' . $settings['logo']) }}" target="_blank">View</a></small>
                                        @else
                                            <small class="text-muted d-block mt-2">Default: admin-assets/images/logo.png</small>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <!-- Logo (Dark) -->
                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-semibold">Logo (Dark) - For Dark Backgrounds</label>
                                <p class="text-muted small mb-2">
                                    <i class="ri-information-line"></i> Recommended: 3:1 aspect ratio (e.g., 300x100px). Used in admin sidebar and topbar on dark backgrounds.
                                </p>
                                <div class="mb-2">
                                    <input type="file" id="logo_dark_input" accept="image/*" class="d-none">
                                    <input type="hidden" id="logo_dark" name="logo_dark" value="{{ old('logo_dark', $settings['logo_dark'] ?? '') }}">
                                    <div id="logo_dark_preview_section" class="{{ isset($settings['logo_dark']) && $settings['logo_dark'] ? 'show' : '' }}" style="display: {{ isset($settings['logo_dark']) && $settings['logo_dark'] ? 'block' : 'none' }};">
                                        <div class="border rounded p-2 mb-2" style="background: #1a1a1a;">
                                            <img id="logo_dark_preview" src="{{ isset($settings['logo_dark']) && $settings['logo_dark'] ? asset('storage/' . $settings['logo_dark']) : '' }}" alt="Dark Logo Preview" style="max-width: 200px; max-height: 100px; object-fit: contain;">
                                        </div>
                                        <div class="d-flex gap-2">
                                            <button type="button" class="btn btn-sm btn-primary" id="logo_dark_change_btn">
                                                <i class="ri-image-edit-line me-1"></i> Change Logo
                                            </button>
                                            <button type="button" class="btn btn-sm btn-danger" id="logo_dark_remove_btn">
                                                <i class="ri-delete-bin-line me-1"></i> Remove
                                            </button>
                                        </div>
                                    </div>
                                    <div id="logo_dark_existing_image" style="display: {{ isset($settings['logo_dark']) && $settings['logo_dark'] ? 'none' : 'block' }};">
                                        <button type="button" class="btn btn-primary" id="logo_dark_upload_btn">
                                            <i class="ri-upload-cloud-line me-1"></i> Upload Dark Logo
                                        </button>
                                        @if(isset($settings['logo_dark']) && $settings['logo_dark'])
                                            <small class="text-muted d-block mt-2">Current: <a href="{{ asset('storage/' . $settings['logo_dark']) }}" target="_blank">View</a></small>
                                        @else
                                            <small class="text-muted d-block mt-2">Default: admin-assets/images/logo-dark.png</small>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <!-- Logo (Small) -->
                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-semibold">Logo (Small) - Square Logo</label>
                                <p class="text-muted small mb-2">
                                    <i class="ri-information-line"></i> Recommended: 1:1 aspect ratio (square, e.g., 100x100px). Used in collapsed sidebar and mobile views.
                                </p>
                                <div class="mb-2">
                                    <input type="file" id="logo_sm_input" accept="image/*" class="d-none">
                                    <input type="hidden" id="logo_sm" name="logo_sm" value="{{ old('logo_sm', $settings['logo_sm'] ?? '') }}">
                                    <div id="logo_sm_preview_section" class="{{ isset($settings['logo_sm']) && $settings['logo_sm'] ? 'show' : '' }}" style="display: {{ isset($settings['logo_sm']) && $settings['logo_sm'] ? 'block' : 'none' }};">
                                        <div class="border rounded p-2 mb-2" style="background: #f8f9fa;">
                                            <img id="logo_sm_preview" src="{{ isset($settings['logo_sm']) && $settings['logo_sm'] ? asset('storage/' . $settings['logo_sm']) : '' }}" alt="Small Logo Preview" style="max-width: 100px; max-height: 100px; object-fit: contain;">
                                        </div>
                                        <div class="d-flex gap-2">
                                            <button type="button" class="btn btn-sm btn-primary" id="logo_sm_change_btn">
                                                <i class="ri-image-edit-line me-1"></i> Change Logo
                                            </button>
                                            <button type="button" class="btn btn-sm btn-danger" id="logo_sm_remove_btn">
                                                <i class="ri-delete-bin-line me-1"></i> Remove
                                            </button>
                                        </div>
                                    </div>
                                    <div id="logo_sm_existing_image" style="display: {{ isset($settings['logo_sm']) && $settings['logo_sm'] ? 'none' : 'block' }};">
                                        <button type="button" class="btn btn-primary" id="logo_sm_upload_btn">
                                            <i class="ri-upload-cloud-line me-1"></i> Upload Small Logo
                                        </button>
                                        @if(isset($settings['logo_sm']) && $settings['logo_sm'])
                                            <small class="text-muted d-block mt-2">Current: <a href="{{ asset('storage/' . $settings['logo_sm']) }}" target="_blank">View</a></small>
                                        @else
                                            <small class="text-muted d-block mt-2">Default: admin-assets/images/logo-sm.png</small>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <!-- Favicon -->
                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-semibold">Favicon</label>
                                <p class="text-muted small mb-2">
                                    <i class="ri-information-line"></i> Recommended: 1:1 aspect ratio (square). Output size is a multiple of 48×48px (e.g., 48, 96, 144). Displayed in browser tabs and bookmarks.
                                </p>
                                <div class="mb-2">
                                    <input type="file" id="favicon_input" accept="image/*" class="d-none">
                                    <input type="hidden" id="favicon" name="favicon" value="{{ old('favicon', $settings['favicon'] ?? '') }}">
                                    <div id="favicon_preview_section" class="{{ isset($settings['favicon']) && $settings['favicon'] ? 'show' : '' }}" style="display: {{ isset($settings['favicon']) && $settings['favicon'] ? 'block' : 'none' }};">
                                        <div class="border rounded p-2 mb-2" style="background: #f8f9fa;">
                                            <img id="favicon_preview" src="{{ isset($settings['favicon']) && $settings['favicon'] ? asset('storage/' . $settings['favicon']) : '' }}" alt="Favicon Preview" style="max-width: 64px; max-height: 64px; object-fit: contain;">
                                        </div>
                                        <div class="d-flex gap-2">
                                            <button type="button" class="btn btn-sm btn-primary" id="favicon_change_btn">
                                                <i class="ri-image-edit-line me-1"></i> Change Favicon
                                            </button>
                                            <button type="button" class="btn btn-sm btn-danger" id="favicon_remove_btn">
                                                <i class="ri-delete-bin-line me-1"></i> Remove
                                            </button>
                                        </div>
                                    </div>
                                    <div id="favicon_existing_image" style="display: {{ isset($settings['favicon']) && $settings['favicon'] ? 'none' : 'block' }};">
                                        <button type="button" class="btn btn-primary" id="favicon_upload_btn">
                                            <i class="ri-upload-cloud-line me-1"></i> Upload Favicon
                                        </button>
                                        @if(isset($settings['favicon']) && $settings['favicon'])
                                            <small class="text-muted d-block mt-2">Current: <a href="{{ asset('storage/' . $settings['favicon']) }}" target="_blank">View</a></small>
                                        @else
                                            <small class="text-muted d-block mt-2">Default: admin-assets/images/favicon.ico</small>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4 pt-3 border-top">
                            <button type="submit" class="btn btn-primary">
                                <i class="ri-save-line me-1"></i> Save Logo & Favicon Settings
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Logo Cropper Modal -->
<div class="modal fade" id="logoCropperModal" tabindex="-1" aria-labelledby="logoCropperModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="logoCropperModalLabel">Crop Logo (3:1 Ratio)</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="img-container">
                    <img id="logo_cropper_image" src="" alt="Logo to crop" style="max-width: 100%;">
                </div>
                <div class="d-flex gap-2 mt-3">
                    <button type="button" class="btn btn-sm btn-outline-primary" id="logo_set_aspect_ratio_btn">Set 3:1 Ratio</button>
                    <button type="button" class="btn btn-sm btn-outline-secondary" id="logo_reset_cropper_btn">Reset</button>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="logo_apply_crop_btn">Apply Crop</button>
            </div>
        </div>
    </div>
</div>

<!-- Logo Dark Cropper Modal -->
<div class="modal fade" id="logoDarkCropperModal" tabindex="-1" aria-labelledby="logoDarkCropperModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="logoDarkCropperModalLabel">Crop Dark Logo (3:1 Ratio)</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="img-container">
                    <img id="logo_dark_cropper_image" src="" alt="Dark Logo to crop" style="max-width: 100%;">
                </div>
                <div class="d-flex gap-2 mt-3">
                    <button type="button" class="btn btn-sm btn-outline-primary" id="logo_dark_set_aspect_ratio_btn">Set 3:1 Ratio</button>
                    <button type="button" class="btn btn-sm btn-outline-secondary" id="logo_dark_reset_cropper_btn">Reset</button>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="logo_dark_apply_crop_btn">Apply Crop</button>
            </div>
        </div>
    </div>
</div>

<!-- Logo Small Cropper Modal -->
<div class="modal fade" id="logoSmCropperModal" tabindex="-1" aria-labelledby="logoSmCropperModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="logoSmCropperModalLabel">Crop Small Logo (1:1 Ratio)</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="img-container">
                    <img id="logo_sm_cropper_image" src="" alt="Small Logo to crop" style="max-width: 100%;">
                </div>
                <div class="d-flex gap-2 mt-3">
                    <button type="button" class="btn btn-sm btn-outline-primary" id="logo_sm_set_aspect_ratio_btn">Set 1:1 Ratio</button>
                    <button type="button" class="btn btn-sm btn-outline-secondary" id="logo_sm_reset_cropper_btn">Reset</button>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="logo_sm_apply_crop_btn">Apply Crop</button>
            </div>
        </div>
    </div>
</div>

<!-- Favicon Cropper Modal -->
<div class="modal fade" id="faviconCropperModal" tabindex="-1" aria-labelledby="faviconCropperModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="faviconCropperModalLabel">Crop Favicon (1:1 · multiples of 48×48)</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="img-container">
                    <img id="favicon_cropper_image" src="" alt="Favicon to crop" style="max-width: 100%;">
                </div>
                <div class="d-flex gap-2 mt-3 flex-wrap">
                    <button type="button" class="btn btn-sm btn-outline-primary" id="favicon_set_aspect_ratio_btn">Set 1:1 Ratio</button>
                    <button type="button" class="btn btn-sm btn-outline-secondary" id="favicon_zoom_in_btn" title="Zoom in">
                        <i class="ri-zoom-in-line"></i> Zoom In
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-secondary" id="favicon_zoom_out_btn" title="Zoom out">
                        <i class="ri-zoom-out-line"></i> Zoom Out
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-secondary" id="favicon_reset_cropper_btn">Reset</button>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="favicon_apply_crop_btn">Apply Crop</button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="{{ asset('admin-assets/js/vendor/cropper.min.js') }}"></script>
<script>
// Create jQuery wrapper for CropperJS if it doesn't exist
if (typeof jQuery !== 'undefined' && typeof Cropper !== 'undefined' && typeof jQuery.fn.cropper === 'undefined') {
    jQuery.fn.cropper = function(options) {
        var args = Array.prototype.slice.call(arguments, 1);
        var result = null;
        
        this.each(function() {
            var $this = jQuery(this);
            var cropper = $this.data('cropper');
            
            if (typeof options === 'string') {
                // Method call
                if (cropper && typeof cropper[options] === 'function') {
                    result = cropper[options].apply(cropper, args);
                    if (options === 'destroy') {
                        $this.data('cropper', null);
                    }
                }
            } else {
                // Initialize
                if (!cropper) {
                    cropper = new Cropper(this, options || {});
                    $this.data('cropper', cropper);
                    result = cropper;
                }
            }
        });
        
        return (typeof options === 'string' && result !== null) ? result : this;
    };
}

$(document).ready(function() {
    'use strict';
    
    // Check if jQuery cropper plugin is available
    if (typeof $.fn.cropper === 'undefined') {
        console.error('Image cropper library failed to load. Please refresh the page.');
        return;
    }
    
    initializeLogoCropper();
    initializeLogoDarkCropper();
    initializeLogoSmCropper();
    initializeFaviconCropper();
});

// Logo Cropper (3:1 ratio)
function initializeLogoCropper() {
    let logoCropper = null;
    let logoCurrentImageSrc = null;
    const $logoInput = $('#logo_input');
    const $logoPreviewSection = $('#logo_preview_section');
    const $logoPreview = $('#logo_preview');
    const $logoChangeBtn = $('#logo_change_btn');
    const $logoRemoveBtn = $('#logo_remove_btn');
    const $logoUploadBtn = $('#logo_upload_btn');
    const $logoCropperImage = $('#logo_cropper_image');
    const $logoHiddenInput = $('#logo');
    const $logoSetAspectRatioBtn = $('#logo_set_aspect_ratio_btn');
    const $logoResetCropperBtn = $('#logo_reset_cropper_btn');
    const $logoApplyCropBtn = $('#logo_apply_crop_btn');
    const $logoCropperModal = $('#logoCropperModal');
    const $logoExistingImage = $('#logo_existing_image');
    let logoModal = null;

    if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
        logoModal = new bootstrap.Modal($logoCropperModal[0]);
    } else {
        logoModal = {
            show: function() { $logoCropperModal.modal('show'); },
            hide: function() { $logoCropperModal.modal('hide'); }
        };
    }

    $logoInput.on('change', function(event) {
        const file = event.target.files[0];
        if (!file) return;
        if (!file.type.match('image.*')) {
            alert('Please select an image file');
            return;
        }
        if (file.size > 10 * 1024 * 1024) {
            alert('Image size should be less than 10MB');
            return;
        }
        const reader = new FileReader();
        reader.onload = function(e) {
            logoCurrentImageSrc = e.target.result;
            openLogoCropperModal(e.target.result);
        };
        reader.readAsDataURL(file);
    });

    $logoUploadBtn.on('click', function() { $logoInput.click(); });
    $logoChangeBtn.on('click', function() { $logoInput.click(); });

    $logoRemoveBtn.on('click', function() {
        $logoHiddenInput.val('');
        $logoPreviewSection.hide();
        $logoPreview.attr('src', '');
        $logoInput.val('');
        $logoExistingImage.show();
    });

    function openLogoCropperModal(imageSrc) {
        logoCurrentImageSrc = imageSrc;
        logoModal.show();
    }

    $logoCropperModal.on('shown.bs.modal', function() {
        if (logoCurrentImageSrc) {
            setTimeout(function() {
                initLogoCropper(logoCurrentImageSrc);
            }, 100);
        }
    });

    $logoCropperModal.on('hidden.bs.modal', function() {
        if (logoCropper) {
            logoCropper.destroy();
            logoCropper = null;
        }
    });

    function initLogoCropper(imageSrc) {
        // Destroy existing cropper if any
        if (logoCropper) {
            logoCropper.destroy();
            logoCropper = null;
        }
        $logoCropperImage.attr('src', imageSrc);
        $logoCropperImage.cropper({
            aspectRatio: 3 / 1,
            viewMode: 1,
            autoCropArea: 0.8,
            responsive: true,
            restore: false,
            guides: true,
            center: true,
            highlight: false,
            cropBoxMovable: true,
            cropBoxResizable: true,
            toggleDragModeOnDblclick: false,
        });
        // Get the actual Cropper instance from jQuery data
        logoCropper = $logoCropperImage.data('cropper');
    }

    $logoSetAspectRatioBtn.on('click', function() {
        if (logoCropper) {
            logoCropper.setAspectRatio(3 / 1);
        }
    });

    $logoResetCropperBtn.on('click', function() {
        if (logoCropper && logoCurrentImageSrc) {
            logoCropper.reset();
            logoCropper.setAspectRatio(3 / 1);
        }
    });

    $logoApplyCropBtn.on('click', function() {
        if (logoCropper) {
            const canvas = logoCropper.getCroppedCanvas({
                width: 300,
                height: 100,
                imageSmoothingEnabled: true,
                imageSmoothingQuality: 'high',
            });
            const croppedImageData = canvas.toDataURL('image/png');
            $logoHiddenInput.val(croppedImageData);
            $logoPreview.attr('src', croppedImageData);
            $logoPreviewSection.show();
            $logoExistingImage.hide();
            logoModal.hide();
        }
    });
}

// Logo Dark Cropper (3:1 ratio)
function initializeLogoDarkCropper() {
    let logoDarkCropper = null;
    let logoDarkCurrentImageSrc = null;
    const $logoDarkInput = $('#logo_dark_input');
    const $logoDarkPreviewSection = $('#logo_dark_preview_section');
    const $logoDarkPreview = $('#logo_dark_preview');
    const $logoDarkChangeBtn = $('#logo_dark_change_btn');
    const $logoDarkRemoveBtn = $('#logo_dark_remove_btn');
    const $logoDarkUploadBtn = $('#logo_dark_upload_btn');
    const $logoDarkCropperImage = $('#logo_dark_cropper_image');
    const $logoDarkHiddenInput = $('#logo_dark');
    const $logoDarkSetAspectRatioBtn = $('#logo_dark_set_aspect_ratio_btn');
    const $logoDarkResetCropperBtn = $('#logo_dark_reset_cropper_btn');
    const $logoDarkApplyCropBtn = $('#logo_dark_apply_crop_btn');
    const $logoDarkCropperModal = $('#logoDarkCropperModal');
    const $logoDarkExistingImage = $('#logo_dark_existing_image');
    let logoDarkModal = null;

    if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
        logoDarkModal = new bootstrap.Modal($logoDarkCropperModal[0]);
    } else {
        logoDarkModal = {
            show: function() { $logoDarkCropperModal.modal('show'); },
            hide: function() { $logoDarkCropperModal.modal('hide'); }
        };
    }

    $logoDarkInput.on('change', function(event) {
        const file = event.target.files[0];
        if (!file) return;
        if (!file.type.match('image.*')) {
            alert('Please select an image file');
            return;
        }
        if (file.size > 10 * 1024 * 1024) {
            alert('Image size should be less than 10MB');
            return;
        }
        const reader = new FileReader();
        reader.onload = function(e) {
            logoDarkCurrentImageSrc = e.target.result;
            openLogoDarkCropperModal(e.target.result);
        };
        reader.readAsDataURL(file);
    });

    $logoDarkUploadBtn.on('click', function() { $logoDarkInput.click(); });
    $logoDarkChangeBtn.on('click', function() { $logoDarkInput.click(); });

    $logoDarkRemoveBtn.on('click', function() {
        $logoDarkHiddenInput.val('');
        $logoDarkPreviewSection.hide();
        $logoDarkPreview.attr('src', '');
        $logoDarkInput.val('');
        $logoDarkExistingImage.show();
    });

    function openLogoDarkCropperModal(imageSrc) {
        logoDarkCurrentImageSrc = imageSrc;
        logoDarkModal.show();
    }

    $logoDarkCropperModal.on('shown.bs.modal', function() {
        if (logoDarkCurrentImageSrc) {
            setTimeout(function() {
                initLogoDarkCropper(logoDarkCurrentImageSrc);
            }, 100);
        }
    });

    $logoDarkCropperModal.on('hidden.bs.modal', function() {
        if (logoDarkCropper) {
            logoDarkCropper.destroy();
            logoDarkCropper = null;
        }
    });

    function initLogoDarkCropper(imageSrc) {
        // Destroy existing cropper if any
        if (logoDarkCropper) {
            logoDarkCropper.destroy();
            logoDarkCropper = null;
        }
        $logoDarkCropperImage.attr('src', imageSrc);
        $logoDarkCropperImage.cropper({
            aspectRatio: 3 / 1,
            viewMode: 1,
            autoCropArea: 0.8,
            responsive: true,
            restore: false,
            guides: true,
            center: true,
            highlight: false,
            cropBoxMovable: true,
            cropBoxResizable: true,
            toggleDragModeOnDblclick: false,
        });
        // Get the actual Cropper instance from jQuery data
        logoDarkCropper = $logoDarkCropperImage.data('cropper');
    }

    $logoDarkSetAspectRatioBtn.on('click', function() {
        if (logoDarkCropper) {
            logoDarkCropper.setAspectRatio(3 / 1);
        }
    });

    $logoDarkResetCropperBtn.on('click', function() {
        if (logoDarkCropper && logoDarkCurrentImageSrc) {
            logoDarkCropper.reset();
            logoDarkCropper.setAspectRatio(3 / 1);
        }
    });

    $logoDarkApplyCropBtn.on('click', function() {
        if (logoDarkCropper) {
            const canvas = logoDarkCropper.getCroppedCanvas({
                width: 300,
                height: 100,
                imageSmoothingEnabled: true,
                imageSmoothingQuality: 'high',
            });
            const croppedImageData = canvas.toDataURL('image/png');
            $logoDarkHiddenInput.val(croppedImageData);
            $logoDarkPreview.attr('src', croppedImageData);
            $logoDarkPreviewSection.show();
            $logoDarkExistingImage.hide();
            logoDarkModal.hide();
        }
    });
}

// Logo Small Cropper (1:1 ratio)
function initializeLogoSmCropper() {
    let logoSmCropper = null;
    let logoSmCurrentImageSrc = null;
    const $logoSmInput = $('#logo_sm_input');
    const $logoSmPreviewSection = $('#logo_sm_preview_section');
    const $logoSmPreview = $('#logo_sm_preview');
    const $logoSmChangeBtn = $('#logo_sm_change_btn');
    const $logoSmRemoveBtn = $('#logo_sm_remove_btn');
    const $logoSmUploadBtn = $('#logo_sm_upload_btn');
    const $logoSmCropperImage = $('#logo_sm_cropper_image');
    const $logoSmHiddenInput = $('#logo_sm');
    const $logoSmSetAspectRatioBtn = $('#logo_sm_set_aspect_ratio_btn');
    const $logoSmResetCropperBtn = $('#logo_sm_reset_cropper_btn');
    const $logoSmApplyCropBtn = $('#logo_sm_apply_crop_btn');
    const $logoSmCropperModal = $('#logoSmCropperModal');
    const $logoSmExistingImage = $('#logo_sm_existing_image');
    let logoSmModal = null;

    if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
        logoSmModal = new bootstrap.Modal($logoSmCropperModal[0]);
    } else {
        logoSmModal = {
            show: function() { $logoSmCropperModal.modal('show'); },
            hide: function() { $logoSmCropperModal.modal('hide'); }
        };
    }

    $logoSmInput.on('change', function(event) {
        const file = event.target.files[0];
        if (!file) return;
        if (!file.type.match('image.*')) {
            alert('Please select an image file');
            return;
        }
        if (file.size > 10 * 1024 * 1024) {
            alert('Image size should be less than 10MB');
            return;
        }
        const reader = new FileReader();
        reader.onload = function(e) {
            logoSmCurrentImageSrc = e.target.result;
            openLogoSmCropperModal(e.target.result);
        };
        reader.readAsDataURL(file);
    });

    $logoSmUploadBtn.on('click', function() { $logoSmInput.click(); });
    $logoSmChangeBtn.on('click', function() { $logoSmInput.click(); });

    $logoSmRemoveBtn.on('click', function() {
        $logoSmHiddenInput.val('');
        $logoSmPreviewSection.hide();
        $logoSmPreview.attr('src', '');
        $logoSmInput.val('');
        $logoSmExistingImage.show();
    });

    function openLogoSmCropperModal(imageSrc) {
        logoSmCurrentImageSrc = imageSrc;
        logoSmModal.show();
    }

    $logoSmCropperModal.on('shown.bs.modal', function() {
        if (logoSmCurrentImageSrc) {
            setTimeout(function() {
                initLogoSmCropper(logoSmCurrentImageSrc);
            }, 100);
        }
    });

    $logoSmCropperModal.on('hidden.bs.modal', function() {
        if (logoSmCropper) {
            logoSmCropper.destroy();
            logoSmCropper = null;
        }
    });

    function initLogoSmCropper(imageSrc) {
        // Destroy existing cropper if any
        if (logoSmCropper) {
            logoSmCropper.destroy();
            logoSmCropper = null;
        }
        $logoSmCropperImage.attr('src', imageSrc);
        $logoSmCropperImage.cropper({
            aspectRatio: 1 / 1,
            viewMode: 1,
            autoCropArea: 0.8,
            responsive: true,
            restore: false,
            guides: true,
            center: true,
            highlight: false,
            cropBoxMovable: true,
            cropBoxResizable: true,
            toggleDragModeOnDblclick: false,
        });
        // Get the actual Cropper instance from jQuery data
        logoSmCropper = $logoSmCropperImage.data('cropper');
    }

    $logoSmSetAspectRatioBtn.on('click', function() {
        if (logoSmCropper) {
            logoSmCropper.setAspectRatio(1 / 1);
        }
    });

    $logoSmResetCropperBtn.on('click', function() {
        if (logoSmCropper && logoSmCurrentImageSrc) {
            logoSmCropper.reset();
            logoSmCropper.setAspectRatio(1 / 1);
        }
    });

    $logoSmApplyCropBtn.on('click', function() {
        if (logoSmCropper) {
            const canvas = logoSmCropper.getCroppedCanvas({
                width: 100,
                height: 100,
                imageSmoothingEnabled: true,
                imageSmoothingQuality: 'high',
            });
            const croppedImageData = canvas.toDataURL('image/png');
            $logoSmHiddenInput.val(croppedImageData);
            $logoSmPreview.attr('src', croppedImageData);
            $logoSmPreviewSection.show();
            $logoSmExistingImage.hide();
            logoSmModal.hide();
        }
    });
}

// Favicon Cropper (1:1 ratio)
function initializeFaviconCropper() {
    let faviconCropper = null;
    let faviconCurrentImageSrc = null;
    const $faviconInput = $('#favicon_input');
    const $faviconPreviewSection = $('#favicon_preview_section');
    const $faviconPreview = $('#favicon_preview');
    const $faviconChangeBtn = $('#favicon_change_btn');
    const $faviconRemoveBtn = $('#favicon_remove_btn');
    const $faviconUploadBtn = $('#favicon_upload_btn');
    const $faviconCropperImage = $('#favicon_cropper_image');
    const $faviconHiddenInput = $('#favicon');
    const $faviconSetAspectRatioBtn = $('#favicon_set_aspect_ratio_btn');
    const $faviconZoomInBtn = $('#favicon_zoom_in_btn');
    const $faviconZoomOutBtn = $('#favicon_zoom_out_btn');
    const $faviconResetCropperBtn = $('#favicon_reset_cropper_btn');
    const $faviconApplyCropBtn = $('#favicon_apply_crop_btn');
    const $faviconCropperModal = $('#faviconCropperModal');
    const $faviconExistingImage = $('#favicon_existing_image');
    let faviconModal = null;

    if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
        faviconModal = new bootstrap.Modal($faviconCropperModal[0]);
    } else {
        faviconModal = {
            show: function() { $faviconCropperModal.modal('show'); },
            hide: function() { $faviconCropperModal.modal('hide'); }
        };
    }

    $faviconInput.on('change', function(event) {
        const file = event.target.files[0];
        if (!file) return;
        if (!file.type.match('image.*')) {
            alert('Please select an image file');
            return;
        }
        if (file.size > 10 * 1024 * 1024) {
            alert('Image size should be less than 10MB');
            return;
        }
        const reader = new FileReader();
        reader.onload = function(e) {
            faviconCurrentImageSrc = e.target.result;
            openFaviconCropperModal(e.target.result);
        };
        reader.readAsDataURL(file);
    });

    $faviconUploadBtn.on('click', function() { $faviconInput.click(); });
    $faviconChangeBtn.on('click', function() { $faviconInput.click(); });

    $faviconRemoveBtn.on('click', function() {
        $faviconHiddenInput.val('');
        $faviconPreviewSection.hide();
        $faviconPreview.attr('src', '');
        $faviconInput.val('');
        $faviconExistingImage.show();
    });

    function openFaviconCropperModal(imageSrc) {
        faviconCurrentImageSrc = imageSrc;
        faviconModal.show();
    }

    $faviconCropperModal.on('shown.bs.modal', function() {
        if (faviconCurrentImageSrc) {
            setTimeout(function() {
                initFaviconCropper(faviconCurrentImageSrc);
            }, 100);
        }
    });

    $faviconCropperModal.on('hidden.bs.modal', function() {
        if (faviconCropper) {
            faviconCropper.destroy();
            faviconCropper = null;
        }
    });

    function initFaviconCropper(imageSrc) {
        // Destroy existing cropper if any
        if (faviconCropper) {
            faviconCropper.destroy();
            faviconCropper = null;
        }
        $faviconCropperImage.attr('src', imageSrc);
        $faviconCropperImage.cropper({
            // viewMode 0 allows zooming out beyond the crop box
            aspectRatio: 1 / 1,
            viewMode: 0,
            dragMode: 'move',
            autoCropArea: 0.8,
            responsive: true,
            restore: false,
            guides: true,
            center: true,
            highlight: false,
            cropBoxMovable: true,
            cropBoxResizable: true,
            toggleDragModeOnDblclick: false,
            zoomable: true,
            zoomOnWheel: true,
            zoomOnTouch: true,
            wheelZoomRatio: 0.1,
        });
        // Get the actual Cropper instance from jQuery data
        faviconCropper = $faviconCropperImage.data('cropper');
    }

    $faviconSetAspectRatioBtn.on('click', function() {
        if (faviconCropper) {
            faviconCropper.setAspectRatio(1 / 1);
        }
    });

    $faviconZoomInBtn.on('click', function() {
        if (faviconCropper) {
            faviconCropper.zoom(0.1);
        }
    });

    $faviconZoomOutBtn.on('click', function() {
        if (faviconCropper) {
            faviconCropper.zoom(-0.1);
        }
    });

    $faviconResetCropperBtn.on('click', function() {
        if (faviconCropper && faviconCurrentImageSrc) {
            faviconCropper.reset();
            faviconCropper.setAspectRatio(1 / 1);
        }
    });

    $faviconApplyCropBtn.on('click', function() {
        if (faviconCropper) {
            // Export size must be a positive multiple of 48×48 (48, 96, 144, …)
            const FAVICON_BASE = 48;
            const FAVICON_MAX = FAVICON_BASE * 5; // 240px
            const cropData = faviconCropper.getData(true);
            const sourceSize = Math.max(cropData.width || 0, cropData.height || 0);
            let size = Math.round(sourceSize / FAVICON_BASE) * FAVICON_BASE;
            if (size < FAVICON_BASE) {
                size = FAVICON_BASE;
            }
            if (size > FAVICON_MAX) {
                size = FAVICON_MAX;
            }

            const canvas = faviconCropper.getCroppedCanvas({
                width: size,
                height: size,
                imageSmoothingEnabled: true,
                imageSmoothingQuality: 'high',
            });
            const croppedImageData = canvas.toDataURL('image/png');
            $faviconHiddenInput.val(croppedImageData);
            $faviconPreview.attr('src', croppedImageData);
            $faviconPreviewSection.show();
            $faviconExistingImage.hide();
            faviconModal.hide();
        }
    });
}

document.addEventListener('DOMContentLoaded', function() {
    // Sync color picker with text input
    const colorInputs = document.querySelectorAll('input[type="color"]');
    colorInputs.forEach(colorInput => {
        const textInput = colorInput.nextElementSibling;
        if (textInput && textInput.tagName === 'INPUT') {
            // Update text input when color picker changes
            colorInput.addEventListener('input', function() {
                textInput.value = this.value;
            });
            
            // Update color picker when text input changes
            textInput.addEventListener('input', function() {
                // If empty, keep it empty (transparent)
                if (this.value === '') {
                    return;
                }
                // If valid hex color, update color picker
                if (/^#[0-9A-F]{6}$/i.test(this.value)) {
                    colorInput.value = this.value;
                }
            });
        }
    });

    // Restore Defaults functionality
    const restoreDefaultsBtn = document.getElementById('restoreDefaultsBtn');
    if (restoreDefaultsBtn) {
        restoreDefaultsBtn.addEventListener('click', function() {
            if (confirm('Are you sure you want to restore all address bar customization settings to their default values? This will reset all colors, font sizes, and blinking animations.')) {
                // Default values (original state - no individual entry backgrounds)
                const defaults = {
                    'address_bar_background': '#111212', // dark-950 from tailwind.config.js
                    'address_bar_font_size': '14',
                    'address_bar_entry_facebook_bg': '', // Empty = transparent (original state)
                    'address_bar_entry_twitter_bg': '', // Empty = transparent (original state)
                    'address_bar_entry_linkedin_bg': '', // Empty = transparent (original state)
                    'address_bar_entry_instagram_bg': '', // Empty = transparent (original state)
                    'address_bar_entry_youtube_bg': '', // Empty = transparent (original state)
                    'address_bar_entry_pinterest_bg': '', // Empty = transparent (original state)
                    'address_bar_entry_phone_bg': '', // Empty = transparent (original state)
                    'address_bar_entry_email_bg': '', // Empty = transparent (original state)
                    'address_bar_entry_address_bg': '', // Empty = transparent (original state)
                    'address_bar_entry_social_bg': '', // Empty = transparent (original state)
                    'address_bar_entry_facebook_blink': '0',
                    'address_bar_entry_twitter_blink': '0',
                    'address_bar_entry_linkedin_blink': '0',
                    'address_bar_entry_instagram_blink': '0',
                    'address_bar_entry_youtube_blink': '0',
                    'address_bar_entry_pinterest_blink': '0',
                    'address_bar_entry_phone_blink': '0',
                    'address_bar_entry_email_blink': '0',
                    'address_bar_entry_address_blink': '0',
                    'address_bar_entry_social_blink': '0'
                };

                // Reset all form fields
                Object.keys(defaults).forEach(key => {
                    const input = document.querySelector(`[name="${key}"]`);
                    if (input) {
                        if (input.type === 'color') {
                            // For empty values, set color picker to black as placeholder
                            const colorValue = defaults[key] || '#000000';
                            input.value = colorValue;
                            // Also update the text input next to it - empty string means transparent
                            const textInput = input.nextElementSibling;
                            if (textInput && textInput.tagName === 'INPUT') {
                                textInput.value = defaults[key] || '';
                            }
                        } else if (input.type === 'checkbox') {
                            input.checked = defaults[key] === '1';
                        } else if (input.type === 'number' || input.type === 'text') {
                            input.value = defaults[key];
                        }
                    }
                });

                // Show success message
                alert('Default values have been restored. Click "Save Customization Settings" to apply the changes.');
            }
        });
    }
});
</script>
@endpush
@endsection

