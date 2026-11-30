<?php

namespace App\Http\Controllers;

use App\Mail\AdminNewOrderMail;
use App\Models\Coupon;
use App\Models\Inventory;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\PaymentMethod;
use App\Services\Payments\StripePayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Stripe\Checkout\Session;
use Stripe\Stripe;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session('cart', []);
        if (count($cart) == 0) {
            return redirect()->route('shop.index')->with('error', 'Your cart is empty.');
        }

        $paymentMethods = PaymentMethod::where('is_active', true)->get();

        $cartSubtotal = collect($cart)->sum(fn($item) => (float) $item['price'] * (int)$item['quantity']);

        $discountAmount = 0;
        $appliedCouponCode = null;

        if (session()->has('coupon')) {
            $appliedData = session('coupon');
            $appliedCoupon = Coupon::where('code',$appliedData['code'])->first();

            if ($appliedCoupon) {
                if ($appliedCoupon->min_spend && $cartSubtotal <$appliedCoupon->min_spend) {
                    session()->forget('coupon');
                } else {
                    $appliedCouponCode =$appliedCoupon->code;
                    $couponType = strtolower(trim($appliedCoupon->type));
                    if ($couponType === 'percent') {$discountAmount = ($cartSubtotal * $appliedCoupon->value) / 100;
                    } else {
                        $discountAmount = (float)$appliedCoupon->value;
                    }
                }
            }
        }

        $grandTotalUsd = max(0, $cartSubtotal -$discountAmount);
        $currency = session('currency', 'USD');$exchangeRate = function_exists('get_usd_to_mmk_rate') ? get_usd_to_mmk_rate() : 3660;
        $grandTotalMmk = round($grandTotalUsd * $exchangeRate, 2);

        return view('checkout.index', compact(
            'paymentMethods',
            'cartSubtotal',
            'discountAmount',
            'appliedCouponCode',
            'grandTotalUsd',
            'currency',
            'exchangeRate',
            'grandTotalMmk'
        ));
    }

    public function store(Request $request, StripePayment$stripePayment)
    {
        $request->validate([
            'phone' => 'required|string|max:20',
            'shipping_address' => 'required|string',
            'payment_type' => 'required|in:stripe,local',
            'payment_method_id' => 'nullable|required_if:payment_type,local|exists:payment_methods,id',
            'payment_slip' => 'nullable|required_if:payment_type,local|image|mimes:jpeg,webp,png,jpg|max:2048',
        ]);

        $cart = session('cart', []);
        if (count($cart) == 0) {
            return redirect()->route('shop.index')->with('error', 'Your cart is empty.');
        }

        $cartSubtotal = collect($cart)->sum(fn($item) => (float) $item['price'] * (int)$item['quantity']);

        $discountAmount = 0;
        $appliedCouponCode = null;

        if (session()->has('coupon')) {
            $appliedData = session('coupon');
            $appliedCoupon = Coupon::where('code',$appliedData['code'])->first();
            if ($appliedCoupon && (!$appliedCoupon->min_spend || $cartSubtotal >=$appliedCoupon->min_spend)) {
                $appliedCouponCode =$appliedCoupon->code;
                $couponType = strtolower(trim($appliedCoupon->type));
                if ($couponType === 'percent') {$discountAmount = ($cartSubtotal * $appliedCoupon->value) / 100;
                } else {
                    $discountAmount = (float)$appliedCoupon->value;
                }
            }
        }

        $grandTotalUsd = max(0, $cartSubtotal -$discountAmount);
        $currency = session('currency', 'USD');$exchangeRate = function_exists('get_usd_to_mmk_rate') ? get_usd_to_mmk_rate() : 3660;
        $grandTotalMmk = round($grandTotalUsd * $exchangeRate, 2);

        $paymentType =$request->payment_type;
        $paymentMethodName =$paymentType === 'stripe'
            ? 'stripe'
            : (PaymentMethod::find($request->payment_method_id)?->name ?? 'local');

        $slipPath = ($paymentType === 'local' &&$request->hasFile('payment_slip'))
            ? $request->file('payment_slip')->store('slips', 'public')
            : null;

        $order = DB::transaction(function () use ($request,
            $cart,$grandTotalUsd,
            $currency,$exchangeRate,
            $grandTotalMmk,$paymentMethodName,
            $slipPath,$paymentType
        ) {
            $newOrder = Order::create([
                'user_id' => Auth::id(),
                'order_code' => '#MOS_POS_' . rand(1000000000, 9999999999),
                'total_amount' => $grandTotalUsd,
                'currency' => $currency,
                'exchange_rate' => $exchangeRate,
                'total_amount_mmk' => $grandTotalMmk,
                'payment_method' => $paymentMethodName,
                'payment_status' => 'pending',
                'transaction_id' => null,
                'payment_slip' => $slipPath,
                'phone' => $request->phone,
                'shipping_address' => $request->shipping_address,
                'status' => 'Pending',
            ]);

            foreach ($cart as $productId =>$item) {
                OrderItem::create([
                    'order_id' => $newOrder->id,
                    'product_id' => $productId,
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                ]);

                // Local payment မှာ အခု stock နှုတ်မယ်؛ Stripe မှာ ငွေချေပြီးမှ နှုတ်မယ်
                if ($paymentType === 'local') {
                    $inventory = Inventory::where('product_id',$productId)->first();
                    if ($inventory) {
                        $inventory->decrement('stock_quantity',$item['quantity']);
                    }
                }
            }

            return $newOrder;
        });

        if ($paymentType === 'stripe') {$order->load('orderItems.product');
            return $stripePayment->pay($order,$request->all());
        }

        session()->forget(['cart', 'coupon']);

        $this->notifyAdmins($order);

        return redirect()->route('orders.index')->with('success', 'Order placed successfully! Please wait for confirmation.');
    }

    public function stripeSuccess(Request $request)
    {
        $sessionId =$request->query('session_id');
        if (! $sessionId) {
            return redirect()->route('orders.index')->with('error', 'Missing Stripe session ID.');
        }

        Stripe::setApiKey(config('services.stripe.secret'));

        try {
            $session = Session::retrieve($sessionId);
        } catch (\Throwable $e) {
            Log::error('Stripe session retrieve failed: ' . $e->getMessage());
            return redirect()->route('checkout.index')->with('error', 'Could not verify Stripe payment.');
        }

        $orderId =$session->metadata->order_id ?? null;
        $order = $orderId
            ? Order::with('orderItems')->find($orderId)
            : Order::with('orderItems')->where('transaction_id', $sessionId)->first();

        if (! $order) {
            return redirect()->route('checkout.index')->with('error', 'Order not found.');
        }

        if (($session->payment_status ?? '') === 'paid' && $order->payment_status !== 'paid') {
            DB::transaction(function () use ($order, $session) {$order->update([
                    'payment_status' => 'paid',
                    'status' => 'Processing',
                    'transaction_id' => $session->payment_intent ?? $session->id,
                ]);

                foreach ($order->OrderItems as $item) {
                    $inventory = Inventory::where('product_id',$item->product_id)->first();
                    if ($inventory) {
                        $inventory->decrement('stock_quantity',$item->quantity);
                    }
                }
            });

            session()->forget(['cart', 'coupon']);
            $this->notifyAdmins($order);
        }

        return redirect()->route('orders.index')->with('success', 'Stripe payment completed! Order is now being processed.');
    }

    public function stripeCancel()
    {
        return redirect()->route('checkout.index')->with('error', 'Stripe payment was cancelled.');
    }

    protected function notifyAdmins(Order $order): void
    {
        $admins = \App\Models\User::where('role', 'admin')->get();
        foreach ($admins as$admin) {
            $admin->notify(new \App\Notifications\NewOrderNotification($order));
        }

        $adminEmail = "ruizwatches51@gmail.com";
        try {
            Mail::to($adminEmail)->send(new AdminNewOrderMail($order));
        } catch (\Exception $e) {
            Log::error('Admin Order Email sending failed for order ' . $order->order_code . ': ' .$e->getMessage());
        }
    }
}
