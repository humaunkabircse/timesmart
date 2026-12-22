@extends('layouts.admin')

@section('title', 'Homepage Settings')

@push('scripts')
<!-- SortableJS for drag and drop -->
<script src="{{ asset('admin-assets/js/sortable.min.js') }}"></script>
<script src="{{ asset('admin-assets/js/vendor/cropper.min.js') }}"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Check if Sortable is loaded
    if (typeof Sortable === 'undefined') {
        console.error('SortableJS library failed to load');
        const orderStatus = document.getElementById('orderUpdateStatus');
        if (orderStatus) {
            orderStatus.innerHTML = '<span class="text-danger"><i class="ri-error-warning-line"></i> Drag and drop library failed to load. Please refresh the page.</span>';
        }
        return;
    }
    
    // Initialize SortableJS for section ordering
    const sectionsList = document.getElementById('sectionsOrderList');
    const updateOrderBtn = document.getElementById('updateOrderBtn');
    const orderUpdateStatus = document.getElementById('orderUpdateStatus');
    
    if (sectionsList) {
        // Check if handles exist
        const handles = sectionsList.querySelectorAll('.drag-handle');
        console.log('Found drag handles:', handles.length);
        
        // Initialize SortableJS - try with handle first
        let sortableOptions = {
            animation: 200,
            forceFallback: true,
            fallbackOnBody: true,
            swapThreshold: 0.65,
            ghostClass: 'sortable-ghost',
            chosenClass: 'sortable-chosen',
            dragClass: 'sortable-drag',
            onStart: function(evt) {
                console.log('Drag started');
                evt.item.style.opacity = '0.6';
                document.body.style.cursor = 'grabbing';
            },
            onMove: function(evt) {
                console.log('Dragging...');
                return true;
            },
            onEnd: function(evt) {
                console.log('Drag ended, old index:', evt.oldIndex, 'new index:', evt.newIndex);
                evt.item.style.opacity = '1';
                document.body.style.cursor = '';
                // Update position numbers
                const items = sectionsList.querySelectorAll('.section-order-item');
                items.forEach((item, index) => {
                    const badge = item.querySelector('.badge');
                    const small = item.querySelector('small');
                    if (badge) badge.textContent = index + 1;
                    if (small) small.textContent = 'Position: ' + (index + 1);
                });
            }
        };
        
        // Try with handle first, but allow fallback to full item drag
        // For now, let's test without handle to see if basic dragging works
        // If this works, we can add the handle back
        if (false && handles.length > 0) {
            sortableOptions.handle = '.drag-handle';
            console.log('Using handle-based dragging');
        } else {
            console.log('Testing full item dragging (handle disabled for testing)');
            // Make entire item draggable for testing
            delete sortableOptions.handle;
        }
        
        const sortable = Sortable.create(sectionsList, sortableOptions);
        
        // Add visual feedback when hovering over drag handle
        handles.forEach(handle => {
            handle.addEventListener('mouseenter', function() {
                this.style.color = '#0d6efd';
                this.style.transform = 'scale(1.1)';
            });
            handle.addEventListener('mouseleave', function() {
                this.style.color = '';
                this.style.transform = 'scale(1)';
            });
        });
        
        console.log('SortableJS initialized successfully', sortable);

        // Handle update order button click
        if (updateOrderBtn) {
            updateOrderBtn.addEventListener('click', function() {
                const items = sectionsList.querySelectorAll('.section-order-item');
                const order = Array.from(items).map(item => item.getAttribute('data-section'));
                
                // Show loading state
                updateOrderBtn.disabled = true;
                updateOrderBtn.innerHTML = '<i class="ri-loader-4-line ri-spin"></i> Updating...';
                orderUpdateStatus.innerHTML = '';
                
                // Send AJAX request
                fetch('{{ route("admin.home-pages.update-order") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ sections: order })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        orderUpdateStatus.innerHTML = '<span class="text-success"><i class="ri-check-line"></i> Order updated successfully!</span>';
                        setTimeout(() => {
                            orderUpdateStatus.innerHTML = '';
                        }, 3000);
                    } else {
                        orderUpdateStatus.innerHTML = '<span class="text-danger"><i class="ri-error-warning-line"></i> Failed to update order</span>';
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    orderUpdateStatus.innerHTML = '<span class="text-danger"><i class="ri-error-warning-line"></i> An error occurred</span>';
                })
                .finally(() => {
                    updateOrderBtn.disabled = false;
                    updateOrderBtn.innerHTML = '<i class="ri-save-line"></i> Update Order';
                });
            });
        }
    }

    // Features management
    // Features management
    const featuresContainer = document.getElementById('featuresContainer');
    let featureIndex = {{ count($features ?? []) }};

    // Function to open icon picker modal (accessible globally)
    const openIconPicker = (featureIdx, featureType = 'whyChoose') => {
        const modal = document.getElementById('iconPickerModal');
        modal.setAttribute('data-current-feature-index', featureIdx);
        modal.setAttribute('data-current-feature-type', featureType);
        const bsModal = new bootstrap.Modal(modal);
        bsModal.show();
    };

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
        const iconOptions = featureIcons.map(iconOption => 
            `<option value="${iconOption.value}" ${iconOption.value === icon ? 'selected' : ''}>${iconOption.label}</option>`
        ).join('');
        
        const featureHtml = `
            <div class="feature-item card mb-3" data-feature-index="${featureIndex}">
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
                            <input type="text" name="home_why_choose_features[${featureIndex}][title]" class="form-control" value="${title}" placeholder="e.g., Expert Instructors">
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Icon</label>
                            <div class="d-flex gap-2 align-items-end">
                                <div class="flex-grow-1">
                                    <input type="hidden" name="home_why_choose_features[${featureIndex}][icon]" class="feature-icon-input" value="${icon}" required>
                                    <div class="border rounded p-3 bg-light d-flex align-items-center justify-content-center feature-icon-preview" style="min-height: 60px; cursor: pointer;" data-feature-index="${featureIndex}">
                                        <i class="${icon}" style="font-size: 32px; color: #6c757d;"></i>
                                    </div>
                                    <small class="form-text text-muted d-block mt-1">
                                        <i class="ri-information-line"></i> Click to select an icon
                                    </small>
                                </div>
                                <button type="button" class="btn btn-outline-primary btn-sm mb-0 browse-icon-btn" data-feature-index="${featureIndex}">
                                    <i class="ri-search-line"></i> Browse Icons
                                </button>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Description</label>
                            <textarea name="home_why_choose_features[${featureIndex}][description]" class="form-control" rows="2" placeholder="e.g., Learn from industry veterans...">${description}</textarea>
                        </div>
                    </div>
                </div>
            </div>
        `;
        featuresContainer.insertAdjacentHTML('beforeend', featureHtml);
        
        // Add event listener for icon picker modal
        const newFeature = featuresContainer.lastElementChild;
        const iconPreview = newFeature.querySelector('.feature-icon-preview');
        const browseButton = newFeature.querySelector('.browse-icon-btn');
        
        // Set up click handlers for icon selection (using global openIconPicker function)
        if (iconPreview) {
            iconPreview.addEventListener('click', function() {
                const featureIdx = this.getAttribute('data-feature-index');
                if (featureIdx !== null) {
                    openIconPicker(featureIdx);
                }
            });
        }
        
        if (browseButton) {
            browseButton.addEventListener('click', function() {
                const featureIdx = this.getAttribute('data-feature-index');
                if (featureIdx !== null) {
                    openIconPicker(featureIdx);
                }
            });
        }
        
        featureIndex++;
    }

    document.getElementById('addFeature')?.addEventListener('click', function() {
        addFeature('', '', 'ri-graduation-cap-line');
    });

    // Short features management (max 6, single row)
    const shortFeaturesContainer = document.getElementById('shortFeaturesContainer');
    let shortFeatureIndex = {{ count($shortFeatures ?? []) }};
    const MAX_SHORT_FEATURES = 6;

    const SHORT_FEATURE_DEFAULT_BG = '#f8f9fa';
    const SHORT_FEATURE_DEFAULT_TEXT = '#111827';

    function getShortFeatureColorFieldHtml(label, className, value, defaultValue) {
        const colorValue = value || defaultValue;
        return `
            <div class="col-md-6 mb-3">
                <label class="form-label">${label}</label>
                <div class="input-group short-feature-color-group">
                    <input
                        type="color"
                        class="form-control form-control-color ${className}-picker"
                        value="${colorValue}"
                        title="Choose ${label.toLowerCase()}"
                    />
                    <input
                        type="text"
                        class="form-control ${className}-text"
                        value="${colorValue}"
                        placeholder="${defaultValue}"
                        maxlength="7"
                    />
                </div>
            </div>
        `;
    }

    function setupShortFeatureColorSync(container) {
        if (!container) return;

        container.querySelectorAll('.short-feature-color-group').forEach((group) => {
            const colorInput = group.querySelector('input[type="color"]');
            const textInput = group.querySelector('input[type="text"]');
            if (!colorInput || !textInput) return;

            colorInput.addEventListener('input', function() {
                textInput.value = this.value;
            });

            textInput.addEventListener('input', function() {
                if (/^#([A-Fa-f0-9]{6}|[A-Fa-f0-9]{3})$/.test(this.value)) {
                    colorInput.value = this.value;
                }
            });
        });
    }

    function updateShortFeatureAddState() {
        const addBtn = document.getElementById('addShortFeature');
        if (!addBtn || !shortFeaturesContainer) return;
        const count = shortFeaturesContainer.querySelectorAll('.short-feature-item').length;
        addBtn.disabled = count >= MAX_SHORT_FEATURES;
    }

    function addShortFeature(
        title = '',
        description = '',
        icon = 'ri-file-list-line',
        link = '',
        backgroundColor = SHORT_FEATURE_DEFAULT_BG,
        textColor = SHORT_FEATURE_DEFAULT_TEXT
    ) {
        if (!shortFeaturesContainer) return;

        const count = shortFeaturesContainer.querySelectorAll('.short-feature-item').length;
        if (count >= MAX_SHORT_FEATURES) return;

        const featureHtml = `
            <div class="short-feature-item card mb-3" data-short-feature-index="${shortFeatureIndex}">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="mb-0">Feature ${shortFeatureIndex + 1}</h6>
                        <button type="button" class="btn btn-sm btn-danger remove-short-feature">
                            <i class="ri-delete-bin-line"></i> Remove
                        </button>
                    </div>
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Title</label>
                            <input type="text" class="form-control short-feature-title" value="${title}" placeholder="e.g., PDF + MCQ">
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Icon</label>
                            <div class="d-flex gap-2 align-items-end">
                                <div class="flex-grow-1">
                                    <input type="hidden" class="short-feature-icon-input" value="${icon}">
                                    <div class="border rounded p-3 bg-light d-flex align-items-center justify-content-center short-feature-icon-preview" style="min-height: 60px; cursor: pointer;" data-short-feature-index="${shortFeatureIndex}">
                                        <i class="${icon}" style="font-size: 32px; color: #6c757d;"></i>
                                    </div>
                                    <small class="form-text text-muted d-block mt-1">
                                        <i class="ri-information-line"></i> Click to select an icon
                                    </small>
                                </div>
                                <button type="button" class="btn btn-outline-primary btn-sm mb-0 browse-short-icon-btn" data-short-feature-index="${shortFeatureIndex}">
                                    <i class="ri-search-line"></i> Browse Icons
                                </button>
                            </div>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Description</label>
                            <textarea class="form-control short-feature-description" rows="2" placeholder="e.g., প্রতিটি ক্লাসের সাথে PDF ও MCQ">${description}</textarea>
                        </div>
                        ${getShortFeatureColorFieldHtml('Background Color', 'short-feature-bg-color', backgroundColor, SHORT_FEATURE_DEFAULT_BG)}
                        ${getShortFeatureColorFieldHtml('Text Color', 'short-feature-text-color', textColor, SHORT_FEATURE_DEFAULT_TEXT)}
                        <div class="col-md-12">
                            <label class="form-label">Link <small class="text-muted">(optional)</small></label>
                            <input type="text" class="form-control short-feature-link" value="${link}" placeholder="e.g., /courses or https://example.com" maxlength="255">
                            <small class="form-text text-muted">Clicking the feature card on the homepage will navigate to this URL.</small>
                        </div>
                    </div>
                </div>
            </div>
        `;
        shortFeaturesContainer.insertAdjacentHTML('beforeend', featureHtml);

        const newFeature = shortFeaturesContainer.lastElementChild;
        setupShortFeatureColorSync(newFeature);
        const iconPreview = newFeature.querySelector('.short-feature-icon-preview');
        const browseButton = newFeature.querySelector('.browse-short-icon-btn');

        if (iconPreview) {
            iconPreview.addEventListener('click', function() {
                const featureIdx = this.getAttribute('data-short-feature-index');
                if (featureIdx !== null) {
                    openIconPicker(featureIdx, 'shortFeature');
                }
            });
        }

        if (browseButton) {
            browseButton.addEventListener('click', function() {
                const featureIdx = this.getAttribute('data-short-feature-index');
                if (featureIdx !== null) {
                    openIconPicker(featureIdx, 'shortFeature');
                }
            });
        }

        shortFeatureIndex++;
        updateShortFeatureAddState();
    }

    document.getElementById('addShortFeature')?.addEventListener('click', function() {
        addShortFeature('', '', 'ri-file-list-line');
    });

    shortFeaturesContainer?.addEventListener('click', function(e) {
        if (e.target.closest('.remove-short-feature')) {
            e.target.closest('.short-feature-item').remove();
            updateShortFeatureAddState();
        }
    });

    shortFeaturesContainer?.addEventListener('click', function(e) {
        const iconPreview = e.target.closest('.short-feature-icon-preview');
        const browseBtn = e.target.closest('.browse-short-icon-btn');

        if (iconPreview || browseBtn) {
            const featureIndex = (iconPreview || browseBtn).getAttribute('data-short-feature-index');
            if (featureIndex !== null) {
                openIconPicker(featureIndex, 'shortFeature');
            }
        }
    });

    setupShortFeatureColorSync(shortFeaturesContainer);
    updateShortFeatureAddState();

    // Hero side buttons management
    const heroSideButtonsContainer = document.getElementById('heroSideButtonsContainer');
    const addHeroSideButtonBtn = document.getElementById('addHeroSideButton');
    let heroSideButtonIndex = {{ count($sideButtons ?? []) }};
    const MAX_HERO_SIDE_BUTTONS = 6;

    function updateHeroSideButtonAddState() {
        if (!addHeroSideButtonBtn || !heroSideButtonsContainer) return;
        const count = heroSideButtonsContainer.querySelectorAll('.hero-side-button-item').length;
        addHeroSideButtonBtn.disabled = count >= MAX_HERO_SIDE_BUTTONS;
    }

    function getHeroNestedLinksHtml(buttonIndex, nestedIndex, text = '', link = '') {
        return `
            <div class="hero-nested-link-item row g-2 mb-2 align-items-end" data-nested-index="${nestedIndex}">
                <div class="col-md-5">
                    <label class="form-label small mb-1">Link Text</label>
                    <input type="text" name="home_hero_side_buttons[${buttonIndex}][children][${nestedIndex}][text]" class="form-control form-control-sm" value="${text}" placeholder="e.g., Banking Courses" maxlength="100" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label small mb-1">URL</label>
                    <input type="text" name="home_hero_side_buttons[${buttonIndex}][children][${nestedIndex}][link]" class="form-control form-control-sm" value="${link}" placeholder="e.g., /courses/banking" maxlength="255" required>
                </div>
                <div class="col-md-1">
                    <button type="button" class="btn btn-sm btn-outline-danger remove-hero-nested-link w-100">
                        <i class="ri-delete-bin-line"></i>
                    </button>
                </div>
            </div>
        `;
    }

    function addHeroSideButton(text = '', link = '', children = [], bgColor = '#1ab69d', textColor = '#FFFFFF') {
        if (!heroSideButtonsContainer) return;

        const buttonIndex = heroSideButtonIndex;
        const nestedLinksHtml = children.map((child, nestedIndex) =>
            getHeroNestedLinksHtml(buttonIndex, nestedIndex, child.text || '', child.link || '')
        ).join('');

        const buttonHtml = `
            <div class="hero-side-button-item card mb-3" data-button-index="${buttonIndex}">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="mb-0">Main Button ${buttonIndex + 1}</h6>
                        <button type="button" class="btn btn-sm btn-danger remove-hero-side-button">
                            <i class="ri-delete-bin-line"></i> Remove
                        </button>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Button Text <span class="text-danger">*</span></label>
                            <input type="text" name="home_hero_side_buttons[${buttonIndex}][text]" class="form-control" value="${text}" placeholder="e.g., Courses" maxlength="100" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Direct Link <span class="text-muted">(Optional)</span></label>
                            <input type="text" name="home_hero_side_buttons[${buttonIndex}][link]" class="form-control" value="${link}" placeholder="e.g., /courses" maxlength="255">
                            <small class="form-text text-muted">Used only when no nested links are added.</small>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Background Color</label>
                            <input type="color" name="home_hero_side_buttons[${buttonIndex}][bg_color]" class="form-control form-control-color w-100" value="${bgColor || '#1ab69d'}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Text Color</label>
                            <input type="color" name="home_hero_side_buttons[${buttonIndex}][text_color]" class="form-control form-control-color w-100" value="${textColor || '#FFFFFF'}">
                        </div>
                    </div>
                    <div class="border rounded p-3 bg-light">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label class="form-label mb-0 fw-semibold">Nested Links</label>
                            <button type="button" class="btn btn-sm btn-outline-primary add-hero-nested-link" data-button-index="${buttonIndex}">
                                <i class="ri-add-line"></i> Add Nested Link
                            </button>
                        </div>
                        <div class="hero-nested-links-container" data-button-index="${buttonIndex}">
                            ${nestedLinksHtml}
                        </div>
                    </div>
                </div>
            </div>
        `;

        heroSideButtonsContainer.insertAdjacentHTML('beforeend', buttonHtml);
        heroSideButtonIndex++;
        updateHeroSideButtonAddState();
    }

    addHeroSideButtonBtn?.addEventListener('click', function() {
        addHeroSideButton();
    });

    heroSideButtonsContainer?.addEventListener('click', function(event) {
        const removeButton = event.target.closest('.remove-hero-side-button');
        if (removeButton) {
            removeButton.closest('.hero-side-button-item')?.remove();
            updateHeroSideButtonAddState();
            return;
        }

        const addNestedBtn = event.target.closest('.add-hero-nested-link');
        if (addNestedBtn) {
            const buttonIndex = addNestedBtn.getAttribute('data-button-index');
            const nestedContainer = heroSideButtonsContainer.querySelector(`.hero-nested-links-container[data-button-index="${buttonIndex}"]`);
            if (!nestedContainer) return;

            const nestedIndex = nestedContainer.querySelectorAll('.hero-nested-link-item').length;
            nestedContainer.insertAdjacentHTML('beforeend', getHeroNestedLinksHtml(buttonIndex, nestedIndex));
            return;
        }

        const removeNestedBtn = event.target.closest('.remove-hero-nested-link');
        if (removeNestedBtn) {
            removeNestedBtn.closest('.hero-nested-link-item')?.remove();
        }
    });

    updateHeroSideButtonAddState();

    // Timesmart at a Glance items management
    const atGlanceContainer = document.getElementById('atGlanceContainer');
    const atGlanceDeleteContainer = document.getElementById('atGlanceDeleteImagesContainer');
    let atGlanceIndex = {{ count($atGlanceItems ?? []) }};
    let atGlanceCropper = null;
    let atGlanceCurrentImageField = null;
    let atGlanceCurrentImageSrc = null;
    const atGlanceCropperModalEl = document.getElementById('atGlanceCropperModal');
    const atGlanceCropperImage = document.getElementById('atGlanceCropperImage');
    const atGlanceCropperPreview = document.getElementById('atGlanceCropperPreview');
    const atGlanceCropperModal = atGlanceCropperModalEl ? new bootstrap.Modal(atGlanceCropperModalEl) : null;
    const AT_GLANCE_CROP_WIDTH = 800;
    const AT_GLANCE_CROP_HEIGHT = 450;
    const AT_GLANCE_PREVIEW_WIDTH = 267;
    const AT_GLANCE_PREVIEW_HEIGHT = 150;

    function queueAtGlanceImageDelete(path) {
        if (!path || !atGlanceDeleteContainer) return;
        const existing = atGlanceDeleteContainer.querySelector(`input[data-delete-path="${path}"]`);
        if (existing) return;
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'home_at_glance_delete_images[]';
        input.value = path;
        input.setAttribute('data-delete-path', path);
        atGlanceDeleteContainer.appendChild(input);
    }

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text ?? '';
        return div.innerHTML;
    }

    function updateAtGlanceImagePreview(imageField, imageUrl) {
        const preview = imageField.querySelector('.at-glance-image-preview');
        const changeBtn = imageField.querySelector('.at-glance-change-image');
        const removeBtn = imageField.querySelector('.at-glance-remove-image-btn');
        const removeFlag = imageField.querySelector('.at-glance-remove-image');

        if (imageUrl) {
            preview.innerHTML = `<img src="${imageUrl}" alt="Preview" class="img-fluid rounded at-glance-preview-img" style="width: 100%; height: 100%; object-fit: cover;">`;
            if (changeBtn) changeBtn.style.display = '';
            if (removeBtn) removeBtn.style.display = '';
            if (removeFlag) removeFlag.value = '0';
        } else {
            preview.innerHTML = '<span class="text-muted small at-glance-preview-placeholder">No image selected</span>';
            if (changeBtn) changeBtn.style.display = 'none';
            if (removeBtn) removeBtn.style.display = 'none';
        }
    }

    function destroyAtGlanceCropper() {
        if (atGlanceCropper) {
            atGlanceCropper.destroy();
            atGlanceCropper = null;
        }
    }

    function initAtGlanceCropper(imageSrc) {
        destroyAtGlanceCropper();
        if (!atGlanceCropperImage || typeof Cropper === 'undefined') {
            console.error('CropperJS not available');
            return;
        }

        atGlanceCropperImage.src = imageSrc;
        atGlanceCropperImage.onload = function() {
            atGlanceCropper = new Cropper(atGlanceCropperImage, {
                aspectRatio: 16 / 9,
                viewMode: 1,
                dragMode: 'move',
                autoCropArea: 1,
                restore: false,
                guides: true,
                center: true,
                responsive: true,
                crop: function() {
                    if (atGlanceCropper && atGlanceCropperPreview) {
                        const canvas = atGlanceCropper.getCroppedCanvas({
                            width: AT_GLANCE_PREVIEW_WIDTH,
                            height: AT_GLANCE_PREVIEW_HEIGHT,
                        });
                        if (canvas) {
                            atGlanceCropperPreview.src = canvas.toDataURL();
                        }
                    }
                },
            });
        };

        if (atGlanceCropperImage.complete) {
            atGlanceCropperImage.dispatchEvent(new Event('load'));
        }
    }

    function openAtGlanceCropper(imageField) {
        atGlanceCurrentImageField = imageField;
        const fileInput = imageField.querySelector('.at-glance-file-input');
        if (fileInput) fileInput.click();
    }

    function setupAtGlanceImageField(imageField) {
        const fileInput = imageField.querySelector('.at-glance-file-input');
        const chooseBtn = imageField.querySelector('.at-glance-choose-image');
        const changeBtn = imageField.querySelector('.at-glance-change-image');
        const removeBtn = imageField.querySelector('.at-glance-remove-image-btn');

        if (chooseBtn) {
            chooseBtn.addEventListener('click', () => openAtGlanceCropper(imageField));
        }
        if (changeBtn) {
            changeBtn.addEventListener('click', () => {
                const existingInput = imageField.querySelector('.at-glance-existing-image');
                const previewImg = imageField.querySelector('.at-glance-preview-img');
                if (existingInput?.value && previewImg?.src) {
                    atGlanceCurrentImageField = imageField;
                    atGlanceCurrentImageSrc = previewImg.src;
                    if (atGlanceCropperModal) {
                        atGlanceCropperModal.show();
                    }
                } else {
                    openAtGlanceCropper(imageField);
                }
            });
        }
        if (removeBtn) {
            removeBtn.addEventListener('click', () => {
                const existingInput = imageField.querySelector('.at-glance-existing-image');
                const removeFlag = imageField.querySelector('.at-glance-remove-image');
                const oldPath = existingInput ? existingInput.value : '';
                if (oldPath) {
                    queueAtGlanceImageDelete(oldPath);
                }
                if (existingInput) existingInput.value = '';
                if (removeFlag) removeFlag.value = '1';
                updateAtGlanceImagePreview(imageField, null);
            });
        }
        if (fileInput) {
            fileInput.addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (!file) return;
                const reader = new FileReader();
                reader.onload = function(ev) {
                    atGlanceCurrentImageField = imageField;
                    atGlanceCurrentImageSrc = ev.target.result;
                    if (atGlanceCropperModal) {
                        atGlanceCropperModal.show();
                    }
                };
                reader.readAsDataURL(file);
                fileInput.value = '';
            });
        }
    }

    if (atGlanceCropperModalEl) {
        atGlanceCropperModalEl.addEventListener('shown.bs.modal', function() {
            if (atGlanceCurrentImageSrc) {
                initAtGlanceCropper(atGlanceCurrentImageSrc);
            }
        });
        atGlanceCropperModalEl.addEventListener('hidden.bs.modal', function() {
            destroyAtGlanceCropper();
            atGlanceCurrentImageSrc = null;
        });
    }

    document.getElementById('atGlanceSetAspectRatioBtn')?.addEventListener('click', function() {
        if (atGlanceCropper) atGlanceCropper.setAspectRatio(16 / 9);
    });

    document.getElementById('atGlanceResetCropperBtn')?.addEventListener('click', function() {
        if (atGlanceCropper) atGlanceCropper.reset();
    });

    document.getElementById('atGlanceApplyCropBtn')?.addEventListener('click', function() {
        if (!atGlanceCropper || !atGlanceCurrentImageField) {
            alert('Please wait for the cropper to initialize.');
            return;
        }

        const canvas = atGlanceCropper.getCroppedCanvas({
            width: AT_GLANCE_CROP_WIDTH,
            height: AT_GLANCE_CROP_HEIGHT,
            imageSmoothingEnabled: true,
            imageSmoothingQuality: 'high',
        });

        if (!canvas) return;

        const applyBtn = document.getElementById('atGlanceApplyCropBtn');
        applyBtn.disabled = true;

        canvas.toBlob(function(blob) {
            const formData = new FormData();
            formData.append('cropped_image', blob, 'at-glance-card.jpg');
            formData.append('_token', '{{ csrf_token() }}');

            fetch('{{ route("admin.home-pages.upload-at-glance-image") }}', {
                method: 'POST',
                body: formData,
            })
            .then(response => response.json())
            .then(data => {
                if (data.success && data.path) {
                    const existingInput = atGlanceCurrentImageField.querySelector('.at-glance-existing-image');
                    const removeFlag = atGlanceCurrentImageField.querySelector('.at-glance-remove-image');
                    const oldPath = existingInput ? existingInput.value : '';

                    if (oldPath && oldPath !== data.path) {
                        queueAtGlanceImageDelete(oldPath);
                    }

                    if (existingInput) existingInput.value = data.path;
                    if (removeFlag) removeFlag.value = '0';
                    updateAtGlanceImagePreview(atGlanceCurrentImageField, data.url);
                    if (atGlanceCropperModal) atGlanceCropperModal.hide();
                } else {
                    alert('Error uploading image: ' + (data.message || 'Unknown error'));
                }
            })
            .catch(error => {
                console.error(error);
                alert('Error uploading cropped image. Please try again.');
            })
            .finally(() => {
                applyBtn.disabled = false;
            });
        }, 'image/jpeg', 0.9);
    });

    function addAtGlanceItem(heading = '', description = '', link = '', order = '', existingImage = '', imageUrl = '') {
        const previewHtml = imageUrl
            ? `<img src="${imageUrl}" alt="Preview" class="img-fluid rounded at-glance-preview-img" style="width: 100%; height: 100%; object-fit: cover;">`
            : '<span class="text-muted small at-glance-preview-placeholder">No image selected</span>';
        const hasImage = !!imageUrl;

        const itemHtml = `
            <div class="at-glance-item card mb-3" data-at-glance-index="${atGlanceIndex}">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="mb-0">Card ${atGlanceIndex + 1}</h6>
                        <button type="button" class="btn btn-sm btn-danger remove-at-glance">
                            <i class="ri-delete-bin-line"></i> Remove
                        </button>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3 at-glance-image-field">
                            <label class="form-label">Image</label>
                            <input type="hidden" name="home_at_glance_items[${atGlanceIndex}][existing_image]" class="at-glance-existing-image" value="${escapeHtml(existingImage)}">
                            <input type="hidden" name="home_at_glance_items[${atGlanceIndex}][remove_image]" class="at-glance-remove-image" value="0">
                            <input type="file" class="at-glance-file-input d-none" accept="image/jpeg,image/png,image/jpg,image/webp">
                            <div class="d-flex gap-2 flex-wrap mb-2">
                                <button type="button" class="btn btn-sm btn-primary at-glance-choose-image">
                                    <i class="ri-upload-cloud-line"></i> Choose Image
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-secondary at-glance-change-image" style="${hasImage ? '' : 'display:none;'}">
                                    <i class="ri-crop-line"></i> Change
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-danger at-glance-remove-image-btn" style="${hasImage ? '' : 'display:none;'}">
                                    <i class="ri-delete-bin-line"></i> Remove
                                </button>
                            </div>
                            <div class="at-glance-image-preview border rounded p-2 bg-light text-center" style="min-height: 80px; aspect-ratio: 16/9; overflow: hidden;">
                                ${previewHtml}
                            </div>
                            <small class="form-text text-muted">16:9 ratio (800×450px). Max 2MB.</small>
                        </div>
                        <div class="col-md-8">
                            <div class="row">
                                <div class="col-md-12 mb-3">
                                    <label class="form-label">Heading</label>
                                    <input type="text" name="home_at_glance_items[${atGlanceIndex}][heading]" class="form-control" value="${escapeHtml(heading)}" placeholder="e.g., Expert Coaching">
                                </div>
                                <div class="col-md-12 mb-3">
                                    <label class="form-label">Short Description</label>
                                    <textarea name="home_at_glance_items[${atGlanceIndex}][description]" class="form-control" rows="2" placeholder="Brief description for the card">${escapeHtml(description)}</textarea>
                                </div>
                                <div class="col-md-8 mb-3">
                                    <label class="form-label">Link</label>
                                    <input type="text" name="home_at_glance_items[${atGlanceIndex}][link]" class="form-control" value="${escapeHtml(link)}" placeholder="e.g., /courses or https://example.com">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Order</label>
                                    <input type="number" name="home_at_glance_items[${atGlanceIndex}][order]" class="form-control" value="${order !== '' ? order : atGlanceIndex + 1}" min="0" placeholder="1">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        `;
        if (!atGlanceContainer) {
            return;
        }

        atGlanceContainer.insertAdjacentHTML('beforeend', itemHtml);
        setupAtGlanceImageField(atGlanceContainer.lastElementChild.querySelector('.at-glance-image-field'));
        atGlanceIndex++;
    }

    document.getElementById('addAtGlanceItem')?.addEventListener('click', function() {
        addAtGlanceItem();
    });

    atGlanceContainer?.addEventListener('click', function(e) {
        if (e.target.closest('.remove-at-glance')) {
            const item = e.target.closest('.at-glance-item');
            const existingInput = item.querySelector('.at-glance-existing-image');
            const oldPath = existingInput ? existingInput.value : '';
            if (oldPath) {
                queueAtGlanceImageDelete(oldPath);
            }
            item.remove();
        }
    });

    document.querySelectorAll('.at-glance-image-field').forEach(setupAtGlanceImageField);

    function serializeAtGlanceItemsForSubmit() {
        const jsonInput = document.getElementById('home_at_glance_items_json');
        if (!jsonInput || !atGlanceContainer) {
            return;
        }

        const items = [];
        atGlanceContainer.querySelectorAll('.at-glance-item').forEach((item, index) => {
            items.push({
                heading: item.querySelector('[name*="[heading]"]')?.value?.trim() || '',
                description: item.querySelector('[name*="[description]"]')?.value?.trim() || '',
                link: item.querySelector('[name*="[link]"]')?.value?.trim() || '',
                order: parseInt(item.querySelector('[name*="[order]"]')?.value || String(index + 1), 10) || index + 1,
                existing_image: item.querySelector('.at-glance-existing-image')?.value?.trim() || '',
                remove_image: item.querySelector('.at-glance-remove-image')?.value || '0',
            });
        });

        jsonInput.value = JSON.stringify(items);
    }

    function serializeShortFeaturesForSubmit() {
        const jsonInput = document.getElementById('home_short_features_json');
        if (!jsonInput || !shortFeaturesContainer) {
            return;
        }

        const features = [];
        shortFeaturesContainer.querySelectorAll('.short-feature-item').forEach((item) => {
            features.push({
                title: item.querySelector('.short-feature-title')?.value?.trim() || '',
                description: item.querySelector('.short-feature-description')?.value?.trim() || '',
                icon: item.querySelector('.short-feature-icon-input')?.value?.trim() || 'ri-file-list-line',
                link: item.querySelector('.short-feature-link')?.value?.trim() || '',
                background_color: item.querySelector('.short-feature-bg-color-text')?.value?.trim() || SHORT_FEATURE_DEFAULT_BG,
                text_color: item.querySelector('.short-feature-text-color-text')?.value?.trim() || SHORT_FEATURE_DEFAULT_TEXT,
            });
        });

        jsonInput.value = JSON.stringify(features);
    }

    document.getElementById('homePageSettingsForm')?.addEventListener('submit', function() {
        serializeAtGlanceItemsForSubmit();
        serializeShortFeaturesForSubmit();
    });

    featuresContainer?.addEventListener('click', function(e) {
        if (e.target.closest('.remove-feature')) {
            e.target.closest('.feature-item').remove();
        }
    });

    // Handle icon selection from modal
    document.addEventListener('click', function(e) {
        if (e.target.closest('.icon-picker-item')) {
            const iconItem = e.target.closest('.icon-picker-item');
            const selectedIcon = iconItem.getAttribute('data-icon');
            const modal = document.getElementById('iconPickerModal');
            const featureIndex = modal.getAttribute('data-current-feature-index');
            const featureType = modal.getAttribute('data-current-feature-type') || 'whyChoose';
            
            if (featureIndex !== null) {
                if (featureType === 'shortFeature') {
                    const featureItem = document.querySelector(`.short-feature-item[data-short-feature-index="${featureIndex}"]`);
                    if (featureItem) {
                        const iconInput = featureItem.querySelector('.short-feature-icon-input');
                        const iconPreview = featureItem.querySelector('.short-feature-icon-preview');

                        if (iconInput) {
                            iconInput.value = selectedIcon;
                        }
                        if (iconPreview) {
                            iconPreview.innerHTML = `<i class="${selectedIcon}" style="font-size: 32px; color: #6c757d;"></i>`;
                        }
                    }
                } else {
                    const featureItem = document.querySelector(`.feature-item[data-feature-index="${featureIndex}"]`);
                    if (featureItem) {
                        const iconInput = featureItem.querySelector('.feature-icon-input');
                        const iconPreview = featureItem.querySelector('.feature-icon-preview');
                        
                        if (iconInput) {
                            iconInput.value = selectedIcon;
                        }
                        if (iconPreview) {
                            iconPreview.innerHTML = `<i class="${selectedIcon}" style="font-size: 32px; color: #6c757d;"></i>`;
                        }
                    }
                }
            }
            
            // Close modal and remove backdrop
            const bsModal = bootstrap.Modal.getInstance(modal) || new bootstrap.Modal(modal);
            if (bsModal) {
                bsModal.hide();
                
                // Ensure backdrop is removed after modal hides (with timeout as fallback)
                const removeBackdrop = () => {
                    const backdrop = document.querySelector('.modal-backdrop');
                    if (backdrop) {
                        backdrop.remove();
                    }
                    // Remove modal-open class from body
                    document.body.classList.remove('modal-open');
                    document.body.style.overflow = '';
                    document.body.style.paddingRight = '';
                };
                
                // Listen for the hidden event
                modal.addEventListener('hidden.bs.modal', removeBackdrop, { once: true });
                
                // Fallback: remove backdrop after a short delay if event doesn't fire
                setTimeout(removeBackdrop, 300);
            }
        }
    });
    
    // Handle click on existing feature icon previews and browse buttons
    featuresContainer?.addEventListener('click', function(e) {
        const iconPreview = e.target.closest('.feature-icon-preview');
        const browseBtn = e.target.closest('.browse-icon-btn');
        
        if (iconPreview || browseBtn) {
            const featureIndex = (iconPreview || browseBtn).getAttribute('data-feature-index');
            if (featureIndex !== null) {
                openIconPicker(featureIndex);
            }
        }
    });
});
</script>
@endpush

@section('content')
<div class="container-fluid home-page-settings-container">
    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Homepage Settings</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                        <li class="breadcrumb-item"><a href="javascript: void(0);">Pages</a></li>
                        <li class="breadcrumb-item active">Homepage</li>
                    </ol>
                </div>
            </div>
            <p class="text-muted">Manage the content displayed on the homepage.</p>
        </div>
    </div>
    <!-- end page title -->

    <!-- Section Ordering -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">
                        <i class="ri-drag-move-2-line"></i> Homepage Sections Order
                    </h4>
                    <p class="text-muted mb-0 mt-2">Drag and drop sections to reorder them on the homepage. Click "Update Order" to save changes.</p>
                    <p class="text-muted mb-0 mt-1"><small><i class="ri-information-line"></i> Click and hold the drag icon (☰) on the left, then drag to reorder.</small></p>
                </div>
                <div class="card-body">
                    @php
                        $defaultOrder = ['heroSlider', 'shortFeatures', 'courses', 'videoLectures', 'freeResources', 'handnote', 'services', 'resourcePersons', 'questionBank', 'atGlance', 'whyChooseUs'];
                        $savedOrder = isset($settings['homepage_section_order']) && !empty($settings['homepage_section_order']) 
                            ? json_decode($settings['homepage_section_order'], true) 
                            : [];
                        
                        // Merge saved order with default order to ensure all sections are present
                        // Preserve saved order positions, but add any missing sections from default order
                        $finalOrder = [];
                        foreach ($savedOrder as $section) {
                            if (in_array($section, $defaultOrder)) {
                                $finalOrder[] = $section;
                            }
                        }
                        // Add any missing sections from default order at the end
                        foreach ($defaultOrder as $section) {
                            if (!in_array($section, $finalOrder)) {
                                $finalOrder[] = $section;
                            }
                        }
                        
                        // If no saved order exists, use default order
                        if (empty($finalOrder)) {
                            $finalOrder = $defaultOrder;
                        }
                        
                        $sectionLabels = [
                            'heroSlider' => 'Hero Slider',
                            'shortFeatures' => 'Short Features Section',
                            'courses' => 'Courses Section',
                            'videoLectures' => 'Video Lectures Section',
                            'freeResources' => 'Free Resources Section',
                            'handnote' => 'Handnote Section',
                            'services' => 'Services Section',
                            'resourcePersons' => 'Resource Persons Section',
                            'questionBank' => 'Question Bank Section',
                            'atGlance' => 'Timesmart at a Glance Section',
                            'whyChooseUs' => 'Why Choose Us Section'
                        ];
                    @endphp
                    <div id="sectionsOrderList" class="list-group" style="min-height: 200px;">
                        @foreach($finalOrder as $index => $section)
                            <div class="list-group-item d-flex align-items-center section-order-item" data-section="{{ $section }}">
                                <div class="drag-handle me-3" style="cursor: grab; user-select: none; touch-action: none; padding: 8px; margin: -8px 8px -8px -8px; display: flex; align-items: center; transition: all 0.2s;">
                                    <i class="ri-drag-move-2-line text-muted" style="font-size: 24px; pointer-events: none;"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="mb-0">{{ $sectionLabels[$section] ?? $section }}</h6>
                                    <small class="text-muted">Position: {{ $index + 1 }}</small>
                                </div>
                                <span class="badge bg-primary rounded-pill">{{ $index + 1 }}</span>
                            </div>
                        @endforeach
                    </div>
                    <div class="mt-3">
                        <button type="button" id="updateOrderBtn" class="btn btn-primary">
                            <i class="ri-save-line"></i> Update Order
                        </button>
                        <span id="orderUpdateStatus" class="ms-3"></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <form action="{{ route('admin.home-pages.update') }}" method="POST" id="homePageSettingsForm">
        @csrf
        @method('PUT')

        <!-- Hero Slider Section -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="card-title mb-0">Hero Slider Section</h4>
                        <div class="form-check form-switch">
                            <input type="hidden" name="home_hero_slider_enabled" value="0">
                            <input
                                type="checkbox"
                                id="home_hero_slider_enabled"
                                name="home_hero_slider_enabled"
                                value="1"
                                class="form-check-input"
                                {{ old('home_hero_slider_enabled', $settings['home_hero_slider_enabled'] ?? '1') ? 'checked' : '' }}
                            />
                            <label for="home_hero_slider_enabled" class="form-check-label">
                                <strong>Enable Slider</strong>
                            </label>
                        </div>
                    </div>
                    <div class="card-body">
                        <p class="text-muted mb-3">Manage slider content from <a href="{{ route('admin.slides.index') }}">Homepage Slider</a> page. Disabling the slider hides slides only; hero side buttons below remain visible when configured.</p>
                        <div class="row">
                            <div class="col-md-6">
                                <label for="home_hero_slider_speed" class="form-label">Slider Speed (seconds)</label>
                                <input
                                    id="home_hero_slider_speed"
                                    name="home_hero_slider_speed"
                                    type="number"
                                    min="2"
                                    max="30"
                                    step="0.5"
                                    class="form-control"
                                    placeholder="e.g., 5"
                                    value="{{ old('home_hero_slider_speed', $settings['home_hero_slider_speed'] ?? '5') }}"
                                />
                                <small class="form-text text-muted">Time in seconds between slide transitions (2-30 seconds)</small>
                                @error('home_hero_slider_speed')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <hr class="my-4">

                        <div class="mb-3">
                            <h5 class="mb-1"><i class="ri-layout-left-line me-1"></i> Hero Side Buttons</h5>
                            <p class="text-muted mb-0 small">
                                Up to 6 main buttons split evenly on the left and right edges of the hero area.
                                These buttons are independent of the slider toggle and stay visible even when the slider is disabled.
                                Customize each button's background and text color. If a button has nested links, clicking it opens a dropdown instead of navigating.
                            </p>
                        </div>

                        <div id="heroSideButtonsContainer">
                            @foreach($sideButtons ?? [] as $index => $button)
                                <div class="hero-side-button-item card mb-3" data-button-index="{{ $index }}">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <h6 class="mb-0">Main Button {{ $index + 1 }}</h6>
                                            <button type="button" class="btn btn-sm btn-danger remove-hero-side-button">
                                                <i class="ri-delete-bin-line"></i> Remove
                                            </button>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Button Text <span class="text-danger">*</span></label>
                                                <input type="text" name="home_hero_side_buttons[{{ $index }}][text]" class="form-control" value="{{ $button['text'] ?? '' }}" placeholder="e.g., Courses" maxlength="100" required>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Direct Link <span class="text-muted">(Optional)</span></label>
                                                <input type="text" name="home_hero_side_buttons[{{ $index }}][link]" class="form-control" value="{{ $button['link'] ?? '' }}" placeholder="e.g., /courses" maxlength="255">
                                                <small class="form-text text-muted">Used only when no nested links are added.</small>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Background Color</label>
                                                <input type="color" name="home_hero_side_buttons[{{ $index }}][bg_color]" class="form-control form-control-color w-100" value="{{ $button['bg_color'] ?? '#1ab69d' }}">
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Text Color</label>
                                                <input type="color" name="home_hero_side_buttons[{{ $index }}][text_color]" class="form-control form-control-color w-100" value="{{ $button['text_color'] ?? '#FFFFFF' }}">
                                            </div>
                                        </div>
                                        <div class="border rounded p-3 bg-light">
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <label class="form-label mb-0 fw-semibold">Nested Links</label>
                                                <button type="button" class="btn btn-sm btn-outline-primary add-hero-nested-link" data-button-index="{{ $index }}">
                                                    <i class="ri-add-line"></i> Add Nested Link
                                                </button>
                                            </div>
                                            <div class="hero-nested-links-container" data-button-index="{{ $index }}">
                                                @foreach($button['children'] ?? [] as $childIndex => $child)
                                                    <div class="hero-nested-link-item row g-2 mb-2 align-items-end" data-nested-index="{{ $childIndex }}">
                                                        <div class="col-md-5">
                                                            <label class="form-label small mb-1">Link Text</label>
                                                            <input type="text" name="home_hero_side_buttons[{{ $index }}][children][{{ $childIndex }}][text]" class="form-control form-control-sm" value="{{ $child['text'] ?? '' }}" placeholder="e.g., Banking Courses" maxlength="100" required>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label class="form-label small mb-1">URL</label>
                                                            <input type="text" name="home_hero_side_buttons[{{ $index }}][children][{{ $childIndex }}][link]" class="form-control form-control-sm" value="{{ $child['link'] ?? '' }}" placeholder="e.g., /courses/banking" maxlength="255" required>
                                                        </div>
                                                        <div class="col-md-1">
                                                            <button type="button" class="btn btn-sm btn-outline-danger remove-hero-nested-link w-100">
                                                                <i class="ri-delete-bin-line"></i>
                                                            </button>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <small class="form-text text-muted d-block mb-3">
                            Example: 4 buttons → 2 on the left, 2 on the right. 3 buttons → 2 on the left, 1 on the right.
                        </small>
                        <button type="button" id="addHeroSideButton" class="btn btn-sm btn-primary">
                            <i class="ri-add-line"></i> Add Button
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Courses Section -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="card-title mb-0">Courses Section</h4>
                        <div class="form-check form-switch">
                            <input type="hidden" name="home_courses_enabled" value="0">
                            <input
                                type="checkbox"
                                id="home_courses_enabled"
                                name="home_courses_enabled"
                                value="1"
                                class="form-check-input"
                                {{ old('home_courses_enabled', $settings['home_courses_enabled'] ?? '1') ? 'checked' : '' }}
                            />
                            <label for="home_courses_enabled" class="form-check-label">
                                <strong>Enable Section</strong>
                            </label>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-12 mb-3">
                                <label for="home_courses_title" class="form-label">Section Title</label>
                                <input
                                    id="home_courses_title"
                                    name="home_courses_title"
                                    type="text"
                                    maxlength="255"
                                    class="form-control"
                                    placeholder="e.g., Our Courses"
                                    value="{{ old('home_courses_title', $settings['home_courses_title'] ?? 'Our Courses') }}"
                                />
                                @error('home_courses_title')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-12">
                                <label for="home_courses_description" class="form-label">Section Description</label>
                                <textarea
                                    id="home_courses_description"
                                    name="home_courses_description"
                                    rows="2"
                                    maxlength="500"
                                    class="form-control"
                                    placeholder="e.g., Choose from our comprehensive range of banking and finance courses designed to elevate your career"
                                >{{ old('home_courses_description', $settings['home_courses_description'] ?? 'Choose from our comprehensive range of banking and finance courses designed to elevate your career') }}</textarea>
                                @error('home_courses_description')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Free Resources Section -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="card-title mb-0">Free Resources Section</h4>
                        <div class="form-check form-switch">
                            <input type="hidden" name="home_free_resources_enabled" value="0">
                            <input
                                type="checkbox"
                                id="home_free_resources_enabled"
                                name="home_free_resources_enabled"
                                value="1"
                                class="form-check-input"
                                {{ old('home_free_resources_enabled', $settings['home_free_resources_enabled'] ?? '1') ? 'checked' : '' }}
                            />
                            <label for="home_free_resources_enabled" class="form-check-label">
                                <strong>Enable Section</strong>
                            </label>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-12 mb-3">
                                <label for="home_free_resources_title" class="form-label">Section Title</label>
                                <input
                                    id="home_free_resources_title"
                                    name="home_free_resources_title"
                                    type="text"
                                    maxlength="255"
                                    class="form-control"
                                    placeholder="e.g., Free Resources"
                                    value="{{ old('home_free_resources_title', $settings['home_free_resources_title'] ?? 'Free Resources') }}"
                                />
                                @error('home_free_resources_title')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-12">
                                <label for="home_free_resources_description" class="form-label">Section Description</label>
                                <textarea
                                    id="home_free_resources_description"
                                    name="home_free_resources_description"
                                    rows="2"
                                    maxlength="500"
                                    class="form-control"
                                    placeholder="e.g., Access our collection of free educational videos covering banking, finance, and career development topics"
                                >{{ old('home_free_resources_description', $settings['home_free_resources_description'] ?? 'Access our collection of free educational videos covering banking, finance, and career development topics') }}</textarea>
                                @error('home_free_resources_description')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Handnote Section -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="card-title mb-0">Handnote Section</h4>
                        <div class="form-check form-switch">
                            <input type="hidden" name="home_handnote_enabled" value="0">
                            <input
                                type="checkbox"
                                id="home_handnote_enabled"
                                name="home_handnote_enabled"
                                value="1"
                                class="form-check-input"
                                {{ old('home_handnote_enabled', $settings['home_handnote_enabled'] ?? '1') ? 'checked' : '' }}
                            />
                            <label for="home_handnote_enabled" class="form-check-label">
                                <strong>Enable Section</strong>
                            </label>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-12 mb-3">
                                <label for="home_handnote_title" class="form-label">Section Title</label>
                                <input
                                    id="home_handnote_title"
                                    name="home_handnote_title"
                                    type="text"
                                    maxlength="255"
                                    class="form-control"
                                    placeholder="e.g., Handnotes"
                                    value="{{ old('home_handnote_title', $settings['home_handnote_title'] ?? 'Handnotes') }}"
                                />
                                @error('home_handnote_title')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-12">
                                <label for="home_handnote_description" class="form-label">Section Description</label>
                                <textarea
                                    id="home_handnote_description"
                                    name="home_handnote_description"
                                    rows="2"
                                    maxlength="500"
                                    class="form-control"
                                    placeholder="e.g., Access comprehensive handnotes in both soft copy and print copy formats. Choose your preferred version and category."
                                >{{ old('home_handnote_description', $settings['home_handnote_description'] ?? 'Access comprehensive handnotes in both soft copy and print copy formats. Choose your preferred version and category.') }}</textarea>
                                @error('home_handnote_description')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Video Lectures Section -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="card-title mb-0">Video Lectures Section</h4>
                        <div class="form-check form-switch">
                            <input type="hidden" name="home_video_lectures_enabled" value="0">
                            <input
                                type="checkbox"
                                id="home_video_lectures_enabled"
                                name="home_video_lectures_enabled"
                                value="1"
                                class="form-check-input"
                                {{ old('home_video_lectures_enabled', $settings['home_video_lectures_enabled'] ?? '1') ? 'checked' : '' }}
                            />
                            <label for="home_video_lectures_enabled" class="form-check-label">
                                <strong>Enable Section</strong>
                            </label>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-12 mb-3">
                                <label for="home_video_lectures_title" class="form-label">Section Title</label>
                                <input
                                    id="home_video_lectures_title"
                                    name="home_video_lectures_title"
                                    type="text"
                                    maxlength="255"
                                    class="form-control"
                                    placeholder="e.g., Video Lectures"
                                    value="{{ old('home_video_lectures_title', $settings['home_video_lectures_title'] ?? 'Video Lectures') }}"
                                />
                            </div>
                            <div class="col-md-12">
                                <label for="home_video_lectures_description" class="form-label">Section Description</label>
                                <textarea
                                    id="home_video_lectures_description"
                                    name="home_video_lectures_description"
                                    rows="2"
                                    maxlength="500"
                                    class="form-control"
                                    placeholder="Purchase recorded video lectures by subject with ongoing and completed versions."
                                >{{ old('home_video_lectures_description', $settings['home_video_lectures_description'] ?? 'Purchase recorded video lectures by subject with ongoing and completed versions.') }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Services Section -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="card-title mb-0">Services Section</h4>
                        <div class="form-check form-switch">
                            <input type="hidden" name="home_services_enabled" value="0">
                            <input
                                type="checkbox"
                                id="home_services_enabled"
                                name="home_services_enabled"
                                value="1"
                                class="form-check-input"
                                {{ old('home_services_enabled', $settings['home_services_enabled'] ?? '1') ? 'checked' : '' }}
                            />
                            <label for="home_services_enabled" class="form-check-label">
                                <strong>Enable Section</strong>
                            </label>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-12 mb-3">
                                <label for="home_services_title" class="form-label">Section Title</label>
                                <input
                                    id="home_services_title"
                                    name="home_services_title"
                                    type="text"
                                    maxlength="255"
                                    class="form-control"
                                    placeholder="e.g., Our Services"
                                    value="{{ old('home_services_title', $settings['home_services_title'] ?? 'Our Services') }}"
                                />
                                @error('home_services_title')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-12">
                                <label for="home_services_description" class="form-label">Section Description</label>
                                <textarea
                                    id="home_services_description"
                                    name="home_services_description"
                                    rows="2"
                                    maxlength="500"
                                    class="form-control"
                                    placeholder="e.g., Explore our range of professional services designed to support your banking career journey."
                                >{{ old('home_services_description', $settings['home_services_description'] ?? 'Explore our range of professional services designed to support your banking career journey.') }}</textarea>
                                @error('home_services_description')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Resource Persons Section -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="card-title mb-0">Resource Persons Section</h4>
                        <div class="form-check form-switch">
                            <input type="hidden" name="home_resource_persons_enabled" value="0">
                            <input
                                type="checkbox"
                                id="home_resource_persons_enabled"
                                name="home_resource_persons_enabled"
                                value="1"
                                class="form-check-input"
                                {{ old('home_resource_persons_enabled', $settings['home_resource_persons_enabled'] ?? '1') ? 'checked' : '' }}
                            />
                            <label for="home_resource_persons_enabled" class="form-check-label">
                                <strong>Enable Section</strong>
                            </label>
                        </div>
                    </div>
                    <div class="card-body">
                        <p class="text-muted mb-3">Manage resource persons from <a href="{{ route('admin.resource-persons.index') }}">Resource Persons</a> page.</p>
                        <div class="row mb-3">
                            <div class="col-md-12 mb-3">
                                <label for="home_resource_persons_title" class="form-label">Section Title</label>
                                <input
                                    id="home_resource_persons_title"
                                    name="home_resource_persons_title"
                                    type="text"
                                    maxlength="255"
                                    class="form-control"
                                    placeholder="e.g., Resource Persons"
                                    value="{{ old('home_resource_persons_title', $settings['home_resource_persons_title'] ?? 'Resource Persons') }}"
                                />
                                @error('home_resource_persons_title')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-12">
                                <label for="home_resource_persons_description" class="form-label">Section Description</label>
                                <textarea
                                    id="home_resource_persons_description"
                                    name="home_resource_persons_description"
                                    rows="2"
                                    maxlength="500"
                                    class="form-control"
                                    placeholder="e.g., Meet our expert resource persons who bring years of industry experience and expertise to help you excel in your banking career."
                                >{{ old('home_resource_persons_description', $settings['home_resource_persons_description'] ?? 'Meet our expert resource persons who bring years of industry experience and expertise to help you excel in your banking career.') }}</textarea>
                                @error('home_resource_persons_description')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        </div>

        <!-- Question Bank Section -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="card-title mb-0">Question Bank Section</h4>
                        <div class="form-check form-switch">
                            <input type="hidden" name="home_question_bank_enabled" value="0">
                            <input
                                type="checkbox"
                                id="home_question_bank_enabled"
                                name="home_question_bank_enabled"
                                value="1"
                                class="form-check-input"
                                {{ old('home_question_bank_enabled', $settings['home_question_bank_enabled'] ?? '1') ? 'checked' : '' }}
                            />
                            <label for="home_question_bank_enabled" class="form-check-label">
                                <strong>Enable Section</strong>
                            </label>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-12 mb-3">
                                <label for="home_question_bank_title" class="form-label">Section Title</label>
                                <input
                                    id="home_question_bank_title"
                                    name="home_question_bank_title"
                                    type="text"
                                    maxlength="255"
                                    class="form-control"
                                    placeholder="e.g., Question Bank"
                                    value="{{ old('home_question_bank_title', $settings['home_question_bank_title'] ?? 'Question Bank') }}"
                                />
                                @error('home_question_bank_title')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-12">
                                <label for="home_question_bank_description" class="form-label">Section Description</label>
                                <textarea
                                    id="home_question_bank_description"
                                    name="home_question_bank_description"
                                    rows="2"
                                    maxlength="500"
                                    class="form-control"
                                    placeholder="e.g., Access our comprehensive question bank with questions organized by category, year, and subject."
                                >{{ old('home_question_bank_description', $settings['home_question_bank_description'] ?? 'Access our comprehensive question bank with questions organized by category, year, and subject.') }}</textarea>
                                @error('home_question_bank_description')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Timesmart at a Glance Section -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="card-title mb-0">Timesmart at a Glance Section</h4>
                        <div class="form-check form-switch">
                            <input type="hidden" name="home_at_glance_enabled" value="0">
                            <input
                                type="checkbox"
                                id="home_at_glance_enabled"
                                name="home_at_glance_enabled"
                                value="1"
                                class="form-check-input"
                                {{ old('home_at_glance_enabled', $settings['home_at_glance_enabled'] ?? '1') ? 'checked' : '' }}
                            />
                            <label for="home_at_glance_enabled" class="form-check-label">
                                <strong>Enable Section</strong>
                            </label>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-12 mb-3">
                                <label for="home_at_glance_title" class="form-label">Section Header</label>
                                <input
                                    id="home_at_glance_title"
                                    name="home_at_glance_title"
                                    type="text"
                                    maxlength="255"
                                    class="form-control"
                                    placeholder="e.g., Timesmart at a Glance"
                                    value="{{ old('home_at_glance_title', $settings['home_at_glance_title'] ?? 'Timesmart at a Glance') }}"
                                />
                                @error('home_at_glance_title')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-12">
                                <label for="home_at_glance_subheading" class="form-label">Section Subheading</label>
                                <textarea
                                    id="home_at_glance_subheading"
                                    name="home_at_glance_subheading"
                                    rows="2"
                                    maxlength="500"
                                    class="form-control"
                                    placeholder="e.g., Explore what makes Timesmart the right choice for your banking career"
                                >{{ old('home_at_glance_subheading', $settings['home_at_glance_subheading'] ?? '') }}</textarea>
                                @error('home_at_glance_subheading')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="border-top pt-3">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="mb-0">Cards</h5>
                                <button type="button" id="addAtGlanceItem" class="btn btn-sm btn-primary">
                                    <i class="ri-add-line"></i> Add Card
                                </button>
                            </div>
                            <p class="text-muted small mb-3">Each card displays in a compact two-column layout on the homepage (16:9 image, 800×450px). The entire card links to the URL you provide.</p>
                            <div id="atGlanceDeleteImagesContainer"></div>
                            <input type="hidden" name="home_at_glance_items_json" id="home_at_glance_items_json" value="">
                            <div id="atGlanceContainer">
                                @if(!empty($atGlanceItems))
                                    @foreach($atGlanceItems as $index => $item)
                                        <div class="at-glance-item card mb-3" data-at-glance-index="{{ $index }}">
                                            <div class="card-body">
                                                <div class="d-flex justify-content-between align-items-center mb-3">
                                                    <h6 class="mb-0">Card {{ $index + 1 }}</h6>
                                                    <button type="button" class="btn btn-sm btn-danger remove-at-glance">
                                                        <i class="ri-delete-bin-line"></i> Remove
                                                    </button>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-4 mb-3 at-glance-image-field">
                                                        <label class="form-label">Image</label>
                                                        <input type="hidden" name="home_at_glance_items[{{ $index }}][existing_image]" class="at-glance-existing-image" value="{{ $item['existing_image'] ?? ($item['image'] ?? '') }}">
                                                        <input type="hidden" name="home_at_glance_items[{{ $index }}][remove_image]" class="at-glance-remove-image" value="0">
                                                        <input type="file" class="at-glance-file-input d-none" accept="image/jpeg,image/png,image/jpg,image/webp">
                                                        <div class="d-flex gap-2 flex-wrap mb-2">
                                                            <button type="button" class="btn btn-sm btn-primary at-glance-choose-image">
                                                                <i class="ri-upload-cloud-line"></i> Choose Image
                                                            </button>
                                                            <button type="button" class="btn btn-sm btn-outline-secondary at-glance-change-image" style="{{ empty($item['image']) ? 'display:none;' : '' }}">
                                                                <i class="ri-crop-line"></i> Change
                                                            </button>
                                                            <button type="button" class="btn btn-sm btn-outline-danger at-glance-remove-image-btn" style="{{ empty($item['image']) ? 'display:none;' : '' }}">
                                                                <i class="ri-delete-bin-line"></i> Remove
                                                            </button>
                                                        </div>
                                                        <div class="at-glance-image-preview border rounded p-2 bg-light text-center" style="min-height: 80px; aspect-ratio: 16/9; overflow: hidden;">
                                                            @if(!empty($item['image']))
                                                                <img src="{{ Storage::url($item['image']) }}" alt="Preview" class="img-fluid rounded at-glance-preview-img" style="width: 100%; height: 100%; object-fit: cover;">
                                                            @else
                                                                <span class="text-muted small at-glance-preview-placeholder">No image selected</span>
                                                            @endif
                                                        </div>
                                                        <small class="form-text text-muted">16:9 ratio (800×450px). Max 2MB.</small>
                                                    </div>
                                                    <div class="col-md-8">
                                                        <div class="row">
                                                            <div class="col-md-12 mb-3">
                                                                <label class="form-label">Heading</label>
                                                                <input type="text" name="home_at_glance_items[{{ $index }}][heading]" class="form-control" value="{{ $item['heading'] ?? '' }}" placeholder="e.g., Expert Coaching">
                                                            </div>
                                                            <div class="col-md-12 mb-3">
                                                                <label class="form-label">Short Description</label>
                                                                <textarea name="home_at_glance_items[{{ $index }}][description]" class="form-control" rows="2" placeholder="Brief description for the card">{{ $item['description'] ?? '' }}</textarea>
                                                            </div>
                                                            <div class="col-md-8 mb-3">
                                                                <label class="form-label">Link</label>
                                                                <input type="text" name="home_at_glance_items[{{ $index }}][link]" class="form-control" value="{{ $item['link'] ?? '' }}" placeholder="e.g., /courses or https://example.com">
                                                            </div>
                                                            <div class="col-md-4 mb-3">
                                                                <label class="form-label">Order</label>
                                                                <input type="number" name="home_at_glance_items[{{ $index }}][order]" class="form-control" value="{{ $item['order'] ?? $index + 1 }}" min="0" placeholder="1">
                                                            </div>
                                                        </div>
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

        <!-- Short Features Section -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="card-title mb-0">Short Features Section</h4>
                        <div class="form-check form-switch">
                            <input type="hidden" name="home_short_features_enabled" value="0">
                            <input
                                type="checkbox"
                                id="home_short_features_enabled"
                                name="home_short_features_enabled"
                                value="1"
                                class="form-check-input"
                                {{ old('home_short_features_enabled', $settings['home_short_features_enabled'] ?? '1') ? 'checked' : '' }}
                            />
                            <label for="home_short_features_enabled" class="form-check-label">
                                <strong>Enable Section</strong>
                            </label>
                        </div>
                    </div>
                    <div class="card-body">
                        <p class="text-muted mb-3">
                            Add up to 6 compact feature cards shown in a single row on the homepage. No section title or subtitle is displayed.
                        </p>
                        <div class="mb-3">
                            <h5 class="mb-0">Features <small class="text-muted">(max 6)</small></h5>
                        </div>
                        <input type="hidden" name="home_short_features_json" id="home_short_features_json" value="">
                        <div id="shortFeaturesContainer">
                            @if(!empty($shortFeatures))
                                @foreach($shortFeatures as $index => $feature)
                                    <div class="short-feature-item card mb-3" data-short-feature-index="{{ $index }}">
                                        <div class="card-body">
                                            <div class="d-flex justify-content-between align-items-center mb-3">
                                                <h6 class="mb-0">Feature {{ $index + 1 }}</h6>
                                                <button type="button" class="btn btn-sm btn-danger remove-short-feature">
                                                    <i class="ri-delete-bin-line"></i> Remove
                                                </button>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-12 mb-3">
                                                    <label class="form-label">Title</label>
                                                    <input type="text" class="form-control short-feature-title" value="{{ $feature['title'] ?? '' }}" placeholder="e.g., PDF + MCQ">
                                                </div>
                                                <div class="col-md-12 mb-3">
                                                    <label class="form-label">Icon</label>
                                                    <div class="d-flex gap-2 align-items-end">
                                                        <div class="flex-grow-1">
                                                            <input type="hidden" class="short-feature-icon-input" value="{{ $feature['icon'] ?? 'ri-file-list-line' }}">
                                                            <div class="border rounded p-3 bg-light d-flex align-items-center justify-content-center short-feature-icon-preview" style="min-height: 60px; cursor: pointer;" data-short-feature-index="{{ $index }}">
                                                                <i class="{{ $feature['icon'] ?? 'ri-file-list-line' }}" style="font-size: 32px; color: #6c757d;"></i>
                                                            </div>
                                                            <small class="form-text text-muted d-block mt-1">
                                                                <i class="ri-information-line"></i> Click to select an icon
                                                            </small>
                                                        </div>
                                                        <button type="button" class="btn btn-outline-primary btn-sm mb-0 browse-short-icon-btn" data-short-feature-index="{{ $index }}">
                                                            <i class="ri-search-line"></i> Browse Icons
                                                        </button>
                                                    </div>
                                                </div>
                                                <div class="col-md-12 mb-3">
                                                    <label class="form-label">Description</label>
                                                    <textarea class="form-control short-feature-description" rows="2" placeholder="e.g., প্রতিটি ক্লাসের সাথে PDF ও MCQ">{{ $feature['description'] ?? '' }}</textarea>
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label">Background Color</label>
                                                    <div class="input-group short-feature-color-group">
                                                        <input
                                                            type="color"
                                                            class="form-control form-control-color short-feature-bg-color-picker"
                                                            value="{{ $feature['background_color'] ?? '#f8f9fa' }}"
                                                            title="Choose background color"
                                                        />
                                                        <input
                                                            type="text"
                                                            class="form-control short-feature-bg-color-text"
                                                            value="{{ $feature['background_color'] ?? '#f8f9fa' }}"
                                                            placeholder="#f8f9fa"
                                                            maxlength="7"
                                                        />
                                                    </div>
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label">Text Color</label>
                                                    <div class="input-group short-feature-color-group">
                                                        <input
                                                            type="color"
                                                            class="form-control form-control-color short-feature-text-color-picker"
                                                            value="{{ $feature['text_color'] ?? '#111827' }}"
                                                            title="Choose text color"
                                                        />
                                                        <input
                                                            type="text"
                                                            class="form-control short-feature-text-color-text"
                                                            value="{{ $feature['text_color'] ?? '#111827' }}"
                                                            placeholder="#111827"
                                                            maxlength="7"
                                                        />
                                                    </div>
                                                </div>
                                                <div class="col-md-12">
                                                    <label class="form-label">Link <small class="text-muted">(optional)</small></label>
                                                    <input type="text" class="form-control short-feature-link" value="{{ $feature['link'] ?? '' }}" placeholder="e.g., /courses or https://example.com" maxlength="255">
                                                    <small class="form-text text-muted">Clicking the feature card on the homepage will navigate to this URL.</small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            @endif
                        </div>
                        <button type="button" id="addShortFeature" class="btn btn-sm btn-primary mt-3">
                            <i class="ri-add-line"></i> Add Feature
                        </button>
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
                            <input type="hidden" name="home_why_choose_enabled" value="0">
                            <input
                                type="checkbox"
                                id="home_why_choose_enabled"
                                name="home_why_choose_enabled"
                                value="1"
                                class="form-check-input"
                                {{ old('home_why_choose_enabled', $settings['home_why_choose_enabled'] ?? '1') ? 'checked' : '' }}
                            />
                            <label for="home_why_choose_enabled" class="form-check-label">
                                <strong>Enable Section</strong>
                            </label>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-12 mb-3">
                                <label for="home_why_choose_title" class="form-label">Section Title</label>
                                <input
                                    id="home_why_choose_title"
                                    name="home_why_choose_title"
                                    type="text"
                                    maxlength="255"
                                    class="form-control"
                                    placeholder="e.g., Why Choose Us"
                                    value="{{ old('home_why_choose_title', $settings['home_why_choose_title'] ?? 'Why Choose Us') }}"
                                />
                                @error('home_why_choose_title')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-12">
                                <label for="home_why_choose_description" class="form-label">Section Description</label>
                                <textarea
                                    id="home_why_choose_description"
                                    name="home_why_choose_description"
                                    rows="2"
                                    maxlength="500"
                                    class="form-control"
                                    placeholder="e.g., Discover what makes our banking coaching platform the best choice for your professional development"
                                >{{ old('home_why_choose_description', $settings['home_why_choose_description'] ?? 'Discover what makes our banking coaching platform the best choice for your professional development') }}</textarea>
                                @error('home_why_choose_description')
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
                                        <div class="feature-item card mb-3" data-feature-index="{{ $index }}">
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
                                                        <input type="text" name="home_why_choose_features[{{ $index }}][title]" class="form-control" value="{{ $feature['title'] ?? '' }}" placeholder="e.g., Expert Instructors">
                                                    </div>
                                                    <div class="col-md-12 mb-3">
                                                        <label class="form-label">Icon</label>
                                                        <div class="d-flex gap-2 align-items-end">
                                                            <div class="flex-grow-1">
                                                                <input type="hidden" name="home_why_choose_features[{{ $index }}][icon]" class="feature-icon-input" value="{{ $feature['icon'] ?? 'ri-graduation-cap-line' }}" required>
                                                                <div class="border rounded p-3 bg-light d-flex align-items-center justify-content-center feature-icon-preview" style="min-height: 60px; cursor: pointer;" data-feature-index="{{ $index }}">
                                                                    <i class="{{ $feature['icon'] ?? 'ri-graduation-cap-line' }}" style="font-size: 32px; color: #6c757d;"></i>
                                                                </div>
                                                                <small class="form-text text-muted d-block mt-1">
                                                                    <i class="ri-information-line"></i> Click to select an icon
                                                                </small>
                                                            </div>
                                                            <button type="button" class="btn btn-outline-primary btn-sm mb-0 browse-icon-btn" data-feature-index="{{ $index }}">
                                                                <i class="ri-search-line"></i> Browse Icons
                                                            </button>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label class="form-label">Description</label>
                                                        <textarea name="home_why_choose_features[{{ $index }}][description]" class="form-control" rows="2" placeholder="e.g., Learn from industry veterans...">{{ $feature['description'] ?? '' }}</textarea>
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

        <!-- CTA Section -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="card-title mb-0">Call to Action Section</h4>
                        <div class="form-check form-switch">
                            <input type="hidden" name="home_why_choose_cta_enabled" value="0">
                            <input
                                type="checkbox"
                                id="home_why_choose_cta_enabled"
                                name="home_why_choose_cta_enabled"
                                value="1"
                                class="form-check-input"
                                {{ old('home_why_choose_cta_enabled', $settings['home_why_choose_cta_enabled'] ?? '1') ? 'checked' : '' }}
                            />
                            <label for="home_why_choose_cta_enabled" class="form-check-label">
                                <strong>Enable Section</strong>
                            </label>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label for="home_why_choose_cta_title" class="form-label">CTA Title</label>
                                <input
                                    id="home_why_choose_cta_title"
                                    name="home_why_choose_cta_title"
                                    type="text"
                                    maxlength="255"
                                    class="form-control"
                                    placeholder="e.g., Ready to Start Your Banking Career Journey?"
                                    value="{{ old('home_why_choose_cta_title', $settings['home_why_choose_cta_title'] ?? 'Ready to Start Your Banking Career Journey?') }}"
                                />
                                @error('home_why_choose_cta_title')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-12 mb-3">
                                <label for="home_why_choose_cta_description" class="form-label">CTA Description</label>
                                <textarea
                                    id="home_why_choose_cta_description"
                                    name="home_why_choose_cta_description"
                                    rows="2"
                                    maxlength="500"
                                    class="form-control"
                                    placeholder="e.g., Join thousands of professionals who have transformed their careers..."
                                >{{ old('home_why_choose_cta_description', $settings['home_why_choose_cta_description'] ?? 'Join thousands of professionals who have transformed their careers with our comprehensive banking coaching programs.') }}</textarea>
                                @error('home_why_choose_cta_description')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="home_why_choose_cta_button_text" class="form-label">Primary Button Text</label>
                                <input
                                    id="home_why_choose_cta_button_text"
                                    name="home_why_choose_cta_button_text"
                                    type="text"
                                    maxlength="100"
                                    class="form-control"
                                    placeholder="e.g., Browse Courses"
                                    value="{{ old('home_why_choose_cta_button_text', $settings['home_why_choose_cta_button_text'] ?? 'Browse Courses') }}"
                                />
                                @error('home_why_choose_cta_button_text')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="home_why_choose_cta_button_link" class="form-label">Primary Button Link</label>
                                <input
                                    id="home_why_choose_cta_button_link"
                                    name="home_why_choose_cta_button_link"
                                    type="text"
                                    maxlength="255"
                                    class="form-control"
                                    placeholder="e.g., /courses"
                                    value="{{ old('home_why_choose_cta_button_link', $settings['home_why_choose_cta_button_link'] ?? '/courses') }}"
                                />
                                @error('home_why_choose_cta_button_link')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="home_why_choose_cta_button2_text" class="form-label">Secondary Button Text</label>
                                <input
                                    id="home_why_choose_cta_button2_text"
                                    name="home_why_choose_cta_button2_text"
                                    type="text"
                                    maxlength="100"
                                    class="form-control"
                                    placeholder="e.g., Contact Us"
                                    value="{{ old('home_why_choose_cta_button2_text', $settings['home_why_choose_cta_button2_text'] ?? 'Contact Us') }}"
                                />
                                @error('home_why_choose_cta_button2_text')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="home_why_choose_cta_button2_link" class="form-label">Secondary Button Link</label>
                                <input
                                    id="home_why_choose_cta_button2_link"
                                    name="home_why_choose_cta_button2_link"
                                    type="text"
                                    maxlength="255"
                                    class="form-control"
                                    placeholder="e.g., /contact"
                                    value="{{ old('home_why_choose_cta_button2_link', $settings['home_why_choose_cta_button2_link'] ?? '/contact') }}"
                                />
                                @error('home_why_choose_cta_button2_link')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </form>
</div>

<!-- Fixed Action Buttons -->
<div class="fixed-bottom-action-bar bg-light">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="d-flex gap-2 flex-wrap justify-content-center align-items-center">
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary px-3">
                        <i class="ri-close-line me-1"></i> Cancel
                    </a>
                    <button type="submit" form="homePageSettingsForm" class="btn btn-primary px-3">
                        <i class="ri-save-line me-1"></i> Save Settings
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- At a Glance Image Cropper Modal -->
<div class="modal fade" id="atGlanceCropperModal" tabindex="-1" aria-labelledby="atGlanceCropperModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="atGlanceCropperModalLabel">
                    <i class="ri-crop-line"></i> Crop Card Image
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-info mb-3">
                    <p class="mb-2 small">Use a 16:9 ratio (800×450px) so the image fits the compact two-column card layout on the homepage.</p>
                    <div class="d-flex gap-2">
                        <button type="button" id="atGlanceSetAspectRatioBtn" class="btn btn-sm btn-primary">
                            <i class="ri-aspect-ratio-line"></i> Set 16:9 Ratio
                        </button>
                        <button type="button" id="atGlanceResetCropperBtn" class="btn btn-sm btn-secondary">
                            <i class="ri-refresh-line"></i> Reset
                        </button>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-8">
                        <div class="border rounded p-2 bg-white" style="min-height: 400px;">
                            <img id="atGlanceCropperImage" style="display: block; max-width: 100%;" alt="Crop source" />
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Preview</label>
                        <div class="bg-light rounded border mb-2 overflow-hidden" style="aspect-ratio: 16 / 9;">
                            <img id="atGlanceCropperPreview" class="cropper-preview" style="width: 100%; height: 100%; object-fit: cover;" alt="Crop preview" />
                        </div>
                        <p class="text-muted small mb-0">This preview shows how the image will appear on the card.</p>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="button" id="atGlanceApplyCropBtn" class="btn btn-primary">
                    <i class="ri-check-line"></i> Apply Crop
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Icon Picker Modal -->
<div class="modal fade" id="iconPickerModal" tabindex="-1" aria-labelledby="iconPickerModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="iconPickerModalLabel">
                    <i class="ri-palette-line"></i> Select an Icon
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <input type="text" id="iconSearchInput" class="form-control" placeholder="Search icons...">
                </div>
                <div class="icon-picker-container" style="max-height: 500px; overflow-y: auto;">
                    @foreach([
                        'Education & Learning' => [
                            ['ri-graduation-cap-line', 'Education'],
                            ['ri-book-open-line', 'Learning'],
                            ['ri-book-read-line', 'Study Materials'],
                            ['ri-file-list-line', 'Course Content'],
                            ['ri-video-line', 'Video Lessons'],
                            ['ri-presentation-line', 'Presentations'],
                            ['ri-question-answer-line', 'Q&A Sessions'],
                            ['ri-file-paper-line', 'Hand Notes'],
                            ['ri-stack-line', 'Comprehensive Curriculum'],
                        ],
                        'Banking & Finance' => [
                            ['ri-bank-line', 'Banking Expertise'],
                            ['ri-money-dollar-circle-line', 'Financial Knowledge'],
                            ['ri-exchange-dollar-line', 'Banking Operations'],
                            ['ri-wallet-line', 'Banking Services'],
                            ['ri-calculator-line', 'Financial Calculations'],
                            ['ri-file-chart-line', 'Financial Analysis'],
                        ],
                        'Instructors & Support' => [
                            ['ri-user-star-line', 'Expert Instructors'],
                            ['ri-team-line', 'Expert Team'],
                            ['ri-customer-service-line', '24/7 Support'],
                            ['ri-group-line', 'Community Support'],
                            ['ri-message-line', 'Live Chat'],
                        ],
                        'Progress & Achievement' => [
                            ['ri-bar-chart-line', 'Progress Tracking'],
                            ['ri-file-certificate-line', 'Certification'],
                            ['ri-award-line', 'Recognition'],
                            ['ri-trophy-line', 'Success Rate'],
                            ['ri-medal-line', 'Achievement'],
                            ['ri-star-line', 'Excellence'],
                        ],
                        'Flexibility & Access' => [
                            ['ri-time-line', 'Flexible Learning'],
                            ['ri-calendar-check-line', 'Scheduled Classes'],
                            ['ri-global-line', 'Global Access'],
                            ['ri-device-line', 'Any Device'],
                            ['ri-download-line', 'Download Materials'],
                        ],
                        'Trust & Quality' => [
                            ['ri-shield-check-line', 'Trusted Platform'],
                            ['ri-verified-badge-line', 'Verified Content'],
                            ['ri-checkbox-circle-line', 'Quality Assured'],
                        ],
                        'Innovation & Growth' => [
                            ['ri-lightbulb-line', 'Innovation'],
                            ['ri-rocket-line', 'Career Growth'],
                            ['ri-target-line', 'Goal Achievement'],
                            ['ri-briefcase-line', 'Professional Development'],
                            ['ri-handshake-line', 'Industry Connections'],
                        ],
                    ] as $category => $icons)
                        <div class="icon-category mb-4" data-category="{{ strtolower($category) }}">
                            <h6 class="mb-3 text-muted">{{ $category }}</h6>
                            <div class="row g-2">
                                @foreach($icons as $icon)
                                    <div class="col-3 col-md-2 icon-picker-item" data-icon="{{ $icon[0] }}" data-label="{{ strtolower($icon[1]) }}" style="cursor: pointer;">
                                        <div class="border rounded p-3 text-center hover-shadow" style="transition: all 0.2s;" onmouseover="this.style.backgroundColor='#f8f9fa'; this.style.transform='scale(1.05)'" onmouseout="this.style.backgroundColor=''; this.style.transform='scale(1)'">
                                            <i class="{{ $icon[0] }}" style="font-size: 24px; color: #6c757d;"></i>
                                            <div class="small text-muted mt-1" style="font-size: 10px;">{{ $icon[1] }}</div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Icon search functionality
    const iconSearchInput = document.getElementById('iconSearchInput');
    if (iconSearchInput) {
        iconSearchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            const iconItems = document.querySelectorAll('.icon-picker-item');
            
            iconItems.forEach(item => {
                const label = item.getAttribute('data-label');
                const category = item.closest('.icon-category');
                
                if (label.includes(searchTerm)) {
                    item.style.display = '';
                    if (category) category.style.display = '';
                } else {
                    item.style.display = 'none';
                }
            });
            
            // Hide empty categories
            document.querySelectorAll('.icon-category').forEach(category => {
                const visibleItems = category.querySelectorAll('.icon-picker-item[style=""]');
                if (visibleItems.length === 0 && searchTerm !== '') {
                    category.style.display = 'none';
                } else {
                    category.style.display = '';
                }
            });
        });
    }
});
</script>

<style>
.icon-picker-item:hover {
    transform: scale(1.05);
}
.hover-shadow:hover {
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}
.section-order-item {
    transition: all 0.2s;
    user-select: none;
    cursor: default;
}
.section-order-item:hover {
    background-color: #f8f9fa;
}
.section-order-item:hover .drag-handle {
    color: #0d6efd !important;
}
.drag-handle {
    cursor: grab !important;
}
.drag-handle:active {
    cursor: grabbing !important;
}
.section-order-item.sortable-ghost {
    opacity: 0.4;
    background-color: #e9ecef !important;
    border: 2px dashed #0d6efd !important;
}
.section-order-item.sortable-chosen {
    background-color: #e7f1ff !important;
    border-color: #0d6efd !important;
    cursor: grabbing !important;
}
.section-order-item.sortable-drag {
    opacity: 0.8;
}
#sectionsOrderList {
    position: relative;
}
#sectionsOrderList .list-group-item {
    position: relative;
    z-index: 1;
}
#sectionsOrderList .list-group-item.sortable-chosen {
    z-index: 1000;
}
.at-glance-image-preview .cropper-preview,
#atGlanceCropperPreview {
    display: block;
}

.home-page-settings-container {
    padding-bottom: 80px;
}

.fixed-bottom-action-bar {
    position: fixed;
    bottom: 0;
    left: var(--tz-leftbar-width);
    right: 0;
    background: #fff;
    border-top: 2px solid #e9ecef;
    box-shadow: 0 -2px 8px rgba(0, 0, 0, 0.1);
    z-index: 999;
    padding: 0;
    transition: left 0.25s ease-in-out;
}

html[data-sidenav-size=condensed]:not([data-layout=topnav]) .fixed-bottom-action-bar {
    left: var(--tz-leftbar-width-sm);
}

html[data-sidenav-size=compact]:not([data-layout=topnav]) .fixed-bottom-action-bar {
    left: var(--tz-leftbar-width-md);
}

html[data-sidenav-size=full]:not([data-layout=topnav]) .fixed-bottom-action-bar {
    left: 0;
}

.fixed-bottom-action-bar .d-flex {
    padding: 0.75rem 1rem;
}

@media (max-width: 768px) {
    .home-page-settings-container {
        padding-bottom: 70px;
    }

    .fixed-bottom-action-bar .d-flex {
        padding: 0.5rem 0.75rem;
    }

    .fixed-bottom-action-bar .btn {
        padding: 0.4rem 0.75rem;
        font-size: 0.875rem;
    }
}
</style>
@endsection



