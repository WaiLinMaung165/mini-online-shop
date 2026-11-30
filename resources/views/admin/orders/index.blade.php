@extends('layouts.admin')
@section('title', __('messages.manage_orders_title'))

@section('content')
    @php
        $fallbackRate = (float) (function_exists('get_usd_to_mmk_rate')
            ? get_usd_to_mmk_rate()
            : config('shop.usd_to_mmk_rate', 3665));
    @endphp

    <div class="container-fluid py-4">
        <!-- Header Section with Excel Export Button -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold text-dark mb-0">
                <i class="fa-solid fa-clipboard-list me-2 text-warning"></i> {{ __('messages.customer_orders_management') }}
            </h2>

            <!-- Excel Export Button -->
            <a href="{{ route('admin.orders.exportExcel') }}" class="btn btn-success rounded-pill px-3 shadow-sm">
                <i class="fa-solid fa-file-excel me-1"></i> {{ __('messages.export_to_excel') }}
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light text-muted small">
                        <tr>
                            <th>{{ __('messages.order_code') }}</th>
                            <th>{{ __('messages.customer') }}</th>
                            <th>{{ __('messages.phone_address') }}</th>
                            <th>{{ __('messages.total_amount') }}</th>
                            <th>{{ __('messages.status') }}</th>
                            <th>{{ __('messages.date') }}</th>
                            <th class="text-end">{{ __('messages.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($orders as $order)
                            @php
                                $rate = (float) ($order->exchange_rate ?: $fallbackRate);
                                $orderCurrency = strtoupper((string) ($order->currency ?: 'USD'));
                                $isMmkOrder = $orderCurrency === 'MMK';

                                $activeCurrency = strtoupper((string) session('currency', $orderCurrency));
                                $showAsMmk = $isMmkOrder || $activeCurrency === 'MMK';

                                $itemSubtotalUsd = $order->orderItems->sum(fn($i) => $i->price * $i->quantity);
                                $totalUsd = (float) $order->total_amount;
                                $calculatedDiscountUsd = max(0, $itemSubtotalUsd - $totalUsd);

                                $itemSubtotalMmk = $itemSubtotalUsd * $rate;
                                $totalMmk = (float) ($order->total_amount_mmk ?: $totalUsd * $rate);

                                $orderStatus = strtolower(
                                    trim((string) ($order->getRawOriginal('status') ?: $order->status)),
                                );
                            @endphp
                            <tr>
                                <td class="fw-bold text-dark">{{ $order->order_code }}</td>
                                <td>{{ $order->user->name ?? __('messages.guest') }}</td>
                                <td>
                                    <span class="d-block small">{{ $order->phone }}</span>
                                    <span class="text-muted small text-truncate d-inline-block"
                                        style="max-width: 150px;">{{ $order->shipping_address }}</span>
                                </td>
                                <td class="align-middle">
                                    @if ($showAsMmk)
                                        @if ($calculatedDiscountUsd > 0)
                                            <span class="text-muted text-decoration-line-through small d-block">
                                                {{ number_format($itemSubtotalMmk, 0) }} MMK
                                            </span>
                                        @endif
                                        <span class="fw-bold text-success">
                                            {{ number_format($totalMmk, 0) }} MMK
                                        </span>
                                    @else
                                        @if ($calculatedDiscountUsd > 0)
                                            <span class="text-muted text-decoration-line-through small d-block">
                                                ${{ number_format($itemSubtotalUsd, 2) }}
                                            </span>
                                        @endif
                                        <span class="fw-bold text-success">
                                            ${{ number_format($totalUsd, 2) }}
                                        </span>
                                    @endif

                                    <div class="mt-1">
                                        @if ($isMmkOrder)
                                            <span class="badge bg-info bg-opacity-10 text-info border border-info-subtle"
                                                style="font-size: 10px;">
                                                KPay • MMK
                                            </span>
                                        @else
                                            <span
                                                class="badge bg-primary bg-opacity-10 text-primary border border-primary-subtle"
                                                style="font-size: 10px;">
                                                Stripe • USD
                                            </span>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    @if ($orderStatus === 'pending')
                                        <span
                                            class="badge bg-warning text-dark px-2 py-1">{{ __('messages.status_pending') }}</span>
                                    @elseif ($orderStatus === 'processing')
                                        <span
                                            class="badge bg-secondary text-white px-2 py-1">{{ __('messages.status_processing') }}</span>
                                    @elseif ($orderStatus === 'approved')
                                        <span
                                            class="badge bg-info text-dark px-2 py-1">{{ __('messages.status_approved') }}</span>
                                    @elseif ($orderStatus === 'shipped')
                                        <span class="badge bg-primary px-2 py-1">{{ __('messages.status_shipped') }}</span>
                                    @elseif ($orderStatus === 'completed')
                                        <span
                                            class="badge bg-success px-2 py-1">{{ __('messages.status_completed') }}</span>
                                    @else
                                        <span
                                            class="badge bg-danger px-2 py-1">{{ __('messages.status_cancelled') }}</span>
                                    @endif
                                </td>
                                <td class="small text-muted">{{ $order->created_at->format('d M Y, h:i A') }}</td>
                                <td class="text-end">
                                    <a href="{{ route('admin.orders.show', $order->id) }}"
                                        class="btn btn-sm btn-outline-dark rounded-pill px-3">
                                        <i class="fa-solid fa-eye me-1"></i> {{ __('messages.details') }}
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">{{ __('messages.no_orders_found') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="p-3">
                {{ $orders->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
@endsection
