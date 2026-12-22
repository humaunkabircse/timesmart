<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Courier Slips - Service Requests</title>
    <style>
        @page {
            margin: 10mm;
            size: A4;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'SolaimanLipi', Arial, sans-serif;
            font-size: 10px;
            line-height: 1.4;
        }
        
        .page {
            width: 100%;
        }
        
        .row {
            display: table;
            width: 100%;
            margin-bottom: 5mm;
            page-break-inside: avoid;
        }
        
        .column {
            display: table-cell;
            width: 48%;
            vertical-align: top;
            padding: 3mm;
            border: 1px solid #333;
        }
        
        .column:first-child {
            margin-right: 2%;
        }
        
        .column:last-child {
            margin-left: 2%;
        }
        
        .field {
            margin-bottom: 2mm;
            word-wrap: break-word;
        }
        
        .field strong {
            font-weight: bold;
        }
        
        .service {
            margin-top: 2mm;
            border-top: 1px dashed #666;
            padding-top: 2mm;
        }
        
        .service-label {
            font-weight: bold;
            margin-bottom: 1mm;
        }
        
        .service-item {
            margin-left: 2mm;
            margin-bottom: 1mm;
        }
        
        /* Page break after every 5 rows (10 slips) */
        .page-break {
            page-break-after: always;
        }
        
        .clearfix {
            clear: both;
        }
    </style>
</head>
<body>
    <div class="page">
        @php
            $counter = 0;
            $totalSlips = $requests->count();
        @endphp
        
        @foreach($requests->chunk(2) as $chunkIndex => $requestChunk)
            <div class="row {{ ($chunkIndex + 1) % 5 === 0 && ($chunkIndex + 1) * 2 < $totalSlips ? 'page-break' : '' }}">
                @foreach($requestChunk as $request)
                    @php
                        $counter++;
                        
                        // Get service name
                        $serviceName = $request->service->name ?? 'N/A';
                        
                        // Calculate COD amount (if payment is not completed)
                        $codAmount = 0;
                        if ($request->purchase && $request->purchase->payment_status !== 'completed') {
                            $codAmount = $request->purchase->total ?? 0;
                        }
                    @endphp
                    
                    <div class="column">
                        <div class="field">
                            <strong>Request No:</strong> {{ $request->request_number }}
                        </div>
                        <div class="field">
                            <strong>Name:</strong> {{ $request->purchase ? ($request->purchase->billing_name ?? 'N/A') : ($request->user->name ?? 'N/A') }}
                        </div>
                        <div class="field">
                            <strong>Phone:</strong> {{ $request->purchase ? ($request->purchase->billing_phone ?? 'N/A') : ($request->user->phone ?? 'N/A') }}
                        </div>
                        <div class="field">
                            <strong>COD DUE:</strong> {{ number_format($codAmount, 0) }}
                        </div>
                        <div class="field">
                            <strong>Address:</strong> 
                            @if($request->purchase)
                                @php
                                    $addressParts = [];
                                    if ($request->purchase->billing_street) $addressParts[] = $request->purchase->billing_street;
                                    if ($request->purchase->billing_city) $addressParts[] = $request->purchase->billing_city;
                                    if ($request->purchase->billingThana && $request->purchase->billingThana->name) {
                                        $addressParts[] = $request->purchase->billingThana->name;
                                    }
                                    if ($request->purchase->billingDistrict && $request->purchase->billingDistrict->name) {
                                        $addressParts[] = $request->purchase->billingDistrict->name;
                                    }
                                    $address = implode(', ', array_filter($addressParts));
                                @endphp
                                {{ $address ?: 'N/A' }}
                            @elseif($request->user)
                                @php
                                    $addressParts = [];
                                    if ($request->user->address) $addressParts[] = $request->user->address;
                                    if ($request->user->thana) $addressParts[] = $request->user->thana;
                                    if ($request->user->district) $addressParts[] = $request->user->district;
                                    $address = implode(', ', array_filter($addressParts));
                                @endphp
                                {{ $address ?: 'N/A' }}
                            @else
                                N/A
                            @endif
                        </div>
                        <div class="service">
                            <div class="service-label">Service:</div>
                            <div class="service-item">{{ $serviceName }}</div>
                        </div>
                    </div>
                @endforeach
                
                @if($requestChunk->count() === 1)
                    <div class="column" style="border: none;"></div>
                @endif
            </div>
        @endforeach
    </div>
</body>
</html>

