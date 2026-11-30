<?php

namespace App\Http\Controllers\Admin;

use App\Exports\OrdersExport;
use App\Http\Controllers\Controller;
use App\Mail\SendInvoiceMail;
use App\Models\Inventory;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Maatwebsite\Excel\Facades\Excel;

class OrderStatusController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user && $user->unreadNotifications->isNotEmpty()) {
            $user->unreadNotifications->markAsRead();
        }

        $orders = Order::with('user', 'orderItems.product')
            ->latest()
            ->paginate(7);

        return view('admin.orders.index', compact('orders'));
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        //
    }

    public function show(Order $order)
    {
        $order->load('user', 'orderItems.product');

        return view('admin.orders.show', compact('order'));
    }

    public function edit(string $id)
    {
        //
    }

    public function update(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:Pending,Processing,Approved,Shipped,Completed,Cancelled',
        ]);

        $oldStatus = $order->status;
        $newStatus = $request->status;

        DB::transaction(function () use ($order, $oldStatus, $newStatus) {
            if ($oldStatus !== 'Cancelled' && $newStatus === 'Cancelled') {
                foreach ($order->orderItems as $item) {
                    $inventory = Inventory::where('product_id', $item->product_id)->first();
                    if ($inventory) {
                        $inventory->increment('stock_quantity', (int) $item->quantity);
                    }
                }
            }

            if ($oldStatus === 'Cancelled' && $newStatus !== 'Cancelled') {
                foreach ($order->orderItems as $item) {
                    $inventory = Inventory::where('product_id', $item->product_id)->first();
                    if ($inventory) {
                        $inventory->decrement('stock_quantity', (int) $item->quantity);
                    }
                }
            }

            $currentPayStatus = strtolower(trim((string) ($order->getRawOriginal('payment_status') ?? $order->payment_status ?? 'pending')));

            if ($newStatus === 'Approved' || in_array($newStatus, ['Shipped', 'Completed'], true)) {
                $paymentStatus = 'paid';
            } elseif ($newStatus === 'Cancelled') {
                $paymentStatus = 'cancelled';
            } else {
                $paymentStatus = $currentPayStatus === 'paid' ? 'paid' : 'pending';
            }

            $order->update([
                'status'         => $newStatus,
                'payment_status' => $paymentStatus,
            ]);
        });

        if ($newStatus === 'Approved' && $order->user) {
            $order->user->notify(new \App\Notifications\OrderStatusNotification($order));
        }

        if ($order->status === 'Approved' && $order->user && $order->user->email) {
            try {
                Mail::to($order->user->email)->send(new SendInvoiceMail($order));
            } catch (\Exception $e) {
                Log::error('Invoice Email sending failed for order ' . $order->order_code . ': ' . $e->getMessage());
            }
        }

        return redirect()->back()->with('success', 'Order status updated successfully!');
    }

    public function destroy(string $id)
    {
        //
    }

    public function exportExcel()
    {
        return Excel::download(new OrdersExport, 'customer_orders_' . now()->format('Y_m_d_His') . '.xlsx');
    }
}
