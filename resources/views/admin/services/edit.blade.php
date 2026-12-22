@extends('layouts.admin')

@php
use Illuminate\Support\Facades\Storage;
@endphp

@section('title', 'Edit Service')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Edit Service</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.services.index') }}">Services</a></li>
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
                    <h4 class="card-title mb-0">Edit Service: {{ $service->name }}</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.services.update', $service) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <!-- Name -->
                            <div class="col-md-12 mb-3">
                                <label for="name" class="form-label">
                                    Service Name <span class="text-danger">*</span>
                                </label>
                                <input
                                    id="name"
                                    name="name"
                                    type="text"
                                    required
                                    maxlength="255"
                                    class="form-control"
                                    value="{{ old('name', $service->name) }}"
                                />
                                @error('name')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Short Description -->
                            <div class="col-md-12 mb-3">
                                <label for="short_description" class="form-label">
                                    Short Description <span class="text-muted">(Optional)</span>
                                </label>
                                <textarea
                                    id="short_description"
                                    name="short_description"
                                    rows="3"
                                    maxlength="500"
                                    class="form-control"
                                >{{ old('short_description', $service->short_description) }}</textarea>
                                @error('short_description')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Description -->
                            <div class="col-md-12 mb-3">
                                <label for="description" class="form-label">
                                    Full Description <span class="text-muted">(Optional)</span>
                                </label>
                                <textarea
                                    id="description"
                                    name="description"
                                    rows="5"
                                    class="form-control"
                                >{{ old('description', $service->description) }}</textarea>
                                @error('description')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Price -->
                            <div class="col-md-6 mb-3">
                                <label for="price" class="form-label">
                                    Price (BDT) <span class="text-danger">*</span>
                                </label>
                                <input
                                    id="price"
                                    name="price"
                                    type="number"
                                    step="0.01"
                                    min="0"
                                    required
                                    class="form-control"
                                    value="{{ old('price', $service->price) }}"
                                />
                                @error('price')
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
                                    value="{{ old('order', $service->order) }}"
                                />
                                @error('order')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                            <!-- Show Description -->
                            <div class="col-md-6 mb-3">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="show_description" name="show_description" value="1" {{ old('show_description', $service->show_description) ? 'checked' : '' }} />
                                    <label class="form-check-label" for="show_description">Show Image and Instructions on Service Details Page</label>
                                </div>
                            </div>
                            <small class="form-text text-muted d-block mt-1">
                                <i class="ri-information-line"></i> If unchecked, the image and instructions will not be shown on the service details page.
                            </small>

                            <!-- Image -->
                            <div class="col-md-12 mb-3">
                                <label for="image" class="form-label">
                                    Service Image <span class="text-muted">(Optional)</span>
                                </label>
                                <div class="mb-3">
                                    <input type="file" class="form-control" id="imageInput" accept="image/*" style="display: none;">
                                    <div class="d-flex gap-2 flex-wrap">
                                        <button type="button" class="btn btn-primary" onclick="document.getElementById('imageInput').click()">
                                            <i class="ri-upload-cloud-line me-1"></i> {{ $service->image ? 'Change Image' : 'Choose Image' }}
                                        </button>
                                        @if($service->image)
                                        <button type="button" class="btn btn-outline-danger" id="removeImageBtn" onclick="removeImage()">
                                            <i class="ri-delete-bin-line me-1"></i> Remove
                                        </button>
                                        @endif
                                    </div>
                                </div>
                                <div id="imagePreview" class="mt-3 mb-3" style="{{ $service->image ? 'display: block;' : 'display: none;' }}">
                                    <div class="border rounded p-3 bg-light d-inline-block shadow-sm">
                                        <img id="previewImageImg" src="{{ $service->image ? Storage::url($service->image) : '' }}" alt="Preview" class="img-thumbnail rounded" style="max-width: 300px; max-height: 200px; border: 2px dashed #dee2e6;">
                                    </div>
                                </div>
                                <input type="hidden" name="image" id="image" value="{{ $service->image ?? '' }}">
                                @error('image')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                                <small class="form-text text-muted d-block mt-2">
                                    <i class="ri-information-line me-1"></i>Recommended aspect ratio: 4:3 (e.g., 800×600px) for the two-column service grid. Maximum file size: 2MB. Leave empty to keep current image.
                                </small>
                            </div>

                            <!-- Instructions -->
                            <div class="col-md-12 mb-3">
                                <label for="instructions" class="form-label">
                                    Instructions for Users <span class="text-muted">(Optional)</span>
                                </label>
                                <textarea
                                    id="instructions"
                                    name="instructions"
                                    rows="4"
                                    class="form-control"
                                >{{ old('instructions', $service->instructions) }}</textarea>
                                @error('instructions')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Requires Payment -->
                            <div class="col-md-6 mb-3">
                                <div class="form-check form-switch">
                                    <input
                                        class="form-check-input"
                                        type="checkbox"
                                        id="requires_payment"
                                        name="requires_payment"
                                        value="1"
                                        {{ old('requires_payment', $service->requires_payment) ? 'checked' : '' }}
                                    />
                                    <label class="form-check-label" for="requires_payment">
                                        Requires Payment
                                    </label>
                                </div>
                            </div>

                            <!-- Requires Courier Charge -->
                            <div class="col-md-6 mb-3">
                                <div class="form-check form-switch">
                                    <input
                                        class="form-check-input"
                                        type="checkbox"
                                        id="requires_courier_charge"
                                        name="requires_courier_charge"
                                        value="1"
                                        {{ old('requires_courier_charge', $service->requires_courier_charge ?? false) ? 'checked' : '' }}
                                    />
                                    <label class="form-check-label" for="requires_courier_charge">
                                        Apply Courier Charge
                                    </label>
                                </div>
                                <small class="form-text text-muted d-block mt-1">
                                    <i class="ri-information-line"></i> Courier charge will be calculated from charge settings based on location
                                </small>
                            </div>

                            <!-- Is Active -->
                            <div class="col-md-6 mb-3">
                                <div class="form-check form-switch">
                                    <input
                                        class="form-check-input"
                                        type="checkbox"
                                        id="is_active"
                                        name="is_active"
                                        value="1"
                                        {{ old('is_active', $service->is_active) ? 'checked' : '' }}
                                    />
                                    <label class="form-check-label" for="is_active">
                                        Active
                                    </label>
                                </div>
                            </div>
                        </div>

                        @include('admin.partials.seo_fields', ['model' => $service])

                        <div class="row mt-3">
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary">
                                    <i class="ri-save-line me-1"></i> Update Service
                                </button>
                                <a href="{{ route('admin.services.index') }}" class="btn btn-secondary">
                                    <i class="ri-close-line me-1"></i> Cancel
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Fields Management -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0">Service Fields</h4>
                    <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addFieldModal">
                        <i class="ri-add-line me-1"></i> Add Field
                    </button>
                </div>
                <div class="card-body">
                    @if($service->fields->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Label</th>
                                        <th>Name</th>
                                        <th>Type</th>
                                        <th>Required</th>
                                        <th>Order</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($service->fields as $field)
                                        <tr data-field-id="{{ $field->id }}" 
                                            data-field-label="{{ $field->label }}"
                                            data-field-name="{{ $field->name }}"
                                            data-field-type="{{ $field->type }}"
                                            data-field-placeholder="{{ $field->placeholder ?? '' }}"
                                            data-field-help-text="{{ $field->help_text ?? '' }}"
                                            data-field-required="{{ $field->is_required ? '1' : '0' }}"
                                            data-field-order="{{ $field->order }}">
                                            <td>{{ $field->label }}</td>
                                            <td><code>{{ $field->name }}</code></td>
                                            <td><span class="badge bg-info">{{ $field->type }}</span></td>
                                            <td>
                                                <span class="badge {{ $field->is_required ? 'bg-danger' : 'bg-secondary' }}">
                                                    {{ $field->is_required ? 'Yes' : 'No' }}
                                                </span>
                                            </td>
                                            <td>{{ $field->order }}</td>
                                            <td>
                                                <button type="button" class="btn btn-sm btn-primary" onclick="editField({{ $field->id }}, this)">
                                                    <i class="ri-edit-line"></i>
                                                </button>
                                                <form action="{{ route('admin.services.fields.destroy', [$service, $field]) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger">
                                                        <i class="ri-delete-bin-line"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-muted">No fields added yet. Add fields to collect information from users.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- File Requirements Management -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0">File Requirements</h4>
                    <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addFileRequirementModal">
                        <i class="ri-add-line me-1"></i> Add File Requirement
                    </button>
                </div>
                <div class="card-body">
                    @if($service->fileRequirements->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Label</th>
                                        <th>Name</th>
                                        <th>Allowed Types</th>
                                        <th>Max Size</th>
                                        <th>Required</th>
                                        <th>Multiple</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($service->fileRequirements as $requirement)
                                        <tr data-requirement-id="{{ $requirement->id }}"
                                            data-requirement-label="{{ $requirement->label }}"
                                            data-requirement-name="{{ $requirement->name }}"
                                            data-requirement-description="{{ $requirement->description ?? '' }}"
                                            data-requirement-allowed-types="{{ $requirement->allowed_types ?? '' }}"
                                            data-requirement-max-size="{{ $requirement->max_size ?? '' }}"
                                            data-requirement-required="{{ $requirement->is_required ? '1' : '0' }}"
                                            data-requirement-allow-multiple="{{ $requirement->allow_multiple ? '1' : '0' }}"
                                            data-requirement-order="{{ $requirement->order }}">
                                            <td>{{ $requirement->label }}</td>
                                            <td><code>{{ $requirement->name }}</code></td>
                                            <td>{{ $requirement->allowed_types ?: 'All' }}</td>
                                            <td>{{ $requirement->max_size ? $requirement->max_size . ' KB' : 'No limit' }}</td>
                                            <td>
                                                <span class="badge {{ $requirement->is_required ? 'bg-danger' : 'bg-secondary' }}">
                                                    {{ $requirement->is_required ? 'Yes' : 'No' }}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge {{ $requirement->allow_multiple ? 'bg-success' : 'bg-secondary' }}">
                                                    {{ $requirement->allow_multiple ? 'Yes' : 'No' }}
                                                </span>
                                            </td>
                                            <td>
                                                <button type="button" class="btn btn-sm btn-primary" onclick="editFileRequirement({{ $requirement->id }}, this)">
                                                    <i class="ri-edit-line"></i>
                                                </button>
                                                <form action="{{ route('admin.services.file-requirements.destroy', [$service, $requirement]) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger">
                                                        <i class="ri-delete-bin-line"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-muted">No file requirements added yet. Add file requirements if users need to upload files.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Field Modal -->
<div class="modal fade" id="addFieldModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Field</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.services.fields.store', $service) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Label <span class="text-danger">*</span></label>
                        <input type="text" name="label" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Field Name (snake_case) <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" pattern="[a-z_]+" required>
                        <small class="text-muted">Only lowercase letters and underscores</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Type <span class="text-danger">*</span></label>
                        <select name="type" class="form-select" required>
                            <option value="text">Text</option>
                            <option value="textarea">Textarea</option>
                            <option value="email">Email</option>
                            <option value="number">Number</option>
                            <option value="select">Select</option>
                            <option value="checkbox">Checkbox</option>
                            <option value="radio">Radio</option>
                            <option value="date">Date</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Placeholder</label>
                        <input type="text" name="placeholder" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Help Text</label>
                        <textarea name="help_text" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="mb-3">
                        <div class="form-check">
                            <input type="checkbox" name="is_required" value="1" class="form-check-input" id="fieldRequired">
                            <label class="form-check-label" for="fieldRequired">Required</label>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Order</label>
                        <input type="number" name="order" class="form-control" value="0" min="0">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Add Field</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Add File Requirement Modal -->
<div class="modal fade" id="addFileRequirementModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add File Requirement</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.services.file-requirements.store', $service) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Label <span class="text-danger">*</span></label>
                        <input type="text" name="label" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Field Name (snake_case) <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" pattern="[a-z_]+" required>
                        <small class="text-muted">Only lowercase letters and underscores</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Allowed Types</label>
                        <input type="text" name="allowed_types" class="form-control" placeholder="e.g., pdf,jpg,png or * for all">
                        <small class="text-muted">Comma-separated file extensions or * for all types</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Max Size (KB)</label>
                        <input type="number" name="max_size" class="form-control" min="1" placeholder="e.g., 2048">
                    </div>
                    <div class="mb-3">
                        <div class="form-check">
                            <input type="checkbox" name="is_required" value="1" class="form-check-input" id="fileRequired">
                            <label class="form-check-label" for="fileRequired">Required</label>
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="form-check">
                            <input type="checkbox" name="allow_multiple" value="1" class="form-check-input" id="allowMultiple">
                            <label class="form-check-label" for="allowMultiple">Allow Multiple Files</label>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Order</label>
                        <input type="number" name="order" class="form-control" value="0" min="0">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Add File Requirement</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Field Modal -->
<div class="modal fade" id="editFieldModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Field</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="editFieldForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Label <span class="text-danger">*</span></label>
                        <input type="text" name="label" id="editFieldLabel" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Field Name (snake_case) <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="editFieldName" class="form-control" pattern="[a-z_]+" required>
                        <small class="text-muted">Only lowercase letters and underscores</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Type <span class="text-danger">*</span></label>
                        <select name="type" id="editFieldType" class="form-select" required>
                            <option value="text">Text</option>
                            <option value="textarea">Textarea</option>
                            <option value="email">Email</option>
                            <option value="number">Number</option>
                            <option value="select">Select</option>
                            <option value="checkbox">Checkbox</option>
                            <option value="radio">Radio</option>
                            <option value="date">Date</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Placeholder</label>
                        <input type="text" name="placeholder" id="editFieldPlaceholder" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Help Text</label>
                        <textarea name="help_text" id="editFieldHelpText" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="mb-3">
                        <div class="form-check">
                            <input type="checkbox" name="is_required" value="1" class="form-check-input" id="editFieldRequired">
                            <label class="form-check-label" for="editFieldRequired">Required</label>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Order</label>
                        <input type="number" name="order" id="editFieldOrder" class="form-control" value="0" min="0">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Field</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit File Requirement Modal -->
<div class="modal fade" id="editFileRequirementModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit File Requirement</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="editFileRequirementForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Label <span class="text-danger">*</span></label>
                        <input type="text" name="label" id="editFileRequirementLabel" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Field Name (snake_case) <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="editFileRequirementName" class="form-control" pattern="[a-z_]+" required>
                        <small class="text-muted">Only lowercase letters and underscores</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" id="editFileRequirementDescription" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Allowed Types</label>
                        <input type="text" name="allowed_types" id="editFileRequirementAllowedTypes" class="form-control" placeholder="e.g., pdf,jpg,png or * for all">
                        <small class="text-muted">Comma-separated file extensions or * for all types</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Max Size (KB)</label>
                        <input type="number" name="max_size" id="editFileRequirementMaxSize" class="form-control" min="1" placeholder="e.g., 2048">
                    </div>
                    <div class="mb-3">
                        <div class="form-check">
                            <input type="checkbox" name="is_required" value="1" class="form-check-input" id="editFileRequirementRequired">
                            <label class="form-check-label" for="editFileRequirementRequired">Required</label>
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="form-check">
                            <input type="checkbox" name="allow_multiple" value="1" class="form-check-input" id="editFileRequirementAllowMultiple">
                            <label class="form-check-label" for="editFileRequirementAllowMultiple">Allow Multiple Files</label>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Order</label>
                        <input type="number" name="order" id="editFileRequirementOrder" class="form-control" value="0" min="0">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update File Requirement</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Image Cropper Modal -->
<div class="modal fade" id="imageCropperModal" tabindex="-1" role="dialog" aria-labelledby="imageCropperModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="imageCropperModalLabel">
                    <i class="ri-crop-line me-1"></i> Crop Service Image
                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-info mb-3">
                    <p class="mb-2 small">Adjust the crop area below. Use a 4:3 ratio (e.g., 800×600px) so the image fits the two-column service cards on mobile and desktop.</p>
                    <div class="d-flex gap-2">
                        <button type="button" id="setAspectRatioBtn" class="btn btn-sm btn-primary">
                            <i class="ri-aspect-ratio-line me-1"></i> Set 4:3 Ratio
                        </button>
                        <button type="button" id="resetCropperBtn" class="btn btn-sm btn-secondary">
                            <i class="ri-refresh-line me-1"></i> Reset
                        </button>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-8">
                        <div class="border rounded p-2 bg-white" style="min-height: 400px;">
                            <img id="cropperImage" class="img-fluid" style="max-width: 100%; display: block;" />
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Preview</label>
                        <div class="bg-light rounded border mb-2 overflow-hidden" style="aspect-ratio: 4 / 3;">
                            <img id="previewImage" class="cropper-preview" style="width: 100%; height: 100%; object-fit: cover;" />
                        </div>
                        <p class="text-muted small mb-0">
                            This preview shows how the cropped image will appear.
                        </p>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="button" id="applyCropBtn" class="btn btn-primary">
                    <i class="ri-check-line me-1"></i> Apply Crop
                </button>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
.cropper-container {
    direction: ltr;
}
.cropper-preview {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
#cropperImage {
    max-width: 100%;
    display: block;
}
</style>
@endpush

@push('scripts')
<!-- CropperJS JS - Must be loaded after jQuery -->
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

document.addEventListener('DOMContentLoaded', function() {
    // Image Cropper
    let cropper = null;
    let currentImageSrc = null;
    const imageInput = document.getElementById('imageInput');
    const imagePreview = document.getElementById('imagePreview');
    const previewImageImg = document.getElementById('previewImageImg');
    const removeImageBtn = document.getElementById('removeImageBtn');
    const cropperImage = document.getElementById('cropperImage');
    const previewImage = document.getElementById('previewImage');
    const imageCropperModal = document.getElementById('imageCropperModal');
    const setAspectRatioBtn = document.getElementById('setAspectRatioBtn');
    const resetCropperBtn = document.getElementById('resetCropperBtn');
    const applyCropBtn = document.getElementById('applyCropBtn');
    const imageHiddenInput = document.getElementById('image');
    let modal = null;

    if (imageCropperModal) {
        modal = new bootstrap.Modal(imageCropperModal);
    }

    // Handle file input change
    if (imageInput) {
        imageInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    currentImageSrc = e.target.result;
                    if (modal) {
                        modal.show();
                    }
                };
                reader.readAsDataURL(file);
            }
        });
    }

    // Initialize cropper when modal is shown
    if (imageCropperModal) {
        imageCropperModal.addEventListener('shown.bs.modal', function() {
            if (currentImageSrc) {
                initCropper(currentImageSrc);
            }
        });
    }

    // Initialize CropperJS
    function initCropper(imageSrc) {
        destroyCropper();

        if (!cropperImage) {
            return;
        }

        if (typeof jQuery === 'undefined' || typeof jQuery.fn.cropper === 'undefined') {
            console.error('CropperJS jQuery plugin not available');
            alert('Image cropper is not available. Please refresh the page.');
            return;
        }

        cropperImage.src = imageSrc;

        cropperImage.onload = function() {
            try {
                $(cropperImage).cropper({
                    aspectRatio: 4 / 3,
                    viewMode: 1,
                    dragMode: 'move',
                    autoCropArea: 0.8,
                    restore: false,
                    guides: true,
                    center: true,
                    highlight: false,
                    cropBoxMovable: true,
                    cropBoxResizable: true,
                    toggleable: false,
                    ready: function() {
                        updatePreview();
                    },
                    crop: function() {
                        updatePreview();
                    }
                });

                cropper = $(cropperImage).data('cropper');
            } catch (error) {
                console.error('Error initializing image cropper:', error);
                alert('Error initializing image cropper: ' + error.message);
            }
        };

        if (cropperImage.complete && cropperImage.naturalWidth > 0) {
            cropperImage.dispatchEvent(new Event('load'));
        }
    }

    // Update preview image
    function updatePreview() {
        if (cropper && previewImage) {
            const canvas = cropper.getCroppedCanvas({
                width: 800,
                height: 600,
            });
            if (canvas) {
                previewImage.src = canvas.toDataURL();
            }
        }
    }

    // Set aspect ratio
    if (setAspectRatioBtn) {
        setAspectRatioBtn.addEventListener('click', function() {
            if (cropper) {
                cropper.setAspectRatio(4 / 3);
            }
        });
    }

    // Reset cropper
    if (resetCropperBtn) {
        resetCropperBtn.addEventListener('click', function() {
            if (cropper) {
                cropper.reset();
            }
        });
    }

    // Apply crop
    if (applyCropBtn) {
        applyCropBtn.addEventListener('click', function() {
            if (!cropper) {
                alert('Please wait for the cropper to initialize');
                return;
            }

            const canvas = cropper.getCroppedCanvas({
                width: 800,
                height: 600,
                imageSmoothingEnabled: true,
                imageSmoothingQuality: 'high',
            });

            if (canvas) {
                canvas.toBlob(function(blob) {
                    const formData = new FormData();
                    formData.append('cropped_image', blob, 'service-image.jpg');
                    formData.append('_token', '{{ csrf_token() }}');

                    // Upload cropped image
                    fetch('{{ route("admin.services.upload-cropped-image") }}', {
                        method: 'POST',
                        body: formData
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success && data.path) {
                            imageHiddenInput.value = data.path;
                            previewImageImg.src = canvas.toDataURL();
                            imagePreview.style.display = 'block';
                            if (removeImageBtn) {
                                removeImageBtn.style.display = 'inline-block';
                            }
                            imageInput.value = '';

                            if (modal) {
                                modal.hide();
                            }
                        } else {
                            alert('Error uploading cropped image: ' + (data.message || 'Unknown error'));
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Error uploading cropped image. Please try again.');
                    });
                }, 'image/jpeg', 0.9);
            }
        });
    }

    // Remove image
    window.removeImage = function() {
        imageHiddenInput.value = '';
        imagePreview.style.display = 'none';
        if (removeImageBtn) {
            removeImageBtn.style.display = 'none';
        }
        previewImageImg.src = '';
        imageInput.value = '';
    };

    // Destroy cropper
    function destroyCropper() {
        if (cropperImage && $(cropperImage).data('cropper')) {
            $(cropperImage).cropper('destroy');
        }
        cropper = null;
    }

    if (imageCropperModal) {
        imageCropperModal.addEventListener('hidden.bs.modal', function() {
            destroyCropper();
        });
    }
});

function editField(fieldId, button) {
    // Get the row from the button
    const row = button.closest('tr');
    if (!row) return;
    
    // Get field data from data attributes
    const fieldData = {
        id: row.getAttribute('data-field-id'),
        label: row.getAttribute('data-field-label') || '',
        name: row.getAttribute('data-field-name') || '',
        type: row.getAttribute('data-field-type') || 'text',
        placeholder: row.getAttribute('data-field-placeholder') || '',
        help_text: row.getAttribute('data-field-help-text') || '',
        is_required: row.getAttribute('data-field-required') === '1',
        order: row.getAttribute('data-field-order') || '0'
    };
    
    populateEditFieldModal(fieldData);
}

function populateEditFieldModal(fieldData) {
    document.getElementById('editFieldLabel').value = fieldData.label || '';
    document.getElementById('editFieldName').value = fieldData.name || '';
    document.getElementById('editFieldType').value = fieldData.type || 'text';
    document.getElementById('editFieldPlaceholder').value = fieldData.placeholder || '';
    document.getElementById('editFieldHelpText').value = fieldData.help_text || '';
    document.getElementById('editFieldRequired').checked = fieldData.is_required || false;
    document.getElementById('editFieldOrder').value = fieldData.order || '0';
    
    // Set form action
    const form = document.getElementById('editFieldForm');
    const serviceId = {{ $service->id }};
    form.action = `/admin/services/${serviceId}/fields/${fieldData.id}`;
    
    // Show modal
    const modal = new bootstrap.Modal(document.getElementById('editFieldModal'));
    modal.show();
}

function editFileRequirement(requirementId, button) {
    // Get the row from the button
    const row = button.closest('tr');
    if (!row) return;
    
    // Get requirement data from data attributes
    const reqData = {
        id: row.getAttribute('data-requirement-id'),
        label: row.getAttribute('data-requirement-label') || '',
        name: row.getAttribute('data-requirement-name') || '',
        description: row.getAttribute('data-requirement-description') || '',
        allowed_types: row.getAttribute('data-requirement-allowed-types') || '',
        max_size: row.getAttribute('data-requirement-max-size') || '',
        is_required: row.getAttribute('data-requirement-required') === '1',
        allow_multiple: row.getAttribute('data-requirement-allow-multiple') === '1',
        order: row.getAttribute('data-requirement-order') || '0'
    };
    
    populateEditFileRequirementModal(reqData);
}

function populateEditFileRequirementModal(reqData) {
    document.getElementById('editFileRequirementLabel').value = reqData.label || '';
    document.getElementById('editFileRequirementName').value = reqData.name || '';
    document.getElementById('editFileRequirementDescription').value = reqData.description || '';
    document.getElementById('editFileRequirementAllowedTypes').value = reqData.allowed_types || '';
    document.getElementById('editFileRequirementMaxSize').value = reqData.max_size || '';
    document.getElementById('editFileRequirementRequired').checked = reqData.is_required || false;
    document.getElementById('editFileRequirementAllowMultiple').checked = reqData.allow_multiple || false;
    document.getElementById('editFileRequirementOrder').value = reqData.order || '0';
    
    // Set form action
    const form = document.getElementById('editFileRequirementForm');
    const serviceId = {{ $service->id }};
    form.action = `/admin/services/${serviceId}/file-requirements/${reqData.id}`;
    
    // Show modal
    const modal = new bootstrap.Modal(document.getElementById('editFileRequirementModal'));
    modal.show();
}
</script>
@endpush
@endsection

