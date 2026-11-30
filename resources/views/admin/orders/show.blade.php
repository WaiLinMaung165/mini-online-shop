@extends('layouts.admin')

@section('title', __('messages.order_details') . ' - ' . $order->order_code)

@section('content')
    @php
        $rate = (float) ($order->exchange_rate
            ?: (function_exists('get_usd_to_mmk_rate')
                ? get_usd_to_mmk_rate()
                : config('shop.usd_to_mmk_rate', 3665)));

        $orderCurrency = strtoupper((string) ($order->currency ?: 'USD'));
        $isMmkOrder = $orderCurrency === 'MMK';

        $slipPath = $order->payment_slip
            ? \Illuminate\Support\Str::after($order->payment_slip, 'public/')
            : null;

        $paymentMethod = strtolower(trim((string) ($order->payment_method ?: '')));
        $rawPayStatus = strtolower(trim((string) ($order->getRawOriginal('payment_status') ?? $order->payment_status ?? 'pending')));

        if ($paymentMethod === 'stripe') {
            $stripeDisplayStatus = $rawPayStatus === 'paid' ? 'paid' : 'processing';
        } else {
            $stripeDisplayStatus = $rawPayStatus;
        }
    @endphp

    <div class="container-fluid py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold text-dark mb-0">
                <i class="fa-solid fa-file-invoice me-2 text-warning"></i> {{ __('messages.order_details') }}: {{ $order->order_code }}
            </h2>
            <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary rounded-pill px-3">
                <i class="fa-solid fa-arrow-left me-1"></i> {{ __('messages.back_to_orders') }}
            </a>
        </div>

        {{-- @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif --}}

        <div class="row g-4">
            <!-- Left: Order Items & Customer Info -->
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 bg-white">
                    <h5 class="fw-bold mb-3 text-dark">{{ __('messages.purchased_products') }}</h5>
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead class="text-muted small">
                                <tr>
                                    <th>{{ __('messages.product') }}</th>
                                    <th>{{ __('messages.price') }}</th>
                                    <th>{{ __('messages.quantity') }}</th>
                                    <th class="text-end">{{ __('messages.subtotal') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $calculatedSubtotalUsd = 0;
                                @endphp
                                @foreach ($order->orderItems as $item)
                                    @php
                                        $itemSubUsd = (float) $item->price * (int) $item->quantity;
                                        $calculatedSubtotalUsd += $itemSubUsd;
                                    @endphp
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center gap-3">
                                                @if ($item->product && $item->product->image)
                                                    <img src="{{ asset('storage/' . $item->product->image) }}"
                                                        class="rounded-3"
                                                        style="width: 45px; height: 45px; object-fit: cover;">
                                                @else
                                                    <div class="bg-light rounded-3 d-flex align-items-center justify-content-center text-muted"
                                                        style="width: 45px; height: 45px;">
                                                        <i class="fa-solid fa-image"></i>
                                                    </div>
                                                @endif
                                                <span
                                                    class="fw-semibold text-dark">{{ $item->product->name ?? __('messages.product_deleted') }}</span>
                                            </div>
                                        </td>
                                        <td>
                                            @if ($isMmkOrder)
                                                {{ number_format((float) $item->price * $rate, 0) }} MMK
                                            @else
                                                ${{ number_format((float) $item->price, 2) }}
                                            @endif
                                        </td>
                                        <td>{{ $item->quantity }}</td>
                                        <td class="text-end fw-bold">
                                            @if ($isMmkOrder)
                                                {{ number_format($itemSubUsd * $rate, 0) }} MMK
                                            @else
                                                ${{ number_format($itemSubUsd, 2) }}
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Subtotal, Discount & Grand Total Summary -->
                    <div class="pt-3 mt-3">
                        @php
                            $totalUsd = (float) $order->total_amount;
                            $discountUsd = max(0, $calculatedSubtotalUsd - $totalUsd);
                            $totalMmk = (float) ($order->total_amount_mmk ?: ($totalUsd * $rate));
                        @endphp

                        @if ($discountUsd > 0)
                            <div class="d-flex justify-content-between mb-2 small text-muted">
                                <span>{{ __('messages.subtotal') }}</span>
                                <span class="fw-bold text-dark">
                                    @if ($isMmkOrder)
                                        {{ number_format($calculatedSubtotalUsd * $rate, 0) }} MMK
                                    @else
                                        ${{ number_format($calculatedSubtotalUsd, 2) }}
                                    @endif
                                </span>
                            </div>

                            <div class="d-flex justify-content-between mb-2 small text-success">
                                <span>{{ __('messages.discount') }}</span>
                                <span class="fw-bold">
                                    @if ($isMmkOrder)
                                        -{{ number_format($discountUsd * $rate, 0) }} MMK
                                    @else
                                        -${{ number_format($discountUsd, 2) }}
                                    @endif
                                </span>
                            </div>
                        @endif

                        <div class="d-flex justify-content-between align-items-center mt-2 pt-2 border-top">
                            <span class="fw-bold text-dark">{{ __('messages.grand_total') }}</span>
                            @if ($isMmkOrder)
                                <h4 class="fw-bold text-success mb-0">
                                    {{ number_format($totalMmk, 0) }} MMK
                                </h4>
                            @else
                                <h4 class="fw-bold text-success mb-0">
                                    ${{ number_format($totalUsd, 2) }}
                                </h4>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Customer & Delivery Info -->
                <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
                    <h5 class="fw-bold mb-3 text-dark">{{ __('messages.customer_shipping_info') }}</h5>
                    <p class="mb-1"><strong>{{ __('messages.customer_name') }}:</strong> {{ $order->user->name ?? 'N/A' }}</p>
                    <p class="mb-1"><strong>{{ __('messages.email') }}:</strong> {{ $order->user->email ?? 'N/A' }}</p>
                    <p class="mb-1"><strong>{{ __('messages.phone_number') }}:</strong> {{ $order->phone }}</p>
                    <p class="mb-0"><strong>{{ __('messages.shipping_address') }}:</strong> {{ $order->shipping_address }}</p>
                </div>
            </div>

            <!-- Right: Payment Slip & Status Management -->
            <div class="col-lg-4">
                <!-- Status Update Form -->
                <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 bg-white">
                    <h5 class="fw-bold mb-3 text-dark">{{ __('messages.update_order_status') }}</h5>
                    <form action="{{ route('admin.orders.update', $order->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <select name="status" class="form-select">
                                <option value="Pending" {{ $order->status == 'Pending' ? 'selected' : '' }}>{{ __('messages.status_pending') }}
                                </option>
                                <option value="Processing" {{ $order->status == 'Processing' ? 'selected' : '' }}>{{ __('messages.status_processing') }}
                                </option>
                                <option value="Approved" {{ $order->status == 'Approved' ? 'selected' : '' }}>{{ __('messages.status_approved') }}
                                </option>
                                <option value="Shipped" {{ $order->status == 'Shipped' ? 'selected' : '' }}>{{ __('messages.status_shipped') }}
                                </option>
                                <option value="Completed" {{ $order->status == 'Completed' ? 'selected' : '' }}>{{ __('messages.status_completed') }}
                                </option>
                                <option value="Cancelled" {{ $order->status == 'Cancelled' ? 'selected' : '' }}>{{ __('messages.status_cancelled') }}
                                </option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-dark w-100 rounded-pill fw-semibold">
                            {{ __('messages.update_status') }}
                        </button>
                    </form>
                </div>

                <!-- Payment Slip Display -->
                <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
                    <h5 class="fw-bold mb-3 text-dark">{{ __('messages.payment_slip') }}</h5>
                    <div class="mb-2 small text-muted">
                        <strong>Payment Method:</strong> {{ strtoupper((string) ($order->payment_method ?: __('messages.bank_transfer'))) }}<br>

                        @if ($paymentMethod === 'stripe')
                            <strong>Stripe Payment:</strong>
                            @if ($stripeDisplayStatus === 'paid')
                                <span class="badge bg-success text-uppercase">PAID</span>
                            @else
                                <span class="badge bg-info text-dark text-uppercase">PROCESSING</span>
                            @endif
                        @else
                            <strong>Payment Status:</strong>
                            @if ($rawPayStatus === 'paid')
                                <span class="badge bg-success text-uppercase">{{ $rawPayStatus }}</span>
                            @elseif ($rawPayStatus === 'cancelled' || $rawPayStatus === 'failed')
                                <span class="badge bg-danger text-uppercase">{{ $rawPayStatus }}</span>
                            @else
                                <span class="badge bg-warning text-dark text-uppercase">{{ $rawPayStatus }}</span>
                            @endif
                        @endif
                    </div>

                    @if ($slipPath)
                        <div class="text-center mt-3">
                            <a href="{{ asset('storage/' . $slipPath) }}" target="_blank">
                                <img src="{{ asset('storage/' . $slipPath) }}" alt="Payment Slip"
                                    class="img-fluid rounded-3 border shadow-sm"
                                    style="max-height: 300px; object-fit: contain;">
                            </a>
                            <span class="d-block text-muted small mt-2">{{ __('messages.click_image_full_size') }}</span>
                        </div>
                    @else
                        <p class="text-muted small text-center mb-0 mt-3">{{ __('messages.no_payment_slip') }}</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
