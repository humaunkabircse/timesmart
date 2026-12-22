@extends('layouts.admin')

@php
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
@endphp

@section('title', 'Resource Persons Management')

@section('content')
<div class="container-fluid">
    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Resource Persons Management</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                        <li class="breadcrumb-item"><a href="javascript: void(0);">Content</a></li>
                        <li class="breadcrumb-item active">Resource Persons</li>
                    </ol>
                </div>
            </div>
            <p class="text-muted">Manage resource persons. Add, edit, or remove resource persons.</p>
        </div>
    </div>
    <!-- end page title -->

    <!-- Create New Resource Person Button -->
    <div class="row mb-3">
        <div class="col-12">
            <a href="{{ route('admin.resource-persons.create') }}" class="btn btn-primary">
                <i class="ri-add-line me-1"></i> Create New Resource Person
            </a>
        </div>
    </div>

    <!-- Resource Persons List -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Order</th>
                                    <th>Image</th>
                                    <th>Name</th>
                                    <th>Designation</th>
                                    <th>Company</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($resourcePersons as $resourcePerson)
                                    <tr>
                                        <td>{{ $resourcePerson->order }}</td>
                                        <td>
                                            @if($resourcePerson->image)
                                                <img src="{{ Storage::url($resourcePerson->image) }}" alt="{{ $resourcePerson->name }}" class="img-thumbnail" style="max-width: 80px; max-height: 80px;">
                                            @else
                                                <span class="text-muted">No image</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="fw-semibold">
                                                {{ $resourcePerson->name }}
                                            </div>
                                            @if($resourcePerson->short_description)
                                                <small class="text-muted">{{ Str::limit($resourcePerson->short_description, 50) }}</small>
                                            @endif
                                        </td>
                                        <td>{{ $resourcePerson->designation ?? '-' }}</td>
                                        <td>{{ $resourcePerson->company ?? '-' }}</td>
                                        <td>
                                            <span class="badge {{ $resourcePerson->status ? 'bg-success' : 'bg-secondary' }}">
                                                {{ $resourcePerson->status ? 'Active' : 'Inactive' }}
                                            </span>
                                        </td>
                                        <td>
                                            <a href="{{ route('admin.resource-persons.edit', $resourcePerson) }}" class="btn btn-sm btn-primary me-1">
                                                <i class="ri-edit-line"></i> Edit
                                            </a>
                                            <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deleteResourcePersonModal" data-resource-person-id="{{ $resourcePerson->id }}" data-resource-person-name="{{ $resourcePerson->name }}">
                                                <i class="ri-delete-bin-line"></i> Delete
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-muted">
                                            No resource persons found. <a href="{{ route('admin.resource-persons.create') }}">Create your first resource person!</a>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Resource Person Modal -->
<div class="modal fade" id="deleteResourcePersonModal" tabindex="-1" aria-labelledby="deleteResourcePersonModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteResourcePersonModalLabel">Delete Resource Person</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete this resource person?</p>
                <p class="mb-0"><strong>Name:</strong> <span id="deleteResourcePersonName"></span></p>
                <p class="text-danger mt-2"><small><i class="ri-error-warning-line"></i> This action cannot be undone. The associated image will also be deleted.</small></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form id="deleteResourcePersonForm" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete Resource Person</button>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const deleteModal = document.getElementById('deleteResourcePersonModal');
        if (deleteModal) {
            deleteModal.addEventListener('show.bs.modal', function(event) {
                const button = event.relatedTarget;
                const resourcePersonId = button.getAttribute('data-resource-person-id');
                const resourcePersonName = button.getAttribute('data-resource-person-name');
                
                document.getElementById('deleteResourcePersonName').textContent = resourcePersonName;
                document.getElementById('deleteResourcePersonForm').action = '{{ route("admin.resource-persons.index") }}/' + resourcePersonId;
            });
        }
    });
</script>
@endpush
@endsection
