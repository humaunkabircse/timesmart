@extends('layouts.admin')

@section('title', 'SSLCommerz Payment Details')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">SSLCommerz Payment Details</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.sslcmz-payments.index') }}">SSLCommerz Payments</a></li>
                        <li class="breadcrumb-item active">Payment Details</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">Payment Information</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h5 class="mb-3">Transaction Details</h5>
                            <table class="table table-bordered">
                                <tr>
                                    <th width="40%">Transaction ID</th>
                                    <td><code>{{ $payment->transaction_id }}</code></td>
                                </tr>
                                <tr>
                                    <th>Validation ID</th>
                                    <td>{{ $payment->val_id ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Bank Transaction ID</th>
                                    <td>{{ $payment->bank_tran_id ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Amount</th>
                                    <td><strong>{{ $payment->currency }} {{ number_format($payment->amount, 2) }}</strong></td>
                                </tr>
                                <tr>
                                    <th>Status</th>
                                    <td>{!! $payment->status === 'success' ? '<span class="badge bg-success">Success</span>' : ($payment->status === 'failed' ? '<span class="badge bg-danger">Failed</span>' : ($payment->status === 'pending' ? '<span class="badge bg-warning">Pending</span>' : '<span class="badge bg-secondary">' . ucfirst($payment->status) . '</span>')) !!}</td>
                                </tr>
                                <tr>
                                    <th>SSLCommerz Status</th>
                                    <td>
                                        @if($payment->sslcmz_status === 'VALID' || $payment->sslcmz_status === 'VALIDATED')
                                            <span class="badge bg-success">{{ $payment->sslcmz_status }}</span>
                                        @elseif($payment->sslcmz_status === 'FAILED')
                                            <span class="badge bg-danger">{{ $payment->sslcmz_status }}</span>
                                        @else
                                            <span class="badge bg-info">{{ $payment->sslcmz_status ?? 'N/A' }}</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Transaction Date</th>
                                    <td>{{ $payment->tran_date ? $payment->tran_date->format('Y-m-d H:i:s') : 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Created At</th>
                                    <td>{{ $payment->created_at->format('Y-m-d H:i:s') }}</td>
                                </tr>
                            </table>
                        </div>

                        <div class="col-md-6">
                            <h5 class="mb-3">Payment Method Details</h5>
                            <table class="table table-bordered">
                                <tr>
                                    <th width="40%">Card Type</th>
                                    <td>{{ $payment->card_type ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Card Number</th>
                                    <td>{{ $payment->card_no ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Card Issuer</th>
                                    <td>{{ $payment->card_issuer ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Card Brand</th>
                                    <td>{{ $payment->card_brand ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Store Amount</th>
                                    <td>{{ $payment->store_amount ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Currency Type</th>
                                    <td>{{ $payment->currency_type ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Currency Amount</th>
                                    <td>{{ $payment->currency_amount ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Currency Rate</th>
                                    <td>{{ $payment->currency_rate ?? 'N/A' }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    @if($payment->purchase)
                    <div class="row mt-4">
                        <div class="col-12">
                            <h5 class="mb-3">Purchase Information</h5>
                            <table class="table table-bordered">
                                <tr>
                                    <th width="20%">Purchase ID</th>
                                    <td><a href="{{ route('admin.orders.show', $payment->purchase->id) }}">#{{ $payment->purchase->id }}</a></td>
                                </tr>
                                <tr>
                                    <th>Invoice Number</th>
                                    <td><code>{{ $payment->purchase->invoice_number }}</code></td>
                                </tr>
                                <tr>
                                    <th>Item Title</th>
                                    <td>{{ $payment->purchase->item_title }}</td>
                                </tr>
                                <tr>
                                    <th>Total Amount</th>
                                    <td><strong>৳{{ number_format($payment->purchase->total, 2) }}</strong></td>
                                </tr>
                                @if($payment->purchase->user)
                                <tr>
                                    <th>Customer</th>
                                    <td>
                                        {{ $payment->purchase->user->name }}<br>
                                        <small class="text-muted">{{ $payment->purchase->user->email }}</small><br>
                                        <small class="text-muted">{{ $payment->purchase->user->phone }}</small>
                                    </td>
                                </tr>
                                @endif
                            </table>
                        </div>
                    </div>
                    @endif

                    @if($payment->sslcmz_message)
                    <div class="row mt-4">
                        <div class="col-12">
                            <h5 class="mb-3">SSLCommerz Message</h5>
                            <div class="alert alert-info">
                                {{ $payment->sslcmz_message }}
                            </div>
                        </div>
                    </div>
                    @endif

                    @if($payment->error_message)
                    <div class="row mt-4">
                        <div class="col-12">
                            <h5 class="mb-3">Error Message</h5>
                            <div class="alert alert-danger">
                                {{ $payment->error_message }}
                            </div>
                        </div>
                    </div>
                    @endif

                    @if($payment->risk_level)
                    <div class="row mt-4">
                        <div class="col-12">
                            <h5 class="mb-3">Risk Assessment</h5>
                            <table class="table table-bordered">
                                <tr>
                                    <th width="20%">Risk Level</th>
                                    <td>{{ $payment->risk_level }}</td>
                                </tr>
                                <tr>
                                    <th>Risk Title</th>
                                    <td>{{ $payment->risk_title ?? 'N/A' }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    @endif

                    @if($payment->sslcmz_response)
                    <div class="row mt-4">
                        <div class="col-12">
                            <h5 class="mb-3">Full SSLCommerz Response</h5>
                            <div class="card bg-light">
                                <div class="card-body">
                                    <pre class="mb-0" style="max-height: 400px; overflow-y: auto;">{{ json_encode($payment->sslcmz_response, JSON_PRETTY_PRINT) }}</pre>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif

                    @if($payment->callback_data)
                    <div class="row mt-4">
                        <div class="col-12">
                            <h5 class="mb-3">Callback Data</h5>
                            <div class="card bg-light">
                                <div class="card-body">
                                    <pre class="mb-0" style="max-height: 400px; overflow-y: auto;">{{ json_encode($payment->callback_data, JSON_PRETTY_PRINT) }}</pre>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif

                    <div class="row mt-4">
                        <div class="col-12">
                            <a href="{{ route('admin.sslcmz-payments.index') }}" class="btn btn-secondary">
                                <i class="ri-arrow-left-line me-1"></i> Back to List
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

