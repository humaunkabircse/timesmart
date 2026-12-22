<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Orders Report</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'SolaimanLipi', Arial, sans-serif;
            font-size: 9px;
            color: #333;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #4472C4;
            padding-bottom: 15px;
        }

        .header h1 {
            color: #4472C4;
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
            color: #4472C4;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        thead {
            background-color: #4472C4;
            color: #fff;
        }

        th {
            padding: 6px 4px;
            text-align: left;
            font-weight: bold;
            font-size: 8px;
            border: 1px solid #2a5a9d;
        }

        td {
            padding: 5px 4px;
            font-size: 8px;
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
            border-left: 4px solid #4472C4;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
        }

        .summary-row strong {
            color: #4472C4;
        }

        .footer {
            margin-top: 30px;
            text-align: center;
            color: #666;
            font-size: 10px;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }

        .badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 10px;
            font-weight: bold;
        }

        .badge-info {
            background-color: #17a2b8;
            color: #fff;
        }

        .badge-primary {
            background-color: #007bff;
            color: #fff;
        }

        .badge-warning {
            background-color: #ffc107;
            color: #000;
        }

        .badge-secondary {
            background-color: #6c757d;
            color: #fff;
        }
    </style>
</head>

<body>
    <div class="header">
        <h1>Book Orders Report</h1>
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
                <th>Phone</th>
                <th>Order Type</th>
                <th>Item Title</th>
                <th class="text-right">Subtotal</th>
                <th class="text-right">Discount</th>
                <th class="text-right">Total</th>
                <th>Payment Type</th>
                <th>Payment Status</th>
                <th>Order Status</th>
                <th>Shipping Status</th>
                <th>Order Method</th>
                <th>Order ID</th>
            </tr>
        </thead>
        <tbody>
            @forelse($purchases as $purchase)
                @php
                    $user = $purchase->user;

                    $orderType = 'Unknown';
                    $orderTypeClass = 'badge-secondary';
                    $hasHandnote = false;
                    $hasCourseBooks = false;
                    $handnoteCopyTypes = [];
                    $bookItems = [];

                    foreach ($purchase->purchaseItems as $purchaseItem) {
                        // Direct book (handnote / legacy course_subject)
                        if ($purchaseItem->book && $purchaseItem->book->hasPrice()) {
                            if ($purchaseItem->isHandnote()) {
                                $hasHandnote = true;

                                $bookTypeLabel = null;
                                if ($purchaseItem->book->isPrintCopy()) {
                                    $bookTypeLabel = 'Print Copy';
                                } elseif ($purchaseItem->book->isSoftCopy()) {
                                    $bookTypeLabel = 'Soft Copy';
                                }
                                if ($bookTypeLabel) {
                                    $handnoteCopyTypes[$bookTypeLabel] = true;
                                }

                                $qty = $purchaseItem->quantity ?? 1;
                                $parts = array_filter([
                                    $bookTypeLabel,
                                    $qty > 1 ? '× ' . $qty : null,
                                ]);
                                $suffix = !empty($parts) ? ' (' . implode(' ', $parts) . ')' : '';
                                $bookItems[] = $purchaseItem->item_title . $suffix;
                            } elseif ($purchaseItem->isCourseSubject()) {
                                $hasCourseBooks = true;
                                $bookItems[] = $purchaseItem->item_title
                                    . ' (' . $purchaseItem->book->book_version . ')';
                            }
                        }

                        // New structure: course_book children of course_subject
                        if ($purchaseItem->item_type === 'course_subject' && $purchaseItem->relationLoaded('children')) {
                            foreach ($purchaseItem->children as $child) {
                                if ($child->item_type === 'course_book' && $child->book && $child->book->hasPrice()) {
                                    $hasCourseBooks = true;
                                    $bookItems[] = $child->item_title;
                                }
                            }
                        }
                    }

                    if ($hasHandnote && $hasCourseBooks) {
                        $orderType = 'Mixed';
                        $orderTypeClass = 'badge-warning';
                    } elseif ($hasCourseBooks) {
                        $orderType = 'Course Book';
                        $orderTypeClass = 'badge-primary';
                    } elseif ($hasHandnote) {
                        $orderType = 'Handnote';
                        $orderTypeClass = 'badge-info';
                        if (!empty($handnoteCopyTypes)) {
                            $orderType .= ' (' . implode(', ', array_keys($handnoteCopyTypes)) . ')';
                        }
                    }

                    $itemTitle = !empty($bookItems)
                        ? implode(', ', $bookItems)
                        : ($purchase->item_title ?? 'N/A');

                    // Determine shipping status
                    $shippingStatus = 'N/A';
                    if ($purchase->shipping_status) {
                        $shippingStatus = ucfirst($purchase->shipping_status);
                    } else {
                        foreach ($purchase->purchaseItems as $purchaseItem) {
                            if ($purchaseItem->book && $purchaseItem->book->isSoftCopy()) {
                                $shippingStatus = 'Soft Copy';
                                break;
                            }
                            if ($purchaseItem->item_type === 'course_subject' && $purchaseItem->relationLoaded('children')) {
                                foreach ($purchaseItem->children as $child) {
                                    if ($child->book && $child->book->isSoftCopy()) {
                                        $shippingStatus = 'Soft Copy';
                                        break 2;
                                    }
                                }
                            }
                        }
                    }
                @endphp
                <tr>
                    <td>{{ $purchase->purchased_at->format('Y-m-d') }}</td>
                    <td>{{ $purchase->invoice_number }}</td>
                    <td>{{ $user ? $user->name : ($purchase->billing_name ?? 'N/A') }}</td>
                    <td>{{ $user ? $user->phone : ($purchase->billing_phone ?? 'N/A') }}</td>
                    <td><span class="badge {{ $orderTypeClass }}">{{ $orderType }}</span></td>
                    <td>{{ $itemTitle }}</td>
                    <td class="text-right">৳{{ number_format($purchase->books_subtotal, 2) }}</td>
                    <td class="text-right">৳{{ number_format((float) $purchase->discount, 2) }}</td>
                    <td class="text-right">৳{{ number_format($purchase->books_order_total, 2) }}</td>
                    <td>{{ $purchase->payment_type }}</td>
                    <td>{{ $purchase->books_payment_status }}</td>
                    <td>{{ ucfirst($purchase->status) }}</td>
                    <td>{{ $shippingStatus }}</td>
                    <td>{{ $purchase->order_method }}</td>
                    <td>{{ $purchase->export_order_id }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="15" class="text-center">No book orders found.</td>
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
            <span><strong>{{ number_format(round((float) $receivedAmount, 0), 0) }}</strong></span>
        </div>
        <div class="summary-row">
            <span><strong>Courier Charges:</strong></span>
            <span><strong>{{ number_format(round((float) $courierAmount, 0), 0) }}</strong></span>
        </div>
        <div class="summary-row">
            <span><strong>Discount Amount:</strong></span>
            <span><strong>{{ number_format(round((float) $discountAmount, 0), 0) }}</strong></span>
        </div>
        <div class="summary-row">
            <span><strong>Net Received:</strong></span>
            <span><strong>{{ number_format(round((float) $orderAmount, 0), 0) }}</strong></span>
        </div>
    </div>

    <div class="footer">
        <p>This is a computer-generated report. No signature required.</p>
    </div>
</body>

</html>