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

class ServiceRequestsCourierSlipsExport implements FromCollection, WithHeadings, WithStyles, WithColumnWidths, WithEvents
{
    protected $requests;

    public function __construct($requests)
    {
        $this->requests = $requests;
    }

    public function collection()
    {
        $data = [];
        $slips = [];
        
        // Prepare all slip data
        foreach ($this->requests as $request) {
            // Get service name
            $serviceName = $request->service->name ?? 'N/A';
            
            // Calculate COD amount (if payment is not completed)
            $codAmount = 0;
            if ($request->purchase && $request->purchase->payment_status !== 'completed') {
                $codAmount = $request->purchase->total ?? 0;
            }
            
            // Get address
            if ($request->purchase) {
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
            } elseif ($request->user) {
                $addressParts = [];
                if ($request->user->address) $addressParts[] = $request->user->address;
                if ($request->user->thana) $addressParts[] = $request->user->thana;
                if ($request->user->district) $addressParts[] = $request->user->district;
                $address = implode(', ', array_filter($addressParts));
            } else {
                $address = 'N/A';
            }
            
            // Store slip data
            $slips[] = [
                'request_no' => $request->request_number,
                'name' => $request->purchase ? ($request->purchase->billing_name ?? 'N/A') : ($request->user->name ?? 'N/A'),
                'phone' => $request->purchase ? ($request->purchase->billing_phone ?? 'N/A') : ($request->user->phone ?? 'N/A'),
                'cod_due' => number_format($codAmount, 0),
                'address' => $address ?: 'N/A',
                'service' => $serviceName,
            ];
        }
        
        // Arrange slips in two columns
        for ($i = 0; $i < count($slips); $i += 2) {
            $slip1 = $slips[$i];
            $slip2 = isset($slips[$i + 1]) ? $slips[$i + 1] : null;
            
            // Column 1 data
            $col1 = "Request No: " . $slip1['request_no'] . "\n" .
                    "Name: " . $slip1['name'] . "\n" .
                    "Phone: " . $slip1['phone'] . "\n" .
                    "COD DUE: " . $slip1['cod_due'] . "\n" .
                    "Address: " . $slip1['address'] . "\n" .
                    "────────────────────\n" .
                    "Service:\n" . $slip1['service'];
            
            // Column 2 data
            $col2 = '';
            if ($slip2) {
                $col2 = "Request No: " . $slip2['request_no'] . "\n" .
                        "Name: " . $slip2['name'] . "\n" .
                        "Phone: " . $slip2['phone'] . "\n" .
                        "COD DUE: " . $slip2['cod_due'] . "\n" .
                        "Address: " . $slip2['address'] . "\n" .
                        "────────────────────\n" .
                        "Service:\n" . $slip2['service'];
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
            AfterSheet::class => function(AfterSheet $event) {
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

