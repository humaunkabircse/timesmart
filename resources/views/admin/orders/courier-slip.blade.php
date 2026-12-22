<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Courier Slips</title>
    <style>
        .download-btn-container {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1000;
        }

        .download-btn {
            background: #007bff;
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
        }

        .download-btn:hover {
            background: #0056b3;
        }

        .download-btn:disabled {
            background: #ccc;
            cursor: not-allowed;
        }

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
            font-size: 20px;
            line-height: 1.5;
        }

        .page {
            width: 100%;
        }

        .row {
            display: table;
            width: 100%;
            --margin-bottom: 5mm;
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

        .products {
            margin-top: 2mm;
            border-top: 1px dashed #666;
            padding-top: 2mm;
        }

        .products-label {
            font-weight: bold;
            margin-bottom: 1mm;
        }

        .product-item {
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
            // Soft-copy books are digital-only — keep only purchases with physical books
            $purchases = $purchases->filter(function ($purchase) {
                foreach ($purchase->purchaseItems as $purchaseItem) {
                    if ($purchaseItem->book && $purchaseItem->book->hasPrice() && !$purchaseItem->book->isSoftCopy()) {
                        return true;
                    }
                }
                return false;
            })->values();

            $counter = 0;
            $totalSlips = $purchases->count();
        @endphp

        @foreach($purchases->chunk(2) as $chunkIndex => $purchaseChunk)
            <div class="row {{ ($chunkIndex + 1) % 5 === 0 && ($chunkIndex + 1) * 2 < $totalSlips ? 'page-break' : '' }}">
                @foreach($purchaseChunk as $purchase)
                    @php
                        $counter++;

                        // Extract book items using relational structure
                        // Collect book labels from the relational structure.
                        // New structure: course → course_subject → course_book (with book record)
                        // Legacy / handnote: purchase_item has book record directly
                        $bookItems = [];
                        $handnoteGroups = []; // keyed by handnote title
                        $courseGroups = [];   // keyed by course title

                        // Index all items by id for parent lookups (course / subject titles)
                        $itemsById = $purchase->purchaseItems->keyBy('id');

                        foreach ($purchase->purchaseItems as $purchaseItem) {
                            // ── Handnote / legacy course_subject book on this item ──
                            // Soft-copy books are digital-only — exclude from courier slips
                            if ($purchaseItem->book && $purchaseItem->book->hasPrice() && !$purchaseItem->book->isSoftCopy()) {
                                if ($purchaseItem->isHandnote()) {
                                    $bookVersion = ucfirst($purchaseItem->book->book_version ?? '');
                                    $qty = $purchaseItem->quantity ?? 1;
                                    $shortLabel = $purchaseItem->item_title . '(' . $bookVersion . ' * ' . $qty . ')';
                                    $handnoteTitle = $purchaseItem->book->handnote->title ?? $purchaseItem->item_title;
                                    $handnoteGroups[$handnoteTitle][] = $shortLabel;
                                } elseif ($purchaseItem->isCourseSubject()) {
                                    // Legacy: book directly on course_subject (pre-refactor data)
                                    $bookItems[] = $purchaseItem->item_title . '(' . $purchaseItem->book->book_version . ')';
                                }
                            }

                            // ── Course books from flat purchaseItems (reliable; no children dependency) ──
                            if (
                                $purchaseItem->item_type === 'course_book'
                                && $purchaseItem->book
                                && $purchaseItem->book->hasPrice()
                                && !$purchaseItem->book->isSoftCopy()
                            ) {
                                $subjectItem = $purchaseItem->parent_id
                                    ? $itemsById->get($purchaseItem->parent_id)
                                    : null;
                                $courseItem = ($subjectItem && $subjectItem->parent_id)
                                    ? $itemsById->get($subjectItem->parent_id)
                                    : null;

                                $subjectTitle = $subjectItem->item_title ?? $purchaseItem->item_title;
                                $courseName = ($courseItem && $courseItem->item_type === 'course')
                                    ? $courseItem->item_title
                                    : null;

                                $shortTitle = generateSubjectShortName($subjectTitle);
                                $bookVersion = $purchaseItem->book->book_version ?? '';
                                $qty = $purchaseItem->quantity ?? 1;

                                if ($bookVersion !== '') {
                                    $shortLabel = $qty > 1
                                        ? $shortTitle . ' (' . $bookVersion . ' * ' . $qty . ')'
                                        : $shortTitle . ' (' . $bookVersion . ')';
                                } else {
                                    $shortLabel = $qty > 1
                                        ? $shortTitle . ' (* ' . $qty . ')'
                                        : $shortTitle;
                                }

                                if ($courseName) {
                                    $courseGroups[$courseName][] = $shortLabel;
                                } else {
                                    $bookItems[] = $shortLabel;
                                }
                            }
                        }

                        // Calculate COD amount
                        $codAmount = 0;
                        $isSplitPayment = $purchase->payment_method === 'split';

                        if ($isSplitPayment) {
                            // For split payments, calculate COD amount from physical COD books only
                            $booksSubtotal = 0;
                            foreach ($purchase->purchaseItems as $purchaseItem) {
                                if ($purchaseItem->book && $purchaseItem->book->isCod() && !$purchaseItem->book->isSoftCopy()) {
                                    $booksSubtotal += round((float) $purchaseItem->book->book_price, 0);
                                }
                            }
                            // Add courier charge (only applies to books in split payments)
                            $codAmount = round($booksSubtotal + (float) $purchase->courier_charge, 0);
                        } elseif ($purchase->payment_method === 'cod') {
                            // Regular COD - always show total amount (what was paid/received)
                            $codAmount = round((float) $purchase->total, 0);
                        } else {
                            // Online payment - no COD
                            $codAmount = 0;
                        }
                    @endphp

                    <div class="column">
                        <div class="field">
                            <strong>Order No:</strong> {{ $purchase->invoice_number }}
                        </div>
                        <div class="field">
                            <strong>Name:</strong>
                            {{ $purchase->user ? $purchase->user->name : ($purchase->billing_name ?? 'N/A') }}
                        </div>
                        <div class="field">
                            <strong>Phone:</strong>
                            {{ $purchase->user ? $purchase->user->phone : ($purchase->billing_phone ?? 'N/A') }}
                        </div>
                        <div class="field">
                            <strong>COD DUE:</strong> {{ number_format(round($codAmount, 0), 0) }}
                        </div>
                        <div class="field">
                            <strong>Address:</strong>
                            @php
                                // Prioritize billing address if it exists (for custom admissions and guest orders)
                                // Otherwise fall back to user address
                                if ($purchase->billing_street || $purchase->billing_division_id || $purchase->billing_district_id || $purchase->billing_thana_id) {
                                    // Use billing address (has proper relationships with division, district, thana)
                                    $addressParts = [];
                                    if ($purchase->billing_street)
                                        $addressParts[] = $purchase->billing_street;
                                    if ($purchase->billingThana)
                                        $addressParts[] = $purchase->billingThana->name;
                                    if ($purchase->billingDistrict)
                                        $addressParts[] = $purchase->billingDistrict->name;
                                    if ($purchase->billingDivision)
                                        $addressParts[] = $purchase->billingDivision->name;
                                    $address = implode(', ', array_filter($addressParts));
                                } elseif ($purchase->user) {
                                    // Fall back to user address (text fields, no division relationship)
                                    $addressParts = [];
                                    if ($purchase->user->address)
                                        $addressParts[] = $purchase->user->address;
                                    if ($purchase->user->thana)
                                        $addressParts[] = $purchase->user->thana;
                                    if ($purchase->user->district)
                                        $addressParts[] = $purchase->user->district;
                                    $address = implode(', ', array_filter($addressParts));
                                } else {
                                    $address = 'N/A';
                                }
                            @endphp
                            {{ $address ?: 'N/A' }}
                        </div>
                        <div class="products">
                            <div class="products-label">Products:</div>
                            {{-- Handnote groups: show the main handnote title once, then the short-form books --}}
                            @foreach($handnoteGroups as $handnoteTitle => $handnoteBooks)
                                <div class="product-item"><strong>{{ $handnoteTitle }}</strong></div>
                                <div class="product-item" style="margin-left: 4mm;">
                                    @foreach($handnoteBooks as $handnoteBook)
                                        {{ generateSubjectShortName($handnoteBook) }}{{ !$loop->last ? ', ' : '' }}
                                    @endforeach
                                </div>
                            @endforeach
                            {{-- Course groups: show the course name once, then short-form book names --}}
                            @foreach($courseGroups as $courseName => $courseBooks)
                                <div class="product-item"><strong>{{ $courseName }}</strong></div>
                                <div class="product-item" style="margin-left: 4mm;">
                                    @foreach($courseBooks as $courseBook)
                                        {{ $courseBook }}{{ !$loop->last ? ', ' : '' }}
                                    @endforeach
                                </div>
                            @endforeach
                            {{-- Fallback / misc items (legacy course_subject without a course parent) --}}
                            @if(!empty($bookItems))
                                <div class="product-item">
                                    @foreach($bookItems as $bookItem)
                                        {{ generateSubjectShortName($bookItem) }}{{ !$loop->last ? ', ' : '' }}
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach

                @if($purchaseChunk->count() === 1)
                    <div class="column" style="border: none;"></div>
                @endif
            </div>
        @endforeach
    </div>

    <!-- Download Button -->
    <div class="download-btn-container">
        <button id="downloadBtn" class="download-btn" onclick="downloadAsPdf()">
            Download PDF
        </button>
    </div>

    <!-- Load PDF Libraries -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>

    <script>
        let isGeneratingPdf = false;

        async function downloadAsPdf() {
            if (isGeneratingPdf) return;

            const btn = document.getElementById('downloadBtn');
            btn.disabled = true;
            btn.textContent = 'Generating PDF...';
            isGeneratingPdf = true;

            try {
                // Check if libraries are loaded
                if (typeof window.jspdf === 'undefined' || typeof html2canvas === 'undefined') {
                    throw new Error('PDF libraries not loaded. Please wait a moment and try again.');
                }

                // Get the page content
                const pageContent = document.querySelector('.page');

                if (!pageContent) {
                    throw new Error('Page content not found');
                }

                // Convert page content to canvas
                const canvas = await html2canvas(pageContent, {
                    scale: 4,
                    useCORS: true,
                    letterRendering: true,
                    backgroundColor: '#ffffff',
                    logging: false,
                    allowTaint: false,
                    width: pageContent.scrollWidth,
                    height: pageContent.scrollHeight
                });

                // Check if canvas is valid
                if (!canvas || canvas.width === 0 || canvas.height === 0) {
                    throw new Error('Canvas generation failed - got blank canvas');
                }

                // Create PDF
                const { jsPDF } = window.jspdf;
                const pdf = new jsPDF({
                    orientation: 'portrait',
                    unit: 'mm',
                    format: 'a4'
                });

                const imgData = canvas.toDataURL('image/jpeg', 0.95);

                if (!imgData || imgData.length < 100) {
                    throw new Error('Failed to convert canvas to image');
                }

                const imgWidth = 210; // A4 width in mm
                const pageHeight = 297; // A4 height in mm
                const imgHeight = (canvas.height * imgWidth) / canvas.width;
                let heightLeft = imgHeight;
                let position = 0;

                // Add first page
                pdf.addImage(imgData, 'JPEG', 0, position, imgWidth, imgHeight);
                heightLeft -= pageHeight;

                // Add additional pages if needed
                while (heightLeft > 0) {
                    position = heightLeft - imgHeight;
                    pdf.addPage();
                    pdf.addImage(imgData, 'JPEG', 0, position, imgWidth, imgHeight);
                    heightLeft -= pageHeight;
                }

                // Download PDF
                const filename = 'courier-slips-' + new Date().toISOString().slice(0, 19).replace(/:/g, '-') + '.pdf';
                pdf.save(filename);

            } catch (error) {
                console.error('PDF generation error:', error);
                alert('Failed to generate PDF: ' + error.message + '\n\nPlease try again or refresh the page.');
            } finally {
                btn.disabled = false;
                btn.textContent = 'Download PDF';
                isGeneratingPdf = false;
            }
        }

        // Auto-download when page loads (optional - remove if you want manual download)
        // window.addEventListener('load', () => {
        //     setTimeout(downloadAsPdf, 1000);
        // });
    </script>
</body>

</html>