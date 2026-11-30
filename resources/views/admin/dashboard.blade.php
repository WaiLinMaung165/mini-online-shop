@extends('layouts.admin')

@section('title', __('messages.admin_dashboard_title'))

@section('content')
    @php
        $usdToMmkRate = get_usd_to_mmk_rate();
        $activeCurrency = strtoupper((string) session('currency', 'USD'));
        $isMmk = $activeCurrency === 'MMK';
        $totalSalesValue = (float) $totalSales;

        $compactDisplay = $isMmk
            ? (function_exists('format_compact_number')
                ? format_compact_number($totalSalesValue, 0) . ' MMK'
                : number_format($totalSalesValue, 0) . ' MMK')
            : '$' . number_format($totalSalesValue, 2);

        $fullTooltip = $isMmk
            ? number_format($totalSalesValue, 0) . ' MMK'
            : '$' . number_format($totalSalesValue, 2);

        $chartDisplayData = array_map(fn($val) => (float) $val, (array) ($chartData ?? []));
    @endphp

    <div class="container-fluid py-2" style="font-family: 'PT Serif', serif;">
{{--
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show rounded-3 py-2" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show rounded-3 py-2" role="alert">
                {{ $errors->first() }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif --}}

        <!-- Statistic Cards -->
        <div class="row g-3 mb-3">
            <div class="col-xl-3 col-md-6">
                <div class="card py-2 px-3 border-0 shadow-sm bg-white rounded-4">
                    <div class="d-flex justify-content-between align-items-center gap-2">
                        <div>
                            <h6 class="text-muted small mb-1">{{ __('messages.total_products') }}</h6>
                            <h3 class="fw-bold text-dark mb-0">{{ $totalProducts }}</h3>
                        </div>
                        <div class="bg-primary bg-opacity-10 text-primary p-2 px-3 rounded-3 fs-5">
                            <i class="fa-solid fa-box"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="card py-2 px-3 border-0 shadow-sm bg-white rounded-4">
                    <div class="d-flex justify-content-between align-items-center gap-2">
                        <div>
                            <h6 class="text-muted small mb-1">{{ __('messages.total_orders') }}</h6>
                            <h3 class="fw-bold text-dark mb-0">{{ $totalOrders }}</h3>
                        </div>
                        <div class="bg-success bg-opacity-10 text-success p-2 px-3 rounded-3 fs-5">
                            <i class="fa-solid fa-bag-shopping"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="card py-2 px-3 border-0 shadow-sm bg-white rounded-4">
                    <div class="d-flex justify-content-between align-items-center gap-2">
                        <div>
                            <h6 class="text-muted small mb-1">{{ __('messages.registered_users') }}</h6>
                            <h3 class="fw-bold text-dark mb-0">{{ $totalUsers }}</h3>
                        </div>
                        <div class="bg-info bg-opacity-10 text-info p-2 px-3 rounded-3 fs-5">
                            <i class="fa-solid fa-users"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="card py-2 px-3 border-0 shadow-sm bg-white rounded-4">
                    <div class="d-flex justify-content-between align-items-center gap-2">
                        <div>
                            <h6 class="text-muted small mb-1">{{ __('messages.total_revenue') }}</h6>
                            <h3 class="fw-bold text-success mb-0 text-nowrap"
                                data-bs-toggle="tooltip"
                                data-bs-placement="top"
                                title="{{ $fullTooltip }}"
                                style="cursor: pointer;">
                                {{ $compactDisplay }}
                            </h3>
                        </div>
                        <div class="bg-warning bg-opacity-10 text-warning p-2 px-3 rounded-3 fs-5">
                            <i class="fa-solid {{ $isMmk ? 'fa-money-bill-wave' : 'fa-dollar-sign' }}"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Exchange Rate Update Form -->
        <div class="card shadow-sm border-0 p-3 px-4 bg-white rounded-4 mb-3">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div>
                    <h5 class="fw-bold mb-1 text-dark">
                        <i class="fa-solid fa-coins text-warning me-2"></i> USD to MMK Exchange Rate
                    </h5>
                    <p class="text-muted small mb-0">
                        Current Rate: <strong>1 USD = {{ number_format($usdToMmkRate, 0) }} MMK</strong>
                    </p>
                </div>

                <form action="{{ route('admin.settings.exchange-rate.update') }}" method="POST"
                    class="d-flex align-items-center gap-2">
                    @csrf
                    <div class="input-group" style="max-width: 240px;">
                        <span class="input-group-text bg-light fw-bold">1 $ =</span>
                        <input type="number" step="0.01" min="1" name="usd_to_mmk_rate"
                            class="form-control" value="{{ old('usd_to_mmk_rate', $usdToMmkRate) }}" required>
                        <span class="input-group-text bg-light">MMK</span>
                    </div>
                    <button type="submit" class="btn btn-primary fw-semibold px-3">
                        <i class="fa-solid fa-floppy-disk me-1"></i> Update Rate
                    </button>
                </form>
            </div>
        </div>

        <!-- Sales Analytics Bar Chart Section -->
        <div class="card shadow-sm border-0 p-3 px-4 bg-white rounded-4">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-3">
                <h4 class="fw-bold mb-0 text-dark">
                    <i class="fa-solid fa-chart-column text-success me-2"></i> {{ __('messages.sales_analytics') }}
                </h4>

                <div class="btn-group shadow-sm" role="group" id="filterGroup">
                    <button type="button" data-filter="daily" class="filter-btn btn btn-outline-success btn-sm {{ $filter == 'daily' ? 'active' : '' }}">{{ __('messages.daily') }}</button>
                    <button type="button" data-filter="weekly" class="filter-btn btn btn-outline-success btn-sm {{ $filter == 'weekly' ? 'active' : '' }}">{{ __('messages.weekly') }}</button>
                    <button type="button" data-filter="monthly" class="filter-btn btn btn-outline-success btn-sm {{ $filter == 'monthly' ? 'active' : '' }}">{{ __('messages.monthly') }}</button>
                    <button type="button" data-filter="yearly" class="filter-btn btn btn-outline-success btn-sm {{ $filter == 'yearly' ? 'active' : '' }}">{{ __('messages.yearly') }}</button>
                </div>
            </div>

            <div style="position: relative; height: 330px; width: 100%;">
                <canvas id="salesBarChart"></canvas>
            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        const isMmkCurrency = @json($isMmk);

        document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(el => {
            if (window.bootstrap && window.bootstrap.Tooltip) {
                new bootstrap.Tooltip(el);
            }
        });

        const ctx = document.getElementById('salesBarChart').getContext('2d');
        const salesBarChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: {!! json_encode($chartLabels) !!},
                datasets: [{
                    label: isMmkCurrency ? 'Revenue (MMK)' : "{{ __('messages.revenue_dollar') }}",
                    data: {!! json_encode($chartDisplayData) !!},
                    backgroundColor: 'rgba(13, 110, 253, 0.75)',
                    borderColor: 'rgba(13, 110, 253, 1)',
                    borderRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { color: 'rgba(0, 0, 0, 0.05)' }
                    },
                    x: {
                        grid: { display: false }
                    }
                },
                plugins: {
                    legend: { display: true, position: 'top' }
                }
            }
        });

        document.querySelectorAll('.filter-btn').forEach(button => {
            button.addEventListener('click', function () {
                document.querySelectorAll('.filter-btn').forEach(btn => btn.classList.remove('active'));
                this.classList.add('active');

                const filterType = this.getAttribute('data-filter');

                fetch(`{{ route('admin.dashboard') }}?filter=${filterType}`, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    salesBarChart.data.labels = data.labels;
                    salesBarChart.data.datasets[0].data = (data.data || []).map(v => Number(v));
                    salesBarChart.update();
                })
                .catch(error => console.error('Error fetching chart data:', error));
            });
        });
    </script>
@endsection
