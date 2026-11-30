<?php

namespace App\Services\Payments;

use Illuminate\Support\Facades\Auth;
use Stripe\Checkout\Session;
use Stripe\Stripe;

class StripePayment implements PaymentInterface
{
    public function pay($order, $requestData)
    {
        Stripe::setApiKey(config('services.stripe.secret'));

        $lineItems = [];
        foreach ($order->orderItems as $item) {
            $lineItems[] = [
                'price_data' => [
                    'currency'     => 'usd',
                    'product_data' => [
                        'name' => $item->product->name ?? 'Product Name',
                    ],
                    'unit_amount'  => (int) round((float) $item->price * 100),
                ],
                'quantity'   => (int) $item->quantity,
            ];
        }

        /** @var \App\Models\User|null $user */
        $user = Auth::user();

        $session = Session::create([
            'allowed_payment_method_types' => ['card'],
            'customer_email'               => $order->user->email ?? $user?->email,
            'line_items'                   => $lineItems,
            'mode'                         => 'payment',
            'success_url'                  => route('checkout.success') . '?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url'                   => route('checkout.cancel'),
            'metadata'                     => [
                'order_id' => $order->id,
            ],
        ]);

        $order->update([
            'transaction_id' => $session->id,
        ]);

        return redirect()->away($session->url);
    }
}
