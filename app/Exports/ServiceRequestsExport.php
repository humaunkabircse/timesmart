<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;

class ServiceRequestsExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithColumnWidths
{
    protected $requests;

    public function __construct($requests)
    {
        $this->requests = $requests;
    }

    public function collection()
    {
        return $this->requests;
    }

    public function headings(): array
    {
        return [
            'Request Number',
            'Service Name',
            'Customer Name',
            'Customer Email',
            'Customer Phone',
            'Amount',
            'Payment Status',
            'Request Status',
            'Date',
        ];
    }

    public function map($request): array
    {
        $purchase = $request->purchase;
        
        return [
            $request->request_number,
            $request->service->name ?? 'N/A',
            $purchase->billing_name ?? ($request->user->name ?? 'N/A'),
            $purchase->billing_email ?? ($request->user->email ?? 'N/A'),
            $purchase->billing_phone ?? ($request->user->phone ?? 'N/A'),
            number_format($purchase->total ?? 0, 2),
            ucfirst($purchase->payment_status ?? 'pending'),
            ucfirst(str_replace('_', ' ', $request->status ?? 'pending')),
            $request->created_at->format('Y-m-d H:i:s'),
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
            'A' => 20, // Request Number
            'B' => 30, // Service Name
            'C' => 25, // Customer Name
            'D' => 30, // Customer Email
            'E' => 18, // Customer Phone
            'F' => 15, // Amount
            'G' => 18, // Payment Status
            'H' => 18, // Request Status
            'I' => 20, // Date
        ];
    }
}



