<?php

namespace App\Exports;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class DynamicAdminExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles, WithEvents
{
    protected $request;
    protected bool $isMmk;
    protected float $rate;

    public function __construct(Request $request)
    {
        $this->request = $request;
        $this->isMmk = strtoupper((string) session('currency', 'USD')) === 'MMK';
        $this->rate = get_usd_to_mmk_rate();
    }

    public function collection()
    {
        $type = $this->request->get('type', 'order');
        $filter = $this->request->get('date_filter');

        if ($type === 'order' || $type === 'sales') {
            $query = Order::with([
                'user',
                'orderItems.product.inventory',
            ])->latest();

            if ($filter && $filter !== 'all') {
                if ($filter === 'custom' && $this->request->filled('start_date') && $this->request->filled('end_date')) {
                    $query->whereBetween('created_at', [
                        Carbon::parse($this->request->start_date)->startOfDay(),
                        Carbon::parse($this->request->end_date)->endOfDay(),
                    ]);
                } elseif ($filter === 'daily') {
                    $query->whereDate('created_at', Carbon::today());
                } elseif ($filter === 'weekly') {
                    $query->whereBetween('created_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()]);
                } elseif ($filter === 'monthly') {
                    $query->whereMonth('created_at', Carbon::now()->month)
                        ->whereYear('created_at', Carbon::now()->year);
                } elseif ($filter === 'yearly') {
                    $query->whereYear('created_at', Carbon::now()->year);
                }
            }

            if ($type === 'sales') {
                return $query->whereIn('status', ['Approved', 'Shipped', 'Completed'])->get();
            }

            return $query->get();
        } elseif ($type === 'product') {
            return Product::with(['category', 'inventory'])->get();
        } elseif ($type === 'user') {
            $users = User::all();
            $spentExpr = $this->isMmk
                ? 'COALESCE(total_amount_mmk, total_amount * exchange_rate)'
                : 'total_amount';

            return $users->map(function ($user) use ($spentExpr) {
                $user->user_role = Schema::hasColumn('users', 'role') ? ($user->role ?? 'Customer') : 'Customer';

                $user->successful_orders_count = Schema::hasTable('orders')
                    ? DB::table('orders')
                        ->where('user_id', $user->id)
                        ->whereIn('status', ['Approved', 'Shipped', 'Completed'])
                        ->count()
                    : 0;

                $user->total_spent_amount = Schema::hasTable('orders')
                    ? (float) DB::table('orders')
                        ->where('user_id', $user->id)
                        ->whereIn('status', ['Approved', 'Shipped', 'Completed'])
                        ->selectRaw("SUM({$spentExpr}) as total")
                        ->value('total')
                    : 0;

                $user->bad_comments_count = Schema::hasTable('comments')
                    ? DB::table('comments')
                        ->where('user_id', $user->id)
                        ->where('is_approved', 0)
                        ->count()
                    : 0;

                $user->bad_ratings_count = Schema::hasTable('ratings')
                    ? DB::table('ratings')
                        ->where('user_id', $user->id)
                        ->where('rating', '<=', 2)
                        ->count()
                    : 0;

                return $user;
            });
        } elseif ($type === 'category') {
            return Category::all();
        }

        return Order::latest()->get();
    }

    public function headings(): array
    {
        $type = $this->request->get('type', 'order');
        $unit = $this->isMmk ? 'MMK' : '$';

        if ($type === 'order') {
            return [
                'Order Code',
                'Customer Name',
                'Email',
                'Phone',
                'Shipping Address',
                'Ordered Items (Qty | Price | Stock)',
                "Total Amount ({$unit})",
                'Order Status',
                'Order Date',
            ];
        } elseif ($type === 'sales') {
            return [
                'Order Code',
                'Customer Name',
                'Email',
                'Sold Items (Qty x Unit Price)',
                'Total Items Qty',
                'Payment Method',
                'Payment Status',
                'Order Status',
                "Total Revenue ({$unit})",
                'Sale Date',
            ];
        } elseif ($type === 'product') {
            return ['ID', 'Product Name', "Price ({$unit})", 'Stock', 'Status', 'Category', 'Created Date'];
        } elseif ($type === 'user') {
            return [
                'ID',
                'Name',
                'Email',
                'Role',
                'Successful Orders',
                "Total Spent ({$unit})",
                'Bad Comments (Unapproved)',
                'Low Ratings (<= 2 Stars)',
                'Joined Date',
            ];
        } elseif ($type === 'category') {
            return ['ID', 'Category Name', 'Created At'];
        }

        return ['ID', 'Name', 'Created At'];
    }

    public function map($row): array
    {
        $type = $this->request->get('type', 'order');

        if ($type === 'order') {
            $orderRate = (float) ($row->exchange_rate ?: $this->rate);

            $itemsList = $row->orderItems->map(function ($item) use ($orderRate) {
                $productName = $item->product->name ?? 'Product Deleted';
                $currentStock = $item->product->inventory->stock_quantity ?? 0;
                $priceText = $this->isMmk
                    ? number_format((float) $item->price * $orderRate, 0) . ' MMK'
                    : '$' . number_format((float) $item->price, 2);

                return "• {$productName} (Qty: {$item->quantity} | Price: {$priceText} | Stock: {$currentStock})";
            })->implode("\n");

            $totalDisplay = $this->isMmk
                ? number_format((float) ($row->total_amount_mmk ?? ((float) $row->total_amount * $orderRate)), 0)
                : number_format((float) $row->total_amount, 2);

            return [
                $row->order_code ?? ('#' . $row->id),
                $row->user->name ?? 'Guest',
                $row->user->email ?? 'N/A',
                $row->phone ?? 'N/A',
                $row->shipping_address ?? 'N/A',
                $itemsList ?: 'No Items',
                $totalDisplay,
                $row->status,
                $row->created_at->format('d M Y, h:i A'),
            ];
        } elseif ($type === 'sales') {
            $orderRate = (float) ($row->exchange_rate ?: $this->rate);

            $itemsList = $row->orderItems->map(function ($item) use ($orderRate) {
                $productName = $item->product->name ?? 'Product Deleted';
                $priceText = $this->isMmk
                    ? number_format((float) $item->price * $orderRate, 0) . ' MMK'
                    : '$' . number_format((float) $item->price, 2);

                return "• {$productName} ({$item->quantity} x {$priceText})";
            })->implode("\n");

            $totalQty = $row->orderItems->sum('quantity');

            $paymentMethod = $row->payment_method
                ?? (strtoupper((string) ($row->currency ?? '')) === 'MMK' ? 'KPay' : 'Stripe');
            $paymentStatus = $row->payment_status
                ?? (in_array($row->status, ['Approved', 'Shipped', 'Completed']) ? 'Paid' : 'Pending');

            $totalDisplay = $this->isMmk
                ? number_format((float) ($row->total_amount_mmk ?? ((float) $row->total_amount * $orderRate)), 0)
                : number_format((float) $row->total_amount, 2);

            return [
                $row->order_code ?? ('#' . $row->id),
                $row->user->name ?? 'Guest',
                $row->user->email ?? 'N/A',
                $itemsList ?: 'No Items',
                $totalQty,
                $paymentMethod,
                $paymentStatus,
                $row->status,
                $totalDisplay,
                $row->created_at->format('d M Y, h:i A'),
            ];
        } elseif ($type === 'product') {
            $stockQty = $row->inventory->stock_quantity ?? 0;
            $stockStatus = 'In Stock';
            if ($stockQty <= 0) {
                $stockStatus = 'Out of Stock';
            } elseif ($stockQty < 3) {
                $stockStatus = 'Low Stock (< 3)';
            }

            $priceDisplay = $this->isMmk
                ? number_format((float) $row->price * $this->rate, 0)
                : number_format((float) $row->price, 2);

            return [
                $row->id,
                $row->name,
                $priceDisplay,
                $stockQty,
                $stockStatus,
                $row->category->name ?? 'N/A',
                $row->created_at->format('Y-m-d H:i:s'),
            ];
        } elseif ($type === 'user') {
            $spentDisplay = $this->isMmk
                ? number_format((float) $row->total_spent_amount, 0)
                : number_format((float) $row->total_spent_amount, 2);

            return [
                $row->id,
                $row->name,
                $row->email,
                ucfirst($row->user_role),
                $row->successful_orders_count,
                $spentDisplay,
                $row->bad_comments_count,
                $row->bad_ratings_count,
                $row->created_at->format('Y-m-d H:i:s'),
            ];
        } elseif ($type === 'category') {
            return [
                $row->id,
                $row->name,
                $row->created_at->format('Y-m-d H:i:s'),
            ];
        }

        return [$row->id, $row->name, $row->created_at];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => [
                    'bold' => true,
                    'size' => 11,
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
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $type = $this->request->get('type', 'order');
                $highestRow = $sheet->getHighestRow();
                $highestColumn = $sheet->getHighestColumn();
                $cellRange = 'A1:' . $highestColumn . $highestRow;

                $sheet->getRowDimension(1)->setRowHeight(28);
                $sheet->freezePane('A2');

                $sheet->getStyle($cellRange)->applyFromArray([
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => Border::BORDER_THIN,
                            'color' => ['rgb' => 'D0D7DE'],
                        ],
                    ],
                ]);

                if ($highestRow >= 2) {
                    $sheet->getStyle('A2:' . $highestColumn . $highestRow)->applyFromArray([
                        'alignment' => [
                            'horizontal' => Alignment::HORIZONTAL_LEFT,
                            'vertical' => Alignment::VERTICAL_CENTER,
                        ],
                    ]);
                }

                if ($type === 'order') {
                    $sheet->getColumnDimension('E')->setAutoSize(false);
                    $sheet->getColumnDimension('E')->setWidth(28);
                    $sheet->getStyle('E2:E' . $highestRow)->getAlignment()->setWrapText(true);

                    $sheet->getColumnDimension('F')->setAutoSize(false);
                    $sheet->getColumnDimension('F')->setWidth(48);
                    $sheet->getStyle('F2:F' . $highestRow)->getAlignment()->setWrapText(true);

                    if ($highestRow >= 2) {
                        $sheet->getStyle('G2:G' . $highestRow)->applyFromArray([
                            'font' => ['bold' => true],
                            'alignment' => [
                                'horizontal' => Alignment::HORIZONTAL_RIGHT,
                                'vertical' => Alignment::VERTICAL_CENTER,
                            ],
                        ]);
                    }

                    for ($row = 2; $row <= $highestRow; $row++) {
                        $itemsText = (string) $sheet->getCell("F{$row}")->getValue();
                        $lineCount = substr_count($itemsText, "\n") + 1;
                        $sheet->getRowDimension($row)->setRowHeight(max(24, $lineCount * 18 + 6));
                    }
                } elseif ($type === 'sales') {
                    $sheet->getColumnDimension('D')->setAutoSize(false);
                    $sheet->getColumnDimension('D')->setWidth(42);
                    $sheet->getStyle('D2:D' . $highestRow)->getAlignment()->setWrapText(true);

                    if ($highestRow >= 2) {
                        $sheet->getStyle('I2:I' . $highestRow)->applyFromArray([
                            'font' => ['bold' => true],
                            'alignment' => [
                                'horizontal' => Alignment::HORIZONTAL_RIGHT,
                                'vertical' => Alignment::VERTICAL_CENTER,
                            ],
                        ]);
                    }

                    for ($row = 2; $row <= $highestRow; $row++) {
                        $itemsText = (string) $sheet->getCell("D{$row}")->getValue();
                        $lineCount = substr_count($itemsText, "\n") + 1;
                        $sheet->getRowDimension($row)->setRowHeight(max(24, $lineCount * 18 + 6));
                    }
                } else {
                    for ($row = 2; $row <= $highestRow; $row++) {
                        $sheet->getRowDimension($row)->setRowHeight(22);
                    }
                }
            },
        ];
    }
}
