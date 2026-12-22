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

class OrdersExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithColumnWidths
{
    protected $orders;

    public function __construct($orders)
    {
        $this->orders = $orders;
    }

    public function collection()
    {
        return $this->orders;
    }

    public function headings(): array
    {
        return [
            'Invoice Number',
            'Date',
            'Customer Name',
            'Customer Email',
            'Customer Phone',
            'Item Type',
            'Item Title',
            'Subtotal',
            'Discount',
            'Tax',
            'Total',
            'Payment Method',
            'Payment Status',
            'Order Status',
        ];
    }

    public function map($order): array
    {
        $user = $order->user;
        
        return [
            $order->invoice_number,
            $order->purchased_at->format('Y-m-d H:i:s'),
            $user ? $user->name : 'N/A',
            $user ? $user->email : 'N/A',
            $user ? $user->phone : 'N/A',
            ucfirst($order->item_type),
            $order->item_title,
            number_format($order->subtotal, 2),
            number_format($order->discount, 2),
            number_format($order->tax, 2),
            number_format($order->total, 2),
            $order->payment_method ?? 'N/A',
            ucfirst($order->payment_status),
            ucfirst($order->status),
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
            'A' => 20, // Invoice Number
            'B' => 20, // Date
            'C' => 25, // Customer Name
            'D' => 30, // Customer Email
            'E' => 18, // Customer Phone
            'F' => 15, // Item Type
            'G' => 40, // Item Title
            'H' => 15, // Subtotal
            'I' => 15, // Discount
            'J' => 15, // Tax
            'K' => 15, // Total
            'L' => 18, // Payment Method
            'M' => 18, // Payment Status
            'N' => 18, // Order Status
        ];
    }
}























