@extends('layouts.admin')

@section('title', 'Video Lecture Orders')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Video Lecture Orders</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                        <li class="breadcrumb-item active">Video Lecture Orders</li>
                    </ol>
                </div>
            </div>
            <p class="text-muted">Sales report for recorded video lecture purchases.</p>
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <div class="text-muted">Completed Orders</div>
                    <div class="fs-3 fw-semibold">{{ $completedCount }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <div class="text-muted">Completed Revenue</div>
                    <div class="fs-3 fw-semibold">৳{{ number_format($completedTotal, 2) }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-12">
            <div class="card">
                <div class="card-header"><h5 class="mb-0">Filters</h5></div>
                <div class="card-body">
                    <form method="GET" action="{{ route('admin.orders.video-lectures') }}" class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">Video Lecture</label>
                            <select name="filter_video_lecture_id" class="form-select">
                                <option value="">All</option>
                                @foreach($videoLectures as $lecture)
                                    <option value="{{ $lecture->id }}" {{ request('filter_video_lecture_id') == $lecture->id ? 'selected' : '' }}>
                                        {{ $lecture->title }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Payment Status</label>
                            <select name="filter_payment_status" class="form-select">
                                <option value="">All</option>
                                @foreach($paymentStatuses as $status)
                                    <option value="{{ $status }}" {{ request('filter_payment_status') == $status ? 'selected' : '' }}>{{ ucfirst($status) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Payment Method</label>
                            <select name="filter_payment_method" class="form-select">
                                <option value="">All</option>
                                @foreach($paymentMethods as $method)
                                    <option value="{{ $method }}" {{ request('filter_payment_method') == $method ? 'selected' : '' }}>{{ ucfirst($method) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">From</label>
                            <input type="date" name="filter_date_from" class="form-control" value="{{ request('filter_date_from') }}">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">To</label>
                            <input type="date" name="filter_date_to" class="form-control" value="{{ request('filter_date_to') }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Search</label>
                            <input type="text" name="search" class="form-control" placeholder="Invoice, name, phone..." value="{{ request('search') }}">
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary me-2">Filter</button>
                            <a href="{{ route('admin.orders.video-lectures') }}" class="btn btn-light">Reset</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th>Invoice</th>
                                    <th>Customer</th>
                                    <th>Items</th>
                                    <th>Total</th>
                                    <th>Payment</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($purchases as $purchase)
                                    @php
                                        $videoItems = collect($purchase->items ?? [])->filter(function ($item) {
                                            $type = $item['item_type'] ?? $item['type'] ?? '';
                                            return $type === 'video-lecture-version' || $type === 'video_lecture';
                                        });
                                    @endphp
                                    <tr>
                                        <td>{{ $purchase->invoice_number ?? ('#' . $purchase->id) }}</td>
                                        <td>
                                            <div class="fw-semibold">{{ $purchase->billing_name ?? $purchase->user?->name ?? 'N/A' }}</div>
                                            <div class="small text-muted">{{ $purchase->billing_phone ?? $purchase->user?->phone }}</div>
                                        </td>
                                        <td>
                                            @forelse($videoItems as $item)
                                                @php $meta = $item['metadata'] ?? []; @endphp
                                                <div class="small mb-1">
                                                    <strong>{{ $meta['video_lecture_title'] ?? ($item['item_title'] ?? $item['name'] ?? 'Video') }}</strong><br>
                                                    {{ $meta['subject_name'] ?? '' }}
                                                    @if(!empty($meta['version_type']))
                                                        · {{ ucfirst($meta['version_type']) }}
                                                    @endif
                                                    — ৳{{ number_format($item['price'] ?? 0, 2) }}
                                                </div>
                                            @empty
                                                <span class="text-muted">{{ $purchase->item_title }}</span>
                                            @endforelse
                                        </td>
                                        <td>৳{{ number_format($purchase->total, 2) }}</td>
                                        <td>{{ ucfirst($purchase->payment_method ?? 'N/A') }}</td>
                                        <td>
                                            <span class="badge
                                                @if($purchase->payment_status === 'completed') bg-success
                                                @elseif($purchase->payment_status === 'pending') bg-warning
                                                @else bg-secondary @endif">
                                                {{ ucfirst($purchase->payment_status) }}
                                            </span>
                                        </td>
                                        <td>{{ optional($purchase->purchased_at)->format('Y-m-d H:i') }}</td>
                                        <td>
                                            <a href="{{ route('admin.orders.show', $purchase->id) }}" class="btn btn-sm btn-info">
                                                <i class="ri-eye-line"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center text-muted">No video lecture orders found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-3">
                        {{ $purchases->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
