@extends('layouts.admin')

@section('title', 'Contact Messages')

@section('content')
<div class="container-fluid">
    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Contact Messages</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                        <li class="breadcrumb-item"><a href="javascript: void(0);">Settings</a></li>
                        <li class="breadcrumb-item active">Contact Messages</li>
                    </ol>
                </div>
            </div>
            <p class="text-muted">View and manage contact form submissions from the website.</p>
        </div>
    </div>
    <!-- end page title -->

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    <!-- Messages List -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Status</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Message</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($messages as $message)
                                    <tr class="{{ !$message->is_read ? 'table-warning' : '' }}">
                                        <td>
                                            <span class="badge {{ $message->is_read ? 'bg-success' : 'bg-warning' }}">
                                                {{ $message->is_read ? 'Read' : 'New' }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="fw-semibold">{{ $message->name }}</div>
                                        </td>
                                        <td>
                                            @if($message->email)
                                                <a href="mailto:{{ $message->email }}">{{ $message->email }}</a>
                                            @else
                                                <span class="text-muted">N/A</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="tel:{{ $message->phone }}">{{ $message->phone }}</a>
                                        </td>
                                        <td>
                                            <div class="text-truncate" style="max-width: 200px;" title="{{ $message->message }}">
                                                {{ Str::limit($message->message, 50) }}
                                            </div>
                                        </td>
                                        <td>
                                            {{ $message->created_at->format('M d, Y h:i A') }}
                                        </td>
                                        <td>
                                            <a href="{{ route('admin.contact-messages.show', $message) }}" class="btn btn-sm btn-primary me-1">
                                                <i class="ri-eye-line"></i> View
                                            </a>
                                            <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deleteMessageModal" data-message-id="{{ $message->id }}" data-message-name="{{ $message->name }}">
                                                <i class="ri-delete-bin-line"></i> Delete
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-muted">
                                            No contact messages found.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Pagination -->
                    @if($messages->hasPages())
                    <div class="mt-3">
                        {{ $messages->links() }}
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteMessageModal" tabindex="-1" aria-labelledby="deleteMessageModalLabel" aria-hidden="true">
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
                    <h4 class="mb-2">Delete Message</h4>
                    <p class="text-muted mb-4">Are you sure you want to delete this message? This action cannot be undone.</p>
                    <div class="alert alert-warning mb-0" role="alert">
                        <strong id="messageItemName"></strong>
                    </div>
                </div>
            </div>
            <div class="modal-footer justify-content-center border-top-0 pt-0">
                <form id="deleteMessageForm" method="POST" class="d-inline">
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
    const deleteModal = document.getElementById('deleteMessageModal');
    const deleteForm = document.getElementById('deleteMessageForm');
    const messageItemName = document.getElementById('messageItemName');
    
    if (deleteModal) {
        deleteModal.addEventListener('show.bs.modal', function(event) {
            const button = event.relatedTarget;
            const messageId = button.getAttribute('data-message-id');
            const messageName = button.getAttribute('data-message-name');
            
            messageItemName.textContent = messageName;
            deleteForm.action = '{{ url("admin/contact-messages") }}/' + messageId;
        });
    }
});
</script>
@endpush
@endsection




