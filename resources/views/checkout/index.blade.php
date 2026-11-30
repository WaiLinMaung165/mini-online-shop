@extends('layouts.shop')

@section('title', __('messages.checkout_title'))

@section('content')
    @php
        $cart = session('cart', []);
        $activeCurrency = strtoupper((string) ($currency ?? session('currency', 'USD'))) === 'MMK' ? 'MMK' : 'USD';
        $usdToMmkRate = (float) (function_exists('get_usd_to_mmk_rate')
            ? get_usd_to_mmk_rate()
            : config('shop.usd_to_mmk_rate', 3665));

        $subtotalUsd = (float) ($cartSubtotal ?? 0);
        $discountUsd = (float) ($discountAmount ?? 0);
        $displayTotalUsd = (float) ($grandTotalUsd ?? ($grandTotal ?? max(0, $subtotalUsd - $discountUsd)));
        $displayTotalMmk = (float) ($grandTotalMmk ?? round($displayTotalUsd * $usdToMmkRate, 0));
        $selectedPaymentType = old('payment_type', 'local');

        $formatCheckoutMoney = function ($usdAmount, $signed = false) use ($activeCurrency, $usdToMmkRate) {
            $amount = (float) $usdAmount;
            $prefix = $signed && $amount > 0 ? '-' : '';

            if ($activeCurrency === 'MMK') {
                return $prefix . number_format($amount * $usdToMmkRate, 0) . ' MMK';
            }

            return $prefix . '$' . number_format($amount, 2);
        };
    @endphp

    <div class="container py-5" style="margin-top: 20px;">

        <!-- Page Title -->
        <div class="mb-4">
            <h2 class="fw-bold text-dark mb-0" style="font-family: 'Crimson Text', serif;">
                <i class="fa-solid fa-credit-card me-2 text-success"></i> {{ __('messages.checkout_payment_heading') }}
            </h2>
            <p class="text-muted small">{{ __('messages.checkout_subtitle') }}</p>
        </div>

        @if (count($cart) > 0)
            <form action="{{ route('checkout.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row g-4">

                    <!-- Payment Methods Cards Display -->
                    <div class="col-lg-6">
                        <h5 class="fw-bold mb-3 text-dark" style="font-size: 18px;">
                            <i class="fa-solid fa-wallet text-success me-2"></i> {{ __('messages.payment_methods') }}
                        </h5>

                        @foreach ($paymentMethods as $method)
                            <div
                                class="card border-0 shadow-sm rounded-4 p-4 mb-3 bg-white border-start border-success border-4">
                                <div class="row align-items-center">
                                    <!-- Payment Info -->
                                    <div class="col-md-7 mb-3 mb-md-0">
                                        <span
                                            class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill mb-3 fw-semibold">
                                            {{ $method->name }}
                                        </span>

                                        <div class="mb-2">
                                            <span class="text-muted d-block"
                                                style="font-size: 11px; font-weight: bold; letter-spacing: 0.5px;">{{ __('messages.account_name_upper') }}</span>
                                            <h6 class="fw-bold text-dark mb-0">{{ $method->account_name }}</h6>
                                        </div>

                                        <div>
                                            <span class="text-muted d-block"
                                                style="font-size: 11px; font-weight: bold; letter-spacing: 0.5px;">{{ __('messages.account_number_phone_upper') }}</span>
                                            <h5 class="fw-bold text-success mb-0 font-monospace">
                                                {{ $method->account_number }}</h5>
                                        </div>
                                    </div>

                                    <!-- QR Code -->
                                    <div class="col-md-5 text-center text-md-end">
                                        @if ($method->qr_image)
                                            <div class="d-inline-block p-2 bg-light rounded-4 border shadow-sm">
                                                <img src="{{ asset('storage/' . $method->qr_image) }}" alt="QR Code"
                                                    class="rounded-3"
                                                    style="width: 120px; height: 120px; object-fit: cover;">
                                                <span class="d-block text-muted mt-1"
                                                    style="font-size: 10px; font-weight: 600;">{{ __('messages.scan_to_pay') }}</span>
                                            </div>
                                        @else
                                            <div class="py-4 text-secondary opacity-50">
                                                <i class="fa-solid fa-building-columns fs-1"></i>
                                                <span class="d-block small mt-1">{{ __('messages.no_qr_code') }}</span>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach

                        <div class="alert alert-warning border-0 shadow-sm rounded-3 small mt-3"
                            style="background-color: #fff9e6;">
                            <i class="fa-solid fa-circle-info text-warning me-1"></i> {{ __('messages.transfer_slip_instruction') }}
                        </div>
                    </div>

                    <!-- Payment Submission Form -->
                    <div class="col-lg-6">
                        <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
                            <h4 class="fw-bold mb-3 text-dark" style="font-size: 18px;">{{ __('messages.payment_submission') }}</h4>

                            <!-- User Name -->
                            <div class="mb-3">
                                <label class="form-label small text-muted">{{ __('messages.user_name') }}</label>
                                <input type="text" class="form-control bg-light" value="{{ Auth::user()->name ?? '' }}"
                                    readonly>
                            </div>

                            <!-- Phone Number -->
                            <div class="mb-3">
                                <label class="form-label small text-muted">{{ __('messages.phone_number') }}</label>
                                <input type="text" name="phone"
                                    class="form-control @error('phone') is-invalid @enderror"
                                    value="{{ old('phone', Auth::user()->phone ?? '') }}" required>
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Address -->
                            <div class="mb-3">
                                <label class="form-label small text-muted">{{ __('messages.address') }}</label>
                                <textarea name="shipping_address" rows="3" class="form-control @error('shipping_address') is-invalid @enderror"
                                    placeholder="{{ __('messages.delivery_address_placeholder') }}" required>{{ old('shipping_address') }}</textarea>
                                @error('shipping_address')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Payment Type (Local / Stripe) -->
                            <div class="mb-3">
                                <label class="form-label small text-muted">Payment Type</label>
                                <select name="payment_type" id="payment_type"
                                    class="form-select @error('payment_type') is-invalid @enderror" required>
                                    <option value="local" {{ $selectedPaymentType === 'local' ? 'selected' : '' }}>
                                        Local Transfer / QR (Slip Required)
                                    </option>
                                    <option value="stripe" {{ $selectedPaymentType === 'stripe' ? 'selected' : '' }}>
                                        Card Payment (Stripe Sandbox - USD)
                                    </option>
                                </select>
                                @error('payment_type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Local Payment Fields (Method + Payslip) -->
                            <div id="local_payment_fields">
                                <!-- Select Payment Method (Dropdown Box) -->
                                <div class="mb-3">
                                    <label class="form-label small text-muted">{{ __('messages.select_payment_method') }}</label>
                                    <select name="payment_method_id" id="payment_method_id"
                                        class="form-select @error('payment_method_id') is-invalid @enderror">
                                        <option value="">{{ __('messages.choose_payment_method') }}</option>
                                        @foreach ($paymentMethods as $method)
                                            <option value="{{ $method->id }}"
                                                {{ old('payment_method_id') == $method->id ? 'selected' : '' }}>
                                                {{ $method->name }} ({{ $method->account_number }})
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('payment_method_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Payslip Image -->
                                <div class="mb-3">
                                    <label class="form-label small text-muted">{{ __('messages.payslip_image') }}</label>
                                    <input type="file" name="payment_slip" id="payment_slip"
                                        class="form-control @error('payment_slip') is-invalid @enderror">
                                    @error('payment_slip')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Total Amount Summary Box -->
                            <div class="p-3 bg-light rounded-3 mb-4 border">
                                <div class="d-flex justify-content-between align-items-center mb-2 small text-muted">
                                    <span>{{ __('messages.subtotal') }}</span>
                                    <span class="fw-bold text-dark">{{ $formatCheckoutMoney($subtotalUsd) }}</span>
                                </div>

                                @if ($discountUsd > 0)
                                    <div class="d-flex justify-content-between align-items-center mb-2 small text-success">
                                        <span>{{ __('messages.discount') }} ({{ $appliedCouponCode }})</span>
                                        <span class="fw-bold">{{ $formatCheckoutMoney($discountUsd, true) }}</span>
                                    </div>
                                    <hr class="my-2">
                                @endif

                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <span class="text-muted small d-block"
                                            style="font-size: 11px; font-weight: bold;">{{ __('messages.grand_total_upper') }}</span>
                                        <h4 class="fw-bold text-success mb-0">
                                            {{ $formatCheckoutMoney($displayTotalUsd) }}
                                        </h4>
                                        <small class="text-muted">
                                            @if ($activeCurrency === 'MMK')
                                                USD: ${{ number_format($displayTotalUsd, 2) }} ({{ $activeCurrency }})
                                            @else
                                                Approx: {{ number_format($displayTotalMmk, 0) }} MMK ({{ $activeCurrency }})
                                            @endif
                                        </small>
                                    </div>
                                    <span class="badge bg-white text-dark border px-3 py-2">{{ __('messages.to_pay') }}</span>
                                </div>
                            </div>

                            <!-- Confirm Order Button -->
                            <button type="submit" class="btn btn-success w-100 py-2 fw-semibold rounded-pill shadow-sm">
                                <i class="fa-solid fa-check-circle me-2"></i> {{ __('messages.confirm_order_upper') }}
                            </button>

                            <div class="text-center mt-3">
                                <a href="{{ route('cart.index') }}" class="text-decoration-none text-muted small">
                                    <i class="fa-solid fa-arrow-left me-1"></i> {{ __('messages.back_to_cart') }}
                                </a>
                            </div>

                        </div>
                    </div>

                </div>
            </form>
        @else
            <div class="text-center py-5 bg-white rounded-4 shadow-sm border-0 p-5">
                <i class="fa-solid fa-cart-shopping fs-1 text-secondary opacity-50 mb-3 d-block"></i>
                <h4 class="fw-bold text-dark mb-0">{{ __('messages.cart_is_empty') }}</h4>
                <p class="text-muted mb-4 small">{{ __('messages.checkout_empty_cart_desc') }}</p>
                <a href="{{ route('shop.index') }}" class="btn btn-dark rounded-pill px-4 py-2 fw-semibold">
                    {{ __('messages.go_to_shop') }}
                </a>
            </div>
        @endif

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const paymentTypeSelect = document.getElementById('payment_type');
            const localFields = document.getElementById('local_payment_fields');
            const methodSelect = document.getElementById('payment_method_id');
            const slipInput = document.getElementById('payment_slip');

            function togglePaymentFields() {
                if (!paymentTypeSelect || !localFields) return;
                const isLocal = paymentTypeSelect.value === 'local';
                localFields.style.display = isLocal ? 'block' : 'none';
                if (methodSelect) {
                    methodSelect.disabled = !isLocal;
                    methodSelect.required = isLocal;
                }
                if (slipInput) {
                    slipInput.disabled = !isLocal;
                    slipInput.required = isLocal;
                }
            }

            paymentTypeSelect.addEventListener('change', togglePaymentFields);
            togglePaymentFields();
        });
    </script>
@endsection
