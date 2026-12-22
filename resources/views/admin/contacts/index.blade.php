@extends('layouts.admin')

@section('title', 'Contacts Management')

@section('content')
<div class="container-fluid">
    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Contacts Management</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                        <li class="breadcrumb-item"><a href="javascript: void(0);">Settings</a></li>
                        <li class="breadcrumb-item active">Contacts</li>
                    </ol>
                </div>
            </div>
            <p class="text-muted">Manage contact options displayed in the floating contact button (bottom right corner). Only active contacts will be displayed on the frontend.</p>
        </div>
    </div>
    <!-- end page title -->

    <!-- Create New Contact Button -->
    <div class="row mb-3">
        <div class="col-12">
            <a href="{{ route('admin.contacts.create') }}" class="btn btn-primary">
                <i class="ri-add-line me-1"></i> Add New Contact
            </a>
        </div>
    </div>

    <!-- Contacts List -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Order</th>
                                    <th>Platform</th>
                                    <th>Label</th>
                                    <th>Value</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($contacts as $contact)
                                    <tr>
                                        <td>{{ $contact->order }}</td>
                                        <td>
                                            <span class="badge bg-primary">{{ ucfirst($contact->platform) }}</span>
                                        </td>
                                        <td>
                                            <div class="fw-semibold">{{ $contact->label }}</div>
                                        </td>
                                        <td>
                                            <div class="text-truncate" style="max-width: 200px;" title="{{ $contact->value }}">
                                                {{ $contact->value }}
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge {{ $contact->is_active ? 'bg-success' : 'bg-secondary' }}">
                                                {{ $contact->is_active ? 'Active' : 'Inactive' }}
                                            </span>
                                        </td>
                                        <td>
                                            <a href="{{ route('admin.contacts.edit', $contact) }}" class="btn btn-sm btn-primary me-1">
                                                <i class="ri-edit-line"></i> Edit
                                            </a>
                                            <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deleteContactModal" data-contact-id="{{ $contact->id }}" data-contact-label="{{ $contact->label }}">
                                                <i class="ri-delete-bin-line"></i> Delete
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted">
                                            No contacts found. <a href="{{ route('admin.contacts.create') }}">Add your first contact!</a>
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

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteContactModal" tabindex="-1" aria-labelledby="deleteContactModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-bottom-0">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center p-4">
                <div class="mb-4">
                    <div class="avatar-md mx-auto mb-4">
                        <div class="avatar-title bg-danger-subtle text-danger rounded-circle display-5">
                            <i class="ri-delete-bin-line"></i>
                        </div>
                    </div>
                    <h4 class="mb-2">Delete Contact</h4>
                    <p class="text-muted mb-4">Are you sure you want to delete this contact? This action cannot be undone.</p>
                    <div class="alert alert-warning mb-0" role="alert">
                        <strong id="contactItemLabel"></strong>
                    </div>
                </div>
            </div>
            <div class="modal-footer justify-content-center border-top-0 pt-0">
                <form id="deleteContactForm" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                        <i class="ri-close-line me-1"></i> Cancel
                    </button>
                    <button type="submit" class="btn btn-danger">
                        <i class="ri-delete-bin-line me-1"></i> Yes, Delete It
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const deleteModal = document.getElementById('deleteContactModal');
    const deleteForm = document.getElementById('deleteContactForm');
    const contactItemLabel = document.getElementById('contactItemLabel');
    
    if (deleteModal) {
        deleteModal.addEventListener('show.bs.modal', function(event) {
            const button = event.relatedTarget;
            const contactId = button.getAttribute('data-contact-id');
            const contactLabel = button.getAttribute('data-contact-label');
            
            contactItemLabel.textContent = contactLabel;
            deleteForm.action = '{{ url("admin/contacts") }}/' + contactId;
        });
    }
});
</script>
@endpush
@endsection

