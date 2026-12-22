@extends('layouts.admin')

@section('title', 'Newsletter Subscriptions')

@section('content')
<div class="container-fluid">
    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Newsletter Subscriptions</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                        <li class="breadcrumb-item"><a href="javascript: void(0);">Settings</a></li>
                        <li class="breadcrumb-item active">Newsletter Subscriptions</li>
                    </ol>
                </div>
            </div>
            <p class="text-muted">View and manage newsletter subscriptions from the website.</p>
        </div>
    </div>
    <!-- end page title -->

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    <!-- Subscriptions List -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="card-title mb-0">All Subscriptions</h4>
                        <div class="text-muted">
                            Total: <strong>{{ $subscriptions->total() }}</strong> subscriptions
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Status</th>
                                    <th>Email</th>
                                    <th>Subscribed Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($subscriptions as $subscription)
                                    <tr>
                                        <td>
                                            <span class="badge {{ $subscription->is_active ? 'bg-success' : 'bg-secondary' }}">
                                                {{ $subscription->is_active ? 'Active' : 'Inactive' }}
                                            </span>
                                        </td>
                                        <td>
                                            <a href="mailto:{{ $subscription->email }}">{{ $subscription->email }}</a>
                                        </td>
                                        <td>
                                            {{ $subscription->created_at->format('M d, Y h:i A') }}
                                        </td>
                                        <td>
                                            <form action="{{ route('admin.newsletter-subscriptions.toggle-status', $subscription) }}" method="POST" class="d-inline me-1">
                                                @csrf
                                                <button type="submit" class="btn btn-sm {{ $subscription->is_active ? 'btn-warning' : 'btn-success' }}" title="{{ $subscription->is_active ? 'Deactivate' : 'Activate' }}">
                                                    <i class="ri-{{ $subscription->is_active ? 'pause' : 'play' }}-line"></i>
                                                    {{ $subscription->is_active ? 'Deactivate' : 'Activate' }}
                                                </button>
                                            </form>
                                            <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deleteSubscriptionModal" data-subscription-id="{{ $subscription->id }}" data-subscription-email="{{ $subscription->email }}">
                                                <i class="ri-delete-bin-line"></i> Delete
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted">
                                            No newsletter subscriptions found.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Pagination -->
                    @if($subscriptions->hasPages())
                    <div class="mt-3">
                        {{ $subscriptions->links() }}
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteSubscriptionModal" tabindex="-1" aria-labelledby="deleteSubscriptionModalLabel" aria-hidden="true">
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
                    <h4 class="mb-2">Delete Subscription</h4>
                    <p class="text-muted mb-4">Are you sure you want to delete this subscription? This action cannot be undone.</p>
                    <div class="alert alert-warning mb-0" role="alert">
                        <strong id="subscriptionItemEmail"></strong>
                    </div>
                </div>
            </div>
            <div class="modal-footer justify-content-center border-top-0 pt-0">
                <form id="deleteSubscriptionForm" method="POST" class="d-inline">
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
    const deleteModal = document.getElementById('deleteSubscriptionModal');
    const deleteForm = document.getElementById('deleteSubscriptionForm');
    const subscriptionItemEmail = document.getElementById('subscriptionItemEmail');
    
    if (deleteModal) {
        deleteModal.addEventListener('show.bs.modal', function(event) {
            const button = event.relatedTarget;
            const subscriptionId = button.getAttribute('data-subscription-id');
            const subscriptionEmail = button.getAttribute('data-subscription-email');
            
            subscriptionItemEmail.textContent = subscriptionEmail;
            deleteForm.action = '{{ url("admin/newsletter-subscriptions") }}/' + subscriptionId;
        });
    }
});
</script>
@endpush
@endsection

























