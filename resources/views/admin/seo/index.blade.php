@extends('layouts.admin')

@section('title', 'SEO Settings')

@push('styles')
<style>
    .cropper-container {
        max-width: 100%;
        direction: ltr !important;
    }
    .cropper-preview {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .cropper-image {
        max-width: 100%;
        display: block;
    }
    .image-preview-section {
        display: none;
    }
    .image-preview-section.show {
        display: block;
    }
</style>
@endpush

@section('content')
<div class="container-fluid">
    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">SEO Settings</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                        <li class="breadcrumb-item"><a href="javascript: void(0);">Settings</a></li>
                        <li class="breadcrumb-item active">SEO Settings</li>
                    </ol>
                </div>
            </div>
            <p class="text-muted">Manage SEO meta tags, Open Graph, and Twitter Card settings for your website.</p>
        </div>
    </div>
    <!-- end page title -->

    <form action="{{ route('admin.seo.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row">
            <!-- General SEO Settings -->
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title mb-0">General SEO Settings</h4>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <!-- Site Title -->
                            <div class="col-md-12 mb-3">
                                <label for="seo_site_title" class="form-label">
                                    Site Title
                                </label>
                                <input
                                    id="seo_site_title"
                                    name="seo_site_title"
                                    type="text"
                                    maxlength="255"
                                    class="form-control"
                                    placeholder="e.g., Banking Coaching - Your Banking Career Starts Here"
                                    value="{{ old('seo_site_title', $settings['seo_site_title'] ?? '') }}"
                                />
                                <small class="form-text text-muted d-block mt-1">
                                    <i class="ri-information-line"></i> This will be used as the default page title. Recommended: 50-60 characters.
                                </small>
                                @error('seo_site_title')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Meta Description -->
                            <div class="col-md-12 mb-3">
                                <label for="seo_meta_description" class="form-label">
                                    Meta Description
                                </label>
                                <textarea
                                    id="seo_meta_description"
                                    name="seo_meta_description"
                                    rows="3"
                                    maxlength="500"
                                    class="form-control"
                                    placeholder="e.g., Comprehensive banking coaching courses to help you excel in your banking career. Expert instructors, practical training, and career support."
                                >{{ old('seo_meta_description', $settings['seo_meta_description'] ?? '') }}</textarea>
                                <small class="form-text text-muted d-block mt-1">
                                    <i class="ri-information-line"></i> Brief description of your website. Recommended: 150-160 characters.
                                </small>
                                @error('seo_meta_description')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Meta Keywords -->
                            <div class="col-md-12 mb-3">
                                <label for="seo_meta_keywords" class="form-label">
                                    Meta Keywords
                                </label>
                                <input
                                    id="seo_meta_keywords"
                                    name="seo_meta_keywords"
                                    type="text"
                                    maxlength="500"
                                    class="form-control"
                                    placeholder="e.g., banking coaching, banking courses, banking career, financial training"
                                    value="{{ old('seo_meta_keywords', $settings['seo_meta_keywords'] ?? '') }}"
                                />
                                <small class="form-text text-muted d-block mt-1">
                                    <i class="ri-information-line"></i> Comma-separated keywords relevant to your website.
                                </small>
                                @error('seo_meta_keywords')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Author -->
                            <div class="col-md-6 mb-3">
                                <label for="seo_author" class="form-label">
                                    Author
                                </label>
                                <input
                                    id="seo_author"
                                    name="seo_author"
                                    type="text"
                                    maxlength="255"
                                    class="form-control"
                                    placeholder="e.g., Banking Coaching Team"
                                    value="{{ old('seo_author', $settings['seo_author'] ?? '') }}"
                                />
                                @error('seo_author')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Robots -->
                            <div class="col-md-6 mb-3">
                                <label for="seo_robots" class="form-label">
                                    Robots Meta Tag
                                </label>
                                <select id="seo_robots" name="seo_robots" class="form-select">
                                    <option value="">Default (index, follow)</option>
                                    <option value="index, follow" {{ old('seo_robots', $settings['seo_robots'] ?? '') == 'index, follow' ? 'selected' : '' }}>index, follow</option>
                                    <option value="index, nofollow" {{ old('seo_robots', $settings['seo_robots'] ?? '') == 'index, nofollow' ? 'selected' : '' }}>index, nofollow</option>
                                    <option value="noindex, follow" {{ old('seo_robots', $settings['seo_robots'] ?? '') == 'noindex, follow' ? 'selected' : '' }}>noindex, follow</option>
                                    <option value="noindex, nofollow" {{ old('seo_robots', $settings['seo_robots'] ?? '') == 'noindex, nofollow' ? 'selected' : '' }}>noindex, nofollow</option>
                                </select>
                                @error('seo_robots')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Canonical URL -->
                            <div class="col-md-12 mb-3">
                                <label for="seo_canonical_url" class="form-label">
                                    Canonical URL
                                </label>
                                <input
                                    id="seo_canonical_url"
                                    name="seo_canonical_url"
                                    type="url"
                                    maxlength="500"
                                    class="form-control"
                                    placeholder="https://yourwebsite.com"
                                    value="{{ old('seo_canonical_url', $settings['seo_canonical_url'] ?? '') }}"
                                />
                                <small class="form-text text-muted d-block mt-1">
                                    <i class="ri-information-line"></i> The canonical URL of your website.
                                </small>
                                @error('seo_canonical_url')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Open Graph Settings -->
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title mb-0">Open Graph (OG) Settings</h4>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <!-- OG Title -->
                            <div class="col-md-12 mb-3">
                                <label for="seo_og_title" class="form-label">
                                    OG Title
                                </label>
                                <input
                                    id="seo_og_title"
                                    name="seo_og_title"
                                    type="text"
                                    maxlength="255"
                                    class="form-control"
                                    placeholder="e.g., Banking Coaching - Your Banking Career Starts Here"
                                    value="{{ old('seo_og_title', $settings['seo_og_title'] ?? '') }}"
                                />
                                <small class="form-text text-muted d-block mt-1">
                                    <i class="ri-information-line"></i> Title displayed when sharing on social media.
                                </small>
                                @error('seo_og_title')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- OG Description -->
                            <div class="col-md-12 mb-3">
                                <label for="seo_og_description" class="form-label">
                                    OG Description
                                </label>
                                <textarea
                                    id="seo_og_description"
                                    name="seo_og_description"
                                    rows="3"
                                    maxlength="500"
                                    class="form-control"
                                    placeholder="e.g., Comprehensive banking coaching courses to help you excel in your banking career."
                                >{{ old('seo_og_description', $settings['seo_og_description'] ?? '') }}</textarea>
                                <small class="form-text text-muted d-block mt-1">
                                    <i class="ri-information-line"></i> Description displayed when sharing on social media.
                                </small>
                                @error('seo_og_description')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- OG Image -->
                            <div class="col-md-12 mb-3">
                                <label for="seo_og_image" class="form-label">
                                    OG Image
                                </label>
                                <input
                                    id="og_image_input"
                                    type="file"
                                    accept="image/jpeg,image/png,image/jpg,image/gif,image/webp"
                                    class="form-control"
                                />
                                <input type="hidden" id="seo_og_image" name="seo_og_image" />
                                <small class="form-text text-muted d-block mt-1">
                                    <i class="ri-information-line"></i> Recommended size: 1200x630 pixels (1.91:1 aspect ratio). This image appears when sharing on social media.
                                </small>
                                
                                <!-- Image Preview Section -->
                                <div id="og_image_preview_section" class="image-preview-section mt-3">
                                    <div class="border rounded p-3 bg-light">
                                        <div class="d-flex align-items-center gap-3">
                                            <img id="og_image_preview" src="" alt="OG Image Preview" class="img-thumbnail" style="max-width: 300px; max-height: 200px;">
                                            <div>
                                                <button type="button" id="og_change_image_btn" class="btn btn-sm btn-primary">
                                                    <i class="ri-image-edit-line me-1"></i> Change Image
                                                </button>
                                                <button type="button" id="og_remove_image_btn" class="btn btn-sm btn-danger">
                                                    <i class="ri-delete-bin-line me-1"></i> Remove
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                @if(isset($settings['seo_og_image']) && $settings['seo_og_image'])
                                    <div class="mt-2" id="og_existing_image">
                                        <img src="{{ asset('storage/' . $settings['seo_og_image']) }}" alt="OG Image" class="img-thumbnail" style="max-width: 300px; max-height: 200px;">
                                        <div class="mt-2">
                                            <a href="{{ route('admin.seo.delete-og-image') }}" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this image?')">
                                                <i class="ri-delete-bin-line"></i> Delete Image
                                            </a>
                                        </div>
                                    </div>
                                @endif
                                @error('seo_og_image')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- OG URL -->
                            <div class="col-md-6 mb-3">
                                <label for="seo_og_url" class="form-label">
                                    OG URL
                                </label>
                                <input
                                    id="seo_og_url"
                                    name="seo_og_url"
                                    type="url"
                                    maxlength="500"
                                    class="form-control"
                                    placeholder="https://yourwebsite.com"
                                    value="{{ old('seo_og_url', $settings['seo_og_url'] ?? '') }}"
                                />
                                @error('seo_og_url')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- OG Type -->
                            <div class="col-md-6 mb-3">
                                <label for="seo_og_type" class="form-label">
                                    OG Type
                                </label>
                                <select id="seo_og_type" name="seo_og_type" class="form-select">
                                    <option value="website" {{ old('seo_og_type', $settings['seo_og_type'] ?? 'website') == 'website' ? 'selected' : '' }}>website</option>
                                    <option value="article" {{ old('seo_og_type', $settings['seo_og_type'] ?? '') == 'article' ? 'selected' : '' }}>article</option>
                                    <option value="product" {{ old('seo_og_type', $settings['seo_og_type'] ?? '') == 'product' ? 'selected' : '' }}>product</option>
                                    <option value="profile" {{ old('seo_og_type', $settings['seo_og_type'] ?? '') == 'profile' ? 'selected' : '' }}>profile</option>
                                </select>
                                @error('seo_og_type')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- OG Site Name -->
                            <div class="col-md-12 mb-3">
                                <label for="seo_og_site_name" class="form-label">
                                    OG Site Name
                                </label>
                                <input
                                    id="seo_og_site_name"
                                    name="seo_og_site_name"
                                    type="text"
                                    maxlength="255"
                                    class="form-control"
                                    placeholder="e.g., Banking Coaching"
                                    value="{{ old('seo_og_site_name', $settings['seo_og_site_name'] ?? '') }}"
                                />
                                @error('seo_og_site_name')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Twitter Card Settings -->
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title mb-0">Twitter Card Settings</h4>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <!-- Twitter Card Type -->
                            <div class="col-md-6 mb-3">
                                <label for="seo_twitter_card" class="form-label">
                                    Twitter Card Type
                                </label>
                                <select id="seo_twitter_card" name="seo_twitter_card" class="form-select">
                                    <option value="summary" {{ old('seo_twitter_card', $settings['seo_twitter_card'] ?? 'summary') == 'summary' ? 'selected' : '' }}>summary</option>
                                    <option value="summary_large_image" {{ old('seo_twitter_card', $settings['seo_twitter_card'] ?? '') == 'summary_large_image' ? 'selected' : '' }}>summary_large_image</option>
                                    <option value="app" {{ old('seo_twitter_card', $settings['seo_twitter_card'] ?? '') == 'app' ? 'selected' : '' }}>app</option>
                                    <option value="player" {{ old('seo_twitter_card', $settings['seo_twitter_card'] ?? '') == 'player' ? 'selected' : '' }}>player</option>
                                </select>
                                @error('seo_twitter_card')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Twitter Site -->
                            <div class="col-md-6 mb-3">
                                <label for="seo_twitter_site" class="form-label">
                                    Twitter Site (@username)
                                </label>
                                <input
                                    id="seo_twitter_site"
                                    name="seo_twitter_site"
                                    type="text"
                                    maxlength="100"
                                    class="form-control"
                                    placeholder="e.g., @bankingcoaching"
                                    value="{{ old('seo_twitter_site', $settings['seo_twitter_site'] ?? '') }}"
                                />
                                @error('seo_twitter_site')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Twitter Title -->
                            <div class="col-md-12 mb-3">
                                <label for="seo_twitter_title" class="form-label">
                                    Twitter Title
                                </label>
                                <input
                                    id="seo_twitter_title"
                                    name="seo_twitter_title"
                                    type="text"
                                    maxlength="255"
                                    class="form-control"
                                    placeholder="e.g., Banking Coaching - Your Banking Career Starts Here"
                                    value="{{ old('seo_twitter_title', $settings['seo_twitter_title'] ?? '') }}"
                                />
                                @error('seo_twitter_title')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Twitter Description -->
                            <div class="col-md-12 mb-3">
                                <label for="seo_twitter_description" class="form-label">
                                    Twitter Description
                                </label>
                                <textarea
                                    id="seo_twitter_description"
                                    name="seo_twitter_description"
                                    rows="3"
                                    maxlength="500"
                                    class="form-control"
                                    placeholder="e.g., Comprehensive banking coaching courses to help you excel in your banking career."
                                >{{ old('seo_twitter_description', $settings['seo_twitter_description'] ?? '') }}</textarea>
                                @error('seo_twitter_description')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Twitter Image -->
                            <div class="col-md-12 mb-3">
                                <label for="seo_twitter_image" class="form-label">
                                    Twitter Image
                                </label>
                                <input
                                    id="twitter_image_input"
                                    type="file"
                                    accept="image/jpeg,image/png,image/jpg,image/gif,image/webp"
                                    class="form-control"
                                />
                                <input type="hidden" id="seo_twitter_image" name="seo_twitter_image" />
                                <small class="form-text text-muted d-block mt-1">
                                    <i class="ri-information-line"></i> Recommended size: 1200x675 pixels (16:9) for summary_large_image, 120x120 (1:1) for summary.
                                </small>
                                
                                <!-- Image Preview Section -->
                                <div id="twitter_image_preview_section" class="image-preview-section mt-3">
                                    <div class="border rounded p-3 bg-light">
                                        <div class="d-flex align-items-center gap-3">
                                            <img id="twitter_image_preview" src="" alt="Twitter Image Preview" class="img-thumbnail" style="max-width: 300px; max-height: 200px;">
                                            <div>
                                                <button type="button" id="twitter_change_image_btn" class="btn btn-sm btn-primary">
                                                    <i class="ri-image-edit-line me-1"></i> Change Image
                                                </button>
                                                <button type="button" id="twitter_remove_image_btn" class="btn btn-sm btn-danger">
                                                    <i class="ri-delete-bin-line me-1"></i> Remove
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                @if(isset($settings['seo_twitter_image']) && $settings['seo_twitter_image'])
                                    <div class="mt-2" id="twitter_existing_image">
                                        <img src="{{ asset('storage/' . $settings['seo_twitter_image']) }}" alt="Twitter Image" class="img-thumbnail" style="max-width: 300px; max-height: 200px;">
                                        <div class="mt-2">
                                            <a href="{{ route('admin.seo.delete-twitter-image') }}" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this image?')">
                                                <i class="ri-delete-bin-line"></i> Delete Image
                                            </a>
                                        </div>
                                    </div>
                                @endif
                                @error('seo_twitter_image')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Twitter Creator -->
                            <div class="col-md-12 mb-3">
                                <label for="seo_twitter_creator" class="form-label">
                                    Twitter Creator (@username)
                                </label>
                                <input
                                    id="seo_twitter_creator"
                                    name="seo_twitter_creator"
                                    type="text"
                                    maxlength="100"
                                    class="form-control"
                                    placeholder="e.g., @bankingcoaching"
                                    value="{{ old('seo_twitter_creator', $settings['seo_twitter_creator'] ?? '') }}"
                                />
                                @error('seo_twitter_creator')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Search Engine Verification -->
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title mb-0">Search Engine Verification</h4>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <!-- Google Site Verification -->
                            <div class="col-md-6 mb-3">
                                <label for="seo_google_site_verification" class="form-label">
                                    Google Site Verification Code
                                </label>
                                <input
                                    id="seo_google_site_verification"
                                    name="seo_google_site_verification"
                                    type="text"
                                    maxlength="255"
                                    class="form-control"
                                    placeholder="e.g., abc123xyz"
                                    value="{{ old('seo_google_site_verification', $settings['seo_google_site_verification'] ?? '') }}"
                                />
                                <small class="form-text text-muted d-block mt-1">
                                    <i class="ri-information-line"></i> Get this from Google Search Console.
                                </small>
                                @error('seo_google_site_verification')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Bing Verification -->
                            <div class="col-md-6 mb-3">
                                <label for="seo_bing_verification" class="form-label">
                                    Bing Verification Code
                                </label>
                                <input
                                    id="seo_bing_verification"
                                    name="seo_bing_verification"
                                    type="text"
                                    maxlength="255"
                                    class="form-control"
                                    placeholder="e.g., abc123xyz"
                                    value="{{ old('seo_bing_verification', $settings['seo_bing_verification'] ?? '') }}"
                                />
                                <small class="form-text text-muted d-block mt-1">
                                    <i class="ri-information-line"></i> Get this from Bing Webmaster Tools.
                                </small>
                                @error('seo_bing_verification')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Analytics / Tag Manager -->
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title mb-0">Analytics / Tag Manager</h4>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-info mb-4">
                            <i class="ri-information-line me-1"></i>
                            Leave a field empty to disable that script. If you fire Meta Pixel only from GTM, leave
                            <strong>Meta Pixel ID</strong> empty to avoid double Purchase events.
                            Conversion API requires Pixel ID + Access Token.
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="gtm_container_id" class="form-label">Google Tag Manager Container ID</label>
                                <input
                                    id="gtm_container_id"
                                    name="gtm_container_id"
                                    type="text"
                                    maxlength="32"
                                    class="form-control"
                                    placeholder="e.g., GTM-XXXXXXX"
                                    value="{{ old('gtm_container_id', $settings['gtm_container_id'] ?? '') }}"
                                />
                                @error('gtm_container_id')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="meta_pixel_id" class="form-label">Meta Pixel ID</label>
                                <input
                                    id="meta_pixel_id"
                                    name="meta_pixel_id"
                                    type="text"
                                    maxlength="32"
                                    class="form-control"
                                    placeholder="e.g., 123456789012345"
                                    value="{{ old('meta_pixel_id', $settings['meta_pixel_id'] ?? '') }}"
                                />
                                @error('meta_pixel_id')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="meta_capi_access_token" class="form-label">Meta Conversion API Access Token</label>
                                <input
                                    id="meta_capi_access_token"
                                    name="meta_capi_access_token"
                                    type="password"
                                    maxlength="512"
                                    class="form-control"
                                    autocomplete="new-password"
                                    placeholder="{{ !empty($metaCapiTokenSaved) ? 'Token saved — enter a new value to replace' : 'Paste access token' }}"
                                />
                                @if(!empty($metaCapiTokenSaved))
                                    <div class="form-check mt-2">
                                        <input class="form-check-input" type="checkbox" value="1" id="meta_capi_clear_token" name="meta_capi_clear_token">
                                        <label class="form-check-label" for="meta_capi_clear_token">
                                            Clear saved access token
                                        </label>
                                    </div>
                                @endif
                                @error('meta_capi_access_token')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="meta_capi_test_event_code" class="form-label">Meta CAPI Test Event Code (optional)</label>
                                <input
                                    id="meta_capi_test_event_code"
                                    name="meta_capi_test_event_code"
                                    type="text"
                                    maxlength="100"
                                    class="form-control"
                                    placeholder="From Events Manager → Test events"
                                    value="{{ old('meta_capi_test_event_code', $settings['meta_capi_test_event_code'] ?? '') }}"
                                />
                                @error('meta_capi_test_event_code')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
                                <i class="ri-close-line me-1"></i> Cancel
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="ri-save-line me-1"></i> Update SEO Settings
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<!-- OG Image Cropper Modal -->
<div class="modal fade" id="ogImageCropperModal" tabindex="-1" role="dialog" aria-labelledby="ogImageCropperModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="ogImageCropperModalLabel">
                    <i class="ri-crop-line me-1"></i> Crop OG Image
                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-info mb-3">
                    <p class="mb-2 small">Adjust the crop area below. Recommended: 1200x630 pixels (1.91:1 aspect ratio) for optimal social media sharing.</p>
                    <div class="d-flex gap-2">
                        <button type="button" id="og_set_aspect_ratio_btn" class="btn btn-sm btn-primary">
                            <i class="ri-aspect-ratio-line me-1"></i> Set 1.91:1 Ratio
                        </button>
                        <button type="button" id="og_reset_cropper_btn" class="btn btn-sm btn-secondary">
                            <i class="ri-refresh-line me-1"></i> Reset
                        </button>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-8">
                        <div class="border rounded p-2 bg-white" style="min-height: 400px;">
                            <img id="og_cropper_image" class="cropper-image" style="max-width: 100%; display: block;" />
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Preview (1200x630)</label>
                        <div class="ratio" style="padding-bottom: 52.5%; background: #f8f9fa; border-radius: 4px; border: 1px solid #dee2e6;">
                            <img id="og_preview_image" class="cropper-preview" style="width: 100%; height: 100%; object-fit: cover; position: absolute; top: 0; left: 0;" />
                        </div>
                        <p class="text-muted small mb-0 mt-2">
                            This preview shows how the cropped area will appear when shared on social media.
                        </p>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="button" id="og_apply_crop_btn" class="btn btn-primary">
                    <i class="ri-check-line me-1"></i> Apply Crop
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Twitter Image Cropper Modal -->
<div class="modal fade" id="twitterImageCropperModal" tabindex="-1" role="dialog" aria-labelledby="twitterImageCropperModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="twitterImageCropperModalLabel">
                    <i class="ri-crop-line me-1"></i> Crop Twitter Image
                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-info mb-3">
                    <p class="mb-2 small">Adjust the crop area below. Recommended: 1200x675 pixels (16:9) for summary_large_image or 120x120 (1:1) for summary.</p>
                    <div class="d-flex gap-2">
                        <button type="button" id="twitter_set_aspect_ratio_16_9_btn" class="btn btn-sm btn-primary">
                            <i class="ri-aspect-ratio-line me-1"></i> Set 16:9 Ratio
                        </button>
                        <button type="button" id="twitter_set_aspect_ratio_1_1_btn" class="btn btn-sm btn-primary">
                            <i class="ri-aspect-ratio-line me-1"></i> Set 1:1 Ratio
                        </button>
                        <button type="button" id="twitter_reset_cropper_btn" class="btn btn-sm btn-secondary">
                            <i class="ri-refresh-line me-1"></i> Reset
                        </button>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-8">
                        <div class="border rounded p-2 bg-white" style="min-height: 400px;">
                            <img id="twitter_cropper_image" class="cropper-image" style="max-width: 100%; display: block;" />
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Preview</label>
                        <div class="ratio ratio-16x9 bg-light rounded border mb-2">
                            <img id="twitter_preview_image" class="cropper-preview" style="width: 100%; height: 100%; object-fit: cover;" />
                        </div>
                        <p class="text-muted small mb-0">
                            This preview shows how the cropped area will appear on Twitter.
                        </p>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="button" id="twitter_apply_crop_btn" class="btn btn-primary">
                    <i class="ri-check-line me-1"></i> Apply Crop
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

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
    
    initializeOgImageCropper();
    initializeTwitterImageCropper();
});

// OG Image Cropper
function initializeOgImageCropper() {
    'use strict';

    let ogCropper = null;
    let ogCurrentImageSrc = null;
    const $ogImageInput = $('#og_image_input');
    const $ogImagePreviewSection = $('#og_image_preview_section');
    const $ogImagePreview = $('#og_image_preview');
    const $ogChangeImageBtn = $('#og_change_image_btn');
    const $ogRemoveImageBtn = $('#og_remove_image_btn');
    const $ogCropperImage = $('#og_cropper_image');
    const $ogPreviewImage = $('#og_preview_image');
    const $ogImageHiddenInput = $('#seo_og_image');
    const $ogSetAspectRatioBtn = $('#og_set_aspect_ratio_btn');
    const $ogResetCropperBtn = $('#og_reset_cropper_btn');
    const $ogApplyCropBtn = $('#og_apply_crop_btn');
    const $ogImageCropperModal = $('#ogImageCropperModal');
    const $ogExistingImage = $('#og_existing_image');
    let ogModal = null;

    // Initialize Bootstrap modal
    if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
        ogModal = new bootstrap.Modal($ogImageCropperModal[0]);
    } else {
        ogModal = {
            show: function() {
                $ogImageCropperModal.modal('show');
            },
            hide: function() {
                $ogImageCropperModal.modal('hide');
            }
        };
    }

    // Handle image file selection
    $ogImageInput.on('change', function(event) {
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
            ogCurrentImageSrc = e.target.result;
            openOgCropperModal(e.target.result);
        };
        reader.readAsDataURL(file);
    });

    // Handle change image button
    $ogChangeImageBtn.on('click', function() {
        $ogImageInput.click();
    });

    // Handle remove image button
    $ogRemoveImageBtn.on('click', function() {
        $ogImageHiddenInput.val('');
        $ogImagePreviewSection.removeClass('show');
        $ogImagePreview.attr('src', '');
        $ogImageInput.val('');
        if ($ogExistingImage.length) {
            $ogExistingImage.show();
        }
    });

    // Open cropper modal
    function openOgCropperModal(imageSrc) {
        ogCurrentImageSrc = imageSrc;
        ogModal.show();
    }

    // Initialize cropper when modal is shown
    $ogImageCropperModal.on('shown.bs.modal', function() {
        if (ogCurrentImageSrc) {
            setTimeout(function() {
                initOgCropper(ogCurrentImageSrc);
            }, 100);
        }
    });

    // Initialize CropperJS
    function initOgCropper(imageSrc) {
        destroyOgCropper();
        
        if ($ogCropperImage.length === 0) {
            return;
        }
        
        $ogCropperImage.attr('src', imageSrc);
        
        $ogCropperImage.off('load').on('load', function() {
            try {
                $ogCropperImage.cropper({
                    aspectRatio: 1.91 / 1, // 1200x630 ratio
                    viewMode: 1,
                    dragMode: 'move',
                    autoCropArea: 1,
                    restore: false,
                    guides: true,
                    center: true,
                    highlight: false,
                    cropBoxMovable: true,
                    cropBoxResizable: true,
                    toggleable: false,
                    ready: function() {
                        updateOgPreview();
                    },
                    crop: function() {
                        updateOgPreview();
                    }
                });
                
                ogCropper = $ogCropperImage.data('cropper');
            } catch (error) {
                alert('Error initializing image cropper: ' + error.message);
            }
        });
        
        $ogCropperImage.off('error').on('error', function() {
            alert('Error loading image. Please try again.');
        });
        
        const cropperImageEl = $ogCropperImage[0];
        if (cropperImageEl.complete && cropperImageEl.naturalWidth > 0) {
            $ogCropperImage.trigger('load');
        }
    }

    // Update preview image
    function updateOgPreview() {
        if (ogCropper && $ogPreviewImage.length > 0) {
            const canvas = ogCropper.getCroppedCanvas({
                width: 1200,
                height: 630,
            });
            if (canvas) {
                $ogPreviewImage.attr('src', canvas.toDataURL());
            }
        }
    }

    // Set aspect ratio
    $ogSetAspectRatioBtn.on('click', function() {
        if (ogCropper) {
            ogCropper.setAspectRatio(1.91 / 1);
        }
    });

    // Reset cropper
    $ogResetCropperBtn.on('click', function() {
        if (ogCropper) {
            ogCropper.reset();
        }
    });

    // Apply crop
    $ogApplyCropBtn.on('click', function() {
        if (!ogCropper) {
            alert('Please wait for the cropper to initialize');
            return;
        }

        const canvas = ogCropper.getCroppedCanvas({
            width: 1200,
            height: 630,
            imageSmoothingEnabled: true,
            imageSmoothingQuality: 'high',
        });
        
        if (!canvas) {
            alert('Failed to get cropped canvas');
            return;
        }
        
        const croppedImageData = canvas.toDataURL('image/jpeg', 0.9);
        
        // Set the cropped image data
        $ogImageHiddenInput.val(croppedImageData);
        
        // Update preview
        $ogImagePreview.attr('src', croppedImageData);
        $ogImagePreviewSection.addClass('show');
        if ($ogExistingImage.length) {
            $ogExistingImage.hide();
        }
        
        // Hide modal
        ogModal.hide();
        
        // Destroy cropper
        destroyOgCropper();
    });

    // Destroy cropper
    function destroyOgCropper() {
        if ($ogCropperImage.length > 0 && $ogCropperImage.data('cropper')) {
            $ogCropperImage.cropper('destroy');
        }
        ogCropper = null;
    }

    // Cleanup when modal is hidden
    $ogImageCropperModal.on('hidden.bs.modal', function() {
        destroyOgCropper();
    });
}

// Twitter Image Cropper
function initializeTwitterImageCropper() {
    'use strict';

    let twitterCropper = null;
    let twitterCurrentImageSrc = null;
    let twitterAspectRatio = 16 / 9; // Default to 16:9
    const $twitterImageInput = $('#twitter_image_input');
    const $twitterImagePreviewSection = $('#twitter_image_preview_section');
    const $twitterImagePreview = $('#twitter_image_preview');
    const $twitterChangeImageBtn = $('#twitter_change_image_btn');
    const $twitterRemoveImageBtn = $('#twitter_remove_image_btn');
    const $twitterCropperImage = $('#twitter_cropper_image');
    const $twitterPreviewImage = $('#twitter_preview_image');
    const $twitterImageHiddenInput = $('#seo_twitter_image');
    const $twitterSetAspectRatio16_9Btn = $('#twitter_set_aspect_ratio_16_9_btn');
    const $twitterSetAspectRatio1_1Btn = $('#twitter_set_aspect_ratio_1_1_btn');
    const $twitterResetCropperBtn = $('#twitter_reset_cropper_btn');
    const $twitterApplyCropBtn = $('#twitter_apply_crop_btn');
    const $twitterImageCropperModal = $('#twitterImageCropperModal');
    const $twitterExistingImage = $('#twitter_existing_image');
    let twitterModal = null;

    // Initialize Bootstrap modal
    if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
        twitterModal = new bootstrap.Modal($twitterImageCropperModal[0]);
    } else {
        twitterModal = {
            show: function() {
                $twitterImageCropperModal.modal('show');
            },
            hide: function() {
                $twitterImageCropperModal.modal('hide');
            }
        };
    }

    // Handle image file selection
    $twitterImageInput.on('change', function(event) {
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
            twitterCurrentImageSrc = e.target.result;
            openTwitterCropperModal(e.target.result);
        };
        reader.readAsDataURL(file);
    });

    // Handle change image button
    $twitterChangeImageBtn.on('click', function() {
        $twitterImageInput.click();
    });

    // Handle remove image button
    $twitterRemoveImageBtn.on('click', function() {
        $twitterImageHiddenInput.val('');
        $twitterImagePreviewSection.removeClass('show');
        $twitterImagePreview.attr('src', '');
        $twitterImageInput.val('');
        if ($twitterExistingImage.length) {
            $twitterExistingImage.show();
        }
    });

    // Open cropper modal
    function openTwitterCropperModal(imageSrc) {
        twitterCurrentImageSrc = imageSrc;
        twitterModal.show();
    }

    // Initialize cropper when modal is shown
    $twitterImageCropperModal.on('shown.bs.modal', function() {
        if (twitterCurrentImageSrc) {
            setTimeout(function() {
                initTwitterCropper(twitterCurrentImageSrc);
            }, 100);
        }
    });

    // Initialize CropperJS
    function initTwitterCropper(imageSrc) {
        destroyTwitterCropper();
        
        if ($twitterCropperImage.length === 0) {
            return;
        }
        
        $twitterCropperImage.attr('src', imageSrc);
        
        $twitterCropperImage.off('load').on('load', function() {
            try {
                $twitterCropperImage.cropper({
                    aspectRatio: twitterAspectRatio,
                    viewMode: 1,
                    dragMode: 'move',
                    autoCropArea: 1,
                    restore: false,
                    guides: true,
                    center: true,
                    highlight: false,
                    cropBoxMovable: true,
                    cropBoxResizable: true,
                    toggleable: false,
                    ready: function() {
                        updateTwitterPreview();
                    },
                    crop: function() {
                        updateTwitterPreview();
                    }
                });
                
                twitterCropper = $twitterCropperImage.data('cropper');
            } catch (error) {
                alert('Error initializing image cropper: ' + error.message);
            }
        });
        
        $twitterCropperImage.off('error').on('error', function() {
            alert('Error loading image. Please try again.');
        });
        
        const cropperImageEl = $twitterCropperImage[0];
        if (cropperImageEl.complete && cropperImageEl.naturalWidth > 0) {
            $twitterCropperImage.trigger('load');
        }
    }

    // Update preview image
    function updateTwitterPreview() {
        if (twitterCropper && $twitterPreviewImage.length > 0) {
            let width, height;
            if (twitterAspectRatio === 16 / 9) {
                width = 1200;
                height = 675;
            } else {
                width = 120;
                height = 120;
            }
            
            const canvas = twitterCropper.getCroppedCanvas({
                width: width,
                height: height,
            });
            if (canvas) {
                $twitterPreviewImage.attr('src', canvas.toDataURL());
            }
        }
    }

    // Set 16:9 aspect ratio
    $twitterSetAspectRatio16_9Btn.on('click', function() {
        twitterAspectRatio = 16 / 9;
        if (twitterCropper) {
            twitterCropper.setAspectRatio(twitterAspectRatio);
            updateTwitterPreview();
        }
    });

    // Set 1:1 aspect ratio
    $twitterSetAspectRatio1_1Btn.on('click', function() {
        twitterAspectRatio = 1 / 1;
        if (twitterCropper) {
            twitterCropper.setAspectRatio(twitterAspectRatio);
            updateTwitterPreview();
        }
    });

    // Reset cropper
    $twitterResetCropperBtn.on('click', function() {
        if (twitterCropper) {
            twitterCropper.reset();
        }
    });

    // Apply crop
    $twitterApplyCropBtn.on('click', function() {
        if (!twitterCropper) {
            alert('Please wait for the cropper to initialize');
            return;
        }

        let width, height;
        if (twitterAspectRatio === 16 / 9) {
            width = 1200;
            height = 675;
        } else {
            width = 120;
            height = 120;
        }

        const canvas = twitterCropper.getCroppedCanvas({
            width: width,
            height: height,
            imageSmoothingEnabled: true,
            imageSmoothingQuality: 'high',
        });
        
        if (!canvas) {
            alert('Failed to get cropped canvas');
            return;
        }
        
        const croppedImageData = canvas.toDataURL('image/jpeg', 0.9);
        
        // Set the cropped image data
        $twitterImageHiddenInput.val(croppedImageData);
        
        // Update preview
        $twitterImagePreview.attr('src', croppedImageData);
        $twitterImagePreviewSection.addClass('show');
        if ($twitterExistingImage.length) {
            $twitterExistingImage.hide();
        }
        
        // Hide modal
        twitterModal.hide();
        
        // Destroy cropper
        destroyTwitterCropper();
    });

    // Destroy cropper
    function destroyTwitterCropper() {
        if ($twitterCropperImage.length > 0 && $twitterCropperImage.data('cropper')) {
            $twitterCropperImage.cropper('destroy');
        }
        twitterCropper = null;
    }

    // Cleanup when modal is hidden
    $twitterImageCropperModal.on('hidden.bs.modal', function() {
        destroyTwitterCropper();
    });
}
</script>
@endpush

