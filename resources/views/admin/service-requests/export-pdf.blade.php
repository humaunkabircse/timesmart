<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Service Requests Export</title>
    <style>
        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 10px;
            margin: 0;
            padding: 10px;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }
        .header h1 {
            margin: 0;
            font-size: 18px;
            color: #333;
        }
        .header p {
            margin: 5px 0;
            font-size: 11px;
            color: #666;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 6px;
            text-align: left;
        }
        th {
            background-color: #4472C4;
            color: white;
            font-weight: bold;
            font-size: 9px;
        }
        td {
            font-size: 8px;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .text-center {
            text-align: center;
        }
        .text-right {
            text-align: right;
        }
        .badge {
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 7px;
            display: inline-block;
        }
        .badge-success {
            background-color: #28a745;
            color: white;
        }
        .badge-warning {
            background-color: #ffc107;
            color: #333;
        }
        .badge-danger {
            background-color: #dc3545;
            color: white;
        }
        .badge-info {
            background-color: #17a2b8;
            color: white;
        }
        .badge-secondary {
            background-color: #6c757d;
            color: white;
        }
        .summary {
            margin-top: 15px;
            padding: 10px;
            background-color: #f0f0f0;
            border-radius: 5px;
        }
        .summary p {
            margin: 3px 0;
            font-size: 9px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Service Requests Report</h1>
        <p>Generated on: {{ now()->format('F d, Y h:i A') }}</p>
        <p>Total Records: {{ $requests->count() }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Request #</th>
                <th>Service</th>
                <th>Customer</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Amount</th>
                <th>Payment Status</th>
                <th>Status</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            @forelse($requests as $request)
                <tr>
                    <td>{{ $request->request_number }}</td>
                    <td>{{ $request->service->name ?? 'N/A' }}</td>
                    <td>{{ $request->purchase->billing_name ?? ($request->user->name ?? 'N/A') }}</td>
                    <td>{{ $request->purchase->billing_email ?? ($request->user->email ?? 'N/A') }}</td>
                    <td>{{ $request->purchase->billing_phone ?? ($request->user->phone ?? 'N/A') }}</td>
                    <td class="text-right">৳{{ number_format($request->purchase->total ?? 0, 2) }}</td>
                    <td class="text-center">
                        @php
                            $paymentStatus = $request->purchase->payment_status ?? 'pending';
                            $paymentBadgeClass = $paymentStatus === 'completed' ? 'badge-success' : ($paymentStatus === 'pending' ? 'badge-warning' : 'badge-danger');
                        @endphp
                        <span class="badge {{ $paymentBadgeClass }}">{{ ucfirst($paymentStatus) }}</span>
                    </td>
                    <td class="text-center">
                        @php
                            $status = $request->status ?? 'pending';
                            $statusBadgeClass = $status === 'completed' ? 'badge-success' : ($status === 'in_progress' ? 'badge-info' : ($status === 'cancelled' ? 'badge-danger' : 'badge-secondary'));
                        @endphp
                        <span class="badge {{ $statusBadgeClass }}">{{ ucfirst(str_replace('_', ' ', $status)) }}</span>
                    </td>
                    <td>{{ $request->created_at->format('M d, Y') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="text-center">No service requests found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    @if($requests->count() > 0)
        <div class="summary">
            <p><strong>Summary:</strong></p>
            <p>Total Amount: ৳{{ number_format($requests->sum(function($r) { return $r->purchase->total ?? 0; }), 2) }}</p>
            <p>Completed Payments: {{ $requests->filter(function($r) { return ($r->purchase->payment_status ?? '') === 'completed'; })->count() }}</p>
            <p>Pending Payments: {{ $requests->filter(function($r) { return ($r->purchase->payment_status ?? '') === 'pending'; })->count() }}</p>
        </div>
    @endif
</body>
</html>

