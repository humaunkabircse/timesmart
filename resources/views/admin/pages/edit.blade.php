@extends('layouts.admin')

@section('title', 'Edit Page')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Edit Page</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.pages.index') }}">Pages</a></li>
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
                    <h4 class="card-title mb-0">Edit Page</h4>
                </div>
                <div class="card-body">
                    <form id="pageForm" action="{{ route('admin.pages.update', $page) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <!-- Title -->
                            <div class="col-md-12 mb-3">
                                <label for="title" class="form-label">
                                    Page Title <span class="text-danger">*</span>
                                </label>
                                <input
                                    id="title"
                                    name="title"
                                    type="text"
                                    required
                                    maxlength="255"
                                    class="form-control"
                                    placeholder="e.g., Terms and Conditions"
                                    value="{{ old('title', $page->title) }}"
                                />
                                @error('title')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Slug -->
                            <div class="col-md-12 mb-3">
                                <label for="slug" class="form-label">
                                    URL Slug
                                    @if($page->isFixed())
                                        <span class="badge bg-warning ms-2">Fixed Page</span>
                                    @endif
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text">/</span>
                                    <input
                                        id="slug"
                                        name="slug"
                                        type="text"
                                        maxlength="255"
                                        class="form-control {{ $page->isFixed() ? 'bg-light' : '' }}"
                                        placeholder="terms-and-conditions"
                                        value="{{ old('slug', $page->slug) }}"
                                        {{ $page->isFixed() ? 'readonly' : '' }}
                                    />
                                </div>
                                <small class="form-text text-muted d-block mt-1">
                                    <i class="ri-information-line"></i> 
                                    @if($page->isFixed())
                                        Fixed pages have permanent URLs that cannot be changed.
                                    @else
                                        Must be unique. Changing slug may break existing links.
                                    @endif
                                </small>
                                @error('slug')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Content -->
                            <div class="col-md-12 mb-3">
                                <label for="content" class="form-label">
                                    Page Content
                                </label>
                                <textarea
                                    id="content"
                                    name="content"
                                    class="form-control"
                                    rows="15"
                                    placeholder="Enter page content here..."
                                    style="min-height: 500px;"
                                >{{ old('content', $page->content) }}</textarea>
                                <small class="form-text text-muted d-block mt-1">
                                    <i class="ri-information-line"></i> Use the rich text editor to format your content. HTML formatting is supported.
                                </small>
                                @error('content')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Meta Title -->
                            <div class="col-md-6 mb-3">
                                <label for="meta_title" class="form-label">
                                    Meta Title (SEO)
                                </label>
                                <input
                                    id="meta_title"
                                    name="meta_title"
                                    type="text"
                                    maxlength="255"
                                    class="form-control"
                                    placeholder="SEO title for search engines"
                                    value="{{ old('meta_title', $page->meta_title) }}"
                                />
                                @error('meta_title')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Meta Description -->
                            <div class="col-md-6 mb-3">
                                <label for="meta_description" class="form-label">
                                    Meta Description (SEO)
                                </label>
                                <textarea
                                    id="meta_description"
                                    name="meta_description"
                                    class="form-control"
                                    rows="3"
                                    maxlength="500"
                                    placeholder="SEO description for search engines"
                                >{{ old('meta_description', $page->meta_description) }}</textarea>
                                @error('meta_description')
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
                                    value="{{ old('order', $page->order) }}"
                                />
                                <small class="form-text text-muted d-block mt-1">
                                    <i class="ri-information-line"></i> Lower numbers appear first in footer.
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
                                        {{ old('is_active', $page->is_active) ? 'checked' : '' }}
                                    />
                                    <label for="is_active" class="form-check-label">
                                        <strong>Active</strong>
                                    </label>
                                </div>
                                <small class="form-text text-muted d-block mt-1">
                                    <i class="ri-information-line"></i> Only active pages will be displayed.
                                </small>
                            </div>

                            <!-- Show in Footer -->
                            <div class="col-md-12 mb-3">
                                <label class="form-label d-block">Show in Footer</label>
                                <input type="hidden" name="show_in_footer" value="0">
                                <div class="form-check form-switch">
                                    <input
                                        type="checkbox"
                                        id="show_in_footer"
                                        name="show_in_footer"
                                        value="1"
                                        class="form-check-input"
                                        {{ old('show_in_footer', $page->show_in_footer) ? 'checked' : '' }}
                                    />
                                    <label for="show_in_footer" class="form-check-label">
                                        <strong>Show in Footer Menu</strong>
                                    </label>
                                </div>
                                <small class="form-text text-muted d-block mt-1">
                                    <i class="ri-information-line"></i> Pages marked to show in footer will appear in the footer menu.
                                </small>
                            </div>
                        </div>

                        <div class="mt-4 pt-3 border-top">
                            <button type="submit" class="btn btn-primary">
                                <i class="ri-save-line me-1"></i> Update Page
                            </button>
                            <a href="{{ route('admin.pages.index') }}" class="btn btn-secondary ms-2">
                                <i class="ri-close-line me-1"></i> Cancel
                            </a>
                            <a href="/{{ $page->slug }}" target="_blank" class="btn btn-info ms-2">
                                <i class="ri-eye-line me-1"></i> View Page
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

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
    // Initialize CKEditor 5
    ClassicEditor
        .create(document.querySelector('#content'), {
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
            placeholder: 'Enter page content here...',
            language: 'en'
        })
        .then(editor => {
            window.pageEditor = editor;
            
            // Sync content before form submission
            const form = document.getElementById('pageForm');
            if (form) {
                form.addEventListener('submit', function(e) {
                    editor.updateSourceElement();
                });
            }
        })
        .catch(error => {
            console.error('Error initializing CKEditor:', error);
        });
});
</script>
@endpush
@endsection
