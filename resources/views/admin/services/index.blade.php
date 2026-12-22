@extends('layouts.admin')

@php
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
@endphp

@section('title', 'Services Management')

@section('content')
<div class="container-fluid">
    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Services Management</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                        <li class="breadcrumb-item"><a href="javascript: void(0);">Content</a></li>
                        <li class="breadcrumb-item active">Services</li>
                    </ol>
                </div>
            </div>
            <p class="text-muted">Manage services. Create services and configure their fields and file requirements.</p>
        </div>
    </div>
    <!-- end page title -->

    <!-- Create New Service Button -->
    <div class="row mb-3">
        <div class="col-12">
            <a href="{{ route('admin.services.create') }}" class="btn btn-primary">
                <i class="ri-add-line me-1"></i> Create New Service
            </a>
        </div>
    </div>

    <!-- Services List -->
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
                                    <th>Price</th>
                                    <th>Fields</th>
                                    <th>File Requirements</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($services as $service)
                                    <tr>
                                        <td>{{ $service->order }}</td>
                                        <td>
                                            @if($service->image)
                                                <img src="{{ Storage::url($service->image) }}" alt="{{ $service->name }}" class="img-thumbnail" style="max-width: 80px; max-height: 80px;">
                                            @else
                                                <span class="text-muted">No image</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="fw-semibold">
                                                {{ $service->name }}
                                            </div>
                                            @if($service->short_description)
                                                <small class="text-muted">{{ Str::limit($service->short_description, 50) }}</small>
                                            @endif
                                        </td>
                                        <td>
                                            @if($service->requires_payment)
                                                <span class="fw-bold text-primary">৳{{ number_format($service->price, 2) }}</span>
                                            @else
                                                <span class="badge bg-success">Free</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge bg-info">{{ $service->fields()->count() }} Field(s)</span>
                                        </td>
                                        <td>
                                            <span class="badge bg-warning">{{ $service->fileRequirements()->count() }} File(s)</span>
                                        </td>
                                        <td>
                                            <span class="badge {{ $service->is_active ? 'bg-success' : 'bg-secondary' }}">
                                                {{ $service->is_active ? 'Active' : 'Inactive' }}
                                            </span>
                                        </td>
                                        <td>
                                            <a href="{{ route('admin.services.edit', $service) }}" class="btn btn-sm btn-primary me-1">
                                                <i class="ri-edit-line"></i> Edit
                                            </a>
                                            <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deleteServiceModal" data-service-id="{{ $service->id }}" data-service-name="{{ $service->name }}">
                                                <i class="ri-delete-bin-line"></i> Delete
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center text-muted">
                                            No services found. <a href="{{ route('admin.services.create') }}">Create your first service!</a>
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

<!-- Delete Service Modal -->
<div class="modal fade" id="deleteServiceModal" tabindex="-1" aria-labelledby="deleteServiceModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteServiceModalLabel">Delete Service</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete this service?</p>
                <p class="mb-0"><strong>Service:</strong> <span id="deleteServiceName"></span></p>
                <p class="text-danger mt-2"><small><i class="ri-error-warning-line"></i> This action cannot be undone. All associated fields, file requirements, and service requests will also be deleted.</small></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form id="deleteServiceForm" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete Service</button>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const deleteModal = document.getElementById('deleteServiceModal');
        if (deleteModal) {
            deleteModal.addEventListener('show.bs.modal', function(event) {
                const button = event.relatedTarget;
                const serviceId = button.getAttribute('data-service-id');
                const serviceName = button.getAttribute('data-service-name');
                
                document.getElementById('deleteServiceName').textContent = serviceName;
                document.getElementById('deleteServiceForm').action = '{{ route("admin.services.index") }}/' + serviceId;
            });
        }
    });
</script>
@endpush
@endsection

