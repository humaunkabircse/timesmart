@extends('layouts.admin')

@php
use Illuminate\Support\Facades\Storage;
@endphp

@section('title', 'Service Request Details')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Service Request: {{ $serviceRequest->request_number }}</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.service-requests.index') }}">Service Requests</a></li>
                        <li class="breadcrumb-item active">View</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Request Details -->
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">Request Information</h4>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Request Number:</strong><br>
                            <span class="text-primary">{{ $serviceRequest->request_number }}</span>
                        </div>
                        <div class="col-md-6">
                            <strong>Service:</strong><br>
                            {{ $serviceRequest->service->name }}
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Status:</strong><br>
                            <span class="badge {{ $serviceRequest->status === 'completed' ? 'bg-success' : ($serviceRequest->status === 'in_progress' ? 'bg-info' : ($serviceRequest->status === 'cancelled' ? 'bg-danger' : 'bg-secondary')) }}">
                                {{ ucfirst(str_replace('_', ' ', $serviceRequest->status)) }}
                            </span>
                        </div>
                        <div class="col-md-6">
                            <strong>Payment Status:</strong><br>
                            <span class="badge {{ $serviceRequest->purchase->payment_status === 'completed' ? 'bg-success' : ($serviceRequest->purchase->payment_status === 'pending' ? 'bg-warning' : 'bg-danger') }}">
                                {{ ucfirst($serviceRequest->purchase->payment_status) }}
                            </span>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Amount:</strong><br>
                            <span class="fw-bold text-primary">৳{{ number_format($serviceRequest->purchase->total, 2) }}</span>
                        </div>
                        <div class="col-md-6">
                            <strong>Invoice Number:</strong><br>
                            {{ $serviceRequest->purchase->invoice_number }}
                        </div>
                    </div>

                    <!-- Submitted Data -->
                    @if($serviceRequest->data->count() > 0)
                        <hr>
                        <h5 class="mb-3">Submitted Information</h5>
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Field</th>
                                        <th>Value</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($serviceRequest->data as $data)
                                        <tr>
                                            <td><strong>{{ $data->serviceField->label ?? 'N/A' }}</strong></td>
                                            <td>
                                                @php
                                                    $value = $data->value;
                                                    if (is_string($value) && (str_starts_with($value, '[') || str_starts_with($value, '{'))) {
                                                        $decoded = json_decode($value, true);
                                                        if (json_last_error() === JSON_ERROR_NONE) {
                                                            $value = is_array($decoded) ? implode(', ', $decoded) : $value;
                                                        }
                                                    }
                                                @endphp
                                                {{ $value }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif

                    <!-- Uploaded Files -->
                    @if($serviceRequest->files->count() > 0)
                        <hr>
                        <h5 class="mb-3">Uploaded Files</h5>
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Requirement</th>
                                        <th>File Name</th>
                                        <th>Size</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($serviceRequest->files as $file)
                                        <tr>
                                            <td><strong>{{ $file->fileRequirement->label ?? 'N/A' }}</strong></td>
                                            <td>{{ $file->original_filename }}</td>
                                            <td>{{ $file->file_size ? number_format($file->file_size / 1024, 2) . ' KB' : 'N/A' }}</td>
                                            <td>
                                                <a href="{{ Storage::url($file->file_path) }}" target="_blank" class="btn btn-sm btn-primary">
                                                    <i class="ri-download-line"></i> Download
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Customer & Actions -->
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">Customer Information</h4>
                </div>
                <div class="card-body">
                    <p><strong>Name:</strong><br>{{ $serviceRequest->purchase->billing_name }}</p>
                    <p><strong>Email:</strong><br>{{ $serviceRequest->purchase->billing_email }}</p>
                    <p><strong>Phone:</strong><br>{{ $serviceRequest->purchase->billing_phone }}</p>
                    <p><strong>Address:</strong><br>{{ $serviceRequest->purchase->billing_street }}</p>
                    @if($serviceRequest->purchase->billingDivision)
                        <p><strong>Location:</strong><br>
                            {{ $serviceRequest->purchase->billingDivision->name }}, 
                            {{ $serviceRequest->purchase->billingDistrict->name ?? '' }}, 
                            {{ $serviceRequest->purchase->billingThana->name ?? '' }}
                        </p>
                    @endif
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-header">
                    <h4 class="card-title mb-0">Update Status</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.service-requests.update-status', $serviceRequest) }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select" required>
                                <option value="pending" {{ $serviceRequest->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="in_progress" {{ $serviceRequest->status === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                                <option value="completed" {{ $serviceRequest->status === 'completed' ? 'selected' : '' }}>Completed</option>
                                <option value="cancelled" {{ $serviceRequest->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Admin Notes</label>
                            <textarea name="admin_notes" class="form-control" rows="4">{{ old('admin_notes', $serviceRequest->admin_notes) }}</textarea>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="ri-save-line me-1"></i> Update Status
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

