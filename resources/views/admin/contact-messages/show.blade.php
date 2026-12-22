@extends('layouts.admin')

@section('title', 'View Contact Message')

@section('content')
<div class="container-fluid">
    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">View Contact Message</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.contact-messages.index') }}">Contact Messages</a></li>
                        <li class="breadcrumb-item active">View Message</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <!-- end page title -->

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">Message Details</h5>
                    <div>
                        @if($contactMessage->is_read)
                            <form action="{{ route('admin.contact-messages.mark-unread', $contactMessage) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-warning">
                                    <i class="ri-mail-unread-line"></i> Mark as Unread
                                </button>
                            </form>
                        @else
                            <form action="{{ route('admin.contact-messages.mark-read', $contactMessage) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-success">
                                    <i class="ri-mail-check-line"></i> Mark as Read
                                </button>
                            </form>
                        @endif
                        <a href="{{ route('admin.contact-messages.index') }}" class="btn btn-sm btn-secondary">
                            <i class="ri-arrow-left-line"></i> Back to List
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Status</label>
                                <div>
                                    <span class="badge {{ $contactMessage->is_read ? 'bg-success' : 'bg-warning' }} fs-6">
                                        {{ $contactMessage->is_read ? 'Read' : 'New' }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Date Received</label>
                                <div>
                                    {{ $contactMessage->created_at->format('F d, Y h:i A') }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Name</label>
                                <div class="form-control-plaintext">{{ $contactMessage->name }}</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Phone</label>
                                <div class="form-control-plaintext">
                                    <a href="tel:{{ $contactMessage->phone }}">{{ $contactMessage->phone }}</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Email</label>
                                <div class="form-control-plaintext">
                                    @if($contactMessage->email)
                                        <a href="mailto:{{ $contactMessage->email }}">{{ $contactMessage->email }}</a>
                                    @else
                                        <span class="text-muted">Not provided</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Message</label>
                                <div class="form-control-plaintext" style="white-space: pre-wrap; min-height: 100px; background-color: #f8f9fa; padding: 15px; border-radius: 5px;">
                                    {{ $contactMessage->message }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-12">
                            <div class="d-flex gap-2">
                                @if($contactMessage->email)
                                <a href="mailto:{{ $contactMessage->email }}?subject=Re: Your Contact Form Submission" class="btn btn-primary">
                                    <i class="ri-mail-line"></i> Reply via Email
                                </a>
                                @endif
                                <a href="tel:{{ $contactMessage->phone }}" class="btn btn-success">
                                    <i class="ri-phone-line"></i> Call
                                </a>
                                <form action="{{ route('admin.contact-messages.destroy', $contactMessage) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this message?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger">
                                        <i class="ri-delete-bin-line"></i> Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection







