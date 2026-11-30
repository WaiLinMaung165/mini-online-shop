<?php

namespace App\Exports;

use App\Models\Order;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Events\AfterSheet;
use Override;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class OrdersExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles, WithEvents
{
    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return Order::with(['user', 'orderItems.product', 'payment.paymentMethod'])
            ->latest()
            ->get();
    }

    #[Override]
    public function headings(): array
    {
        return [
            'Order Code',
            'Customer Name',
            'Customer Email',
            'Phone',
            'Shipping Address',
            'Purchased Items (Qty x Price)',
            'Total Amount ($)',
            'Payment Method',
            'Payment Status',
            'Order Status',
            'Order Date',
        ];
    }

    #[Override]
    public function map($order): array
    {
        $itemsList = $order->orderItems->map(function ($item) {
            $productName = $item->product->name ?? 'Product Deleted';
            return "• {$productName} (Qty: {$item->quantity} | Price: $" . number_format($item->price, 2) . ")";
        })->implode("\n");

        return [
            $order->order_code,
            $order->user->name ?? 'Guest',
            $order->user->email ?? 'N/A',
            $order->phone,
            $order->shipping_address,
            $itemsList,
            number_format($order->total_amount, 2),
            $order->payment->paymentMethod->name ?? 'N/A',
            $order->payment->status ?? 'N/A',
            $order->status,
            $order->created_at->format('d M Y, h:i A'),
        ];
    }

    #[Override]
    public function styles(Worksheet $sheet)
    {
        return [
            // Header row (Row 1)
            1 => [
                'font' => [
                    'bold' => true,
                    'size' => 12,
                    'color' => ['rgb' => 'FFFFFF'],
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '198754'],
                ],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_LEFT,
                    'vertical' => Alignment::VERTICAL_CENTER,
                ],
            ],

            // A: Order Code, B: Customer Name, C: Customer Email, D: Phone, E: Shipping Address
            'A' => ['alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT, 'vertical' => Alignment::VERTICAL_CENTER]],
            'B' => ['alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT, 'vertical' => Alignment::VERTICAL_CENTER]],
            'C' => ['alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT, 'vertical' => Alignment::VERTICAL_CENTER]],
            'D' => ['alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT, 'vertical' => Alignment::VERTICAL_CENTER]],
            'E' => ['alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT, 'vertical' => Alignment::VERTICAL_CENTER]],

            // F: Purchased Items (multi-line wrap)
            'F' => [
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_LEFT,
                    'vertical' => Alignment::VERTICAL_CENTER,
                    'wrapText' => true,
                ],
            ],

            // G: Total Amount ($) - right align & vertical center (ညာကပ်မထားချင်ရင် HORIZONTAL_LEFT ပြောင်းနိုင်ပါတယ်)
            'G' => [
                'font' => [
                    'bold' => true,
                ],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_RIGHT,
                    'vertical' => Alignment::VERTICAL_CENTER,
                ],
            ],

            // H: Payment Method, I: Payment Status, J: Order Status, K: Order Date
            'H' => ['alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT, 'vertical' => Alignment::VERTICAL_CENTER]],
            'I' => ['alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT, 'vertical' => Alignment::VERTICAL_CENTER]],
            'J' => ['alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT, 'vertical' => Alignment::VERTICAL_CENTER]],
            'K' => ['alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT, 'vertical' => Alignment::VERTICAL_CENTER]],
        ];
    }

    #[Override]
    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $highestRow = $sheet->getHighestRow();
                $highestColumn = $sheet->getHighestColumn(); // K
                $cellRange = 'A1:' . $highestColumn . $highestRow;

                // Header height & freeze header
                $sheet->getRowDimension(1)->setRowHeight(28);
                $sheet->freezePane('A2');

                // Purchased Items column (F) width so multi-line text stays readable
                $sheet->getColumnDimension('F')->setAutoSize(false);
                $sheet->getColumnDimension('F')->setWidth(42);

                // Borders for entire table
                $sheet->getStyle($cellRange)->applyFromArray([
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => Border::BORDER_THIN,
                            'color' => ['rgb' => 'D0D7DE'],
                        ],
                    ],
                ]);

                // Adjust row height based on number of lines in Purchased Items (Column F)
                for ($row = 2; $row <= $highestRow; $row++) {
                    $cellValue = (string) $sheet->getCell("F{$row}")->getValue();
                    $lineCount = substr_count($cellValue, "\n") + 1;
                    $rowHeight = max(24, $lineCount * 18 + 6);
                    $sheet->getRowDimension($row)->setRowHeight($rowHeight);
                }
            },
        ];
    }
}
