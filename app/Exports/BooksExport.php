<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class BooksExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithColumnWidths, WithEvents
{
    protected $purchases;

    public function __construct($purchases)
    {
        $this->purchases = $purchases;
    }

    public function collection()
    {
        return $this->purchases;
    }

    public function headings(): array
    {
        return [
            'Date',
            'Invoice Number',
            'Customer Name',
            'Customer Phone',
            'Order Type',
            'Item Title',
            'Subtotal',
            'Discount',
            'Total',
            'Payment Type',
            'Payment Status',
            'Order Status',
            'Shipping Status',
            'Order Method',
            'Order ID',
        ];
    }

    public function map($purchase): array
    {
        $user = $purchase->user;

        return [
            $purchase->purchased_at->format('Y-m-d'),
            $purchase->invoice_number,
            $user ? $user->name : ($purchase->billing_name ?? 'N/A'),
            $user ? $user->phone : ($purchase->billing_phone ?? 'N/A'),
            $this->resolveOrderType($purchase),
            $this->resolveItemTitle($purchase),
            number_format((float) $purchase->books_subtotal, 2),
            number_format((float) $purchase->discount, 2),
            number_format((float) $purchase->books_order_total, 2),
            $purchase->payment_type,
            $purchase->books_payment_status,
            ucfirst($purchase->status),
            $this->resolveShippingStatus($purchase),
            $purchase->order_method,
            $purchase->export_order_id,
        ];
    }

    protected function resolveOrderType($purchase): string
    {
        $hasHandnote = false;
        $hasCourseBooks = false;
        $handnoteCopyTypes = [];

        foreach ($purchase->purchaseItems as $purchaseItem) {
            if ($purchaseItem->book && $purchaseItem->book->hasPrice()) {
                if ($purchaseItem->isHandnote()) {
                    $hasHandnote = true;

                    $bookTypeLabel = $this->bookTypeLabel($purchaseItem->book);
                    if ($bookTypeLabel) {
                        $handnoteCopyTypes[$bookTypeLabel] = true;
                    }
                } elseif ($purchaseItem->isCourseSubject()) {
                    $hasCourseBooks = true;
                }
            }

            if ($purchaseItem->item_type === 'course_subject' && $purchaseItem->relationLoaded('children')) {
                foreach ($purchaseItem->children as $child) {
                    if ($child->item_type === 'course_book' && $child->book && $child->book->hasPrice()) {
                        $hasCourseBooks = true;
                    }
                }
            }
        }

        if ($hasHandnote && $hasCourseBooks) {
            return 'Mixed';
        }
        if ($hasCourseBooks) {
            return 'Course Book';
        }
        if ($hasHandnote) {
            $orderType = 'Handnote';
            if (!empty($handnoteCopyTypes)) {
                $orderType .= ' (' . implode(', ', array_keys($handnoteCopyTypes)) . ')';
            }

            return $orderType;
        }

        return 'Unknown';
    }

    protected function resolveItemTitle($purchase): string
    {
        $bookItems = [];

        foreach ($purchase->purchaseItems as $purchaseItem) {
            if ($purchaseItem->book && $purchaseItem->book->hasPrice()) {
                if ($purchaseItem->isHandnote()) {
                    $bookTypeLabel = $this->bookTypeLabel($purchaseItem->book);
                    $qty = $purchaseItem->quantity ?? 1;
                    $parts = array_filter([
                        $bookTypeLabel,
                        $qty > 1 ? '× ' . $qty : null,
                    ]);
                    $suffix = !empty($parts) ? ' (' . implode(' ', $parts) . ')' : '';
                    $bookItems[] = $purchaseItem->item_title . $suffix;
                } elseif ($purchaseItem->isCourseSubject()) {
                    $bookItems[] = $purchaseItem->item_title
                        . ' (' . $purchaseItem->book->book_version . ')';
                }
            }

            if ($purchaseItem->item_type === 'course_subject' && $purchaseItem->relationLoaded('children')) {
                foreach ($purchaseItem->children as $child) {
                    if ($child->item_type === 'course_book' && $child->book && $child->book->hasPrice()) {
                        $bookItems[] = $child->item_title;
                    }
                }
            }
        }

        return !empty($bookItems)
            ? implode(', ', $bookItems)
            : ($purchase->item_title ?? 'N/A');
    }

    protected function resolveShippingStatus($purchase): string
    {
        if ($purchase->shipping_status) {
            return ucfirst($purchase->shipping_status);
        }

        foreach ($purchase->purchaseItems as $purchaseItem) {
            if ($purchaseItem->book && $purchaseItem->book->isSoftCopy()) {
                return 'Soft Copy';
            }

            if ($purchaseItem->item_type === 'course_subject' && $purchaseItem->relationLoaded('children')) {
                foreach ($purchaseItem->children as $child) {
                    if ($child->book && $child->book->isSoftCopy()) {
                        return 'Soft Copy';
                    }
                }
            }
        }

        return 'N/A';
    }

    protected function bookTypeLabel($book): ?string
    {
        if ($book->isPrintCopy()) {
            return 'Print Copy';
        }
        if ($book->isSoftCopy()) {
            return 'Soft Copy';
        }

        return null;
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => [
                    'bold' => true,
                    'size' => 12,
                    'color' => ['rgb' => 'FFFFFF']
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '4472C4']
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
            'A' => 12, // Date
            'B' => 16, // Invoice Number
            'C' => 22, // Customer Name
            'D' => 16, // Customer Phone
            'E' => 22, // Order Type
            'F' => 45, // Item Title
            'G' => 12, // Subtotal
            'H' => 12, // Discount
            'I' => 12, // Total
            'J' => 14, // Payment Type
            'K' => 16, // Payment Status
            'L' => 14, // Order Status
            'M' => 16, // Shipping Status
            'N' => 14, // Order Method
            'O' => 10, // Order ID
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $startRow = $sheet->getHighestRow() + 2;

                $orderAmount = $this->purchases->sum(fn ($p) => (float) $p->books_subtotal);
                $courierAmount = $this->purchases->sum(fn ($p) => (float) $p->courier_charge);
                $discountAmount = $this->purchases->sum(fn ($p) => (float) $p->discount);
                $receivedAmount = $this->purchases->sum(fn ($p) => (float) $p->books_order_total);

                $summaryRows = [
                    ['Total Orders', $this->purchases->count()],
                    ['Total Received', number_format(round($receivedAmount, 0), 0)],
                    ['Courier Charges', number_format(round($courierAmount, 0), 0)],
                    ['Discount Amount', number_format(round($discountAmount, 0), 0)],
                    ['Net Received', number_format(round($orderAmount, 0), 0)],
                ];

                foreach ($summaryRows as $index => $row) {
                    $excelRow = $startRow + $index;
                    $sheet->setCellValue('A' . $excelRow, $row[0]);
                    $sheet->setCellValue('B' . $excelRow, $row[1]);
                    $sheet->getStyle('A' . $excelRow . ':B' . $excelRow)->getFont()->setBold(true);
                }
            },
        ];
    }
}
