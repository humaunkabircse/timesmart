@extends('layouts.admin')

@section('title', 'Unsuccessful Order Details')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Unsuccessful Order Details</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                        <li class="breadcrumb-item">
                            <a href="{{ route('admin.orders.unsuccessful') }}">Unsuccessful Orders</a>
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
                                @if($orderType === 'enrollment')
                                    <tr>
                                        <th width="200px">Invoice Number</th>
                                        <td><strong>{{ $purchase ? $purchase->invoice_number : 'N/A' }}</strong></td>
                                    </tr>
                                    <tr>
                                        <th>Enrollment Date</th>
                                        <td>{{ $order->enrolled_at->format('F d, Y h:i A') }}</td>
                                    </tr>
                                    <tr>
                                        <th>Order Type</th>
                                        <td><span class="badge bg-primary">Course</span></td>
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
                                        <th>Payment Method</th>
                                        <td>
                                            @if($purchase)
                                                @if($purchase->payment_method === 'sslcommerz')
                                                    <span class="badge bg-info">SSLCommerz</span>
                                                @elseif($purchase->payment_method === 'card')
                                                    <span class="badge bg-info">Card</span>
                                                @else
                                                    <span class="badge bg-secondary">{{ ucfirst($purchase->payment_method) }}</span>
                                                @endif
                                            @else
                                                <span class="badge bg-secondary">N/A</span>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Payment Status</th>
                                        <td><span class="badge bg-warning">Pending</span></td>
                                    </tr>
                                @else
                                    <tr>
                                        <th width="200px">Invoice Number</th>
                                        <td><strong>{{ $order->invoice_number }}</strong></td>
                                    </tr>
                                    <tr>
                                        <th>Order Date</th>
                                        <td>{{ $order->purchased_at->format('F d, Y h:i A') }}</td>
                                    </tr>
                                    <tr>
                                        <th>Order Type</th>
                                        <td>
                                            @if($subjectsWithBooks->count() > 0)
                                                <span class="badge bg-primary">Course</span>
                                                @if($order->enrollments->first() && $order->enrollments->first()->batch)
                                                    <br><small class="text-muted">Batch: {{ $order->enrollments->first()->batch->name }}</small>
                                                @endif
                                            @else
                                                <span class="badge bg-info">Handnote</span>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Payment Method</th>
                                        <td>
                                            @if($order->payment_method === 'sslcommerz')
                                                <span class="badge bg-info">SSLCommerz</span>
                                            @elseif($order->payment_method === 'card')
                                                <span class="badge bg-info">Card</span>
                                            @else
                                                <span class="badge bg-secondary">{{ ucfirst($order->payment_method) }}</span>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Payment Status</th>
                                        <td><span class="badge bg-warning">Pending</span></td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>

                    {{-- Show Subjects and Books (from items JSON) --}}
                    @if($subjectsWithBooks->count() > 0)
                    <div class="mt-4">
                        <h5 class="mb-3">Selected Subjects and Books</h5>
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Subject Name</th>
                                        <th>Subject Price</th>
                                        <th>Book Version</th>
                                        <th>Book Price</th>
                                        <th>Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($subjectsWithBooks as $subjectBook)
                                        <tr>
                                            <td><strong>{{ $subjectBook['subject_name'] }}</strong></td>
                                            <td>৳{{ number_format($subjectBook['subject_price'], 2) }}</td>
                                            <td>
                                                @if($subjectBook['book_version'] && strtolower(trim($subjectBook['book_version'])) !== 'no book')
                                                    <span class="badge bg-info">
                                                        {{ ucfirst(str_replace(['_', '-'], ' ', $subjectBook['book_version'])) }}
                                                    </span>
                                                    @if(isset($subjectBook['book_type']) && $subjectBook['book_type'])
                                                        <span class="badge bg-success ms-1">
                                                            {{ ucfirst(str_replace('_', ' ', $subjectBook['book_type'])) }}
                                                        </span>
                                                    @endif
                                                @else
                                                    <span class="text-muted">No Book</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($subjectBook['book_version'] && strtolower(trim($subjectBook['book_version'])) !== 'no book' && $subjectBook['book_price'] > 0)
                                                    ৳{{ number_format($subjectBook['book_price'], 2) }}
                                                @elseif($subjectBook['book_version'] && strtolower(trim($subjectBook['book_version'])) !== 'no book' && $subjectBook['book_price'] == 0)
                                                    <span class="text-muted">Free</span>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td><strong>৳{{ number_format($subjectBook['total_price'], 2) }}</strong></td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th colspan="4" class="text-end">Grand Total:</th>
                                        <th>
                                            @if($orderType === 'enrollment')
                                                ৳{{ number_format($purchase->total ?? 0, 2) }}
                                            @else
                                                ৳{{ number_format($order->total ?? 0, 2) }}
                                            @endif
                                        </th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                    @endif

                    {{-- Show Handnote Items --}}
                    @if($handnoteItems->count() > 0)
                    <div class="mt-4">
                        <h5 class="mb-3">Handnote Items</h5>
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Handnote Name</th>
                                        <th>Book Version</th>
                                        <th>Book Type</th>
                                        <th>Price</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($handnoteItems as $handnote)
                                        <tr>
                                            <td><strong>{{ $handnote['handnote_name'] }}</strong></td>
                                            <td>
                                                @if($handnote['book_version'])
                                                    <span class="badge bg-info">
                                                        {{ ucfirst(str_replace(['_', '-'], ' ', $handnote['book_version'])) }}
                                                    </span>
                                                @else
                                                    <span class="text-muted">N/A</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($handnote['book_type'])
                                                    <span class="badge bg-success">
                                                        {{ ucfirst(str_replace('_', ' ', $handnote['book_type'])) }}
                                                    </span>
                                                @else
                                                    <span class="text-muted">N/A</span>
                                                @endif
                                            </td>
                                            <td><strong>৳{{ number_format($handnote['book_price'], 2) }}</strong></td>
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
                    @if($orderType === 'enrollment')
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
                        @endif
                    @else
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
                        @elseif($order->billing_name)
                            <table class="table table-borderless">
                                <tbody>
                                    <tr>
                                        <th>Name</th>
                                        <td>{{ $order->billing_name }}</td>
                                    </tr>
                                    <tr>
                                        <th>Email</th>
                                        <td>{{ $order->billing_email ?? 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Phone</th>
                                        <td>{{ $order->billing_phone ?? 'N/A' }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        @endif
                    @endif
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-header">
                    <h5 class="card-title mb-0">Payment Summary</h5>
                </div>
                <div class="card-body">
                    @php
                        $purchaseForPayment = $orderType === 'enrollment' ? $purchase : $order;
                    @endphp
                    <table class="table table-borderless">
                        <tbody>
                            <tr>
                                <th>Subtotal</th>
                                <td class="text-end">৳{{ number_format($purchaseForPayment->subtotal ?? 0, 2) }}</td>
                            </tr>
                            @if($purchaseForPayment->discount > 0)
                            <tr>
                                <th>Discount</th>
                                <td class="text-end">-৳{{ number_format($purchaseForPayment->discount, 2) }}</td>
                            </tr>
                            @endif
                            @if($purchaseForPayment->tax > 0)
                            <tr>
                                <th>Tax</th>
                                <td class="text-end">৳{{ number_format($purchaseForPayment->tax, 2) }}</td>
                            </tr>
                            @endif
                            @if($purchaseForPayment->payment_processing_fee > 0)
                            <tr>
                                <th>Payment Processing Fee</th>
                                <td class="text-end">৳{{ number_format($purchaseForPayment->payment_processing_fee, 2) }}</td>
                            </tr>
                            @endif
                            @if($purchaseForPayment->courier_charge > 0)
                            <tr>
                                <th>Courier Charge</th>
                                <td class="text-end">৳{{ number_format($purchaseForPayment->courier_charge, 2) }}</td>
                            </tr>
                            @endif
                            <tr class="border-top">
                                <th><strong>Total Amount</strong></th>
                                <td class="text-end"><strong>৳{{ number_format($purchaseForPayment->total ?? 0, 2) }}</strong></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-header">
                    <h5 class="card-title mb-0">Actions</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('admin.orders.unsuccessful') }}" class="btn btn-secondary">
                            <i class="ri-arrow-left-line me-1"></i> Back to Unsuccessful Orders
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
