<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class CourierSlipsExport implements FromCollection, WithHeadings, WithStyles, WithColumnWidths, WithEvents
{
    protected $purchases;

    public function __construct($purchases)
    {
        $this->purchases = $purchases;
    }

    public function collection()
    {
        $data = [];
        $slips = [];

        // Prepare all slip data
        foreach ($this->purchases as $purchase) {
            // Extract book items using relational structure
            $handnoteGroups = []; // keyed by main handnote title → array of short-form labels
            $courseGroups = []; // keyed by course title → array of short-form book labels
            $bookItems = []; // legacy / misc items

            // Index all items by id for parent lookups (course / subject titles)
            $itemsById = $purchase->purchaseItems->keyBy('id');

            foreach ($purchase->purchaseItems as $purchaseItem) {
                // Soft-copy books are digital-only — exclude from courier slips
                if ($purchaseItem->book && $purchaseItem->book->hasPrice() && !$purchaseItem->book->isSoftCopy()) {
                    if ($purchaseItem->isHandnote()) {
                        $shortTitle = generateSubjectShortName($purchaseItem->item_title);
                        $bookVersion = ucfirst($purchaseItem->book->book_version);
                        $quantity = $purchaseItem->quantity;

                        $label = $quantity > 1
                            ? $shortTitle . ' (' . $bookVersion . ' * ' . $quantity . ')'
                            : $shortTitle . ' (' . $bookVersion . ')';

                        $handnoteTitle = $purchaseItem->book->handnote->title ?? $purchaseItem->item_title;
                        $handnoteGroups[$handnoteTitle][] = $label;

                    } elseif ($purchaseItem->isCourseSubject()) {
                        // Legacy: book directly on course_subject
                        $title = $purchaseItem->item_title;
                        $bookVersion = ucfirst($purchaseItem->book->book_version);
                        $quantity = $purchaseItem->quantity;

                        if ($quantity > 1) {
                            $bookItems[] = $title . ' (' . $bookVersion . ' * ' . $quantity . ')';
                        } else {
                            $bookItems[] = str_contains($title, $bookVersion)
                                ? $title
                                : $title . ' (' . $bookVersion . ')';
                        }
                    }
                }

                // Course books from flat purchaseItems (reliable; no children dependency)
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

            // Build products string:
            // — Each handnote group: title on its own line, then indented short-form books
            // — Each course group: course name on its own line, then indented short-form books
            // — Misc/legacy books appended at the end
            $productLines = [];

            foreach ($handnoteGroups as $handnoteTitle => $handnoteBooks) {
                $productLines[] = $handnoteTitle;
                $productLines[] = '  ' . implode(', ', $handnoteBooks);
            }

            foreach ($courseGroups as $courseName => $courseBooks) {
                $productLines[] = $courseName;
                $productLines[] = '  ' . implode(', ', $courseBooks);
            }

            if (!empty($bookItems)) {
                $productLines[] = implode(', ', $bookItems);
            }

            // Skip purchases with no physical books (soft-copy only)
            if (empty($productLines)) {
                continue;
            }

            $products = implode("\n", $productLines);


            // Calculate COD amount (split: only remaining is_cod books + courier)
            $codAmount = 0;
            if ($purchase->payment_method === 'split') {
                $codAmount = (float) ($purchase->calculateSplitPaymentAmounts()['cod'] ?? 0);
            } elseif ($purchase->payment_method === 'cod') {
                $codAmount = (float) $purchase->books_total_amount;
            }

            // Get address - prioritize billing address if it exists (for custom admissions and guest orders)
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

            // Store slip data
            $slips[] = [
                'order_no' => $purchase->invoice_number,
                'name' => $purchase->user ? $purchase->user->name : ($purchase->billing_name ?? 'N/A'),
                'phone' => $purchase->user ? $purchase->user->phone : ($purchase->billing_phone ?? 'N/A'),
                'cod_due' => number_format($codAmount, 0),
                'address' => $address ?: 'N/A',
                'products' => $products,
            ];
        }

        // Arrange slips in two columns
        for ($i = 0; $i < count($slips); $i += 2) {
            $slip1 = $slips[$i];
            $slip2 = isset($slips[$i + 1]) ? $slips[$i + 1] : null;

            // Column 1 data
            $col1 = "Order No: " . $slip1['order_no'] . "\n" .
                "Name: " . $slip1['name'] . "\n" .
                "Phone: " . $slip1['phone'] . "\n" .
                "COD DUE: " . $slip1['cod_due'] . "\n" .
                "Address: " . $slip1['address'] . "\n" .
                "────────────────────\n" .
                "Products:\n" . $slip1['products'];

            // Column 2 data
            $col2 = '';
            if ($slip2) {
                $col2 = "Order No: " . $slip2['order_no'] . "\n" .
                    "Name: " . $slip2['name'] . "\n" .
                    "Phone: " . $slip2['phone'] . "\n" .
                    "COD DUE: " . $slip2['cod_due'] . "\n" .
                    "Address: " . $slip2['address'] . "\n" .
                    "────────────────────\n" .
                    "Products:\n" . $slip2['products'];
            }

            $data[] = [
                'column1' => $col1,
                'column2' => $col2,
            ];

            // Add empty row for spacing
            if ($i + 2 < count($slips)) {
                $data[] = [
                    'column1' => '',
                    'column2' => '',
                ];
            }
        }

        return collect($data);
    }

    public function headings(): array
    {
        return ['Courier Slip 1', 'Courier Slip 2'];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            // Style the first row (header)
            1 => [
                'font' => ['bold' => true, 'size' => 12],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '3bc0c3'],
                ],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical' => Alignment::VERTICAL_CENTER,
                ],
            ],
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 50,
            'B' => 50,
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();

                // Get the highest row number
                $highestRow = $sheet->getHighestRow();

                // Apply border and alignment to all cells
                $sheet->getStyle('A1:B' . $highestRow)->applyFromArray([
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => Border::BORDER_THIN,
                            'color' => ['rgb' => '000000'],
                        ],
                    ],
                    'alignment' => [
                        'vertical' => Alignment::VERTICAL_TOP,
                        'wrapText' => true,
                    ],
                ]);

                // Set row heights for better readability
                for ($i = 2; $i <= $highestRow; $i++) {
                    $sheet->getRowDimension($i)->setRowHeight(-1); // Auto height
                }

                // Set header row height
                $sheet->getRowDimension(1)->setRowHeight(25);
            },
        ];
    }
}




