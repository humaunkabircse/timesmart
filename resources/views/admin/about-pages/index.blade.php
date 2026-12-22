@extends('layouts.admin')

@section('title', 'About Page Settings')

@push('styles')
<style>
    .ck-editor__editable {
        min-height: 500px !important;
        max-height: 500px !important;
        overflow-y: auto;
    }
</style>
@endpush

@push('scripts')
<!-- CKEditor 5 Classic Editor -->
<script src="https://cdn.ckeditor.com/ckeditor5/41.1.0/classic/ckeditor.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize CKEditor 5 for At a Glance section
    if (document.querySelector('#about_at_a_glance_content')) {
        ClassicEditor
            .create(document.querySelector('#about_at_a_glance_content'), {
                toolbar: {
                    items: [
                        'heading',
                        '|',
                        'bold',
                        'italic',
                        'underline',
                        'strikethrough',
                        '|',
                        'fontSize',
                        'fontColor',
                        'fontBackgroundColor',
                        '|',
                        'bulletedList',
                        'numberedList',
                        '|',
                        'outdent',
                        'indent',
                        '|',
                        'alignment',
                        '|',
                        'link',
                        'insertTable',
                        'blockQuote',
                        'codeBlock',
                        '|',
                        'undo',
                        'redo'
                    ],
                    shouldNotGroupWhenFull: true
                },
                heading: {
                    options: [
                        { model: 'paragraph', title: 'Paragraph', class: 'ck-heading_paragraph' },
                        { model: 'heading1', view: 'h1', title: 'Heading 1', class: 'ck-heading_heading1' },
                        { model: 'heading2', view: 'h2', title: 'Heading 2', class: 'ck-heading_heading2' },
                        { model: 'heading3', view: 'h3', title: 'Heading 3', class: 'ck-heading_heading3' },
                        { model: 'heading4', view: 'h4', title: 'Heading 4', class: 'ck-heading_heading4' },
                        { model: 'heading5', view: 'h5', title: 'Heading 5', class: 'ck-heading_heading5' },
                        { model: 'heading6', view: 'h6', title: 'Heading 6', class: 'ck-heading_heading6' }
                    ]
                },
                fontSize: {
                    options: [9, 11, 13, 'default', 17, 19, 21, 27, 35],
                    supportAllValues: true
                },
                fontColor: {
                    colors: [
                        { color: 'hsl(0, 0%, 0%)', label: 'Black' },
                        { color: 'hsl(0, 0%, 30%)', label: 'Dim grey' },
                        { color: 'hsl(0, 0%, 60%)', label: 'Grey' },
                        { color: 'hsl(0, 0%, 90%)', label: 'Light grey' },
                        { color: 'hsl(0, 0%, 100%)', label: 'White', hasBorder: true },
                        { color: 'hsl(0, 75%, 60%)', label: 'Red' },
                        { color: 'hsl(30, 75%, 60%)', label: 'Orange' },
                        { color: 'hsl(60, 75%, 60%)', label: 'Yellow' },
                        { color: 'hsl(90, 75%, 60%)', label: 'Light green' },
                        { color: 'hsl(120, 75%, 60%)', label: 'Green' },
                        { color: 'hsl(150, 75%, 60%)', label: 'Aquamarine' },
                        { color: 'hsl(180, 75%, 60%)', label: 'Turquoise' },
                        { color: 'hsl(210, 75%, 60%)', label: 'Light blue' },
                        { color: 'hsl(240, 75%, 60%)', label: 'Blue' },
                        { color: 'hsl(270, 75%, 60%)', label: 'Purple' }
                    ]
                },
                fontBackgroundColor: {
                    colors: [
                        { color: 'hsl(0, 75%, 60%)', label: 'Red' },
                        { color: 'hsl(30, 75%, 60%)', label: 'Orange' },
                        { color: 'hsl(60, 75%, 60%)', label: 'Yellow' },
                        { color: 'hsl(90, 75%, 60%)', label: 'Light green' },
                        { color: 'hsl(120, 75%, 60%)', label: 'Green' },
                        { color: 'hsl(150, 75%, 60%)', label: 'Aquamarine' },
                        { color: 'hsl(180, 75%, 60%)', label: 'Turquoise' },
                        { color: 'hsl(210, 75%, 60%)', label: 'Light blue' },
                        { color: 'hsl(240, 75%, 60%)', label: 'Blue' },
                        { color: 'hsl(270, 75%, 60%)', label: 'Purple' },
                        { color: 'hsl(0, 0%, 0%)', label: 'Black' },
                        { color: 'hsl(0, 0%, 30%)', label: 'Dim grey' },
                        { color: 'hsl(0, 0%, 60%)', label: 'Grey' },
                        { color: 'hsl(0, 0%, 90%)', label: 'Light grey' },
                        { color: 'hsl(0, 0%, 100%)', label: 'White', hasBorder: true }
                    ]
                },
                list: {
                    properties: {
                        styles: true,
                        startIndex: true,
                        reversed: true
                    }
                },
                table: {
                    contentToolbar: [
                        'tableColumn',
                        'tableRow',
                        'mergeTableCells',
                        'tableCellProperties',
                        'tableProperties'
                    ]
                },
                placeholder: 'Enter description here...',
                language: 'en'
            })
            .then(editor => {
                window.atAGlanceEditor = editor;
                
                // Sync content before form submission
                const form = document.querySelector('form[action*="about-pages"]');
                if (form) {
                    form.addEventListener('submit', function(e) {
                        editor.updateSourceElement();
                    });
                }
            })
            .catch(error => {
                console.error('Error initializing CKEditor for At a Glance:', error);
            });
    }
    // Features management
    const featuresContainer = document.getElementById('featuresContainer');
    let featureIndex = {{ count($features ?? []) }};

    // Available icons for features - Banking & Education focused
    const featureIcons = [
        // Education & Learning
        { value: 'ri-graduation-cap-line', label: 'Education', icon: '<i class="ri-graduation-cap-line"></i>' },
        { value: 'ri-book-open-line', label: 'Learning', icon: '<i class="ri-book-open-line"></i>' },
        { value: 'ri-book-read-line', label: 'Study Materials', icon: '<i class="ri-book-read-line"></i>' },
        { value: 'ri-file-list-line', label: 'Course Content', icon: '<i class="ri-file-list-line"></i>' },
        { value: 'ri-video-line', label: 'Video Lessons', icon: '<i class="ri-video-line"></i>' },
        { value: 'ri-presentation-line', label: 'Presentations', icon: '<i class="ri-presentation-line"></i>' },
        { value: 'ri-question-answer-line', label: 'Q&A Sessions', icon: '<i class="ri-question-answer-line"></i>' },
        { value: 'ri-file-paper-line', label: 'Hand Notes', icon: '<i class="ri-file-paper-line"></i>' },
        { value: 'ri-stack-line', label: 'Comprehensive Curriculum', icon: '<i class="ri-stack-line"></i>' },
        
        // Banking & Finance
        { value: 'ri-bank-line', label: 'Banking Expertise', icon: '<i class="ri-bank-line"></i>' },
        { value: 'ri-money-dollar-circle-line', label: 'Financial Knowledge', icon: '<i class="ri-money-dollar-circle-line"></i>' },
        { value: 'ri-exchange-dollar-line', label: 'Banking Operations', icon: '<i class="ri-exchange-dollar-line"></i>' },
        { value: 'ri-wallet-line', label: 'Banking Services', icon: '<i class="ri-wallet-line"></i>' },
        { value: 'ri-calculator-line', label: 'Financial Calculations', icon: '<i class="ri-calculator-line"></i>' },
        { value: 'ri-file-chart-line', label: 'Financial Analysis', icon: '<i class="ri-file-chart-line"></i>' },
        
        // Instructors & Support
        { value: 'ri-user-star-line', label: 'Expert Instructors', icon: '<i class="ri-user-star-line"></i>' },
        { value: 'ri-team-line', label: 'Expert Team', icon: '<i class="ri-team-line"></i>' },
        { value: 'ri-customer-service-line', label: '24/7 Support', icon: '<i class="ri-customer-service-line"></i>' },
        { value: 'ri-group-line', label: 'Community Support', icon: '<i class="ri-group-line"></i>' },
        { value: 'ri-message-line', label: 'Live Chat', icon: '<i class="ri-message-line"></i>' },
        
        // Progress & Achievement
        { value: 'ri-bar-chart-line', label: 'Progress Tracking', icon: '<i class="ri-bar-chart-line"></i>' },
        { value: 'ri-file-certificate-line', label: 'Certification', icon: '<i class="ri-file-certificate-line"></i>' },
        { value: 'ri-award-line', label: 'Recognition', icon: '<i class="ri-award-line"></i>' },
        { value: 'ri-trophy-line', label: 'Success Rate', icon: '<i class="ri-trophy-line"></i>' },
        { value: 'ri-medal-line', label: 'Achievement', icon: '<i class="ri-medal-line"></i>' },
        { value: 'ri-star-line', label: 'Excellence', icon: '<i class="ri-star-line"></i>' },
        
        // Flexibility & Access
        { value: 'ri-time-line', label: 'Flexible Learning', icon: '<i class="ri-time-line"></i>' },
        { value: 'ri-calendar-check-line', label: 'Scheduled Classes', icon: '<i class="ri-calendar-check-line"></i>' },
        { value: 'ri-global-line', label: 'Global Access', icon: '<i class="ri-global-line"></i>' },
        { value: 'ri-device-line', label: 'Any Device', icon: '<i class="ri-device-line"></i>' },
        { value: 'ri-download-line', label: 'Download Materials', icon: '<i class="ri-download-line"></i>' },
        
        // Trust & Quality
        { value: 'ri-shield-check-line', label: 'Trusted Platform', icon: '<i class="ri-shield-check-line"></i>' },
        { value: 'ri-verified-badge-line', label: 'Verified Content', icon: '<i class="ri-verified-badge-line"></i>' },
        { value: 'ri-checkbox-circle-line', label: 'Quality Assured', icon: '<i class="ri-checkbox-circle-line"></i>' },
        
        // Innovation & Growth
        { value: 'ri-lightbulb-line', label: 'Innovation', icon: '<i class="ri-lightbulb-line"></i>' },
        { value: 'ri-rocket-line', label: 'Career Growth', icon: '<i class="ri-rocket-line"></i>' },
        { value: 'ri-target-line', label: 'Goal Achievement', icon: '<i class="ri-target-line"></i>' },
        { value: 'ri-briefcase-line', label: 'Professional Development', icon: '<i class="ri-briefcase-line"></i>' },
        { value: 'ri-handshake-line', label: 'Industry Connections', icon: '<i class="ri-handshake-line"></i>' }
    ];

    function addFeature(title = '', description = '', icon = 'ri-graduation-cap-line') {
        if (!featureIcons || featureIcons.length === 0) {
            console.error('featureIcons array is not defined or empty');
            return;
        }
        
        const iconOptions = featureIcons.map(iconOption => 
            `<option value="${iconOption.value}" ${iconOption.value === icon ? 'selected' : ''}>${iconOption.label}</option>`
        ).join('');
        
        const featureHtml = `
            <div class="feature-item card mb-3" data-index="${featureIndex}">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="mb-0">Feature ${featureIndex + 1}</h6>
                        <button type="button" class="btn btn-sm btn-danger remove-feature">
                            <i class="ri-delete-bin-line"></i> Remove
                        </button>
                    </div>
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Title</label>
                            <input type="text" name="about_features[${featureIndex}][title]" class="form-control" value="${title}" placeholder="e.g., Expert Instructors">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Icon</label>
                            <select name="about_features[${featureIndex}][icon]" class="form-select feature-icon-select" required>
                                ${iconOptions}
                            </select>
                            <small class="form-text text-muted d-block mt-1">
                                <i class="ri-information-line"></i> Select an icon for this feature
                            </small>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Icon Preview</label>
                            <div class="border rounded p-2 bg-light d-flex align-items-center justify-center feature-icon-preview" style="height: 40px;">
                                <i class="${icon}" style="font-size: 24px;"></i>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Description</label>
                            <textarea name="about_features[${featureIndex}][description]" class="form-control" rows="2" placeholder="e.g., Learn from industry veterans...">${description}</textarea>
                        </div>
                    </div>
                </div>
            </div>
        `;
        featuresContainer.insertAdjacentHTML('beforeend', featureHtml);
        
        // Add event listener for icon change
        const newFeature = featuresContainer.lastElementChild;
        const iconSelect = newFeature.querySelector('.feature-icon-select');
        const iconPreview = newFeature.querySelector('.feature-icon-preview');
        
        if (iconSelect && iconPreview) {
            iconSelect.addEventListener('change', function() {
                const selectedIcon = this.value;
                iconPreview.innerHTML = `<i class="${selectedIcon}" style="font-size: 24px;"></i>`;
            });
        }
        
        featureIndex++;
    }

    document.getElementById('addFeature').addEventListener('click', function() {
        addFeature('', '', 'ri-graduation-cap-line');
    });

    featuresContainer.addEventListener('click', function(e) {
        if (e.target.closest('.remove-feature')) {
            e.target.closest('.feature-item').remove();
        }
    });

    // Handle icon selection changes for existing features
    featuresContainer.addEventListener('change', function(e) {
        if (e.target.classList.contains('feature-icon-select')) {
            const selectedIcon = e.target.value;
            const featureItem = e.target.closest('.feature-item');
            const iconPreview = featureItem.querySelector('.feature-icon-preview');
            if (iconPreview) {
                iconPreview.innerHTML = `<i class="${selectedIcon}" style="font-size: 24px;"></i>`;
            }
        }
    });

    // Stats management
    const statsContainer = document.getElementById('statsContainer');
    let statIndex = {{ count($stats ?? []) }};

    function addStat(value = '', label = '') {
        const statHtml = `
            <div class="stat-item card mb-3" data-index="${statIndex}">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="mb-0">Stat ${statIndex + 1}</h6>
                        <button type="button" class="btn btn-sm btn-danger remove-stat">
                            <i class="ri-delete-bin-line"></i> Remove
                        </button>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Value</label>
                            <input type="text" name="about_stats[${statIndex}][value]" class="form-control" value="${value}" placeholder="e.g., 50,000+">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Label</label>
                            <input type="text" name="about_stats[${statIndex}][label]" class="form-control" value="${label}" placeholder="e.g., Students Enrolled">
                        </div>
                    </div>
                </div>
            </div>
        `;
        statsContainer.insertAdjacentHTML('beforeend', statHtml);
        statIndex++;
    }

    document.getElementById('addStat').addEventListener('click', function() {
        addStat();
    });

    statsContainer.addEventListener('click', function(e) {
        if (e.target.closest('.remove-stat')) {
            e.target.closest('.stat-item').remove();
        }
    });
});
</script>
@endpush

@section('content')
<div class="container-fluid">
    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">About Page Settings</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                        <li class="breadcrumb-item"><a href="javascript: void(0);">Pages</a></li>
                        <li class="breadcrumb-item active">About Page</li>
                    </ol>
                </div>
            </div>
            <p class="text-muted">Manage the content displayed on the About Us page.</p>
        </div>
    </div>
    <!-- end page title -->

    <form action="{{ route('admin.about-pages.update') }}" method="POST">
        @csrf
        @method('PUT')

        <!-- Hero Section -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="card-title mb-0">Hero Section</h4>
                        <div class="form-check form-switch">
                            <input type="hidden" name="about_hero_enabled" value="0">
                            <input
                                type="checkbox"
                                id="about_hero_enabled"
                                name="about_hero_enabled"
                                value="1"
                                class="form-check-input"
                                {{ old('about_hero_enabled', $settings['about_hero_enabled'] ?? '1') ? 'checked' : '' }}
                            />
                            <label for="about_hero_enabled" class="form-check-label">
                                <strong>Enable Section</strong>
                            </label>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label for="about_hero_title" class="form-label">Hero Title</label>
                                <input
                                    id="about_hero_title"
                                    name="about_hero_title"
                                    type="text"
                                    maxlength="255"
                                    class="form-control"
                                    placeholder="e.g., About BankingCoaching"
                                    value="{{ old('about_hero_title', $settings['about_hero_title'] ?? '') }}"
                                />
                                @error('about_hero_title')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-12">
                                <label for="about_hero_description" class="form-label">Hero Description</label>
                                <textarea
                                    id="about_hero_description"
                                    name="about_hero_description"
                                    rows="2"
                                    maxlength="500"
                                    class="form-control"
                                    placeholder="e.g., Empowering banking professionals with world-class education and training"
                                >{{ old('about_hero_description', $settings['about_hero_description'] ?? '') }}</textarea>
                                @error('about_hero_description')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Mission & Vision Section -->
        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="card-title mb-0">Mission</h4>
                        <div class="form-check form-switch">
                            <input type="hidden" name="about_mission_vision_enabled" value="0">
                            <input
                                type="checkbox"
                                id="about_mission_vision_enabled"
                                name="about_mission_vision_enabled"
                                value="1"
                                class="form-check-input"
                                {{ old('about_mission_vision_enabled', $settings['about_mission_vision_enabled'] ?? '1') ? 'checked' : '' }}
                            />
                            <label for="about_mission_vision_enabled" class="form-check-label">
                                <strong>Enable</strong>
                            </label>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="about_mission_title" class="form-label">Mission Title</label>
                            <input
                                id="about_mission_title"
                                name="about_mission_title"
                                type="text"
                                maxlength="255"
                                class="form-control"
                                placeholder="e.g., Our Mission"
                                value="{{ old('about_mission_title', $settings['about_mission_title'] ?? '') }}"
                            />
                            @error('about_mission_title')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>
                        <div>
                            <label for="about_mission_description" class="form-label">Mission Description</label>
                            <textarea
                                id="about_mission_description"
                                name="about_mission_description"
                                rows="5"
                                class="form-control"
                                placeholder="Enter mission description..."
                            >{{ old('about_mission_description', $settings['about_mission_description'] ?? '') }}</textarea>
                            @error('about_mission_description')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title mb-0">Vision</h4>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="about_vision_title" class="form-label">Vision Title</label>
                            <input
                                id="about_vision_title"
                                name="about_vision_title"
                                type="text"
                                maxlength="255"
                                class="form-control"
                                placeholder="e.g., Our Vision"
                                value="{{ old('about_vision_title', $settings['about_vision_title'] ?? '') }}"
                            />
                            @error('about_vision_title')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>
                        <div>
                            <label for="about_vision_description" class="form-label">Vision Description</label>
                            <textarea
                                id="about_vision_description"
                                name="about_vision_description"
                                rows="5"
                                class="form-control"
                                placeholder="Enter vision description..."
                            >{{ old('about_vision_description', $settings['about_vision_description'] ?? '') }}</textarea>
                            @error('about_vision_description')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- At a Glance Section -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="card-title mb-0">At a Glance Section</h4>
                        <div class="form-check form-switch">
                            <input type="hidden" name="about_at_a_glance_enabled" value="0">
                            <input
                                type="checkbox"
                                id="about_at_a_glance_enabled"
                                name="about_at_a_glance_enabled"
                                value="1"
                                class="form-check-input"
                                {{ old('about_at_a_glance_enabled', $settings['about_at_a_glance_enabled'] ?? '1') ? 'checked' : '' }}
                            />
                            <label for="about_at_a_glance_enabled" class="form-check-label">
                                <strong>Enable Section</strong>
                            </label>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label for="about_at_a_glance_title" class="form-label">Section Title</label>
                                <input
                                    id="about_at_a_glance_title"
                                    name="about_at_a_glance_title"
                                    type="text"
                                    maxlength="255"
                                    class="form-control"
                                    placeholder="e.g., At a Glance"
                                    value="{{ old('about_at_a_glance_title', $settings['about_at_a_glance_title'] ?? 'At a Glance') }}"
                                />
                                @error('about_at_a_glance_title')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-12">
                                <label for="about_at_a_glance_content" class="form-label">Description</label>
                                <textarea
                                    id="about_at_a_glance_content"
                                    name="about_at_a_glance_content"
                                    class="form-control"
                                    rows="15"
                                    placeholder="Enter description here..."
                                    style="min-height: 500px;"
                                >{{ old('about_at_a_glance_content', $settings['about_at_a_glance_content'] ?? '') }}</textarea>
                                <small class="form-text text-muted d-block mt-1">
                                    <i class="ri-information-line"></i> Use the rich text editor to format your content. HTML formatting is supported.
                                </small>
                                @error('about_at_a_glance_content')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Why Choose Us Section -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="card-title mb-0">Why Choose Us Section</h4>
                        <div class="form-check form-switch">
                            <input type="hidden" name="about_why_choose_enabled" value="0">
                            <input
                                type="checkbox"
                                id="about_why_choose_enabled"
                                name="about_why_choose_enabled"
                                value="1"
                                class="form-check-input"
                                {{ old('about_why_choose_enabled', $settings['about_why_choose_enabled'] ?? '1') ? 'checked' : '' }}
                            />
                            <label for="about_why_choose_enabled" class="form-check-label">
                                <strong>Enable Section</strong>
                            </label>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-12 mb-3">
                                <label for="about_why_choose_title" class="form-label">Section Title</label>
                                <input
                                    id="about_why_choose_title"
                                    name="about_why_choose_title"
                                    type="text"
                                    maxlength="255"
                                    class="form-control"
                                    placeholder="e.g., Why Choose BankingCoaching?"
                                    value="{{ old('about_why_choose_title', $settings['about_why_choose_title'] ?? '') }}"
                                />
                                @error('about_why_choose_title')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-12">
                                <label for="about_why_choose_description" class="form-label">Section Description</label>
                                <textarea
                                    id="about_why_choose_description"
                                    name="about_why_choose_description"
                                    rows="2"
                                    maxlength="500"
                                    class="form-control"
                                    placeholder="e.g., We offer comprehensive banking education..."
                                >{{ old('about_why_choose_description', $settings['about_why_choose_description'] ?? '') }}</textarea>
                                @error('about_why_choose_description')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="border-top pt-3">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="mb-0">Features</h5>
                                <button type="button" id="addFeature" class="btn btn-sm btn-primary">
                                    <i class="ri-add-line"></i> Add Feature
                                </button>
                            </div>
                            <div id="featuresContainer">
                                @if(!empty($features))
                                    @foreach($features as $index => $feature)
                                        <div class="feature-item card mb-3" data-index="{{ $index }}">
                                            <div class="card-body">
                                                <div class="d-flex justify-content-between align-items-center mb-3">
                                                    <h6 class="mb-0">Feature {{ $index + 1 }}</h6>
                                                    <button type="button" class="btn btn-sm btn-danger remove-feature">
                                                        <i class="ri-delete-bin-line"></i> Remove
                                                    </button>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-12 mb-3">
                                                        <label class="form-label">Title</label>
                                                        <input type="text" name="about_features[{{ $index }}][title]" class="form-control" value="{{ $feature['title'] ?? '' }}" placeholder="e.g., Expert Instructors">
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Icon</label>
                                                        <select name="about_features[{{ $index }}][icon]" class="form-select feature-icon-select" required>
                                                            <optgroup label="Education & Learning">
                                                                <option value="ri-graduation-cap-line" {{ ($feature['icon'] ?? 'ri-graduation-cap-line') == 'ri-graduation-cap-line' ? 'selected' : '' }}>Education</option>
                                                                <option value="ri-book-open-line" {{ ($feature['icon'] ?? '') == 'ri-book-open-line' ? 'selected' : '' }}>Learning</option>
                                                                <option value="ri-book-read-line" {{ ($feature['icon'] ?? '') == 'ri-book-read-line' ? 'selected' : '' }}>Study Materials</option>
                                                                <option value="ri-file-list-line" {{ ($feature['icon'] ?? '') == 'ri-file-list-line' ? 'selected' : '' }}>Course Content</option>
                                                                <option value="ri-video-line" {{ ($feature['icon'] ?? '') == 'ri-video-line' ? 'selected' : '' }}>Video Lessons</option>
                                                                <option value="ri-presentation-line" {{ ($feature['icon'] ?? '') == 'ri-presentation-line' ? 'selected' : '' }}>Presentations</option>
                                                                <option value="ri-question-answer-line" {{ ($feature['icon'] ?? '') == 'ri-question-answer-line' ? 'selected' : '' }}>Q&A Sessions</option>
                                                                <option value="ri-file-paper-line" {{ ($feature['icon'] ?? '') == 'ri-file-paper-line' ? 'selected' : '' }}>Hand Notes</option>
                                                                <option value="ri-stack-line" {{ ($feature['icon'] ?? '') == 'ri-stack-line' ? 'selected' : '' }}>Comprehensive Curriculum</option>
                                                            </optgroup>
                                                            <optgroup label="Banking & Finance">
                                                                <option value="ri-bank-line" {{ ($feature['icon'] ?? '') == 'ri-bank-line' ? 'selected' : '' }}>Banking Expertise</option>
                                                                <option value="ri-money-dollar-circle-line" {{ ($feature['icon'] ?? '') == 'ri-money-dollar-circle-line' ? 'selected' : '' }}>Financial Knowledge</option>
                                                                <option value="ri-exchange-dollar-line" {{ ($feature['icon'] ?? '') == 'ri-exchange-dollar-line' ? 'selected' : '' }}>Banking Operations</option>
                                                                <option value="ri-wallet-line" {{ ($feature['icon'] ?? '') == 'ri-wallet-line' ? 'selected' : '' }}>Banking Services</option>
                                                                <option value="ri-calculator-line" {{ ($feature['icon'] ?? '') == 'ri-calculator-line' ? 'selected' : '' }}>Financial Calculations</option>
                                                                <option value="ri-file-chart-line" {{ ($feature['icon'] ?? '') == 'ri-file-chart-line' ? 'selected' : '' }}>Financial Analysis</option>
                                                            </optgroup>
                                                            <optgroup label="Instructors & Support">
                                                                <option value="ri-user-star-line" {{ ($feature['icon'] ?? '') == 'ri-user-star-line' ? 'selected' : '' }}>Expert Instructors</option>
                                                                <option value="ri-team-line" {{ ($feature['icon'] ?? '') == 'ri-team-line' ? 'selected' : '' }}>Expert Team</option>
                                                                <option value="ri-customer-service-line" {{ ($feature['icon'] ?? '') == 'ri-customer-service-line' ? 'selected' : '' }}>24/7 Support</option>
                                                                <option value="ri-group-line" {{ ($feature['icon'] ?? '') == 'ri-group-line' ? 'selected' : '' }}>Community Support</option>
                                                                <option value="ri-message-line" {{ ($feature['icon'] ?? '') == 'ri-message-line' ? 'selected' : '' }}>Live Chat</option>
                                                            </optgroup>
                                                            <optgroup label="Progress & Achievement">
                                                                <option value="ri-bar-chart-line" {{ ($feature['icon'] ?? '') == 'ri-bar-chart-line' ? 'selected' : '' }}>Progress Tracking</option>
                                                                <option value="ri-file-certificate-line" {{ ($feature['icon'] ?? '') == 'ri-file-certificate-line' ? 'selected' : '' }}>Certification</option>
                                                                <option value="ri-award-line" {{ ($feature['icon'] ?? '') == 'ri-award-line' ? 'selected' : '' }}>Recognition</option>
                                                                <option value="ri-trophy-line" {{ ($feature['icon'] ?? '') == 'ri-trophy-line' ? 'selected' : '' }}>Success Rate</option>
                                                                <option value="ri-medal-line" {{ ($feature['icon'] ?? '') == 'ri-medal-line' ? 'selected' : '' }}>Achievement</option>
                                                                <option value="ri-star-line" {{ ($feature['icon'] ?? '') == 'ri-star-line' ? 'selected' : '' }}>Excellence</option>
                                                            </optgroup>
                                                            <optgroup label="Flexibility & Access">
                                                                <option value="ri-time-line" {{ ($feature['icon'] ?? '') == 'ri-time-line' ? 'selected' : '' }}>Flexible Learning</option>
                                                                <option value="ri-calendar-check-line" {{ ($feature['icon'] ?? '') == 'ri-calendar-check-line' ? 'selected' : '' }}>Scheduled Classes</option>
                                                                <option value="ri-global-line" {{ ($feature['icon'] ?? '') == 'ri-global-line' ? 'selected' : '' }}>Global Access</option>
                                                                <option value="ri-device-line" {{ ($feature['icon'] ?? '') == 'ri-device-line' ? 'selected' : '' }}>Any Device</option>
                                                                <option value="ri-download-line" {{ ($feature['icon'] ?? '') == 'ri-download-line' ? 'selected' : '' }}>Download Materials</option>
                                                            </optgroup>
                                                            <optgroup label="Trust & Quality">
                                                                <option value="ri-shield-check-line" {{ ($feature['icon'] ?? '') == 'ri-shield-check-line' ? 'selected' : '' }}>Trusted Platform</option>
                                                                <option value="ri-verified-badge-line" {{ ($feature['icon'] ?? '') == 'ri-verified-badge-line' ? 'selected' : '' }}>Verified Content</option>
                                                                <option value="ri-checkbox-circle-line" {{ ($feature['icon'] ?? '') == 'ri-checkbox-circle-line' ? 'selected' : '' }}>Quality Assured</option>
                                                            </optgroup>
                                                            <optgroup label="Innovation & Growth">
                                                                <option value="ri-lightbulb-line" {{ ($feature['icon'] ?? '') == 'ri-lightbulb-line' ? 'selected' : '' }}>Innovation</option>
                                                                <option value="ri-rocket-line" {{ ($feature['icon'] ?? '') == 'ri-rocket-line' ? 'selected' : '' }}>Career Growth</option>
                                                                <option value="ri-target-line" {{ ($feature['icon'] ?? '') == 'ri-target-line' ? 'selected' : '' }}>Goal Achievement</option>
                                                                <option value="ri-briefcase-line" {{ ($feature['icon'] ?? '') == 'ri-briefcase-line' ? 'selected' : '' }}>Professional Development</option>
                                                                <option value="ri-handshake-line" {{ ($feature['icon'] ?? '') == 'ri-handshake-line' ? 'selected' : '' }}>Industry Connections</option>
                                                            </optgroup>
                                                        </select>
                                                        <small class="form-text text-muted d-block mt-1">
                                                            <i class="ri-information-line"></i> Select an icon for this feature
                                                        </small>
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Icon Preview</label>
                                                        <div class="border rounded p-2 bg-light d-flex align-items-center justify-center feature-icon-preview" style="height: 40px;">
                                                            <i class="{{ $feature['icon'] ?? 'ri-graduation-cap-line' }}" style="font-size: 24px;"></i>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label class="form-label">Description</label>
                                                        <textarea name="about_features[{{ $index }}][description]" class="form-control" rows="2" placeholder="e.g., Learn from industry veterans...">{{ $feature['description'] ?? '' }}</textarea>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stats Section -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="card-title mb-0">Statistics Section</h4>
                        <div class="form-check form-switch">
                            <input type="hidden" name="about_stats_enabled" value="0">
                            <input
                                type="checkbox"
                                id="about_stats_enabled"
                                name="about_stats_enabled"
                                value="1"
                                class="form-check-input"
                                {{ old('about_stats_enabled', $settings['about_stats_enabled'] ?? '1') ? 'checked' : '' }}
                            />
                            <label for="about_stats_enabled" class="form-check-label">
                                <strong>Enable Section</strong>
                            </label>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="mb-0">Statistics</h5>
                            <button type="button" id="addStat" class="btn btn-sm btn-primary">
                                <i class="ri-add-line"></i> Add Statistic
                            </button>
                        </div>
                        <div id="statsContainer">
                            @if(!empty($stats))
                                @foreach($stats as $index => $stat)
                                    <div class="stat-item card mb-3" data-index="{{ $index }}">
                                        <div class="card-body">
                                            <div class="d-flex justify-content-between align-items-center mb-3">
                                                <h6 class="mb-0">Stat {{ $index + 1 }}</h6>
                                                <button type="button" class="btn btn-sm btn-danger remove-stat">
                                                    <i class="ri-delete-bin-line"></i> Remove
                                                </button>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label">Value</label>
                                                    <input type="text" name="about_stats[{{ $index }}][value]" class="form-control" value="{{ $stat['value'] ?? '' }}" placeholder="e.g., 50,000+">
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label">Label</label>
                                                    <input type="text" name="about_stats[{{ $index }}][label]" class="form-control" value="{{ $stat['label'] ?? '' }}" placeholder="e.g., Students Enrolled">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- CTA Section -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="card-title mb-0">Call to Action Section</h4>
                        <div class="form-check form-switch">
                            <input type="hidden" name="about_cta_enabled" value="0">
                            <input
                                type="checkbox"
                                id="about_cta_enabled"
                                name="about_cta_enabled"
                                value="1"
                                class="form-check-input"
                                {{ old('about_cta_enabled', $settings['about_cta_enabled'] ?? '1') ? 'checked' : '' }}
                            />
                            <label for="about_cta_enabled" class="form-check-label">
                                <strong>Enable Section</strong>
                            </label>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label for="about_cta_title" class="form-label">CTA Title</label>
                                <input
                                    id="about_cta_title"
                                    name="about_cta_title"
                                    type="text"
                                    maxlength="255"
                                    class="form-control"
                                    placeholder="e.g., Ready to Start Your Banking Career?"
                                    value="{{ old('about_cta_title', $settings['about_cta_title'] ?? '') }}"
                                />
                                @error('about_cta_title')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-12 mb-3">
                                <label for="about_cta_description" class="form-label">CTA Description</label>
                                <textarea
                                    id="about_cta_description"
                                    name="about_cta_description"
                                    rows="2"
                                    maxlength="500"
                                    class="form-control"
                                    placeholder="e.g., Join thousands of professionals..."
                                >{{ old('about_cta_description', $settings['about_cta_description'] ?? '') }}</textarea>
                                @error('about_cta_description')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="about_cta_button_text" class="form-label">Primary Button Text</label>
                                <input
                                    id="about_cta_button_text"
                                    name="about_cta_button_text"
                                    type="text"
                                    maxlength="100"
                                    class="form-control"
                                    placeholder="e.g., Browse Courses"
                                    value="{{ old('about_cta_button_text', $settings['about_cta_button_text'] ?? 'Browse Courses') }}"
                                />
                                @error('about_cta_button_text')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="about_cta_button_link" class="form-label">Primary Button Link</label>
                                <input
                                    id="about_cta_button_link"
                                    name="about_cta_button_link"
                                    type="text"
                                    maxlength="255"
                                    class="form-control"
                                    placeholder="e.g., /courses"
                                    value="{{ old('about_cta_button_link', $settings['about_cta_button_link'] ?? '/courses') }}"
                                />
                                @error('about_cta_button_link')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="about_cta_button2_text" class="form-label">Secondary Button Text</label>
                                <input
                                    id="about_cta_button2_text"
                                    name="about_cta_button2_text"
                                    type="text"
                                    maxlength="100"
                                    class="form-control"
                                    placeholder="e.g., Contact Us"
                                    value="{{ old('about_cta_button2_text', $settings['about_cta_button2_text'] ?? 'Contact Us') }}"
                                />
                                @error('about_cta_button2_text')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="about_cta_button2_link" class="form-label">Secondary Button Link</label>
                                <input
                                    id="about_cta_button2_link"
                                    name="about_cta_button2_link"
                                    type="text"
                                    maxlength="255"
                                    class="form-control"
                                    placeholder="e.g., /contact"
                                    value="{{ old('about_cta_button2_link', $settings['about_cta_button2_link'] ?? '/contact') }}"
                                />
                                @error('about_cta_button2_link')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Submit Button -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary">
                                <i class="ri-save-line me-1"></i> Update About Page
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

