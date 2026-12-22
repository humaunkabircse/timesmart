<!DOCTYPE html>
<html lang="bn" dir="ltr" xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="utf-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice - {{ $purchase->invoice_number }}</title>
    <style>
        /* 
         * Font embedding for Bengali text
         * DomPDF will automatically use fonts from the configured font directory.
         * The font 'solaimanlipi' is registered in public/fonts/installed-fonts.json
         * and points to: solaimanlipi_normal_a2003e4710f5be9fc8dfd9dba14995fa.ttf
         */
        @page {
            margin: 0;
            size: A4;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'solaimanlipi', 'DejaVu Sans', sans-serif;
            font-size: 12px;
            color: #111827;
            background: #ffffff;
            padding: 0;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            /* Ensure proper Unicode rendering for Bengali */
            text-rendering: optimizeLegibility;
            font-feature-settings: "kern" 1;
            /* Fix Bengali text wrapping globally */
            word-wrap: break-word;
            word-break: keep-all;
            overflow-wrap: break-word;
            line-height: 1.6;
        }
        
        /* Ensure Unicode characters render properly */
        * {
            unicode-bidi: embed;
            /* Force proper text rendering for complex scripts */
            text-rendering: optimizeLegibility;
        }
        
        /* Explicitly set font for Bengali text elements */
        .info-value,
        .items-table td,
        .purchase-details-value {
            font-family: 'solaimanlipi', 'DejaVu Sans', sans-serif;
            /* Ensure proper ligature rendering for Bengali */
            font-variant-ligatures: normal;
            font-kerning: normal;
            /* Fix Bengali text wrapping - prevent last word from being cut off */
            word-wrap: break-word;
            word-break: keep-all;
            overflow-wrap: break-word;
            white-space: normal;
            line-height: 1.6;
            /* Ensure text is fully visible */
            overflow: visible;
            text-overflow: clip;
        }

        /* Header Section */
        .invoice-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            padding: 16px 20px;
            margin-bottom: 16px;
            border-bottom: 1px solid #e5e7eb;
        }

        .invoice-header-left {
            flex: 0 0 auto;
        }

        .invoice-logo {
            max-height: 32px;
            max-width: 120px;
            object-fit: contain;
            display: block;
        }

        .invoice-header-right {
            flex: 0 0 auto;
            text-align: right;
        }

        .invoice-header h1 {
            font-size: 16px;
            font-weight: 500;
            margin: 0 0 4px 0;
            padding: 0;
            color: #111827;
            line-height: 1.2;
        }

        .invoice-header .invoice-number {
            font-size: 11px;
            color: #6b7280;
            font-weight: 400;
            margin: 0;
            padding: 0;
        }

        .content-wrapper {
            padding: 0 20px 16px 20px;
        }

        /* Company Info Section */
        .company-info {
            margin-bottom: 16px;
            padding-bottom: 10px;
            border-bottom: 1px solid #f3f4f6;
        }

        .info-grid {
            width: 100%;
        }

        .info-row {
            width: 100%;
            margin: 0;
        }

        .info-column {
            display: inline-block;
            width: 48%;
            vertical-align: top;
            margin: 0;
            padding: 0;
            /* Fix Bengali text - prevent last word from being cut off */
            word-wrap: break-word;
            overflow-wrap: break-word;
            overflow: visible;
            min-width: 0;
        }

        .info-column.right {
            width: 48%;
            text-align: right;
            float: right;
            margin: 0;
            padding: 0;
        }

        .info-label {
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            color: #9ca3af;
            margin: 0;
            margin-bottom: 2px;
            font-weight: 400;
        }

        .info-value {
            font-size: 12px;
            color: #111827;
            margin-bottom: 0;
            font-weight: 400;
            /* Fix Bengali text - ensure last word is not cut off */
            word-wrap: break-word;
            word-break: keep-all;
            overflow-wrap: break-word;
            white-space: normal;
            line-height: 1.6;
            overflow: visible;
        }

        .info-value.email {
            color: #111827;
        }

        .info-value.phone {
            color: #111827;
        }

        /* Status Badge */
        .status-badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 2px;
            font-size: 9px;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.2px;
            margin-top: 3px;
            text-align: center;
            line-height: 1.2;
            vertical-align: middle;
        }
        
        /* Type Badge */
        .type-badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 10px;
            font-weight: 600;
            text-align: center;
            line-height: 1.2;
            vertical-align: middle;
            white-space: nowrap;
        }

        .status-completed {
            background-color: #f3f4f6;
            color: #111827;
        }

        .status-pending {
            background-color: #f3f4f6;
            color: #111827;
        }

        .status-failed {
            background-color: #f3f4f6;
            color: #111827;
        }

        /* Purchase Details Section */
        .purchase-details {
            padding: 15px 20px;
            margin-bottom: 20px;
            border-bottom: 1px solid #e8eaf6;
        }

        .purchase-details-title {
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            color: #95a5a6;
            margin-bottom: 6px;
            font-weight: 700;
        }

        .purchase-details-value {
            font-size: 13px;
            color: #2c3e50;
            font-weight: 700;
            line-height: 1.6;
            /* Fix Bengali text wrapping */
            word-wrap: break-word;
            word-break: keep-all;
            overflow-wrap: break-word;
            white-space: normal;
            overflow: visible;
        }

        /* Items Table */
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin: 0;
            padding: 0;
            background: white;
        }

        .items-table thead {
            background: transparent;
            color: #111827;
            border-bottom: 1px solid #f3f4f6;
        }

        .items-table th {
            padding: 4px 8px;
            text-align: left;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            font-weight: 400;
            color: #9ca3af;
        }

        .items-table th.text-right {
            text-align: right;
        }

        .items-table tbody tr {
            border-bottom: 1px solid #f9fafb;
        }

        .items-table tbody tr:last-child {
            border-bottom: 1px solid #f3f4f6;
        }

        .items-table td {
            padding: 4px 8px;
            font-size: 12px;
            color: #111827;
            /* Fix Bengali text wrapping in table cells */
            word-wrap: break-word;
            word-break: keep-all;
            overflow-wrap: break-word;
            white-space: normal;
            line-height: 1.6;
            overflow: visible;
            /* Ensure text doesn't get cut off */
            max-width: 100%;
        }

        .items-table td.text-right {
            text-align: right;
            font-weight: 400;
            color: #111827;
            font-size: 12px;
        }

        /* Totals Section */
        .totals-section {
            margin-top: 25px;
            margin-bottom: 25px;
        }

        .totals-wrapper {
            width: 100%;
            max-width: 400px;
            margin-left: auto;
        }

        .total-row {
            width: 100%;
            clear: both;
        }

        .total-label {
            float: left;
            font-size: 13px;
            color: #6b7280;
            font-weight: 400;
        }

        .total-value {
            float: right;
            text-align: right;
            font-size: 13px;
            color: #111827;
            font-weight: 500;
        }

        .total-row.subtotal .total-value {
            color: #111827;
        }

        .total-row.discount .total-value {
            color: #111827;
        }

        .total-row.tax .total-value {
            color: #111827;
        }

        .total-row.final {
            border-top: 1px solid #e5e7eb;
            padding-top: 8px;
        }

        .total-row.final .total-label,
        .total-row.final .total-value {
            font-size: 15px;
            font-weight: 600;
            color: #111827;
        }

        .total-row.final .total-value {
            color: #111827;
            font-size: 16px;
        }

        /* Payment Method Section */
        .payment-section {
            padding: 12px 0;
            margin-bottom: 16px;
            border-bottom: 1px solid #f3f4f6;
        }

        .payment-label {
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            color: #9ca3af;
            margin-bottom: 4px;
            font-weight: 400;
        }

        .payment-value {
            font-size: 12px;
            color: #111827;
            font-weight: 400;
        }

        /* Footer Section */
        .invoice-footer {
            margin-top: 24px;
            padding-top: 16px;
            border-top: 1px solid #f3f4f6;
            text-align: center;
        }

        .footer-thanks {
            font-size: 12px;
            color: #111827;
            font-weight: 400;
            margin-bottom: 6px;
        }

        .footer-note {
            font-size: 10px;
            color: #9ca3af;
            line-height: 1.5;
        }

        /* Utility Classes */
        .text-right {
            text-align: right;
        }

        .clearfix::after {
            content: "";
            display: table;
            clear: both;
        }
        
        /* Bengali Text Fix - Ensure last word is not cut off */
        [lang="bn"],
        .bengali-text {
            word-wrap: break-word;
            word-break: keep-all;
            overflow-wrap: break-word;
            white-space: normal;
            line-height: 1.6;
            overflow: visible;
            text-overflow: clip;
            /* Prevent text from being cut off at container edges */
            padding-right: 2px;
        }
        
        
        /* Ensure table cells don't cut off Bengali text */
        .items-table td {
            max-width: none !important;
            min-width: 0;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="invoice-header">
        <div class="invoice-header-left">
            @if(isset($logo_url) && $logo_url)
            <img src="{{ $logo_url }}" alt="Logo" class="invoice-logo">
            @endif
        </div>
        <div class="invoice-header-right">
            <h1>INVOICE</h1>
            <div class="invoice-number">Invoice #{{ $purchase->invoice_number }}</div>
        </div>
    </div>
{{-- @dd($purchase) --}}
    <div class="content-wrapper">
        <!-- Company & Customer Info -->
        <div class="company-info">
            <div class="info-grid">
                <div class="info-row clearfix">
                    <div class="info-column">
                        <div class="info-label">BILL TO</div>
                        <h3 class="info-value" style="font-size: 14px; word-wrap: break-word; overflow-wrap: break-word; white-space: normal; overflow: visible; line-height: 1.6;">{!! $purchase->billing_name ?? ($user?->name ?? '') !!}</h3>
                        @if($purchase->billing_phone ?? $user?->phone)
                        <div class="info-value phone">{{ $purchase->billing_phone ?? ($user?->phone ?? '') }}</div>
                        @endif
                        @if($purchase->billing_email ?? $user?->email)
                        <div class="info-value email">{{ $purchase->billing_email ?? ($user?->email ?? '') }}</div>
                        @endif
                        @if($purchase->billing_street || $purchase->billing_division_id || $purchase->billing_district_id || $purchase->billing_thana_id)
                        <div class="info-value" style="line-height: 1.6; word-wrap: break-word; overflow-wrap: break-word; white-space: normal; overflow: visible;">
                            @if($purchase->billing_street)
                            <span style="display: block; word-wrap: break-word; overflow-wrap: break-word;">{!! $purchase->billing_street !!}</span>
                            @endif
                            @if($purchase->billingThana)
                            {{ $purchase->billingThana->name }}@if($purchase->billingDistrict || $purchase->billingDivision),@endif
                            @endif
                            @if($purchase->billingDistrict)
                            {{ $purchase->billingDistrict->name }}@if($purchase->billingDivision),@endif
                            @endif
                            @if($purchase->billingDivision)
                            {{ $purchase->billingDivision->name }}
                            @endif
                            @if($purchase->billing_post)
                            <br>Post Code: {{ $purchase->billing_post }}
                            @endif
                            @if($purchase->billing_country)
                            <br>{{ $purchase->billing_country }}
                            @endif
                        </div>
                        @endif
                    </div>
                    <div class="info-column right">
                        <div class="info-label">INVOICE DETAILS</div>
                        <div class="info-value">
                            <strong>Date:</strong> {{ $purchase->purchased_at->format('F d, Y') }}
                        </div>
                        <div class="info-value">
                            <strong>Time:</strong> {{ $purchase->purchased_at->format('h:i A') }}
                        </div>
                        <div class="info-value" style="margin-top: 8px;">
                            <strong>Status:</strong>
                            <span class="status-badge status-{{ $purchase->payment_status }}">
                                {{ strtoupper($purchase->payment_status) }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Items Table -->
        <table class="items-table">
            <thead>
                <tr>
                    <th>TYPE</th>
                    <th>ITEM DESCRIPTION</th>
                    <th class="text-center">QTY</th>
                    <th class="text-right">AMOUNT (BDT)</th>
                </tr>
            </thead>
            <tbody>
                @php
                    // Process items similar to checkout page
                    $items = $purchase->items ?? [];
                    $enrolledSubjects = [];
                    $orderedBooks = [];
                    $simpleCourses = [];
                    $handnoteItems = [];
                    
                    foreach ($items as $item) {
                        $itemType = $item['type'] ?? $item['item_type'] ?? '';
                        $metadata = $item['metadata'] ?? [];
                        $details = $item['details'] ?? $item['metadata']['selectedItems'] ?? [];
                        $bookType = $metadata['book_type'] ?? null;
                        $itemQuantity = $item['quantity'] ?? 1;
                        
                        // Check for courses
                        if ($itemType === 'course') {
                            // Check if it has details (subjects) or is a simple course
                            if (empty($details) || !is_array($details)) {
                                // Simple course without subjects
                                $simpleCourses[] = [
                                    'name' => $item['name'] ?? $item['item_title'] ?? 'Course',
                                    'price' => $item['price'] ?? 0,
                                    'quantity' => $itemQuantity
                                ];
                            } else {
                                // Course with subjects - extract subjects and books
                                foreach ($details as $detail) {
                                    $subjectName = $detail['subjectName'] ?? '';
                                    $subjectPrice = $detail['subjectPrice'] ?? 0;
                                    $bookVersion = $detail['bookVersion'] ?? '';
                                    $bookPrice = $detail['bookPrice'] ?? 0;
                                    
                                    if ($subjectName) {
                                        $enrolledSubjects[] = [
                                            'name' => $subjectName,
                                            'price' => $subjectPrice
                                        ];
                                    }
                                    
                                    // Only include books (not "No Book")
                                    if ($bookVersion && $bookVersion !== 'No Book' && $bookPrice > 0) {
                                        $orderedBooks[] = [
                                            'displayName' => $subjectName . ' - ' . $bookVersion,
                                            'price' => $bookPrice
                                        ];
                                    }
                                }
                            }
                        } elseif (in_array($itemType, ['handnote-book', 'handnote']) || strpos($itemType, 'handnote') !== false) {
                            // Handnote items - use book name and version
                            $bookName = $metadata['book_name'] ?? '';
                            $bookVersion = $metadata['book_version'] ?? '';
                            $bookType = $metadata['book_type'] ?? '';
                            
                            // Format version (capitalize first letter)
                            $formattedVersion = $bookVersion ? ucfirst($bookVersion) : '';
                            
                            // Create display name: Book Name (Version)
                            $displayName = $bookName;
                            if ($formattedVersion) {
                                $displayName .= ' (' . $formattedVersion . ')';
                            }
                            
                            // If no book name, fallback to item name
                            if (!$displayName || $displayName === ' ()') {
                                $displayName = $item['name'] ?? $item['item_title'] ?? 'Handnote';
                            }
                            
                            $handnoteItems[] = [
                                'name' => $displayName,
                                'price' => ($item['price'] ?? 0) * $itemQuantity,
                                'quantity' => $itemQuantity,
                                'bookType' => $bookType === 'print_copy' ? 'Print Copy' : 'Soft Copy (PDF)'
                            ];
                        }
                    }
                    
                    // Calculate totals
                    $enrolledSubjectsTotal = array_sum(array_column($enrolledSubjects, 'price'));
                    $orderedBooksTotal = array_sum(array_column($orderedBooks, 'price'));
                    $handnotesTotal = array_sum(array_column($handnoteItems, 'price'));
                    $simpleCoursesTotal = array_sum(array_column($simpleCourses, 'price'));
                    
                    // Calculate quantities
                    $enrolledSubjectsQuantity = count($enrolledSubjects);
                    $orderedBooksQuantity = count($orderedBooks);
                    $handnotesQuantity = array_sum(array_column($handnoteItems, 'quantity'));
                    $simpleCoursesQuantity = array_sum(array_column($simpleCourses, 'quantity'));
                    
                    // Get comma-separated lists
                    $enrolledSubjectsList = implode(', ', array_column($enrolledSubjects, 'name'));
                    $orderedBooksList = implode(', ', array_column($orderedBooks, 'displayName'));
                    $simpleCoursesList = implode(', ', array_column($simpleCourses, 'name'));
                    
                    // Group handnotes by book type and create display list
                    $handnoteList = [];
                    foreach ($handnoteItems as $handnote) {
                        $handnoteList[] = $handnote['name'] . (isset($handnote['bookType']) ? ' (' . $handnote['bookType'] . ')' : '');
                    }
                    $handnoteListString = implode(', ', $handnoteList);
                @endphp
                
                {{-- Simple Courses (grouped) --}}
                @if(count($simpleCourses) > 0)
                <tr>
                    <td><span class="type-badge" style="background: #dbeafe; color: #1e40af;">COURSE</span></td>
                    <td>{!! $simpleCoursesList !!}</td>
                    <td class="text-center">{{ $simpleCoursesQuantity }}</td>
                    <td class="text-right">{{ number_format(round($simpleCoursesTotal, 0), 0) }}</td>
                </tr>
                @endif
                
                {{-- Enrolled Subjects Row --}}
                @if(count($enrolledSubjects) > 0)
                <tr>
                    <td><span class="type-badge" style="background: #dbeafe; color: #1e40af;">ENROLLED SUBJECT</span></td>
                    <td>{!! $enrolledSubjectsList !!}</td>
                    <td class="text-center">{{ $enrolledSubjectsQuantity }}</td>
                    <td class="text-right">{{ number_format(round($enrolledSubjectsTotal, 0), 0) }}</td>
                </tr>
                @endif
                
                {{-- Ordered Books Row --}}
                @if(count($orderedBooks) > 0)
                <tr>
                    <td><span class="type-badge" style="background: #dcfce7; color: #166534;">ORDERED BOOK</span></td>
                    <td>{!! $orderedBooksList !!}</td>
                    <td class="text-center">{{ $orderedBooksQuantity }}</td>
                    <td class="text-right">{{ number_format(round($orderedBooksTotal, 0), 0) }}</td>
                </tr>
                @endif
                
                {{-- Handnote Items (grouped) --}}
                @if(count($handnoteItems) > 0)
                <tr>
                    <td><span class="type-badge" style="background: #fef3c7; color: #92400e;">HANDNOTE</span></td>
                    <td>{!! $handnoteListString !!}</td>
                    <td class="text-center">{{ $handnotesQuantity }}</td>
                    <td class="text-right">{{ number_format(round($handnotesTotal, 0), 0) }}</td>
                </tr>
                @endif
                
                {{-- Fallback: If no items processed, show default --}}
                @if(count($simpleCourses) === 0 && count($enrolledSubjects) === 0 && count($orderedBooks) === 0 && count($handnoteItems) === 0)
                <tr>
                    <td></td>
                    <td>{!! $purchase->item_title !!}</td>
                    <td class="text-center">1</td>
                    <td class="text-right">{{ number_format(round($purchase->total, 0), 0) }}</td>
                </tr>
                @endif
            </tbody>
        </table>

        <!-- Payment Breakdown for Split Payments -->
        @php
            $isSplitPayment = $purchase->payment_method === 'split';
            $booksSubtotal = 0;
            $subjectsSubtotal = 0;
            $booksCourierCharge = 0;
            $subjectsProcessingFee = 0;
            $booksTotal = 0;
            $subjectsTotal = 0;

            if ($isSplitPayment) {
                $splitAmounts = $purchase->calculateSplitPaymentAmounts();
                $subjectsSubtotal = $splitAmounts['subjects'];
                $booksSubtotal = $splitAmounts['books'];
                $booksCourierCharge = round((float) $purchase->courier_charge, 0);
                $subjectsProcessingFee = round((float) $purchase->payment_processing_fee, 0);
                $booksTotal = $splitAmounts['cod'] ?? round($booksSubtotal + $booksCourierCharge, 0);
                $subjectsTotal = $splitAmounts['online'];
            }
        @endphp
        
        @if($isSplitPayment)
        <!-- Split Payment Breakdown -->
        <div class="totals-section" style="margin-bottom: 20px;">
            <div style="background: #f0f9ff; border: 1px solid #bae6fd; border-radius: 4px; padding: 12px; margin-bottom: 16px;">
                <div style="font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px; color: #0369a1; font-weight: 600; margin-bottom: 12px;">PAYMENT BREAKDOWN</div>
                
                <!-- Online Payment (Subjects) -->
                <div style="margin-bottom: 12px; padding-bottom: 12px; border-bottom: 1px solid #bae6fd;">
                    <div style="font-size: 11px; color: #0369a1; font-weight: 600; margin-bottom: 6px;">Online Payment (Subjects) - PAID</div>
                    <div class="total-row clearfix" style="margin-bottom: 4px;">
                        <span class="total-label" style="font-size: 11px;">Subjects Subtotal</span>
                        <span class="total-value" style="font-size: 11px;">BDT {{ number_format($subjectsSubtotal, 0) }}</span>
                    </div>
                    @if($subjectsProcessingFee > 0)
                    <div class="total-row clearfix" style="margin-bottom: 4px;">
                        <span class="total-label" style="font-size: 11px;">Payment Processing Fee</span>
                        <span class="total-value" style="font-size: 11px;">BDT {{ number_format($subjectsProcessingFee, 0) }}</span>
                    </div>
                    @endif
                    <div class="total-row clearfix" style="border-top: 1px solid #bae6fd; padding-top: 6px; margin-top: 6px;">
                        <span class="total-label" style="font-size: 12px; font-weight: 600; color: #059669;">Total Paid</span>
                        <span class="total-value" style="font-size: 12px; font-weight: 600; color: #059669;">BDT {{ number_format($subjectsTotal, 0) }}</span>
                    </div>
                </div>
                
                <!-- Cash on Delivery (Books) -->
                <div>
                    <div style="font-size: 11px; color: #dc2626; font-weight: 600; margin-bottom: 6px;">Cash on Delivery (Books) - DUE</div>
                    <div class="total-row clearfix" style="margin-bottom: 4px;">
                        <span class="total-label" style="font-size: 11px;">Books Subtotal</span>
                        <span class="total-value" style="font-size: 11px;">BDT {{ number_format($booksSubtotal, 0) }}</span>
                    </div>
                    @if($booksCourierCharge > 0)
                    <div class="total-row clearfix" style="margin-bottom: 4px;">
                        <span class="total-label" style="font-size: 11px;">Courier Charge</span>
                        <span class="total-value" style="font-size: 11px;">BDT {{ number_format($booksCourierCharge, 0) }}</span>
                    </div>
                    @endif
                    <div class="total-row clearfix" style="border-top: 1px solid #bae6fd; padding-top: 6px; margin-top: 6px;">
                        <span class="total-label" style="font-size: 12px; font-weight: 600; color: #dc2626;">Amount Due</span>
                        <span class="total-value" style="font-size: 12px; font-weight: 600; color: #dc2626;">BDT {{ number_format($booksTotal, 0) }}</span>
                    </div>
                </div>
            </div>
        </div>
        @endif

        <!-- Totals Section -->
        <div class="totals-section">
            <div class="totals-wrapper">
                <div class="total-row subtotal clearfix">
                    <span class="total-label">Subtotal</span>
                    <span class="total-value">BDT {{ number_format(round($purchase->subtotal, 0), 0) }}</span>
                </div>
                @if($purchase->discount > 0)
                <div class="total-row discount clearfix">
                    <span class="total-label">Discount</span>
                    <span class="total-value">- BDT {{ number_format(round($purchase->discount, 0), 0) }}</span>
                </div>
                @endif
                @if($purchase->tax > 0)
                <div class="total-row tax clearfix">
                    <span class="total-label">Tax</span>
                    <span class="total-value">BDT {{ number_format(round($purchase->tax, 0), 0) }}</span>
                </div>
                @endif
                @if($purchase->payment_processing_fee > 0 && !$isSplitPayment)
                <div class="total-row payment-fee clearfix">
                    <span class="total-label">Payment Processing Fee</span>
                    <span class="total-value">BDT {{ number_format(round($purchase->payment_processing_fee, 0), 0) }}</span>
                </div>
                @endif
                @if($purchase->courier_charge > 0 && !$isSplitPayment)
                <div class="total-row courier-charge clearfix">
                    <span class="total-label">Courier Charge</span>
                    <span class="total-value">BDT {{ number_format(round($purchase->courier_charge, 0), 0) }}</span>
                </div>
                @endif
                <div class="total-row final clearfix">
                    <span class="total-label">
                        @if($purchase->payment_method === 'cod' || $purchase->payment_method === 'split')
                            Grand Total
                        @else
                            Total Amount
                        @endif
                    </span>
                    <span class="total-value">BDT {{ number_format(round($purchase->total, 0), 0) }}</span>
                </div>
            </div>
        </div>

        <!-- Payment Method -->
        <div class="payment-section">
            <div class="payment-label">PAYMENT METHOD</div>
            <div class="payment-value">
                @if($purchase->payment_method === 'split')
                    Split Payment (Online + Cash on Delivery)
                @elseif($purchase->payment_method === 'cod')
                    Cash on Delivery (COD)
                @else
                    {{ ucfirst(str_replace('_', ' ', $purchase->payment_method ?? 'N/A')) }}
                @endif
            </div>
            @if($isSplitPayment)
            <div style="margin-top: 8px; font-size: 11px; color: #6b7280;">
                <div style="margin-bottom: 4px;">✓ Subjects: Paid Online (BDT {{ number_format($subjectsTotal, 0) }})</div>
                <div>⏳ Books: Pay on Delivery (BDT {{ number_format($booksTotal, 0) }})</div>
            </div>
            @endif
        </div>

        <!-- Courier Slip Section -->
        @if(isset($courier_slip_url) && $courier_slip_url)
        <div class="payment-section" style="margin-top: 30px;">
            <div class="payment-label">COURIER SLIP</div>
            <div style="margin-top: 15px; border: 1px solid #e0e0e0; padding: 10px;">
                @php
                    $fileExtension = strtolower(pathinfo($courier_slip_path ?? '', PATHINFO_EXTENSION));
                @endphp
                @if(in_array($fileExtension, ['jpg', 'jpeg', 'png', 'gif', 'webp']))
                    <img src="{{ $courier_slip_url }}" alt="Courier Slip" style="max-width: 100%; max-height: 400px; display: block; margin: 0 auto;">
                @else
                    <div style="text-align: center; padding: 20px;">
                        <p style="color: #666; margin-bottom: 10px;">PDF File Available</p>
                        <p style="font-size: 11px; color: #999;">Courier slip is available as PDF. Please download from your account.</p>
                    </div>
                @endif
            </div>
        </div>
        @endif

        <!-- Footer -->
        <div class="invoice-footer">
            <div class="footer-thanks">Thank you for your trust!</div>
            <div class="footer-note">
                This is a computer-generated invoice and does not require a signature.<br>
                If you have any questions about this invoice, please contact our support team.
            </div>
        </div>
    </div>
</body>
</html>


