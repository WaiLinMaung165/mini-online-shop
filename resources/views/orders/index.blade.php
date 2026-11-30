@extends('layouts.shop')

@section('title', __('messages.my_orders_title'))

@section('content')
    <div class="container py-5" style="margin-top: 40px; font-family: 'Domine', serif;">
        <h2 class="fw-bold text-dark mb-4">
            <i class="fa-solid fa-box-archive me-2 text-warning"></i> {{ __('messages.my_order_history') }}
        </h2>

        @forelse($orders as $order)
            @php
                $isMmk = strtoupper($order->currency ?? 'USD') === 'MMK';
                $rate = (float) ($order->exchange_rate ?? 1);
                $itemSubtotalUsd = $order->orderItems->sum(fn($i) => $i->price * $i->quantity);
                $discountUsd = max(0, $itemSubtotalUsd - $order->total_amount);

                $displaySubtotal = $isMmk ? round($itemSubtotalUsd * $rate) : $itemSubtotalUsd;
                $displayDiscount = $isMmk ? round($discountUsd * $rate) : $discountUsd;
                $displayTotal = $isMmk
                    ? ($order->total_amount_mmk ?? round($order->total_amount * $rate))
                    : $order->total_amount;

                $orderStatus = strtolower(trim((string) ($order->getRawOriginal('status') ?: $order->status)));
                $canDownloadInvoice = in_array($orderStatus, ['approved', 'shipped', 'completed'], true);
            @endphp

            <div class="card border-0 shadow-sm rounded-4 p-4 mb-5 bg-white position-relative overflow-hidden"
                style="border-left: 5px solid
                    @if ($order->status == 'Pending') #ffc107
                    @elseif($order->status == 'Processing') #6f42c1
                    @elseif($order->status == 'Approved') #0dcaf0
                    @elseif($order->status == 'Shipped') #0d6efd
                    @elseif($order->status == 'Completed') #198754
                    @else #dc3546 @endif !important;">

                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3 border-bottom pb-3">
                    <div>
                        <span class="fw-bold text-dark fs-5">{{ $order->order_code }}</span>
                        <span class="text-muted small ms-2">({{ $order->created_at->format('d M Y, h:i A') }})</span>
                    </div>
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        {{-- Payment Status Badge --}}
                        @if (($order->payment_status ?? 'pending') === 'paid')
                            <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2 rounded-pill">
                                <i class="fa-solid fa-circle-check me-1"></i> Paid ({{ strtoupper($order->payment_method ?? '-') }})
                            </span>
                        @else
                            <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-3 py-2 rounded-pill">
                                <i class="fa-solid fa-clock me-1"></i> {{ ucfirst($order->payment_status ?? 'pending') }} ({{ strtoupper($order->payment_method ?? '-') }})
                            </span>
                        @endif

                        {{-- Order Fulfillment Status Badge --}}
                        @if ($order->status == 'Pending')
                            <span class="badge bg-warning text-dark px-3 py-2 rounded-pill shadow-sm">{{ __('messages.status_pending_confirmation') }}</span>
                        @elseif($order->status == 'Processing')
                            <span class="badge text-white px-3 py-2 rounded-pill shadow-sm" style="background-color: #6f42c1;">
                                {{ __('messages.status_processing') }}
                            </span>
                        @elseif($order->status == 'Approved')
                            <span class="badge bg-info text-dark px-3 py-2 rounded-pill shadow-sm">{{ __('messages.status_approved') }}</span>
                        @elseif($order->status == 'Shipped')
                            <span class="badge bg-primary px-3 py-2 rounded-pill shadow-sm">{{ __('messages.status_shipped') }}</span>
                        @elseif($order->status == 'Completed')
                            <span class="badge bg-success px-3 py-2 rounded-pill shadow-sm">{{ __('messages.status_completed') }}</span>
                        @else
                            <span class="badge bg-danger px-3 py-2 rounded-pill shadow-sm">{{ $order->status }}</span>
                        @endif
                    </div>
                </div>

                <!-- Order Items List -->
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr class="text-muted small">
                                <th>{{ __('messages.product') }}</th>
                                <th>{{ __('messages.price') }}</th>
                                <th>{{ __('messages.quantity') }}</th>
                                <th class="text-end">{{ __('messages.subtotal') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($order->orderItems as $item)
                                @php
                                    $itemSubUsd = $item->price * $item->quantity;
                                    $displayUnitPrice = $isMmk ? round($item->price * $rate) : $item->price;
                                    $displayItemSub = $isMmk ? round($itemSubUsd * $rate) : $itemSubUsd;
                                @endphp
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-3">
                                            @if ($item->product && $item->product->image)
                                                <img src="{{ asset('storage/' . $item->product->image) }}"
                                                    class="rounded-3 border"
                                                    style="width: 50px; height: 50px; object-fit: cover;">
                                            @else
                                                <div class="bg-light rounded-3 d-flex align-items-center justify-content-center text-muted border"
                                                    style="width: 50px; height: 50px;">
                                                    <i class="fa-solid fa-image"></i>
                                                </div>
                                            @endif
                                            <span
                                                class="fw-semibold text-dark">{{ $item->product->name ?? __('messages.product_deleted') }}</span>
                                        </div>
                                    </td>
                                    <td>
                                        {{ $isMmk ? number_format($displayUnitPrice) . ' MMK' : '$' . number_format($displayUnitPrice, 2) }}
                                    </td>
                                    <td>{{ $item->quantity }}</td>
                                    <td class="text-end fw-bold">
                                        {{ $isMmk ? number_format($displayItemSub) . ' MMK' : '$' . number_format($displayItemSub, 2) }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Phone/Address & Calculation Summary -->
                <div class="mt-3 pt-3">
                    <div class="row align-items-center">
                        <div class="col-md-7 small text-muted mb-2 mb-md-0">
                            <span><strong>{{ __('messages.phone') }}:</strong> {{ $order->phone }}</span> |
                            <span><strong>{{ __('messages.address') }}:</strong> {{ $order->shipping_address }}</span>
                        </div>
                        <div class="col-md-5">
                            @if ($discountUsd > 0)
                                <div class="d-flex justify-content-between small text-muted mb-1">
                                    <span>{{ __('messages.subtotal') }}:</span>
                                    <span class="fw-bold text-dark">
                                        {{ $isMmk ? number_format($displaySubtotal) . ' MMK' : '$' . number_format($displaySubtotal, 2) }}
                                    </span>
                                </div>

                                <div class="d-flex justify-content-between small text-success mb-1 border-bottom">
                                    <span>{{ __('messages.discount') }}:</span>
                                    <span class="fw-bold">
                                        -{{ $isMmk ? number_format($displayDiscount) . ' MMK' : '$' . number_format($displayDiscount, 2) }}
                                    </span>
                                </div>
                            @endif

                            <div class="d-flex justify-content-between align-items-center pt-1">
                                <span class="text-muted small fw-semibold">{{ __('messages.grand_total') }}:</span>
                                <h5 class="fw-bold text-success mb-0">
                                    {{ $isMmk ? number_format($displayTotal) . ' MMK' : '$' . number_format($displayTotal, 2) }}
                                </h5>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons Row (Placed Below Total Amount) -->
                <div class="d-flex justify-content-end align-items-center gap-2 mt-3 pt-2">
                    {{-- PDF Invoice Download Button --}}
                    @if ($canDownloadInvoice)
                        <a href="{{ route('order.invoice', $order->id) }}" target="_self"
                            class="btn btn-sm btn-outline-dark rounded-pill px-3">
                            <i class="fa-solid fa-file-pdf me-1 text-danger"></i> {{ __('messages.invoice_download') }}
                        </a>
                    @endif

                    {{-- Order Received Button (Shows only when Shipped) --}}
                    @if ($order->status == 'Shipped')
                        <form id="receive-form-{{ $order->id }}" action="{{ route('order.received', $order->id) }}"
                            method="POST" class="d-inline">
                            @csrf
                            <button type="button"
                                class="btn btn-sm btn-success rounded-pill px-3 py-2 fw-semibold shadow-sm"
                                onclick="confirmReceive({{ $order->id }})">
                                <i class="fa-solid fa-check-circle me-1"></i> {{ __('messages.order_received') }}
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        @empty
            <div class="text-center py-5 bg-white rounded-4 shadow-sm p-5">
                <i class="fa-solid fa-box-open fs-1 text-secondary opacity-50 mb-3 d-block"></i>
                <h4 class="fw-bold text-dark">{{ __('messages.no_orders_found') }}</h4>
                <p class="text-muted small mb-4">{{ __('messages.no_orders_placed_yet') }}</p>
                <a href="{{ route('shop.index') }}" class="btn btn-dark rounded-pill px-4 py-2 fw-semibold">
                    {{ __('messages.start_shopping') }}
                </a>
            </div>
        @endforelse
    </div>

    <script>
        function confirmReceive(orderId) {
            Swal.fire({
                title: "{{ __('messages.confirm_delete_title') }}",
                text: "{{ __('messages.confirm_receive_text') }}",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#198754',
                cancelButtonColor: '#6c757d',
                confirmButtonText: "{{ __('messages.yes_i_received_it') }}",
                cancelButtonText: "{{ __('messages.cancel') }}",
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('receive-form-' + orderId).submit();
                }
            });
        }
    </script>
@endsection
