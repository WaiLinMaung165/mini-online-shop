@extends('layouts.shop')

@section('title', __('messages.shopping_cart_title'))

@section('content')
    @php
        $activeCurrency = strtoupper((string) session('currency', 'USD')) === 'MMK' ? 'MMK' : 'USD';
        $usdToMmkRate = (float) (function_exists('get_usd_to_mmk_rate')
            ? get_usd_to_mmk_rate()
            : config('shop.usd_to_mmk_rate', 3665));

        $formatMoney = function ($usdAmount, $signed = false) use ($activeCurrency, $usdToMmkRate) {
            $amount = (float) $usdAmount;
            $prefix = $signed && $amount > 0 ? '-' : '';

            if ($activeCurrency === 'MMK') {
                $mmkValue = $amount * $usdToMmkRate;
                return $prefix . number_format($mmkValue, 0) . ' MMK';
            }

            return $prefix . '$' . number_format($amount, 2);
        };
    @endphp

    <div class="container py-5" style="font-family: 'Domine', serif; margin-top: 60px;">

        <!-- Page Title -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold text-dark mb-0" style="font-family: 'Crimson Text', serif;">
                <i class="fa-solid fa-cart-shopping me-2 text-warning"></i> {{ __('messages.your_shopping_cart') }}
            </h2>
            <a href="{{ route('shop.index') }}#back-to-collection" class="text-decoration-none text-dark fw-semibold small">
                <i class="fa-solid fa-arrow-left me-1"></i> {{ __('messages.continue_shopping') }}
            </a>
        </div>

        @if (count($cart) > 0)
            <div class="row g-4">
                <!-- Cart Items Table (col-lg-8) -->
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
                        <div class="table-responsive">
                            <table class="table align-middle mb-0">
                                <thead class="table-light text-uppercase fs-7">
                                    <tr>
                                        <th class="py-3">{{ __('messages.product') }}</th>
                                        <th class="py-3">{{ __('messages.price') }}</th>
                                        <th class="py-3" style="width: 150px;">{{ __('messages.quantity') }}</th>
                                        <th class="py-3">{{ __('messages.subtotal') }}</th>
                                        <th class="py-3 text-center">{{ __('messages.actions') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($cart as $id => $item)
                                        @php
                                            $itemSubtotal = $item['price'] * $item['quantity'];
                                        @endphp
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center gap-3">
                                                    <div class="bg-black rounded-3 overflow-hidden d-flex align-items-center justify-content-center"
                                                        style="width: 60px; height: 60px;">
                                                        @if (isset($item['image']))
                                                            <img src="{{ asset('storage/' . $item['image']) }}"
                                                                alt="{{ $item['name'] }}" class="w-100 h-100"
                                                                style="object-fit: cover;">
                                                        @else
                                                            <i class="fa-solid fa-image text-white-50"></i>
                                                        @endif
                                                    </div>
                                                    <div>
                                                        <h6 class="fw-bold text-dark mb-0" style="font-size: 14px;">
                                                            {{ $item['name'] }}</h6>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="fw-semibold text-secondary" style="font-size: 14px;">
                                                {{ $formatMoney($item['price']) }}
                                            </td>
                                            <td>
                                                <form action="{{ route('cart.update', $id) }}" method="POST"
                                                    class="d-flex align-items-center cart-update-form">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="number" value="{{ $item['quantity'] }}" min="1"
                                                        class="form-control form-control-sm text-center fw-bold me-2 cart-qty-input"
                                                        style="width: 70px;" data-id="{{ $id }}">
                                                </form>
                                            </td>
                                            <td class="fw-bold text-success item-subtotal" style="font-size: 14px;">
                                                {{ $formatMoney($itemSubtotal) }}
                                            </td>
                                            <td class="text-center">
                                                <form action="{{ route('cart.destroy', $id) }}" method="POST"
                                                    class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger px-2 py-1"
                                                        title="{{ __('messages.remove') }}">
                                                        <i class="fa-solid fa-trash"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Cart Summary (col-lg-4) -->
                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
                        <h4 class="fw-bold text-dark mb-3" style="font-family: 'Crimson Text', serif; font-size: 20px;">
                            {{ __('messages.order_summary') }}
                        </h4>

                        <!-- Total Items -->
                        <div class="d-flex justify-content-between mb-2 text-muted small">
                            <span>{{ __('messages.total_items') }}</span>
                            <span class="fw-bold text-dark" id="total-items-count">{{ collect($cart)->sum('quantity') }}
                                {{ __('messages.units') }}</span>
                        </div>

                        <!-- Subtotal -->
                        <div class="d-flex justify-content-between mb-2 small text-muted">
                            <span>{{ __('messages.subtotal') }}</span>
                            <span class="fw-bold text-dark" id="cart-subtotal-amount">{{ $formatMoney($cartSubtotal) }}</span>
                        </div>

                        <!-- Discount (Coupon) -->
                        @if (session('coupon'))
                            <div class="d-flex justify-content-between mb-2 small text-success" id="discount-row">
                                <span>{{ __('messages.discount') }} ({{ session('coupon')['code'] }})</span>
                                <span class="fw-bold" id="discount-amount">{{ $formatMoney($discountAmount, true) }}</span>
                            </div>
                        @endif

                        <hr class="my-2 text-muted-50">

                        <!-- Grand Total -->
                        <div class="d-flex justify-content-between mb-3 align-items-center">
                            <span class="fw-bold text-dark fs-6">{{ __('messages.grand_total') }}</span>
                            <span class="fw-bold text-success fs-5"
                                id="grand-total-amount">{{ $formatMoney($grandTotal) }}</span>
                        </div>

                        <!-- Coupon Section Start -->
                        <div class="mb-3 p-3 bg-light rounded-4 border-0 shadow-xs">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <div class="d-flex align-items-center">
                                    <i class="fa-solid fa-ticket text-warning me-2 fs-5"></i>
                                    <span class="fw-bold text-dark"
                                        style="font-family: 'Crimson Text', serif; font-size: 15px;">{{ __('messages.available_store_coupons') }}</span>
                                </div>
                            </div>

                            <p class="text-muted mb-2" style="font-size: 11px;">
                                <i class="fa-solid fa-circle-info text-primary me-1"></i>
                                <span class="text-secondary" style="font-size: 10px;">{{ __('messages.one_best_coupon_note') }}</span>
                            </p>

                            <div class="d-flex flex-column gap-2">
                                @forelse($allCoupons as $c)
                                    <div
                                        class="d-flex justify-content-between align-items-center bg-white p-2 rounded-3 border-start border-4 {{ $c->min_spend && $cartSubtotal < $c->min_spend ? 'border-warning' : 'border-success' }} shadow-xs">
                                        <div>
                                            <span class="fw-bold text-dark"
                                                style="font-size: 13px;">{{ $c->code }}</span>
                                            <span class="text-muted d-block" style="font-size: 11px;">
                                                {{ strtolower(trim($c->type)) == 'percent' ? $c->value . '% ' . __('messages.off') : $formatMoney($c->value) . ' ' . __('messages.off') }}
                                                @if ($c->min_spend)
                                                    - {{ __('messages.min') }}: {{ $formatMoney($c->min_spend) }}
                                                @endif
                                            </span>
                                        </div>

                                        @if ($c->min_spend && $cartSubtotal < $c->min_spend)
                                            <span class="badge bg-warning text-dark fw-semibold" style="font-size: 10px;">
                                                {{ __('messages.need_more_prefix') }} {{ $formatMoney($c->min_spend - $cartSubtotal) }} {{ __('messages.need_more_suffix') }}
                                            </span>
                                        @else
                                            <span class="badge bg-success text-white fw-semibold" style="font-size: 10px;">
                                                <i class="fa-solid fa-check me-1"></i> {{ __('messages.eligible') }}
                                            </span>
                                        @endif
                                    </div>
                                @empty
                                    <span class="text-muted small text-center py-1">{{ __('messages.no_active_coupons') }}</span>
                                @endforelse
                            </div>
                        </div>

                        <!-- Select Box & Apply Form -->
                        <div class="mb-3">
                            @if (session('coupon'))
                                <div
                                    class="alert alert-success d-flex justify-content-between align-items-center py-2 px-3 mb-0 small rounded-3">
                                    <div>
                                        <i class="fa-solid fa-tag me-1"></i> {{ __('messages.applied') }}:
                                        <strong>{{ session('coupon')['code'] }}</strong>
                                    </div>
                                    <form action="{{ route('cart.coupon.remove') }}" method="POST" class="mb-0">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-danger border-0 p-1"
                                            title="{{ __('messages.remove') }}">
                                            <i class="fa-solid fa-xmark"></i>
                                        </button>
                                    </form>
                                </div>
                            @else
                                @php
                                    $matchingCoupons = $allCoupons->filter(function ($coupon) use ($cartSubtotal) {
                                        return is_null($coupon->min_spend) || $cartSubtotal >= $coupon->min_spend;
                                    });

                                    $bestCoupon = $matchingCoupons->sortByDesc('min_spend')->first();
                                    $eligibleCoupons = $bestCoupon ? collect([$bestCoupon]) : collect();
                                @endphp

                                @if ($eligibleCoupons->isEmpty())
                                    <div class="alert alert-light border border-warning-subtle text-muted py-2 px-3 rounded-3 mb-2 small shadow-xs"
                                        style="font-size: 11px;">
                                        <div class="d-flex align-items-start gap-1">
                                            <i class="fa-solid fa-lightbulb text-warning mt-1"></i>
                                            <div>
                                                <span class="d-block text-secondary mt-1" style="font-size: 10px;">
                                                    {{ __('messages.coupon_unlock_tip') }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                <form action="{{ route('cart.coupon.apply') }}" method="POST">
                                    @csrf
                                    <div class="input-group input-group-sm">
                                        <select name="code" class="form-select rounded-start-pill py-2" required>
                                            <option value="" selected disabled>{{ __('messages.choose_eligible_coupon') }}</option>
                                            @forelse($eligibleCoupons as $coupon)
                                                <option value="{{ $coupon->code }}">
                                                    {{ $coupon->code }}
                                                    ({{ strtolower(trim($coupon->type)) == 'percent' ? $coupon->value . '%' : $formatMoney($coupon->value) }}
                                                    {{ __('messages.off') }})
                                                </option>
                                            @empty
                                                <option value="" disabled>{{ __('messages.no_eligible_coupons_yet') }}</option>
                                            @endforelse
                                        </select>
                                        <button class="btn btn-dark px-3 rounded-end-pill fw-semibold"
                                            type="submit">{{ __('messages.apply') }}</button>
                                    </div>
                                </form>
                            @endif
                        </div>
                        <!-- Coupon Section End -->

                        @auth
                            <a href="{{ route('checkout.index') }}"
                                class="btn btn-success btn-md rounded-pill fw-semibold text-white w-100 py-2 shadow-sm border-0">
                                {{ __('messages.proceed_to_checkout') }} <i class="fa-solid fa-arrow-right ms-2"></i>
                            </a>
                        @endauth

                        @guest
                            <button type="button" data-bs-toggle="modal" data-bs-target="#loginModal"
                                class="btn btn-success btn-md rounded-pill fw-semibold text-white w-100 py-2 shadow-sm border-0">
                                {{ __('messages.proceed_to_checkout') }} <i class="fa-solid fa-arrow-right ms-2"></i>
                            </button>
                        @endguest
                    </div>
                </div>
            </div>
        @else
            <!-- Empty Cart State -->
            <div class="text-center py-5 bg-white rounded-4 shadow-sm border-0 p-5">
                <i class="fa-solid fa-cart-shopping fs-1 text-secondary opacity-50 mb-3 d-block"></i>
                <h4 class="fw-bold text-dark mb-2">{{ __('messages.cart_empty_title') }}</h4>
                <p class="text-muted mb-4 small">{{ __('messages.cart_empty_subtitle') }}</p>
                <a href="{{ route('shop.index') }}" class="btn btn-dark rounded-pill px-4 py-2 fw-semibold">
                    {{ __('messages.start_shopping') }}
                </a>
            </div>
        @endif

    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const activeCurrency = "{{ $activeCurrency }}";
            const usdToMmkRate = {{ $usdToMmkRate }};

            function formatCartMoney(usdAmount, signed = false) {
                const amount = Number(usdAmount || 0);
                const prefix = signed && amount > 0 ? '-' : '';

                if (activeCurrency === 'MMK') {
                    const mmkVal = Math.round(amount * usdToMmkRate);
                    return prefix + mmkVal.toLocaleString('en-US') + ' MMK';
                }

                return prefix + '$' + amount.toLocaleString('en-US', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                });
            }

            const qtyInputs = document.querySelectorAll('.cart-qty-input');

            qtyInputs.forEach(input => {
                input.addEventListener('change', function() {
                    let productId = this.getAttribute('data-id');
                    let quantity = this.value;
                    let inputElement = this;

                    fetch(`/cart/${productId}`, {
                            method: "POST",
                            headers: {
                                "Content-Type": "application/json",
                                "X-CSRF-TOKEN": "{{ csrf_token() }}",
                                "X-Requested-With": "XMLHttpRequest",
                                "Accept": "application/json"
                            },
                            body: JSON.stringify({
                                _method: "PATCH",
                                quantity: quantity
                            })
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                Swal.fire({
                                    icon: 'success',
                                    title: "{{ __('messages.cart_updated') }}",
                                    text: data.message,
                                    showConfirmButton: false,
                                    timer: 1000,
                                    toast: true,
                                    position: 'top-end'
                                });

                                let row = inputElement.closest('tr');
                                let subtotalCell = row.querySelector('.item-subtotal');
                                subtotalCell.innerText = formatCartMoney(data.itemSubtotal);

                                document.getElementById('cart-subtotal-amount').innerText = formatCartMoney(data.cartSubtotal);
                                document.getElementById('grand-total-amount').innerText = formatCartMoney(data.grandTotal);
                                document.getElementById('total-items-count').innerText = data.totalItems + " {{ __('messages.units') }}";

                                const headerCartCount = document.getElementById('cart-count');
                                const updatedCount = data.totalItems ?? data.cartCount;
                                if (headerCartCount && updatedCount !== undefined) {
                                    headerCartCount.innerText = updatedCount;
                                }

                                let discountEl = document.getElementById('discount-amount');
                                if (discountEl && data.discountAmount !== undefined) {
                                    discountEl.innerText = formatCartMoney(data.discountAmount, true);
                                }
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: "{{ __('messages.stock_limit_exceeded') }}",
                                    text: data.message,
                                    showConfirmButton: true,
                                    confirmButtonText: "{{ __('messages.ok') }}",
                                    confirmButtonColor: '#343a40',
                                    allowOutsideClick: false
                                }).then((result) => {
                                    if (result.isConfirmed) {
                                        window.location.reload();
                                    }
                                });
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                        });
                });
            });
        });
    </script>
@endsection
