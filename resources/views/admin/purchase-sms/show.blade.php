@extends('layouts.admin')

@section('title', 'SMS Details')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">SMS Details</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.purchase-sms.index') }}">Purchase SMS</a></li>
                        <li class="breadcrumb-item active">Details</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">SMS Information</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <tbody>
                                <tr>
                                    <th width="200px">SMS ID</th>
                                    <td><strong>#{{ $smsRecord->id }}</strong></td>
                                </tr>
                                <tr>
                                    <th>Name</th>
                                    <td>{{ $smsRecord->name }}</td>
                                </tr>
                                <tr>
                                    <th>Mobile Number</th>
                                    <td><code>{{ $smsRecord->mobile_number }}</code></td>
                                </tr>
                                <tr>
                                    <th>Purchase ID</th>
                                    <td>
                                        @if($smsRecord->purchase)
                                            <a href="{{ route('admin.orders.show', ['id' => $smsRecord->purchase_id, 'type' => 'purchase']) }}" class="badge bg-info">
                                                #{{ $smsRecord->purchase_id }}
                                            </a>
                                        @else
                                            <span class="badge bg-secondary">#{{ $smsRecord->purchase_id }} (Purchase not found)</span>
                                        @endif
                                    </td>
                                </tr>
                                @if($smsRecord->purchase)
                                <tr>
                                    <th>Invoice Number</th>
                                    <td><code>{{ $smsRecord->purchase->invoice_number }}</code></td>
                                </tr>
                                <tr>
                                    <th>Purchase Total</th>
                                    <td><strong>৳{{ number_format($smsRecord->purchase->total, 2) }}</strong></td>
                                </tr>
                                <tr>
                                    <th>Payment Method</th>
                                    <td>
                                        <span class="badge bg-primary">{{ ucfirst($smsRecord->purchase->payment_method ?? 'N/A') }}</span>
                                    </td>
                                </tr>
                                @endif
                                <tr>
                                    <th>Sent At</th>
                                    <td>
                                        {{ $smsRecord->created_at->format('F d, Y h:i A') }}
                                        <small class="text-muted">({{ $smsRecord->created_at->diffForHumans() }})</small>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Full SMS Message</th>
                                    <td>
                                        <div class="bg-light p-3 rounded" style="white-space: pre-wrap; font-family: monospace;">{{ $smsRecord->sms }}</div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Actions</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('admin.purchase-sms.index') }}" class="btn btn-secondary">
                            <i class="ri-arrow-left-line me-1"></i> Back to List
                        </a>
                        @if($smsRecord->purchase)
                        <a href="{{ route('admin.orders.show', ['id' => $smsRecord->purchase_id, 'type' => 'purchase']) }}" class="btn btn-info">
                            <i class="ri-shopping-cart-line me-1"></i> View Purchase Details
                        </a>
                        @endif
                        <form action="{{ route('admin.purchase-sms.resend', $smsRecord->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to resend this SMS to {{ $smsRecord->mobile_number }}?');">
                            @csrf
                            @method('POST')
                            <button type="submit" class="btn btn-success w-100">
                                <i class="ri-send-plane-line me-1"></i> Resend SMS
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            @if($smsRecord->purchase && $smsRecord->purchase->user)
            <div class="card mt-3">
                <div class="card-header">
                    <h5 class="card-title mb-0">Customer Information</h5>
                </div>
                <div class="card-body">
                    <p class="mb-1"><strong>Name:</strong> {{ $smsRecord->purchase->user->name }}</p>
                    <p class="mb-1"><strong>Email:</strong> {{ $smsRecord->purchase->user->email }}</p>
                    <p class="mb-0"><strong>Phone:</strong> {{ $smsRecord->purchase->user->phone ?? 'N/A' }}</p>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
