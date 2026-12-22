@extends('layouts.admin')

@section('title', 'Admission Order Details')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Admission Order Details</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                        <li class="breadcrumb-item">
                            <a href="{{ route('admin.orders.admissions') }}">Admission Orders</a>
                        </li>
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
                    <h5 class="card-title mb-0">Order Information</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <tbody>
                                <tr>
                                    <th width="200px">Invoice Number</th>
                                    <td><strong>{{ $order->purchase ? $order->purchase->invoice_number : 'N/A' }}</strong></td>
                                </tr>
                                <tr>
                                    <th>Enrollment Date</th>
                                    <td>{{ $order->enrolled_at->format('F d, Y h:i A') }}</td>
                                </tr>
                                <tr>
                                    <th>Order Type</th>
                                    <td><span class="badge bg-success">Admission</span></td>
                                </tr>
                                <tr>
                                    <th>Course</th>
                                    <td>{{ $order->course ? $order->course->title : 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Batch</th>
                                    <td>{{ $order->batch ? $order->batch->name : 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Admission Status</th>
                                    <td>
                                        @if($order->admission_status === 'active')
                                            <span class="badge bg-success">Active</span>
                                        @elseif($order->admission_status === 'payment_pending')
                                            <span class="badge bg-warning">Payment Pending</span>
                                        @elseif($order->admission_status === 'payment_incomplete')
                                            <span class="badge bg-danger">Payment Incomplete</span>
                                        @else
                                            <span class="badge bg-secondary">{{ ucfirst(str_replace('_', ' ', $order->admission_status)) }}</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Payment Method</th>
                                    <td>{{ $order->purchase ? ($order->purchase->payment_method ?? 'N/A') : 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Payment Status</th>
                                    <td>
                                        @if($order->payment_status == 'completed')
                                            <span class="badge bg-success">Completed</span>
                                        @elseif($order->payment_status == 'pending')
                                            <span class="badge bg-warning">Pending</span>
                                        @elseif($order->payment_status == 'failed' || $order->payment_status == 'incomplete')
                                            <span class="badge bg-danger">{{ ucfirst($order->payment_status) }}</span>
                                        @else
                                            <span class="badge bg-secondary">{{ ucfirst($order->payment_status) }}</span>
                                        @endif
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    @if($order->enrollmentSubjects && count($order->enrollmentSubjects) > 0)
                    <div class="mt-4">
                        <h5 class="mb-3">Admission Subjects</h5>
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Subject Name</th>
                                        <th>Subject Price</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($order->enrollmentSubjects as $enrollmentSubject)
                                    <tr>
                                        <td>{{ $enrollmentSubject->subject->name ?? 'N/A' }}</td>
                                        <td><strong>৳{{ number_format($enrollmentSubject->subject->price ?? 0, 2) }}</strong></td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Customer Information</h5>
                </div>
                <div class="card-body">
                    @if($order->user)
                        <table class="table table-borderless">
                            <tbody>
                                <tr>
                                    <th>Name</th>
                                    <td>{{ $order->user->name }}</td>
                                </tr>
                                <tr>
                                    <th>Email</th>
                                    <td>{{ $order->user->email }}</td>
                                </tr>
                                <tr>
                                    <th>Phone</th>
                                    <td>{{ $order->user->phone ?? 'N/A' }}</td>
                                </tr>
                            </tbody>
                        </table>
                        <a href="{{ route('admin.users.edit', $order->user->id) }}" class="btn btn-sm btn-primary">
                            <i class="ri-user-line me-1"></i> View Customer Profile
                        </a>
                    @else
                        <p class="text-muted">Customer information not available</p>
                    @endif
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-header">
                    <h5 class="card-title mb-0">Payment Summary</h5>
                </div>
                <div class="card-body">
                    @php
                        // Calculate total subject price (only subject prices, excluding books)
                        $subjectPriceTotal = 0;
                        if ($order->enrollmentSubjects && count($order->enrollmentSubjects) > 0) {
                            foreach ($order->enrollmentSubjects as $enrollmentSubject) {
                                $subjectPriceTotal += (float) ($enrollmentSubject->subject->price ?? 0);
                            }
                        }
                        
                        // Calculate payment processing fee based on subject price total only
                        $processingFeePercent = \App\Models\SiteSetting::getValue('payment_processing_fee_percent');
                        $processingFeePercent = $processingFeePercent !== null ? (float) $processingFeePercent : null;
                        $paymentProcessingFee = 0;
                        if ($processingFeePercent !== null && $processingFeePercent > 0 && $subjectPriceTotal > 0) {
                            $paymentProcessingFee = round(($subjectPriceTotal * $processingFeePercent) / 100, 0);
                        }
                        
                        $totalAmount = $subjectPriceTotal + $paymentProcessingFee;
                    @endphp
                    <table class="table table-borderless">
                        <tbody>
                            <tr>
                                <th>Subject Price Total</th>
                                <td class="text-end">৳{{ number_format($subjectPriceTotal, 2) }}</td>
                            </tr>
                            @if($paymentProcessingFee > 0)
                            <tr>
                                <th>Payment Processing Fee</th>
                                <td class="text-end">৳{{ number_format($paymentProcessingFee, 2) }}</td>
                            </tr>
                            @endif
                            <tr class="border-top">
                                <th><strong>Total</strong></th>
                                <td class="text-end"><strong>৳{{ number_format($totalAmount, 2) }}</strong></td>
                            </tr>
                            <tr class="border-top">
                                <th>Payment Status</th>
                                <td class="text-end">
                                    @if($order->payment_status == 'completed')
                                        <span class="badge bg-success">Completed</span>
                                    @elseif($order->payment_status == 'pending')
                                        <span class="badge bg-warning">Pending</span>
                                    @elseif($order->payment_status == 'failed' || $order->payment_status == 'incomplete')
                                        <span class="badge bg-danger">{{ ucfirst($order->payment_status) }}</span>
                                    @else
                                        <span class="badge bg-secondary">{{ ucfirst($order->payment_status ?? 'N/A') }}</span>
                                    @endif
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-3">
        <div class="col-12">
            <a href="{{ route('admin.orders.admissions') }}" class="btn btn-secondary">
                <i class="ri-arrow-left-line me-1"></i> Back to Admission Orders
            </a>
        </div>
    </div>
</div>
@endsection
