<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user && $user->unreadNotifications->isNotEmpty()) {
            $user->unreadNotifications->markAsRead();
        }

        $orders = Order::with('orderItems.product')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('orders.index', compact('orders'));
    }

    public function create()
    {
        //
    }

    public function store(Request $request) {}

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        //
    }

    public function update(Request $request, string $id)
    {
        //
    }

    public function destroy(string $id)
    {
        //
    }

    public function markAsCompleted(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        if ($order->status === 'Shipped') {
            $order->update(['status' => 'Completed']);
        }

        return redirect()->back()->with('success', 'Thank you! Order marked as completed.');
    }

    public function downloadInvoice(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        $status = strtolower(trim((string) $order->status));
        if (!in_array($status, ['approved', 'shipped', 'completed'], true)) {
            return redirect()->back()->with('error', 'Invoice is available once the order is approved.');
        }

        $order->load('orderItems.product');
        $pdf = Pdf::loadView('orders.invoice', compact('order'));

        return $pdf->download('Invoice-' . $order->order_code . '.pdf');
    }
}
