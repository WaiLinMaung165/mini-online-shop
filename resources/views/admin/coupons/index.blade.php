@extends('layouts.admin')
@section('title', __('messages.manage_coupons_title'))

@section('content')
    @php
        $usdToMmkRate = (float) ($exchangeRate
            ?? (function_exists('get_usd_to_mmk_rate')
                ? get_usd_to_mmk_rate()
                : config('shop.usd_to_mmk_rate', 3665)));
        $activeCurrency = strtoupper((string) ($currency ?? session('currency', 'USD')));
        $isMmk = $activeCurrency === 'MMK';
        $activeLabel = \Illuminate\Support\Facades\Lang::has('messages.active')
            ? __('messages.active')
            : 'Active';
    @endphp

    <div class="container-fluid py-4">
        <!-- Header Section -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold text-dark mb-0">
                <i class="fa-solid fa-gift me-2 text-primary"></i> {{ __('messages.manage_coupons') }}
            </h2>

            <!-- Add New Coupon Button -->
            <a href="{{ route('admin.coupons.create') }}" class="btn btn-primary rounded-pill px-3 shadow-sm">
                <i class="fa-solid fa-plus me-1"></i> {{ __('messages.add_new_coupon') }}
            </a>
        </div>

        <!-- Coupons Table Card -->
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light text-muted small">
                        <tr>
                            <th>{{ __('messages.code') }}</th>
                            <th>{{ __('messages.type') }}</th>
                            <th>{{ __('messages.value') }}</th>
                            <th>{{ __('messages.min_spend') }}</th>
                            <th>{{ __('messages.expires_at') }}</th>
                            <th class="text-end">{{ __('messages.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($coupons as $coupon)
                            @php
                                $valUsd = (float) $coupon->value;
                                $minSpendUsd = $coupon->min_spend !== null ? (float) $coupon->min_spend : null;
                                $isDisabledByFlag = isset($coupon->is_active) && ! (bool) $coupon->is_active;
                                $isExpired = $isDisabledByFlag || ($coupon->expires_at && \Carbon\Carbon::now()->greaterThan($coupon->expires_at));
                            @endphp
                            <tr>
                                <td class="fw-bold text-dark">{{ $coupon->code }}</td>
                                <td class="capitalize">
                                    {{ $coupon->type == 'percent' ? __('messages.percentage') : __('messages.fixed_amount') }}
                                </td>
                                <td class="fw-bold text-success">
                                    @if ($coupon->type == 'percent')
                                        {{ rtrim(rtrim(number_format($valUsd, 2), '0'), '.') }}%
                                    @elseif ($isMmk)
                                        {{ number_format($valUsd * $usdToMmkRate, 0) }} MMK
                                    @else
                                        ${{ number_format($valUsd, 2) }}
                                    @endif
                                </td>
                                <td>
                                    @if ($minSpendUsd !== null)
                                        @if ($isMmk)
                                            {{ number_format($minSpendUsd * $usdToMmkRate, 0) }} MMK
                                        @else
                                            ${{ number_format($minSpendUsd, 2) }}
                                        @endif
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="small">
                                    @if ($isExpired)
                                        <span class="text-danger fw-bold">
                                            <i class="fa-solid fa-triangle-exclamation me-1"></i> {{ __('messages.expired') }}
                                            @if ($coupon->expires_at)
                                                <span class="text-muted d-block"
                                                    style="font-size: 11px;">({{ $coupon->expires_at->format('d M Y, h:i A') }})</span>
                                            @endif
                                        </span>
                                    @else
                                        <span class="text-success fw-bold">
                                            <i class="fa-solid fa-circle-check me-1"></i> {{ $activeLabel }}
                                            @if ($coupon->expires_at)
                                                <span class="text-muted d-block fw-normal"
                                                    style="font-size: 11px;">({{ $coupon->expires_at->format('d M Y, h:i A') }})</span>
                                            @else
                                                <span class="text-muted d-block fw-normal"
                                                    style="font-size: 11px;">({{ __('messages.never') }})</span>
                                            @endif
                                        </span>
                                    @endif
                                </td>
                                <td class="text-end space-x-1">
                                    <a href="{{ route('admin.coupons.edit', $coupon->id) }}"
                                        class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                        <i class="fa-solid fa-pen-to-square me-1"></i>
                                    </a>

                                    <!-- Delete Form with SweetAlert -->
                                    <form action="{{ route('admin.coupons.destroy', $coupon->id) }}" method="POST"
                                        class="d-inline delete-form">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" onclick="confirmDelete(this)"
                                            class="btn btn-sm btn-outline-danger rounded-pill px-3">
                                            <i class="fa-solid fa-trash me-1"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">{{ __('messages.no_coupons_found') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="p-3">
                {{ $coupons->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>

    <!-- SweetAlert2 Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // Delete Confirmation Alert
        function confirmDelete(button) {
            Swal.fire({
                title: "{{ __('messages.are_you_sure') }}",
                text: "{{ __('messages.delete_warning_msg') }}",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: "{{ __('messages.yes_delete_it') }}",
                cancelButtonText: "{{ __('messages.cancel') }}"
            }).then((result) => {
                if (result.isConfirmed) {
                    button.closest('form').submit();
                }
            })
        }
    </script>
@endsection
