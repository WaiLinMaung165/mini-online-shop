@extends('layouts.admin')

@section('content')
    @php
        $usdToMmkRate = (float) ($exchangeRate
            ?? (function_exists('get_usd_to_mmk_rate')
                ? get_usd_to_mmk_rate()
                : config('shop.usd_to_mmk_rate', 3665)));
        $activeCurrency = strtoupper((string) ($currency ?? session('currency', 'USD')));
        $isMmk = $activeCurrency === 'MMK';
    @endphp

<div class="container-fluid px-4 py-3">

    <!-- Header & Back Button -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold text-dark mb-0">{{ __('messages.product_details') }}</h4>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-warning btn-sm fw-semibold px-3 py-2 text-dark">
                <i class="fa-solid fa-pen-to-square me-1"></i> {{ __('messages.edit_product') }}
            </a>
            <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary btn-sm fw-semibold px-3 py-2">
                <i class="fa-solid fa-arrow-left me-1"></i> {{ __('messages.back_to_list') }}
            </a>
        </div>
    </div>

    <!-- Details Card -->
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <div class="row align-items-center">
                <!-- Product Image Column -->
                <div class="col-md-4 text-center mb-4 mb-md-0">
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="rounded shadow-sm border p-2 bg-white img-fluid" style="max-height: 350px; width: 100%; object-fit: cover;">
                    @else
                        <div class="bg-light rounded d-flex align-items-center justify-content-center border" style="height: 300px;">
                            <span class="text-muted"><i class="fa-solid fa-image fa-2x mb-2"></i><br>{{ __('messages.no_image_available') }}</span>
                        </div>
                    @endif
                </div>

                <!-- Product Information Column -->
                <div class="col-md-8">
                    <div class="d-flex gap-2 mb-2">
                        <span class="badge bg-info text-dark bg-opacity-10 text-info fw-semibold px-3 py-1">
                            {{ $product->category->name ?? __('messages.uncategorized') }}
                        </span>

                        @if($product->gender == 'men')
                            <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-1 fw-semibold">{{ __('messages.men') }}</span>
                        @elseif($product->gender == 'women')
                            <span class="badge bg-danger bg-opacity-10 text-danger px-3 py-1 fw-semibold">{{ __('messages.women') }}</span>
                        @else
                            <span class="badge bg-secondary bg-opacity-10 text-secondary px-3 py-1 fw-semibold">{{ __('messages.unisex') }}</span>
                        @endif
                    </div>

                    <h2 class="fw-bold text-dark mb-3">{{ $product->name }}</h2>

                    <h3 class="text-success fw-bold mb-3">
                        @if ($isMmk)
                            {{ number_format((float) $product->price * $usdToMmkRate, 0) }} MMK
                        @else
                            ${{ number_format((float) $product->price, 2) }}
                        @endif
                    </h3>

                    <div class="mb-3">
                        <span class="fw-semibold text-secondary">{{ __('messages.stock_status') }}: </span>
                        @php
                            $stock = $product->inventory->stock_quantity ?? 0;
                        @endphp

                        @if ($stock == 0)
                            <span class="badge bg-danger bg-opacity-10 text-danger px-2 py-1">{{ __('messages.out_of_stock') }}</span>
                        @elseif ($stock < 3)
                            <span class="badge bg-danger bg-opacity-10 text-danger px-2 py-1">{{ $stock }} {{ __('messages.left_stock') }}</span>
                        @else
                            <span class="badge bg-success bg-opacity-10 text-success px-2 py-1">{{ $stock }} {{ __('messages.in_stock') }}</span>
                        @endif
                    </div>

                    <hr class="text-muted opacity-25">

                    <div class="mb-4">
                        <h5 class="fw-semibold text-dark mb-2">{{ __('messages.description') }}</h5>
                        <p class="text-muted" style="line-height: 1.7;">
                            {{ $product->description ?? __('messages.no_product_desc') }}
                        </p>
                    </div>

                    <div class="text-muted small">
                        <p class="mb-1"><i class="fa-regular fa-clock me-1"></i> {{ __('messages.created_at') }}: {{ $product->created_at->format('M d, Y - h:i A') }}</p>
                        <p class="mb-0"><i class="fa-solid fa-rotate me-1"></i> {{ __('messages.last_updated') }}: {{ $product->updated_at->format('M d, Y - h:i A') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
