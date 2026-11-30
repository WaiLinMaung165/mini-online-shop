<?php

namespace App\Http\Controllers\Admin;

use App\Exports\DynamicAdminExport;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Inventory;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Maatwebsite\Excel\Facades\Excel;

class AdminReportController extends Controller
{
    public function index(Request $request)
    {
        try {
            $type = $request->get('type', 'order');
            $currency = strtoupper((string) session('currency', 'USD'));
            $isMmk = $currency === 'MMK';
            $rate = get_usd_to_mmk_rate();

            $chartLabels = [];
            $chartData = [];
            $summaryCounts = [];
            $lowStockProducts = [];
            $productAnalytics = [];
            $userAnalytics = [];

            $filter = $request->get('date_filter');

            $orderQuery = Order::query();
            if (($type === 'order' || $type === 'sales') && $filter && $filter !== 'all') {
                if ($filter === 'custom' && $request->filled('start_date') && $request->filled('end_date')) {
                    $orderQuery->whereBetween('created_at', [
                        Carbon::parse($request->start_date)->startOfDay(),
                        Carbon::parse($request->end_date)->endOfDay()
                    ]);
                } elseif ($filter === 'daily') {
                    $orderQuery->whereDate('created_at', Carbon::today());
                } elseif ($filter === 'weekly') {
                    $orderQuery->whereBetween('created_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()]);
                } elseif ($filter === 'monthly') {
                    $orderQuery->whereMonth('created_at', Carbon::now()->month)
                        ->whereYear('created_at', Carbon::now()->year);
                } elseif ($filter === 'yearly') {
                    $orderQuery->whereYear('created_at', Carbon::now()->year);
                }
            }

            if ($type === 'order') {
                $summaryCounts = [
                    'Pending' => (clone $orderQuery)->where('status', 'Pending')->count(),
                    'Approved' => (clone $orderQuery)->where('status', 'Approved')->count(),
                    'Shipped' => (clone $orderQuery)->where('status', 'Shipped')->count(),
                    'Completed' => (clone $orderQuery)->where('status', 'Completed')->count(),
                    'Cancelled' => (clone $orderQuery)->where('status', 'Cancelled')->count(),
                ];

                $chartLabels = array_keys($summaryCounts);
                $chartData = array_values($summaryCounts);
            } elseif ($type === 'sales') {
                $salesSumExpr = $isMmk
                    ? 'COALESCE(total_amount_mmk, total_amount * exchange_rate)'
                    : 'total_amount';

                $completedOrders = (clone $orderQuery)->whereIn('status', ['Approved', 'Shipped', 'Completed']);

                $totalRevenue = (float) (clone $completedOrders)
                    ->selectRaw("SUM({$salesSumExpr}) as total")
                    ->value('total');
                $successfulOrders = (clone $completedOrders)->count();

                $summaryCounts = [
                    'Total Revenue' => $isMmk
                        ? number_format($totalRevenue, 0) . ' MMK'
                        : '$' . number_format($totalRevenue, 2),
                    'Successful Orders' => $successfulOrders,
                ];

                if ($filter === 'daily') {
                    $chartLabels = ['Today Revenue'];
                    $chartData = [$totalRevenue];
                } elseif ($filter === 'weekly' || $filter === 'monthly' || $filter === 'custom') {
                    $salesByDate = (clone $completedOrders)
                        ->selectRaw("DATE(created_at) as date, SUM({$salesSumExpr}) as total")
                        ->groupBy('date')
                        ->orderBy('date', 'asc')
                        ->get();

                    $chartLabels = $salesByDate->pluck('date')->toArray();
                    $chartData = $salesByDate->pluck('total')->map(fn($v) => (float) $v)->toArray();
                } else {
                    $chartLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
                    for ($m = 1; $m <= 12; $m++) {
                        $chartData[] = (float) (clone $completedOrders)
                            ->whereYear('created_at', Carbon::now()->year)
                            ->whereMonth('created_at', $m)
                            ->selectRaw("SUM({$salesSumExpr}) as total")
                            ->value('total');
                    }
                }
            } elseif ($type === 'product') {
                // 1. Stock Status Counts
                $inStock = Product::whereHas('inventory', fn($q) => $q->where('stock_quantity', '>=', 3))->count();
                $lowStock = Product::whereHas('inventory', fn($q) => $q->where('stock_quantity', '>', 0)->where('stock_quantity', '<', 3))->count();
                $outOfStock = Product::where(function ($query) {
                    $query->whereDoesntHave('inventory')
                        ->orWhereHas('inventory', fn($q) => $q->where('stock_quantity', '<=', 0));
                })->count();

                // Total Stock Valuation (Price * Stock Quantity)
                $totalValuationUsd = (float) (DB::table('products')
                    ->join('inventories', 'products.id', '=', 'inventories.product_id')
                    ->selectRaw('SUM(products.price * inventories.stock_quantity) as total_value')
                    ->value('total_value') ?? 0);

                $totalValuation = $isMmk ? ($totalValuationUsd * $rate) : $totalValuationUsd;

                $summaryCounts = [
                    'Total Products' => Product::count(),
                    'In Stock' => $inStock,
                    'Low Stock (< 3)' => $lowStock,
                    'Out of Stock' => $outOfStock,
                    'Stock Value' => $isMmk
                        ? number_format($totalValuation, 0) . ' MMK'
                        : '$' . number_format($totalValuation, 2),
                ];

                $chartLabels = ['In Stock', 'Low Stock (< 3)', 'Out of Stock'];
                $chartData = [$inStock, $lowStock, $outOfStock];

                // Low / Out of Stock List
                $lowStockProducts = Product::with('inventory')
                    ->whereHas('inventory', fn($q) => $q->where('stock_quantity', '<', 3))
                    ->get()
                    ->map(fn($p) => [
                        'name' => $p->name,
                        'stock' => $p->inventory->stock_quantity ?? 0
                    ])->toArray();

                // 2. Top-Selling / Best-Selling Products (Top 5)
                $topSelling = [];
                if (Schema::hasTable('order_items')) {
                    $topSelling = DB::table('order_items')
                        ->join('products', 'order_items.product_id', '=', 'products.id')
                        ->join('orders', 'order_items.order_id', '=', 'orders.id')
                        ->whereIn('orders.status', ['Approved', 'Shipped', 'Completed'])
                        ->select(
                            'products.name',
                            DB::raw('SUM(order_items.quantity) as total_sold'),
                            DB::raw('SUM(order_items.quantity * order_items.price) as total_revenue')
                        )
                        ->groupBy('products.id', 'products.name')
                        ->orderByDesc('total_sold')
                        ->limit(5)
                        ->get()
                        ->toArray();
                }

                // 3. Dead Stock / Zero Sales Products
                $soldProductIds = Schema::hasTable('order_items')
                    ? DB::table('order_items')->pluck('product_id')->unique()->toArray()
                    : [];

                $deadStock = Product::with(['category', 'inventory'])
                    ->whereNotIn('id', $soldProductIds)
                    ->get()
                    ->map(fn($p) => [
                        'name' => $p->name,
                        'category' => $p->category->name ?? 'N/A',
                        'stock' => $p->inventory->stock_quantity ?? 0,
                        'price' => number_format($p->price, 2)
                    ])->toArray();

                // 4. Stock by Category Breakdown
                $stockByCategory = Category::all()->map(function ($cat) {
                    $totalQty = DB::table('products')
                        ->join('inventories', 'products.id', '=', 'inventories.product_id')
                        ->where('products.category_id', $cat->id)
                        ->sum('inventories.stock_quantity');

                    return [
                        'category_name' => $cat->name,
                        'product_count' => Product::where('category_id', $cat->id)->count(),
                        'total_stock' => (int) $totalQty
                    ];
                })->toArray();

                // 5. Recent Stock Movement / Restock History
                $stockHistory = Inventory::with('product')
                    ->orderByDesc('updated_at')
                    ->limit(8)
                    ->get()
                    ->map(fn($inv) => [
                        'product_name' => $inv->product->name ?? 'Unknown Product',
                        'stock_quantity' => $inv->stock_quantity,
                        'updated_at' => $inv->updated_at->format('M d, Y h:i A')
                    ])->toArray();

                $productAnalytics = [
                    'topSelling' => $topSelling,
                    'deadStock' => $deadStock,
                    'stockByCategory' => $stockByCategory,
                    'stockHistory' => $stockHistory,
                ];
            } elseif ($type === 'user') {
                $totalUsers = User::count();
                $newThisMonth = User::whereMonth('created_at', Carbon::now()->month)
                    ->whereYear('created_at', Carbon::now()->year)
                    ->count();

                // 1. User Roles Breakdown
                $roleCounts = [];
                if (Schema::hasColumn('users', 'role')) {
                    $roleCounts = User::select('role', DB::raw('count(*) as count'))
                        ->groupBy('role')
                        ->pluck('count', 'role')
                        ->toArray();
                } else {
                    $roleCounts = ['Customer' => $totalUsers];
                }

                $summaryCounts = [
                    'Total Users' => $totalUsers,
                    'New This Month' => $newThisMonth,
                    'Roles' => count($roleCounts) . ' Types',
                ];

                $chartLabels = array_keys($roleCounts);
                $chartData = array_values($roleCounts);

                // 2. Top Customers
                $topCustomers = [];
                if (Schema::hasTable('orders')) {
                    $spentExpr = $isMmk
                        ? 'SUM(COALESCE(orders.total_amount_mmk, orders.total_amount * orders.exchange_rate))'
                        : 'SUM(orders.total_amount)';

                    $topCustomers = DB::table('orders')
                        ->join('users', 'orders.user_id', '=', 'users.id')
                        ->whereIn('orders.status', ['Approved', 'Shipped', 'Completed'])
                        ->select(
                            'users.name',
                            'users.email',
                            DB::raw('COUNT(orders.id) as total_orders'),
                            DB::raw("{$spentExpr} as total_spent")
                        )
                        ->groupBy('users.id', 'users.name', 'users.email')
                        ->orderByDesc('total_spent')
                        ->limit(5)
                        ->get()
                        ->toArray();
                }

                // 3. Bad Comments
                $badComments = [];
                if (Schema::hasTable('comments')) {
                    $badComments = DB::table('comments')
                        ->join('users', 'comments.user_id', '=', 'users.id')
                        ->join('products', 'comments.product_id', '=', 'products.id')
                        ->where('comments.is_approved', 0)
                        ->select(
                            'users.name as user_name',
                            'users.email',
                            'products.name as product_name',
                            'comments.comment',
                            'comments.created_at'
                        )
                        ->orderByDesc('comments.created_at')
                        ->limit(10)
                        ->get()
                        ->toArray();
                }

                // 4. Bad Ratings
                $badRatings = [];
                if (Schema::hasTable('ratings')) {
                    $badRatings = DB::table('ratings')
                        ->join('users', 'ratings.user_id', '=', 'users.id')
                        ->join('products', 'ratings.product_id', '=', 'products.id')
                        ->where('ratings.rating', '<=', 2)
                        ->select(
                            'users.name as user_name',
                            'users.email',
                            'products.name as product_name',
                            'ratings.rating',
                            'ratings.created_at'
                        )
                        ->orderByDesc('ratings.created_at')
                        ->limit(10)
                        ->get()
                        ->toArray();
                }

                // User analytics
                $userAnalytics = [
                    'topCustomers' => $topCustomers,
                    'badComments' => $badComments,
                    'badRatings' => $badRatings,
                    'roleCounts' => $roleCounts,
                ];
            } elseif ($type === 'category') {
                $categories = Category::all();
                $totalCategorized = 0;

                foreach ($categories as $cat) {
                    $count = Product::where('category_id', $cat->id)->count();
                    $chartLabels[] = $cat->name;
                    $chartData[] = $count;
                    $totalCategorized += $count;
                }

                $summaryCounts = [
                    'Total Categories' => $categories->count(),
                    'Total Categorized Products' => $totalCategorized,
                ];
            }

            if ($request->ajax()) {
                return response()->json([
                    'type' => $type,
                    'labels' => $chartLabels,
                    'data' => $chartData,
                    'counts' => $summaryCounts,
                    'lowStockProducts' => $lowStockProducts,
                    'productAnalytics' => $productAnalytics,
                    'userAnalytics' => $userAnalytics,
                ]);
            }

            return view('admin.reports.index', compact(
                'type',
                'chartLabels',
                'chartData',
                'summaryCounts',
                'lowStockProducts',
                'productAnalytics',
                'userAnalytics'
            ));
        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json([
                    'error' => true,
                    'message' => $e->getMessage()
                ], 500);
            }
            throw $e;
        }
    }

    public function exportExcel(Request $request)
    {
        $type = $request->get('type', 'order');
        $fileName = ucfirst($type) . '_Report_' . Carbon::now()->format('Y-m-d') . '.xlsx';

        return Excel::download(new DynamicAdminExport($request), $fileName);
    }
}
