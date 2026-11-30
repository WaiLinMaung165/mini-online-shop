<?php

namespace App\Exports;

use App\Models\Product;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithDrawings;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Events\AfterSheet;
use Override;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ProductsExport implements FromCollection, WithHeadings, WithMapping, WithDrawings, ShouldAutoSize, WithStyles, WithEvents
{
    protected ?Collection $products = null;

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        if ($this->products === null) {
            $this->products = Product::with(['category', 'inventory'])->get();
        }

        return $this->products;
    }

    #[Override]
    public function headings(): array
    {
        return [
            'Category',
            'Name',
            'Image',
            'Gender',
            'Price',
            'Stock Quantity',
            'Description',
        ];
    }

    #[Override]
    public function map($product): array
    {
        return [
            $product->category->name ?? 'Uncategorized',
            $product->name,
            '',
            $product->gender,
            $product->price,
            $product->inventory->stock_quantity ?? 0,
            $product->description,
        ];
    }

    #[Override]
    public function drawings()
    {
        $products = $this->collection();
        $drawings = [];

        $rowNumber = 2;
        foreach ($products as $product) {
            if ($product->image && Storage::disk('public')->exists($product->image)) {
                $drawing = new Drawing();
                $drawing->setName($product->name ?? 'Product Image');
                $drawing->setDescription($product->description ?? 'Product Image');
                $drawing->setPath(storage_path('app/public/' . $product->image));
                $drawing->setHeight(40);
                $drawing->setOffsetX(8);
                $drawing->setOffsetY(6);
                $drawing->setCoordinates('C' . $rowNumber);
                $drawings[] = $drawing;
            }
            $rowNumber++;
        }

        return $drawings;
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

            // A: Category, B: Name, D: Gender, G: Description
            'A' => ['alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT, 'vertical' => Alignment::VERTICAL_CENTER]],
            'B' => ['alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT, 'vertical' => Alignment::VERTICAL_CENTER]],
            'C' => ['alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT, 'vertical' => Alignment::VERTICAL_CENTER]],
            'D' => ['alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT, 'vertical' => Alignment::VERTICAL_CENTER]],

            // E: Price (right align & vertical center)
            'E' => [
                'font' => ['bold' => true],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_RIGHT,
                    'vertical' => Alignment::VERTICAL_CENTER,
                ],
            ],

            // F: Stock Quantity (right align or left align)
            'F' => [
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_RIGHT,
                    'vertical' => Alignment::VERTICAL_CENTER,
                ],
            ],

            // G: Description (wrap text & vertical center)
            'G' => [
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_LEFT,
                    'vertical' => Alignment::VERTICAL_CENTER,
                    'wrapText' => true,
                ],
            ],
        ];
    }

    #[Override]
    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $highestRow = $sheet->getHighestRow();
                $highestColumn = $sheet->getHighestColumn(); // G
                $cellRange = 'A1:' . $highestColumn . $highestRow;

                // Header height & freeze header
                $sheet->getRowDimension(1)->setRowHeight(28);
                $sheet->freezePane('A2');

                // Image column (C) & Description column (G) width control
                $sheet->getColumnDimension('C')->setAutoSize(false);
                $sheet->getColumnDimension('C')->setWidth(14);

                $sheet->getColumnDimension('G')->setAutoSize(false);
                $sheet->getColumnDimension('G')->setWidth(36);

                // Borders for entire table
                $sheet->getStyle($cellRange)->applyFromArray([
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => Border::BORDER_THIN,
                            'color' => ['rgb' => 'D0D7DE'],
                        ],
                    ],
                ]);

                // Row height enough for 40px image + padding (and multi-line description if needed)
                for ($row = 2; $row <= $highestRow; $row++) {
                    $descText = (string) $sheet->getCell("G{$row}")->getValue();
                    $descLines = max(1, (int) ceil(mb_strlen($descText) / 34));
                    $rowHeight = max(54, $descLines * 18 + 8);
                    $sheet->getRowDimension($row)->setRowHeight($rowHeight);
                }
            },
        ];
    }
}