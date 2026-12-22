@extends('layouts.admin')

@section('title', 'Navigation Menu')

@section('content')
    <div class="container-fluid">
        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Navigation Menu</h4>
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                            <li class="breadcrumb-item"><a href="javascript: void(0);">Settings</a></li>
                            <li class="breadcrumb-item active">Navigation Menu</li>
                        </ol>
                    </div>
                </div>
                <p class="text-muted">Drag each item into the order you prefer. Click the arrow on the right of the item to
                    reveal additional configuration options.</p>
            </div>
        </div>
        <!-- end page title -->

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title mb-0">Menu Structure</h4>
                    </div>
                    <div class="card-body">
                        <form id="navigationForm" action="{{ route('admin.navigation.update') }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div id="menuItemsContainer" class="menu-items-container">
                                <!-- Menu items will be rendered here -->
                            </div>

                            <div class="mt-4">
                                <button type="button" class="btn btn-primary" id="addMenuItem">
                                    <i class="ri-add-line me-1"></i> Add Menu Item
                                </button>
                                <button type="submit" class="btn btn-success ms-2">
                                    <i class="ri-save-line me-1"></i> Save Menu
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Menu Item Template (Hidden) -->
    <template id="menuItemTemplate">
        <div class="menu-item" data-id="">
            <div class="menu-item-header">
                <div class="menu-item-handle">
                    <i class="ri-drag-move-2-line"></i>
                </div>
                <div class="menu-item-content">
                    <div class="menu-item-title">
                        <span class="menu-item-title-text"></span>
                        <span class="menu-item-type-badge"></span>
                        <span class="menu-item-parent-indicator text-muted small ms-2" style="display: none;"></span>
                    </div>
                </div>
                <div class="menu-item-actions">
                    <button type="button" class="btn btn-sm btn-link indent-menu-item" title="Make Sub-item (Indent Right)">
                        <i class="ri-arrow-right-line"></i>
                    </button>
                    <button type="button" class="btn btn-sm btn-link outdent-menu-item" title="Move Up Level (Indent Left)">
                        <i class="ri-arrow-left-line"></i>
                    </button>
                    <button type="button" class="btn btn-sm btn-link toggle-menu-item" title="Toggle configuration">
                        <i class="ri-arrow-down-s-line"></i>
                    </button>
                    <button type="button" class="btn btn-sm btn-link text-danger delete-menu-item" title="Delete">
                        <i class="ri-delete-bin-line"></i>
                    </button>
                </div>
            </div>
            <div class="menu-item-config" style="display: none;">
                <div class="row g-3 p-3 bg-light rounded">
                    <div class="col-md-6">
                        <label class="form-label">Navigation Label</label>
                        <input type="text" class="form-control menu-item-title-input" placeholder="Menu Item Title"
                            required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">URL</label>
                        <select class="form-select menu-item-url-input" required>
                            <option value="">-- Select URL --</option>
                            <optgroup label="Common Routes">
                                @foreach($commonRoutes as $route)
                                    <option value="{{ $route['url'] }}" data-type="custom">{{ $route['title'] }}
                                        ({{ $route['url'] }})</option>
                                @endforeach
                            </optgroup>
                            @if(isset($courseDetailRoutes) && count($courseDetailRoutes) > 0)
                                <optgroup label="Course Details">
                                    @foreach($courseDetailRoutes as $route)
                                        <option value="{{ $route['url'] }}" data-type="custom">{{ $route['title'] }}
                                            ({{ $route['url'] }})</option>
                                    @endforeach
                                </optgroup>
                            @endif
                            @if(isset($freeResourceDetailRoutes) && count($freeResourceDetailRoutes) > 0)
                                <optgroup label="Free Resource Details">
                                    @foreach($freeResourceDetailRoutes as $route)
                                        <option value="{{ $route['url'] }}" data-type="custom">{{ $route['title'] }}
                                            ({{ $route['url'] }})</option>
                                    @endforeach
                                </optgroup>
                            @endif
                            @if(isset($handnoteDetailRoutes) && count($handnoteDetailRoutes) > 0)
                                <optgroup label="Handnote Details">
                                    @foreach($handnoteDetailRoutes as $route)
                                        <option value="{{ $route['url'] }}" data-type="custom">{{ $route['title'] }}
                                            ({{ $route['url'] }})</option>
                                    @endforeach
                                </optgroup>
                            @endif
                            @if(isset($serviceDetailRoutes) && count($serviceDetailRoutes) > 0)
                                <optgroup label="Service Details">
                                    @foreach($serviceDetailRoutes as $route)
                                        <option value="{{ $route['url'] }}" data-type="custom">{{ $route['title'] }}
                                            ({{ $route['url'] }})</option>
                                    @endforeach
                                </optgroup>
                            @endif
                            @if(isset($routineDetailRoutes) && count($routineDetailRoutes) > 0)
                                <optgroup label="Routine Details">
                                    @foreach($routineDetailRoutes as $route)
                                        <option value="{{ $route['url'] }}" data-type="custom">{{ $route['title'] }}
                                            ({{ $route['url'] }})</option>
                                    @endforeach
                                </optgroup>
                            @endif
                            @if(isset($questionBankCategoryRoutes) && count($questionBankCategoryRoutes) > 0)
                                <optgroup label="Question Bank Categories">
                                    @foreach($questionBankCategoryRoutes as $route)
                                        <option value="{{ $route['url'] }}" data-type="custom">{{ $route['title'] }}
                                            ({{ $route['url'] }})</option>
                                    @endforeach
                                </optgroup>
                            @endif
                            @if($pages->count() > 0)
                                <optgroup label="Pages">
                                    @foreach($pages as $page)
                                        <option value="{{ $page['url'] }}" data-type="page">{{ $page['title'] }}
                                            ({{ $page['url'] }})</option>
                                    @endforeach
                                </optgroup>
                            @endif
                            <optgroup label="Custom URL">
                                <option value="__custom__">Enter Custom URL</option>
                            </optgroup>
                        </select>
                        <input type="text" class="form-control menu-item-url-custom mt-2" placeholder="/custom-url"
                            style="display: none;">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Type</label>
                        <select class="form-select menu-item-type-input" disabled>
                            <option value="custom">Custom Link</option>
                            <option value="page">Page</option>
                        </select>
                        <small class="form-text text-muted">Type is automatically set based on URL selection</small>
                    </div>
                </div>
            </div>
        </div>
    </template>

@endsection

@push('styles')
    <style>
        .menu-items-container {
            min-height: 200px;
        }

        .menu-item {
            background: #fff;
            border: 1px solid #dee2e6;
            border-radius: 4px;
            margin-bottom: 8px;
            transition: all 0.2s;
        }

        .menu-item:hover {
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .menu-item-header {
            display: flex;
            align-items: center;
            padding: 12px 15px;
            cursor: move;
        }

        .menu-item-handle {
            color: #6c757d;
            margin-right: 10px;
            cursor: grab;
        }

        .menu-item-handle:active {
            cursor: grabbing;
        }

        .menu-item-content {
            flex: 1;
        }

        .menu-item-title {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .menu-item-title-text {
            font-weight: 500;
            color: #212529;
        }

        .menu-item-type-badge {
            font-size: 11px;
            padding: 2px 8px;
            background: #e9ecef;
            border-radius: 3px;
            color: #6c757d;
        }

        .menu-item-actions {
            display: flex;
            gap: 5px;
        }

        .menu-item-config {
            border-top: 1px solid #dee2e6;
        }

        .menu-item-child {
            margin-left: 40px;
            border-left: 3px solid #0d6efd;
            padding-left: 15px;
            background: #f8f9fa;
        }

        .menu-item-child .menu-item-child {
            margin-left: 40px;
            border-left-color: #6c757d;
        }

        .menu-item.sortable-ghost {
            opacity: 0.4;
        }

        .menu-item.sortable-drag {
            opacity: 0.8;
        }
    </style>
@endpush

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            let menuItemCounter = 0;
            const menuItems = @json($menuItems);
            const container = document.getElementById('menuItemsContainer');
            const template = document.getElementById('menuItemTemplate');
            const form = document.getElementById('navigationForm');

            // Flatten tree structure to array for rendering
            function flattenMenuItems(items, parentId = null, result = []) {
                items.forEach(item => {
                    const flatItem = {
                        id: item.id,
                        title: item.title,
                        url: item.url,
                        type: item.type,
                        parent_id: parentId,
                        children: []
                    };
                    result.push(flatItem);

                    if (item.children && item.children.length > 0) {
                        flattenMenuItems(item.children, item.id, result);
                    }
                });
                return result;
            }

            // Initialize menu items from server data
            function initializeMenuItems() {
                container.innerHTML = '';
                menuItemCounter = 0;

                // Find the highest ID number to avoid duplicates
                if (menuItems.length > 0) {
                    const flattened = flattenMenuItems(menuItems);
                    flattened.forEach(item => {
                        const match = item.id.match(/menu-item-(\d+)/);
                        if (match) {
                            const num = parseInt(match[1]);
                            if (num > menuItemCounter) {
                                menuItemCounter = num;
                            }
                        }
                    });
                }

                if (menuItems.length === 0) {
                    addMenuItem();
                } else {
                    // Flatten and render all items
                    const flattened = flattenMenuItems(menuItems);
                    flattened.forEach(item => {
                        renderMenuItem(item, item.parent_id);
                    });
                }
                initializeSortable();
            }

            // Render a menu item
            function renderMenuItem(item, parentId = null) {
                const menuItem = template.content.cloneNode(true);
                const menuItemElement = menuItem.querySelector('.menu-item');

                // Ensure unique ID - if item.id exists and is unique, use it, otherwise generate new one
                let id = item.id;
                if (!id || container.querySelector(`[data-id="${id}"]`)) {
                    // ID doesn't exist or is duplicate, generate new one
                    id = generateUniqueId();
                }

                menuItemElement.setAttribute('data-id', id);
                if (parentId) {
                    menuItemElement.classList.add('menu-item-child');
                    menuItemElement.setAttribute('data-parent-id', parentId);
                }

                // Store reference to container for parent indicator updates
                if (!menuItemElement._containerRef) {
                    menuItemElement._containerRef = container;
                }

                // Set values
                menuItemElement.querySelector('.menu-item-title-text').textContent = item.title || '';
                menuItemElement.querySelector('.menu-item-type-badge').textContent = item.type === 'page' ? 'Page' : 'Custom Link';
                menuItemElement.querySelector('.menu-item-title-input').value = item.title || '';

                const urlSelect = menuItemElement.querySelector('.menu-item-url-input');
                const urlCustomInput = menuItemElement.querySelector('.menu-item-url-custom');
                const typeSelect = menuItemElement.querySelector('.menu-item-type-input');

                // Set URL - check if it exists in dropdown or use custom
                const existingOption = Array.from(urlSelect.options).find(opt => opt.value === item.url);
                if (existingOption) {
                    urlSelect.value = item.url;
                    urlCustomInput.style.display = 'none';
                } else if (item.url) {
                    urlSelect.value = '__custom__';
                    urlCustomInput.value = item.url;
                    urlCustomInput.style.display = 'block';
                }

                typeSelect.value = item.type || 'custom';

                // Add event listeners
                menuItemElement.querySelector('.toggle-menu-item').addEventListener('click', function () {
                    const config = menuItemElement.querySelector('.menu-item-config');
                    const icon = this.querySelector('i');
                    if (config.style.display === 'none') {
                        config.style.display = 'block';
                        icon.classList.remove('ri-arrow-down-s-line');
                        icon.classList.add('ri-arrow-up-s-line');
                    } else {
                        config.style.display = 'none';
                        icon.classList.remove('ri-arrow-up-s-line');
                        icon.classList.add('ri-arrow-down-s-line');
                    }
                });

                menuItemElement.querySelector('.delete-menu-item').addEventListener('click', function () {
                    if (confirm('Are you sure you want to delete this menu item?')) {
                        menuItemElement.remove();
                    }
                });

                // Outdent button - move this item up one level
                const outdentBtn = menuItemElement.querySelector('.outdent-menu-item');

                // Update outdent button visibility and parent indicator
                function updateOutdentButtonVisibility() {
                    const isChild = menuItemElement.classList.contains('menu-item-child');
                    outdentBtn.style.display = isChild ? 'inline-block' : 'none';

                    // Update parent indicator
                    const parentIndicator = menuItemElement.querySelector('.menu-item-parent-indicator');
                    const parentId = menuItemElement.getAttribute('data-parent-id');
                    if (parentId && parentIndicator) {
                        const parentItem = container.querySelector(`[data-id="${parentId}"]`);
                        if (parentItem) {
                            const parentTitle = parentItem.querySelector('.menu-item-title-text').textContent;
                            parentIndicator.textContent = `(under: ${parentTitle})`;
                            parentIndicator.style.display = 'inline';
                        }
                    } else if (parentIndicator) {
                        parentIndicator.style.display = 'none';
                    }
                }

                // Helper function to count indentation level (number of parent-child relationships)
                function getItemLevel(item) {
                    if (!item) return 0;
                    let level = 0;
                    let current = item;
                    while (current) {
                        const parentId = current.getAttribute('data-parent-id');
                        if (parentId) {
                            level++;
                            current = container.querySelector(`[data-id="${parentId}"]`);
                        } else {
                            break;
                        }
                    }
                    return level;
                }

                // Helper function to find the correct parent when indenting
                // Logic: Find the nearest item that is LESS indented (higher level) to become the parent
                function findCorrectParent(item) {
                    let prevItem = item.previousElementSibling;

                    // Skip non-menu-item siblings
                    while (prevItem && !prevItem.classList.contains('menu-item')) {
                        prevItem = prevItem.previousElementSibling;
                    }

                    if (!prevItem) {
                        return null;
                    }

                    const currentLevel = getItemLevel(item);
                    const prevLevel = getItemLevel(prevItem);

                    // If previous item is at a higher level (less indented), it becomes the parent
                    if (prevLevel < currentLevel) {
                        return prevItem;
                    }

                    // If previous item is at the same level, they should be siblings
                    // So use the previous item's parent as the parent (or previous item if it has no parent)
                    if (prevLevel === currentLevel) {
                        const prevParentId = prevItem.getAttribute('data-parent-id');
                        if (prevParentId) {
                            const prevParent = container.querySelector(`[data-id="${prevParentId}"]`);
                            if (prevParent) {
                                return prevParent;
                            }
                        }
                        // If previous item has no parent, make previous item the parent
                        return prevItem;
                    }

                    // If previous item is more indented (lower level), walk up its parent chain
                    // to find an item at a higher level
                    let candidate = prevItem;
                    while (candidate) {
                        const candidateLevel = getItemLevel(candidate);
                        if (candidateLevel < currentLevel) {
                            return candidate;
                        }
                        const candidateParentId = candidate.getAttribute('data-parent-id');
                        if (candidateParentId) {
                            candidate = container.querySelector(`[data-id="${candidateParentId}"]`);
                        } else {
                            // Reached top level
                            return candidate;
                        }
                    }

                    return prevItem;
                }

                // Indent button - make this item a child of the correct parent based on hierarchy
                const indentBtn = menuItemElement.querySelector('.indent-menu-item');
                indentBtn.addEventListener('click', function () {
                    const correctParent = findCorrectParent(menuItemElement);

                    if (correctParent && correctParent.classList.contains('menu-item')) {
                        menuItemElement.classList.add('menu-item-child');
                        const parentId = correctParent.getAttribute('data-id');
                        menuItemElement.setAttribute('data-parent-id', parentId);
                        updateOutdentButtonVisibility();
                        console.log('Indented item:', menuItemElement.getAttribute('data-id'), 'under parent:', parentId);
                    } else {
                        alert('Cannot indent: No suitable parent menu item found.');
                    }
                });

                outdentBtn.addEventListener('click', function () {
                    menuItemElement.classList.remove('menu-item-child');
                    menuItemElement.removeAttribute('data-parent-id');
                    updateOutdentButtonVisibility();
                });

                // Initial visibility check
                updateOutdentButtonVisibility();

                // Update title on input change
                menuItemElement.querySelector('.menu-item-title-input').addEventListener('input', function () {
                    menuItemElement.querySelector('.menu-item-title-text').textContent = this.value || 'New Menu Item';
                });

                // Handle URL dropdown change
                urlSelect.addEventListener('change', function () {
                    const selectedOption = this.options[this.selectedIndex];
                    if (this.value === '__custom__') {
                        urlCustomInput.style.display = 'block';
                        urlCustomInput.required = true;
                        typeSelect.value = 'custom';
                    } else if (this.value) {
                        urlCustomInput.style.display = 'none';
                        urlCustomInput.required = false;
                        const dataType = selectedOption.getAttribute('data-type');
                        typeSelect.value = dataType || 'custom';
                        menuItemElement.querySelector('.menu-item-type-badge').textContent = dataType === 'page' ? 'Page' : 'Custom Link';
                    }
                });

                // Handle custom URL input
                urlCustomInput.addEventListener('input', function () {
                    if (urlSelect.value === '__custom__') {
                        typeSelect.value = 'custom';
                    }
                });

                container.appendChild(menuItem);

                // Update parent indicator after item is in DOM (use setTimeout to ensure DOM is updated)
                const menuItemInDom = container.querySelector(`[data-id="${id}"]`);
                if (menuItemInDom) {
                    // Find the updateOutdentButtonVisibility function for this specific item
                    const outdentBtn = menuItemInDom.querySelector('.outdent-menu-item');
                    const parentIndicator = menuItemInDom.querySelector('.menu-item-parent-indicator');
                    const currentParentId = menuItemInDom.getAttribute('data-parent-id');

                    if (currentParentId && parentIndicator) {
                        const parentItem = container.querySelector(`[data-id="${currentParentId}"]`);
                        if (parentItem) {
                            const parentTitle = parentItem.querySelector('.menu-item-title-text').textContent;
                            parentIndicator.textContent = `(under: ${parentTitle})`;
                            parentIndicator.style.display = 'inline';
                        }
                    }

                    if (outdentBtn) {
                        const isChild = menuItemInDom.classList.contains('menu-item-child');
                        outdentBtn.style.display = isChild ? 'inline-block' : 'none';
                    }
                }

                // Render children if any
                if (item.children && item.children.length > 0) {
                    item.children.forEach(child => {
                        renderMenuItem(child, id);
                    });
                }
            }

            // Generate unique ID
            function generateUniqueId() {
                let newId;
                do {
                    newId = 'menu-item-' + (++menuItemCounter);
                } while (container.querySelector(`[data-id="${newId}"]`));
                return newId;
            }

            // Add new menu item
            document.getElementById('addMenuItem').addEventListener('click', function () {
                renderMenuItem({
                    id: generateUniqueId(),
                    title: 'New Menu Item',
                    url: '#',
                    type: 'custom',
                    children: []
                }, null);
                initializeSortable();
            });

            // Initialize SortableJS
            function initializeSortable() {
                if (window.sortableInstance) {
                    window.sortableInstance.destroy();
                }

                window.sortableInstance = new Sortable(container, {
                    handle: '.menu-item-handle',
                    animation: 150,
                    ghostClass: 'sortable-ghost',
                    dragClass: 'sortable-drag',
                    group: 'menu-items',
                    onEnd: function (evt) {
                        // Handle nesting logic here if needed
                        updateMenuStructure();
                    }
                });
            }

            // Update menu structure (for visual feedback)
            function updateMenuStructure() {
                // This can be used to update visual structure if needed
            }

            // Recalculate parent relationships based on visual indentation
            function recalculateParentRelationships() {
                const items = Array.from(container.querySelectorAll('.menu-item'));

                items.forEach((item, index) => {
                    const isChild = item.classList.contains('menu-item-child');

                    // Find the correct parent based on visual hierarchy
                    let prevItem = item.previousElementSibling;
                    while (prevItem && !prevItem.classList.contains('menu-item')) {
                        prevItem = prevItem.previousElementSibling;
                    }

                    if (!prevItem) {
                        // No previous item, should be top-level
                        if (isChild) {
                            item.classList.remove('menu-item-child');
                            item.removeAttribute('data-parent-id');
                        }
                        return;
                    }

                    const prevIsChild = prevItem.classList.contains('menu-item-child');
                    const prevParentId = prevItem.getAttribute('data-parent-id');
                    const currentParentId = item.getAttribute('data-parent-id');

                    // Determine correct parent based on visual alignment
                    let correctParentId = null;

                    if (!isChild) {
                        // Top-level item - should have no parent
                        correctParentId = null;
                    } else {
                        // Item is visually indented (is a child)
                        if (prevIsChild) {
                            // Previous item is also a child - they should be siblings (same parent)
                            correctParentId = prevParentId;
                        } else {
                            // Previous item is top-level - it should be the parent
                            correctParentId = prevItem.getAttribute('data-id');
                        }
                    }

                    // Update if parent relationship is incorrect
                    if (currentParentId !== correctParentId) {
                        if (correctParentId) {
                            item.setAttribute('data-parent-id', correctParentId);
                            console.log(`Fixed parent for ${item.getAttribute('data-id')}: changed from ${currentParentId || 'none'} to ${correctParentId}`);
                        } else {
                            item.removeAttribute('data-parent-id');
                            item.classList.remove('menu-item-child');
                            console.log(`Fixed parent for ${item.getAttribute('data-id')}: removed parent (now top-level)`);
                        }
                    }
                });
            }

            // Form submission
            form.addEventListener('submit', function (e) {
                e.preventDefault();

                // Recalculate parent relationships based on visual alignment
                recalculateParentRelationships();

                // Remove any existing hidden inputs from previous submissions
                form.querySelectorAll('input[type="hidden"][name^="menu_items"]').forEach(input => input.remove());

                const items = container.querySelectorAll('.menu-item');

                if (items.length === 0) {
                    alert('Please add at least one menu item before saving.');
                    return;
                }

                // Verify all items have unique IDs
                const ids = new Set();
                const duplicateIds = [];
                items.forEach(item => {
                    const id = item.getAttribute('data-id');
                    if (ids.has(id)) {
                        duplicateIds.push(id);
                    }
                    ids.add(id);
                });

                if (duplicateIds.length > 0) {
                    alert('Error: Duplicate menu item IDs found: ' + duplicateIds.join(', ') + '. Please refresh the page and try again.');
                    console.error('Duplicate IDs:', duplicateIds);
                    return;
                }

                let order = 0;

                const menuItemsData = [];

                items.forEach((item, index) => {
                    const id = item.getAttribute('data-id');
                    let parentId = item.getAttribute('data-parent-id');

                    // Verify parent exists
                    if (parentId) {
                        const parentExists = container.querySelector(`[data-id="${parentId}"]`);
                        if (!parentExists) {
                            console.warn(`Parent ${parentId} not found for item ${id}, removing parent_id`);
                            parentId = null;
                            item.removeAttribute('data-parent-id');
                            item.classList.remove('menu-item-child');
                        }
                    }

                    // Convert empty string to null
                    if (parentId === '' || parentId === null || parentId === undefined) {
                        parentId = null;
                    }
                    const title = item.querySelector('.menu-item-title-input').value;
                    const urlSelect = item.querySelector('.menu-item-url-input');
                    const urlCustomInput = item.querySelector('.menu-item-url-custom');
                    const type = item.querySelector('.menu-item-type-input').value;

                    // Get URL from select or custom input
                    let url = urlSelect.value;
                    if (url === '__custom__' && urlCustomInput.value) {
                        url = urlCustomInput.value;
                    }

                    // Store for debugging
                    menuItemsData.push({
                        id: id,
                        title: title,
                        url: url,
                        type: type,
                        parent_id: parentId,
                        order: order
                    });

                    // Create form fields for each menu item as array
                    const baseName = `menu_items[${order}]`;

                    const idInput = document.createElement('input');
                    idInput.type = 'hidden';
                    idInput.name = `${baseName}[id]`;
                    idInput.value = id;
                    form.appendChild(idInput);

                    const titleInput = document.createElement('input');
                    titleInput.type = 'hidden';
                    titleInput.name = `${baseName}[title]`;
                    titleInput.value = title;
                    form.appendChild(titleInput);

                    const urlInput = document.createElement('input');
                    urlInput.type = 'hidden';
                    urlInput.name = `${baseName}[url]`;
                    urlInput.value = url;
                    form.appendChild(urlInput);

                    const typeInput = document.createElement('input');
                    typeInput.type = 'hidden';
                    typeInput.name = `${baseName}[type]`;
                    typeInput.value = type;
                    form.appendChild(typeInput);

                    const parentIdInput = document.createElement('input');
                    parentIdInput.type = 'hidden';
                    parentIdInput.name = `${baseName}[parent_id]`;
                    // Send null as empty string, Laravel will convert it
                    parentIdInput.value = parentId || '';
                    form.appendChild(parentIdInput);

                    const orderInput = document.createElement('input');
                    orderInput.type = 'hidden';
                    orderInput.name = `${baseName}[order]`;
                    orderInput.value = order;
                    form.appendChild(orderInput);

                    order++;
                });

                // Debug: Log the menu items structure
                console.log('Saving menu items:', menuItemsData);

                // Verify parent-child relationships
                const parentChildMap = {};
                menuItemsData.forEach(item => {
                    if (item.parent_id) {
                        if (!parentChildMap[item.parent_id]) {
                            parentChildMap[item.parent_id] = [];
                        }
                        parentChildMap[item.parent_id].push(item.title);
                    }
                });

                if (Object.keys(parentChildMap).length > 0) {
                    console.log('Parent-Child relationships:', parentChildMap);
                } else {
                    console.warn('No parent-child relationships found! Make sure items are properly indented.');
                }

                // Submit form
                form.submit();
            });

            // Initialize
            initializeMenuItems();
        });
    </script>
@endpush