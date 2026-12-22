@extends('layouts.admin')

@section('title', 'User Details')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">User Details</h4>
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.users.students') }}">Students</a></li>
                            <li class="breadcrumb-item active">Details</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- User Information -->
            <div class="col-xl-4">
                <div class="card overflow-hidden">
                    <div class="card-body pt-0 mt-4">
                        <div class="text-center">
                            <div class="avatar-lg mx-auto mb-4">
                                <div class="avatar-title bg-primary-subtle text-primary rounded-circle display-4">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                            </div>
                            <h5 class="font-size-16 mb-1">{{ $user->name }}</h5>
                            <p class="text-muted mb-0">{{ ucfirst($user->role) }}</p>
                        </div>
                        <div class="mt-4">
                            <table class="table table-borderless mb-0">
                                <tbody>
                                    <tr>
                                        <th scope="row" style="width: 100px;">Email :</th>
                                        <td>{{ $user->email ?? 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Phone :</th>
                                        <td>{{ $user->phone ?? 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Status :</th>
                                        <td>
                                            @if($user->status == 'active')
                                                <span class="badge bg-success">Active</span>
                                            @else
                                                <span class="badge bg-danger">Inactive</span>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Joined :</th>
                                        <td>{{ $user->created_at->format('d M, Y h:i A') }}</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">DOB :</th>
                                        <td>{{ $user->dob ? $user->dob->format('d M, Y') : 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Profession :</th>
                                        <td>{{ $user->profession ?? 'N/A' }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Purchase History -->
            {{-- <div class="col-xl-8">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title mb-0">Purchase History</h4>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Invoice #</th>
                                        <th>Item</th>
                                        <th>Total</th>
                                        <th>Payment Status</th>
                                        <th>Status</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($purchases as $purchase)
                                        <tr>
                                            <td>#{{ $purchase->invoice_number }}</td>
                                            <td>
                                                @if($purchase->item_type == 'course')
                                                    <span class="badge bg-info">Course</span>
                                                @elseif($purchase->item_type == 'book')
                                                    <span class="badge bg-warning">Book</span>
                                                @else
                                                    <span class="badge bg-secondary">{{ $purchase->item_type }}</span>
                                                @endif
                                                {{ $purchase->item_title }}
                                            </td>
                                            <td>{{ number_format($purchase->total, 2) }}</td>
                                            <td>
                                                @if($purchase->payment_status == 'paid')
                                                    <span class="badge bg-success">Paid</span>
                                                @elseif($purchase->payment_status == 'pending')
                                                    <span class="badge bg-warning">Pending</span>
                                                @else
                                                    <span class="badge bg-success">{{ ucfirst($purchase->payment_status) }}</span>
                                                @endif
                                            </td>
                                            <td>
                                                <span class="badge bg-secondary">{{ ucfirst($purchase->status) }}</span>
                                            </td>
                                            <td>{{ $purchase->purchased_at ? $purchase->purchased_at->format('d M, Y h:i A') : 'N/A' }}
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center">No purchases found.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div> --}}
        </div>
    </div>
@endsection