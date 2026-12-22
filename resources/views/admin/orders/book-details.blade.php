@extends('layouts.admin')

@section('title', 'Book Order Details')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Book Order Details</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                        <li class="breadcrumb-item">
                            <a href="{{ route('admin.orders.books') }}">Book Orders</a>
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
                                    <td><strong>{{ $order->invoice_number }}</strong></td>
                                </tr>
                                <tr>
                                    <th>Order Date</th>
                                    <td>{{ $order->purchased_at->format('F d, Y h:i A') }}</td>
                                </tr>
                                <tr>
                                    <th>Order Type</th>
                                    <td><span class="badge bg-info">Book Order</span></td>
                                </tr>
                                <tr>
                                    <th>Payment Method</th>
                                    <td>
                                        @if($order->payment_method === 'cod')
                                            <span class="badge bg-warning">Cash on Delivery</span>
                                        @elseif($order->payment_method === 'split')
                                            <span class="badge bg-warning">Split Payment (COD)</span>
                                        @elseif(in_array($order->payment_method, ['sslcommerz', 'card', 'bank_transfer']))
                                            <span class="badge bg-info">Online Payment</span>
                                        @else
                                            {{ ucfirst($order->payment_method ?? 'N/A') }}
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Payment Status</th>
                                    <td>
                                        @php
                                            // For split payments with COD books, show pending for books
                                            $isSplitPayment = $order->payment_method === 'split';
                                            $hasCodBooks = false;
                                            
                                            if ($isSplitPayment) {
                                                foreach($order->purchaseItems as $purchaseItem) {
                                                    if ($purchaseItem->book && $purchaseItem->book->isCod()) {
                                                        $hasCodBooks = true;
                                                        break;
                                                    }
                                                }
                                            }
                                            
                                            $displayPaymentStatus = $order->payment_status;
                                            if ($isSplitPayment && $hasCodBooks) {
                                                $displayPaymentStatus = 'pending';
                                            }
                                        @endphp
                                        @if($displayPaymentStatus === 'completed')
                                            <span class="badge bg-success">Completed</span>
                                        @elseif($displayPaymentStatus === 'pending')
                                            <span class="badge bg-warning">Pending</span>
                                        @elseif($displayPaymentStatus === 'failed')
                                            <span class="badge bg-danger">Failed</span>
                                        @else
                                            <span class="badge bg-secondary">{{ ucfirst($displayPaymentStatus ?? 'N/A') }}</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Order Status</th>
                                    <td>
                                        @if($order->status === 'completed')
                                            <span class="badge bg-success">Completed</span>
                                        @elseif($order->status === 'processing')
                                            <span class="badge bg-info">Processing</span>
                                        @elseif($order->status === 'shipped')
                                            <span class="badge bg-primary">Shipped</span>
                                        @elseif($order->status === 'pending')
                                            <span class="badge bg-warning">Pending</span>
                                        @elseif($order->status === 'cancelled')
                                            <span class="badge bg-danger">Cancelled</span>
                                        @else
                                            <span class="badge bg-secondary">{{ ucfirst($order->status ?? 'Pending') }}</span>
                                        @endif
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    @php
                        // Filter purchase items to only show items with books
                        $bookItems = $order->purchaseItems->filter(function($item) {
                            return $item->book && $item->book->hasPrice();
                        });
                    @endphp

                    @if($bookItems->count() > 0)
                    <div class="mt-4">
                        <h5 class="mb-3">Book Items</h5>
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Book Name</th>
                                        <th>Type</th>
                                        <th>Book Version</th>
                                        <th>Quantity</th>
                                        <th>Price</th>
                                        <th>Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($bookItems as $purchaseItem)
                                    <tr>
                                        <td>{{ $purchaseItem->item_title ?? 'N/A' }}</td>
                                        <td>
                                            @if($purchaseItem->isHandnote())
                                                <span class="badge bg-info">Handnote</span>
                                            @elseif($purchaseItem->isCourseSubject())
                                                <span class="badge bg-primary">Course Subject Book</span>
                                            @else
                                                <span class="badge bg-secondary">{{ ucfirst(str_replace('_', ' ', $purchaseItem->item_type)) }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($purchaseItem->book)
                                                <span class="badge bg-info">
                                                    {{ ucfirst(str_replace('_', ' ', $purchaseItem->book->book_version)) }}
                                                </span>
                                                @if($purchaseItem->book->isPrintCopy())
                                                    <span class="badge bg-success ms-1">Print Copy</span>
                                                @elseif($purchaseItem->book->isSoftCopy())
                                                    <span class="badge bg-warning ms-1">Soft Copy</span>
                                                @endif
                                            @else
                                                <span class="text-muted">N/A</span>
                                            @endif
                                        </td>
                                        <td>{{ $purchaseItem->quantity }}</td>
                                        <td>৳{{ number_format($purchaseItem->book->book_price ?? 0, 2) }}</td>
                                        <td><strong>৳{{ number_format(($purchaseItem->book->book_price ?? 0) * $purchaseItem->quantity, 2) }}</strong></td>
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
                        <table class="table table-borderless">
                            <tbody>
                                <tr>
                                    <th>Name</th>
                                    <td>{{ $order->billing_name ?? 'N/A' }}</td>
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
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-header">
                    <h5 class="card-title mb-0">Payment Summary</h5>
                </div>
                <div class="card-body">
                    @php
                        $isSplitPayment = $order->payment_method === 'split';
                        $isOnlinePayment = in_array($order->payment_method, ['sslcommerz', 'card', 'bank_transfer']);
                        
                        // Calculate book total (only books, excluding subjects)
                        $bookTotal = 0;
                        $hasCodBooks = false;
                        
                        foreach($order->purchaseItems as $purchaseItem) {
                            if ($purchaseItem->book && $purchaseItem->book->hasPrice()) {
                                $bookPrice = (float) $purchaseItem->book->book_price;
                                $quantity = (int) $purchaseItem->quantity;
                                $bookTotal += $bookPrice * $quantity;
                                
                                if ($purchaseItem->book->isCod()) {
                                    $hasCodBooks = true;
                                }
                            }
                        }
                        
                        // For split payments, courier charge applies to books
                        $courierCharge = 0;
                        if ($isSplitPayment) {
                            $courierCharge = (float) $order->courier_charge;
                        } elseif ($order->payment_method === 'cod') {
                            $courierCharge = (float) $order->courier_charge;
                        }
                        
                        // Calculate payment processing fee for online payments
                        $paymentProcessingFee = 0;
                        if ($isOnlinePayment && $bookTotal > 0) {
                            $processingFeePercent = \App\Models\SiteSetting::getValue('payment_processing_fee_percent');
                            $processingFeePercent = $processingFeePercent !== null ? (float) $processingFeePercent : null;
                            if ($processingFeePercent !== null && $processingFeePercent > 0) {
                                $paymentProcessingFee = round(($bookTotal * $processingFeePercent) / 100, 0);
                            }
                        }
                        
                        $totalAmount = $bookTotal + $courierCharge + $paymentProcessingFee;
                        
                        // Payment status for books
                        $bookPaymentStatus = $order->payment_status;
                        if ($isSplitPayment && $hasCodBooks) {
                            $bookPaymentStatus = 'pending'; // Books are COD, not yet paid
                        }
                    @endphp
                    <table class="table table-borderless">
                        <tbody>
                            <tr>
                                <th>Book Total</th>
                                <td class="text-end">৳{{ number_format($bookTotal, 2) }}</td>
                            </tr>
                            @if($courierCharge > 0)
                            <tr>
                                <th>Courier Charge</th>
                                <td class="text-end">৳{{ number_format($courierCharge, 2) }}</td>
                            </tr>
                            @endif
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
                            @if($isSplitPayment)
                            <tr>
                                <td colspan="2" class="text-muted small">
                                    <i class="ri-information-line me-1"></i>
                                    This is a split payment. Subject prices were paid online. This amount is for books (COD).
                                </td>
                            </tr>
                            @endif
                            <tr class="border-top">
                                <th>Payment Status</th>
                                <td class="text-end">
                                    @if($bookPaymentStatus === 'completed')
                                        <span class="badge bg-success">Completed</span>
                                    @elseif($bookPaymentStatus === 'pending')
                                        <span class="badge bg-warning">Pending</span>
                                    @elseif($bookPaymentStatus === 'failed')
                                        <span class="badge bg-danger">Failed</span>
                                    @else
                                        <span class="badge bg-secondary">{{ ucfirst($bookPaymentStatus ?? 'N/A') }}</span>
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
            <a href="{{ route('admin.orders.books') }}" class="btn btn-secondary">
                <i class="ri-arrow-left-line me-1"></i> Back to Book Orders
            </a>
        </div>
    </div>
</div>
@endsection
