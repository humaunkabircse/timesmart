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

class AdmissionsExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithColumnWidths, WithEvents
{
    protected $enrollments;

    public function __construct($enrollments)
    {
        $this->enrollments = $enrollments;
    }

    public function collection()
    {
        return $this->enrollments;
    }

    public function headings(): array
    {
        return [
            'Date',
            'Invoice Number',
            'Customer Name',
            'Customer Email',
            'Customer Phone',
            'Course',
            'Subject',
            'Amount',
            'Admission Status',
            'Payment Status',
            'Order Method',
            'Order ID',
        ];
    }

    public function map($enrollment): array
    {
        $user = $enrollment->user;
        $course = $enrollment->course;
        $batch = $enrollment->batch;
        $purchase = $enrollment->purchase;

        return [
            $enrollment->enrolled_at->format('Y-m-d'),
            $purchase ? $purchase->invoice_number : 'N/A',
            $user ? $user->name : 'N/A',
            $user ? $user->email : 'N/A',
            $user ? $user->phone : 'N/A',
            $course ? $course->title : 'N/A',
            $enrollment->enrollmentSubjects->map(function ($es) {
                return $es->subject ? $es->subject->name : 'N/A';
            })->implode(', '),
            number_format((float) $enrollment->total_price, 2),
            ucfirst(str_replace('_', ' ', $enrollment->admission_status)),
            ucfirst(str_replace('_', ' ', $enrollment->payment_status)),
            $purchase ? $purchase->order_method : 'N/A',
            $purchase ? $purchase->export_order_id : '',
        ];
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
                    'startColor' => ['rgb' => '3bc0c3']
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
            'A' => 15, // Date
            'B' => 20, // Invoice Number
            'C' => 25, // Customer Name
            'D' => 30, // Customer Email
            'E' => 18, // Customer Phone
            'F' => 30, // Course
            'G' => 35, // Subject
            'H' => 15, // Amount
            'I' => 20, // Admission Status
            'J' => 18, // Payment Status
            'K' => 14, // Order Method
            'L' => 18, // Order ID
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $startRow = $sheet->getHighestRow() + 2;

                $uniquePurchases = $this->enrollments->pluck('purchase')->filter()->unique('id');
                $orderAmount = $uniquePurchases->sum(fn ($p) => (float) $p->subtotal);
                $courierAmount = $uniquePurchases->sum(fn ($p) => (float) $p->courier_charge);
                $discountAmount = $uniquePurchases->sum(fn ($p) => (float) $p->discount);
                $receivedAmount = $uniquePurchases->sum(fn ($p) => (float) $p->total);

                $summaryRows = [
                    ['Total Orders', $this->enrollments->count()],
                    ['Total Received', number_format((float) $receivedAmount, 2)],
                    ['Courier Charges', number_format((float) $courierAmount, 2)],
                    ['Discount Amount', number_format((float) $discountAmount, 2)],
                    ['Net Received', number_format((float) $orderAmount, 2)],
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
