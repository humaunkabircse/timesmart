<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admission Orders Report</title>
    <style>
        @font-face {
            font-family: 'solaimanlipi';
            src: url('{{ public_path('fonts/SolaimanLipi.ttf') }}') format('truetype');
            font-weight: normal;
            font-style: normal;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'solaimanlipi', Arial, sans-serif;
            font-size: 11px;
            color: #333;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #3bc0c3;
            padding-bottom: 15px;
        }

        .header h1 {
            color: #3bc0c3;
            font-size: 24px;
            margin-bottom: 5px;
        }

        .header p {
            color: #666;
            font-size: 12px;
        }

        .filters {
            margin-bottom: 15px;
            padding: 10px;
            background-color: #f8f9fa;
            border-radius: 5px;
        }

        .filters strong {
            color: #3bc0c3;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        thead {
            background-color: #3bc0c3;
            color: #fff;
        }

        th {
            padding: 10px 8px;
            text-align: left;
            font-weight: bold;
            border: 1px solid #2a9a9d;
        }

        td {
            padding: 8px;
            border: 1px solid #ddd;
        }

        tbody tr:nth-child(even) {
            background-color: #f8f9fa;
        }

        tbody tr:hover {
            background-color: #e9ecef;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .summary {
            margin-top: 20px;
            padding: 15px;
            background-color: #f8f9fa;
            border-radius: 5px;
            border-left: 4px solid #3bc0c3;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
        }

        .summary-row strong {
            color: #3bc0c3;
        }

        .footer {
            margin-top: 30px;
            text-align: center;
            color: #666;
            font-size: 10px;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
    </style>
</head>

<body>
    <div class="header">
        <h1>Admission Orders Report</h1>
        <p>Generated on: {{ date('F d, Y h:i A') }}</p>
    </div>

    @if(!empty($filters))
        <div class="filters">
            <strong>Applied Filters:</strong> {{ implode(' | ', $filters) }}
        </div>
    @endif

    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Invoice</th>
                <th>Customer Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Course</th>
                <th>Subject</th>
                <th class="text-right">Amount</th>
                <th>Admission Status</th>
                <th>Payment Status</th>
                <th>Order Method</th>
                <th>Order ID</th>
            </tr>
        </thead>
        <tbody>
            @forelse($enrollments as $enrollment)
                        <tr>
                            <td>{{ $enrollment->enrolled_at->format('Y-m-d') }}</td>
                            <td>{{ $enrollment->purchase ? $enrollment->purchase->invoice_number : 'N/A' }}</td>
                            <td>{{ $enrollment->user ? $enrollment->user->name : 'N/A' }}</td>
                            <td>{{ $enrollment->user ? $enrollment->user->email : 'N/A' }}</td>
                            <td>{{ $enrollment->user ? $enrollment->user->phone : 'N/A' }}</td>
                            <td>{{ $enrollment->course ? $enrollment->course->title : 'N/A' }}</td>
                            <td>
                                {{ $enrollment->enrollmentSubjects->map(function ($es) {
                    return $es->subject ? $es->subject->name : 'N/A';
                })->implode(', ') }}
                            </td>

                            <td class="text-right">৳{{ number_format((float) $enrollment->total_price, 2) }}</td>
                            <td>{{ ucfirst(str_replace('_', ' ', $enrollment->admission_status)) }}</td>
                            <td>{{ ucfirst(str_replace('_', ' ', $enrollment->payment_status)) }}</td>
                            <td>{{ $enrollment->purchase ? $enrollment->purchase->order_method : 'N/A' }}</td>
                            <td>{{ $enrollment->purchase ? $enrollment->purchase->export_order_id : '' }}</td>
                        </tr>
            @empty
                <tr>
                    <td colspan="12" class="text-center">No admission orders found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="summary">
        <div class="summary-row">
            <span><strong>Total Orders:</strong></span>
            <span><strong>{{ $total }}</strong></span>
        </div>
        <div class="summary-row">
            <span><strong>Total Received:</strong></span>
            <span><strong>{{ number_format((float) $receivedAmount, 2) }}</strong></span>
        </div>
        <div class="summary-row">
            <span><strong>Courier Charges:</strong></span>
            <span><strong>{{ number_format((float) $courierAmount, 2) }}</strong></span>
        </div>
        <div class="summary-row">
            <span><strong>Discount Amount:</strong></span>
            <span><strong>{{ number_format((float) $discountAmount, 2) }}</strong></span>
        </div>
        <div class="summary-row">
            <span><strong>Net Received:</strong></span>
            <span><strong>{{ number_format((float) $orderAmount, 2) }}</strong></span>
        </div>
    </div>

    <div class="footer">
        <p>This is a computer-generated report. No signature required.</p>
    </div>
</body>

</html>