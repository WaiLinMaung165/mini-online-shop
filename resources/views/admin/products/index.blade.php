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

        <!-- Header & Buttons -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold text-dark mb-0">{{ __('messages.manage_products') }}</h4>

            <div class="d-flex gap-2">
                <!-- Add Product Button -->
                @can('products.create')
                    <!-- Export Excel Button -->
                    <a href="{{ route('admin.products.export') }}" class="btn btn-outline-success btn-sm fw-semibold px-3 py-2">
                        <i class="fa-solid fa-file-excel me-1"></i> {{ __('messages.export_excel') }}
                    </a>

                    <!-- Import Excel Button -->
                    <button type="button" class="btn btn-success btn-sm fw-semibold px-3 py-2" data-bs-toggle="modal"
                        data-bs-target="#excelImportModal">
                        <i class="fa-solid fa-file-arrow-up me-1"></i> {{ __('messages.import_excel') }}
                    </button>

                    <a href="{{ route('admin.products.create') }}" class="btn btn-warning fw-semibold px-3 py-2">
                        <i class="fa-solid fa-plus me-1"></i> {{ __('messages.add_product') }}
                    </a>
                @endcan
            </div>
        </div>

        <!-- Products Table Card -->
        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light text-uppercase fs-7">
                            <tr>
                                <th class="py-3" style="width: 12%;">{{ __('messages.image') }}</th>
                                <th class="py-3" style="width: 22%;">{{ __('messages.product_name') }}</th>
                                <th class="py-3" style="width: 15%;">{{ __('messages.category') }}</th>
                                <th class="py-3" style="width: 12%;">{{ __('messages.gender') }}</th>
                                <th class="py-3" style="width: 12%;">{{ __('messages.price') }}</th>
                                <th class="py-3" style="width: 12%;">{{ __('messages.stock') }}</th>
                                <th class="py-3 text-center" style="width: 15%;">{{ __('messages.actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($products as $key => $product)
                                <tr>
                                    <td>
                                        @if ($product->image)
                                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                                                class="rounded shadow-sm"
                                                style="width: 45px; height: 45px; object-fit: cover;">
                                        @else
                                            <span class="badge bg-light text-secondary border px-2 py-2">{{ __('messages.no_image') }}</span>
                                        @endif
                                    </td>
                                    <td class="fw-bold text-dark">
                                        {{ $product->name }}
                                    </td>
                                    <td>
                                        <span class="badge bg-info text-dark bg-opacity-10 text-info fw-semibold px-2 py-1">
                                            {{ $product->category->name ?? __('messages.uncategorized') }}
                                        </span>
                                    </td>
                                    <td>
                                        @if ($product->gender == 'men')
                                            <span class="badge bg-primary bg-opacity-10 text-primary px-2 py-1">{{ __('messages.men') }}</span>
                                        @elseif($product->gender == 'women')
                                            <span class="badge bg-danger bg-opacity-10 text-danger px-2 py-1">{{ __('messages.women') }}</span>
                                        @else
                                            <span
                                                class="badge bg-secondary bg-opacity-10 text-secondary px-2 py-1">{{ __('messages.unisex') }}</span>
                                        @endif
                                    </td>
                                    <td class="fw-semibold text-success">
                                        @if ($isMmk)
                                            {{ number_format((float) $product->price * $usdToMmkRate, 0) }} MMK
                                        @else
                                            ${{ number_format((float) $product->price, 2) }}
                                        @endif
                                    </td>
                                    <td>
                                        @php
                                            $stock = $product->inventory->stock_quantity ?? 0;
                                        @endphp

                                        @if ($stock == 0)
                                            <span class="badge bg-danger bg-opacity-10 text-danger px-2 py-1">
                                                {{ __('messages.out_of_stock') }}
                                            </span>
                                        @elseif ($stock < 3)
                                            <span class="badge bg-danger bg-opacity-10 text-danger px-2 py-1">
                                                {{ $stock }} {{ __('messages.left_stock') }}
                                            </span>
                                        @else
                                            <span class="badge bg-success bg-opacity-10 text-success px-2 py-1">
                                                {{ $stock }} {{ __('messages.in_stock') }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center gap-2">
                                            <a href="{{ route('admin.products.show', $product) }}"
                                                class="btn btn-sm btn-outline-info px-2 py-1" title="{{ __('messages.view') }}">
                                                <i class="fa-solid fa-eye"></i>
                                            </a>
                                            @can('products.edit')
                                                <a href="{{ route('admin.products.edit', $product) }}"
                                                    class="btn btn-sm btn-outline-primary px-2 py-1" title="{{ __('messages.edit') }}">
                                                    <i class="fa-solid fa-pen-to-square"></i>
                                                </a>
                                            @endcan
                                            @can('products.delete')
                                                <button type="button"
                                                    class="btn btn-sm btn-outline-danger px-2 py-1 delete-btn"
                                                    data-url="{{ route('admin.products.destroy', $product) }}"
                                                    data-bs-toggle="modal" data-bs-target="#deleteModal" title="{{ __('messages.delete') }}">
                                                    <i class="fa-solid fa-trash"></i>
                                                </button>
                                            @endcan
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4 text-muted">
                                        <i class="fa-solid fa-box-open fs-3 mb-2 d-block text-secondary opacity-50"></i>
                                        {{ __('messages.no_products_found') }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Pagination Links -->
            @if ($products->hasPages())
                <div class="card-footer bg-white py-3">
                    {{ $products->appends(request()->query())->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>

    </div>

    <!-- Excel Import Modal -->
    <div class="modal fade" id="excelImportModal" tabindex="-1" aria-labelledby="excelImportModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ route('admin.products.import') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold" id="excelImportModalLabel">{{ __('messages.import_products_excel') }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="excel_file" class="form-label fw-semibold">{{ __('messages.choose_excel_file') }}</label>
                            <input type="file" class="form-control" id="excel_file" name="file"
                                accept=".xlsx, .xls, .csv" required>
                        </div>
                        <div class="form-text text-muted">
                            <small>{{ __('messages.excel_import_note') }}</small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">{{ __('messages.cancel') }}</button>
                        <button type="submit" class="btn btn-success btn-sm">{{ __('messages.upload_and_import') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
