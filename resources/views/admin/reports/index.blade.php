@extends('layouts.admin')

@section('title', __('messages.admin_reports_title'))

@section('content')
    <div class="container-fluid py-4" style="font-family: 'PT Serif', serif;">

        <!-- Header & Controls -->
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
            <h3 class="fw-bold text-dark mb-0">
                <i class="fa-solid fa-chart-pie text-success me-2"></i> {{ __('messages.reports') }}
            </h3>

            <div class="d-flex align-items-center flex-wrap gap-2">
                <label for="reportType" class="fw-semibold text-muted mb-0">{{ __('messages.select_report') }}:</label>
                <select id="reportType" class="form-select shadow-sm" style="width: 200px;">
                    <option value="order" {{ $type == 'order' ? 'selected' : '' }}>{{ __('messages.orders_report') }}</option>
                    <option value="sales" {{ $type == 'sales' ? 'selected' : '' }}>{{ __('messages.sales_report') }}</option>
                    <option value="product" {{ $type == 'product' ? 'selected' : '' }}>{{ __('messages.products_report') }}</option>
                    <option value="user" {{ $type == 'user' ? 'selected' : '' }}>{{ __('messages.users_report') }}</option>
                    <option value="category" {{ $type == 'category' ? 'selected' : '' }}>{{ __('messages.categories_report') }}</option>
                </select>

                <!-- Export Excel Button -->
                <a href="{{ route('admin.reports.export', ['type' => $type]) }}" id="exportExcelBtn"
                    class="btn btn-success shadow-sm">
                    <i class="fa-solid fa-file-excel me-1"></i> {{ __('messages.export_excel') }}
                </a>
            </div>
        </div>

        <!-- Date Filter Section -->
        <div class="card shadow-sm border-0 p-3 bg-white rounded-4 mb-4" id="dateFilterSection"
            style="{{ $type == 'order' || $type == 'sales' ? '' : 'display: none;' }}">
            <form method="GET" action="{{ route('admin.reports.index') }}" id="filterForm"
                class="d-flex align-items-center flex-wrap gap-3">
                <input type="hidden" name="type" id="hiddenReportType" value="{{ $type }}">

                <div class="d-flex align-items-center gap-2">
                    <label class="small text-muted fw-semibold mb-0">{{ __('messages.filter_by') }}:</label>
                    <select name="date_filter" id="mainDateFilter" class="form-select form-select-sm shadow-sm"
                        style="width: 160px;" onchange="toggleCustomDate(this.value)">
                        <option value="all" {{ request('date_filter') == 'all' ? 'selected' : '' }}>{{ __('messages.all_time') }}</option>
                        <option value="daily" {{ request('date_filter') == 'daily' ? 'selected' : '' }}>{{ __('messages.daily') }}</option>
                        <option value="weekly" {{ request('date_filter') == 'weekly' ? 'selected' : '' }}>{{ __('messages.weekly') }}</option>
                        <option value="monthly" {{ request('date_filter') == 'monthly' ? 'selected' : '' }}>{{ __('messages.monthly') }}</option>
                        <option value="yearly" {{ request('date_filter') == 'yearly' ? 'selected' : '' }}>{{ __('messages.yearly') }}</option>
                        <option value="custom" {{ request('date_filter') == 'custom' ? 'selected' : '' }}>{{ __('messages.custom_date') }}</option>
                    </select>
                </div>

                <div id="customDateRangeBox" class="d-flex align-items-center gap-2"
                    style="{{ request('date_filter') == 'custom' ? '' : 'display: none !important;' }}">
                    <div class="d-flex align-items-center gap-1">
                        <label class="small text-muted fw-semibold mb-0">{{ __('messages.from') }}:</label>
                        <input type="date" name="start_date" id="startDate" value="{{ request('start_date') }}"
                            class="form-control form-control-sm shadow-sm" style="width: 140px;">
                    </div>

                    <div class="d-flex align-items-center gap-1">
                        <label class="small text-muted fw-semibold mb-0">{{ __('messages.to') }}:</label>
                        <input type="date" name="end_date" id="endDate" value="{{ request('end_date') }}"
                            class="form-control form-control-sm shadow-sm" style="width: 140px;">
                    </div>
                </div>

                <button type="submit" class="btn btn-dark btn-sm px-3 shadow-sm">
                    <i class="fa-solid fa-filter me-1"></i> {{ __('messages.apply_filter') }}
                </button>
            </form>
        </div>

        <!-- Summary Count Cards -->
        <div class="row g-3 mb-4" id="summaryCardsContainer">
            @foreach ($summaryCounts as $key => $value)
                <div class="col-xl col-md-4 col-6">
                    <div class="card p-3 border-0 shadow-sm bg-white rounded-3">
                        <span class="text-muted small d-block mb-1 text-truncate">{{ $key }}</span>
                        <h4 class="fw-bold text-dark mb-0">{{ $value }}</h4>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Main Chart Section -->
        <div class="card shadow-sm border-0 p-4 bg-white rounded-4 mb-4">
            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
                <h4 class="fw-bold text-dark mb-0" id="chartTitle">
                    {{ $type == 'order' ? __('messages.orders_status_breakdown') : ($type == 'sales' ? __('messages.monthly_revenue_trend') : ($type == 'product' ? __('messages.products_stock_overview') : ($type == 'category' ? __('messages.products_per_category') : __('messages.user_roles_breakdown')))) }}
                </h4>
            </div>

            <div class="row align-items-center g-4">
                <div class="col-lg-4 col-md-5" id="leftSideStatsContainer">
                    <div class="p-3 bg-light rounded-4 border-0" style="max-height: 320px; overflow-y: auto;">
                        <h6 class="fw-bold text-dark mb-3">
                            <i class="fa-solid fa-list-check text-success me-2"></i> {{ __('messages.status_breakdown') }}
                        </h6>
                        <div id="statusBreakdownList" class="d-flex flex-column gap-2">
                            @if ($type == 'product')
                                @if (isset($lowStockProducts) && count($lowStockProducts) > 0)
                                    <div class="small fw-bold text-danger mb-1">{{ __('messages.low_stock_alert') }}</div>
                                    @foreach ($lowStockProducts as $item)
                                        <div
                                            class="d-flex justify-content-between align-items-center small py-1 border-bottom">
                                            <span class="text-dark fw-semibold text-truncate"
                                                style="max-width: 65%;"
                                                title="{{ $item['name'] }}">{{ $item['name'] }}</span>
                                            <span
                                                class="badge {{ $item['stock'] <= 0 ? 'bg-danger' : 'bg-warning text-dark' }}">
                                                {{ $item['stock'] <= 0 ? __('messages.out_of_stock') : $item['stock'] . ' ' . __('messages.left') }}
                                            </span>
                                        </div>
                                    @endforeach
                                @else
                                    <div class="text-muted small py-2">{{ __('messages.sufficient_stock_msg') }}</div>
                                @endif
                            @else
                                @foreach ($summaryCounts as $key => $val)
                                    <div class="d-flex flex-column gap-1">
                                        <div class="d-flex justify-content-between small fw-semibold text-secondary">
                                            <span>{{ $key }}</span>
                                            <span>{{ $val }}</span>
                                        </div>
                                        <div class="progress" style="height: 8px;">
                                            <div class="progress-bar bg-success" role="progressbar" style="width: 100%">
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            @endif
                        </div>
                    </div>
                </div>

                <div class="col-lg-8 col-md-7">
                    <div style="position: relative; height: 320px; width: 100%;">
                        <canvas id="reportCanvasChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Detailed Product Insights Section -->
        <div id="productDetailedInsights" style="{{ $type == 'product' ? '' : 'display: none;' }}">
            <div class="row g-4">
                <div class="col-lg-6">
                    <div class="card shadow-sm border-0 p-4 bg-white rounded-4 h-100">
                        <h5 class="fw-bold text-dark mb-3"><i class="fa-solid fa-trophy text-warning me-2"></i>
                            {{ __('messages.top_selling_products') }}</h5>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0 small">
                                <thead class="table-light">
                                    <tr>
                                        <th>#</th>
                                        <th>{{ __('messages.product_name') }}</th>
                                        <th class="text-center">{{ __('messages.units_sold') }}</th>
                                        <th class="text-end">{{ __('messages.revenue') }}</th>
                                    </tr>
                                </thead>
                                <tbody id="topSellingTableBody">
                                    @if (!empty($productAnalytics['topSelling']))
                                        @foreach ($productAnalytics['topSelling'] as $index => $item)
                                            <tr>
                                                <td class="fw-bold">{{ $index + 1 }}</td>
                                                <td class="fw-semibold text-dark">{{ $item->name }}</td>
                                                <td class="text-center"><span
                                                        class="badge bg-success">{{ $item->total_sold }}</span></td>
                                                <td class="text-end fw-bold">${{ number_format($item->total_revenue, 2) }}
                                                </td>
                                            </tr>
                                        @endforeach
                                    @else
                                        <tr>
                                            <td colspan="4" class="text-center text-muted py-3">{{ __('messages.no_sales_data') }}</td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="card shadow-sm border-0 p-4 bg-white rounded-4 h-100">
                        <h5 class="fw-bold text-dark mb-3"><i class="fa-solid fa-layer-group text-primary me-2"></i> {{ __('messages.stock_by_category') }}</h5>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0 small">
                                <thead class="table-light">
                                    <tr>
                                        <th>{{ __('messages.category') }}</th>
                                        <th class="text-center">{{ __('messages.total_products') }}</th>
                                        <th class="text-end">{{ __('messages.remaining_stock') }}</th>
                                    </tr>
                                </thead>
                                <tbody id="stockByCategoryTableBody">
                                    @if (!empty($productAnalytics['stockByCategory']))
                                        @foreach ($productAnalytics['stockByCategory'] as $cat)
                                            <tr>
                                                <td class="fw-semibold text-dark">{{ $cat['category_name'] }}</td>
                                                <td class="text-center">{{ $cat['product_count'] }} {{ __('messages.items') }}</td>
                                                <td class="text-end"><span
                                                        class="badge {{ $cat['total_stock'] <= 5 ? 'bg-warning text-dark' : 'bg-primary' }}">{{ $cat['total_stock'] }}
                                                        {{ __('messages.units') }}</span></td>
                                            </tr>
                                        @endforeach
                                    @else
                                        <tr>
                                            <td colspan="3" class="text-center text-muted py-3">{{ __('messages.no_categories_found') }}</td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="card shadow-sm border-0 p-4 bg-white rounded-4 h-100">
                        <h5 class="fw-bold text-dark mb-3"><i class="fa-solid fa-box-open text-danger me-2"></i> {{ __('messages.dead_stock_title') }}</h5>
                        <div class="table-responsive" style="max-height: 280px; overflow-y: auto;">
                            <table class="table table-hover align-middle mb-0 small">
                                <thead class="table-light">
                                    <tr>
                                        <th>{{ __('messages.product_name') }}</th>
                                        <th>{{ __('messages.category') }}</th>
                                        <th class="text-center">{{ __('messages.price') }}</th>
                                        <th class="text-end">{{ __('messages.unsold_stock') }}</th>
                                    </tr>
                                </thead>
                                <tbody id="deadStockTableBody">
                                    @if (!empty($productAnalytics['deadStock']))
                                        @foreach ($productAnalytics['deadStock'] as $dead)
                                            <tr>
                                                <td class="fw-semibold text-dark">{{ $dead['name'] }}</td>
                                                <td class="text-muted">{{ $dead['category'] }}</td>
                                                <td class="text-center">${{ $dead['price'] }}</td>
                                                <td class="text-end"><span
                                                        class="badge bg-secondary">{{ $dead['stock'] }} {{ __('messages.left') }}</span></td>
                                            </tr>
                                        @endforeach
                                    @else
                                        <tr>
                                            <td colspan="4" class="text-center text-success py-3">{{ __('messages.all_products_sold_msg') }}</td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="card shadow-sm border-0 p-4 bg-white rounded-4 h-100">
                        <h5 class="fw-bold text-dark mb-3"><i class="fa-solid fa-clock-rotate-left text-info me-2"></i>
                            {{ __('messages.recent_stock_updates') }}</h5>
                        <div class="table-responsive" style="max-height: 280px; overflow-y: auto;">
                            <table class="table table-hover align-middle mb-0 small">
                                <thead class="table-light">
                                    <tr>
                                        <th>{{ __('messages.product_name') }}</th>
                                        <th class="text-center">{{ __('messages.current_stock') }}</th>
                                        <th class="text-end">{{ __('messages.last_updated') }}</th>
                                    </tr>
                                </thead>
                                <tbody id="stockHistoryTableBody">
                                    @if (!empty($productAnalytics['stockHistory']))
                                        @foreach ($productAnalytics['stockHistory'] as $hist)
                                            <tr>
                                                <td class="fw-semibold text-dark">{{ $hist['product_name'] }}</td>
                                                <td class="text-center"><span
                                                        class="badge {{ $hist['stock_quantity'] <= 0 ? 'bg-danger' : ($hist['stock_quantity'] < 3 ? 'bg-warning text-dark' : 'bg-success') }}">{{ $hist['stock_quantity'] }}</span>
                                                </td>
                                                <td class="text-end text-muted">{{ $hist['updated_at'] }}</td>
                                            </tr>
                                        @endforeach
                                    @else
                                        <tr>
                                            <td colspan="3" class="text-center text-muted py-3">{{ __('messages.no_stock_history') }}</td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Detailed User Insights Section -->
        <div id="userDetailedInsights" style="{{ $type == 'user' ? '' : 'display: none;' }}">
            <div class="row g-4 mb-4">
                <div class="col-lg-12">
                    <div class="card shadow-sm border-0 p-4 bg-white rounded-4">
                        <h5 class="fw-bold text-dark mb-3"><i class="fa-solid fa-crown text-warning me-2"></i> {{ __('messages.top_spending_customers') }}</h5>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0 small">
                                <thead class="table-light">
                                    <tr>
                                        <th>#</th>
                                        <th>{{ __('messages.customer_name') }}</th>
                                        <th>{{ __('messages.email') }}</th>
                                        <th class="text-center">{{ __('messages.orders_count') }}</th>
                                        <th class="text-end">{{ __('messages.total_spent') }}</th>
                                    </tr>
                                </thead>
                                <tbody id="topCustomersTableBody">
                                    @if (!empty($userAnalytics['topCustomers']))
                                        @foreach ($userAnalytics['topCustomers'] as $index => $cust)
                                            <tr>
                                                <td class="fw-bold">{{ $index + 1 }}</td>
                                                <td class="fw-semibold text-dark">{{ $cust->name }}</td>
                                                <td class="text-muted">{{ $cust->email }}</td>
                                                <td class="text-center"><span
                                                        class="badge bg-primary">{{ $cust->total_orders }}</span></td>
                                                <td class="text-end fw-bold text-success">
                                                    ${{ number_format($cust->total_spent, 2) }}</td>
                                            </tr>
                                        @endforeach
                                    @else
                                        <tr>
                                            <td colspan="5" class="text-center text-muted py-3">{{ __('messages.no_customer_spending_data') }}</td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-lg-6">
                    <div class="card shadow-sm border-0 p-4 bg-white rounded-4 h-100">
                        <h5 class="fw-bold text-dark mb-3"><i class="fa-solid fa-comment-slash text-danger me-2"></i>
                            {{ __('messages.unapproved_bad_comments') }}</h5>
                        <div class="table-responsive" style="max-height: 300px; overflow-y: auto;">
                            <table class="table table-hover align-middle mb-0 small">
                                <thead class="table-light">
                                    <tr>
                                        <th>{{ __('messages.user') }}</th>
                                        <th>{{ __('messages.product') }}</th>
                                        <th>{{ __('messages.comment') }}</th>
                                    </tr>
                                </thead>
                                <tbody id="badCommentsTableBody">
                                    @if (!empty($userAnalytics['badComments']))
                                        @foreach ($userAnalytics['badComments'] as $bc)
                                            <tr>
                                                <td>
                                                    <div class="fw-semibold text-dark">{{ $bc->user_name }}</div>
                                                    <div class="text-muted" style="font-size: 10px;">{{ $bc->email }}
                                                    </div>
                                                </td>
                                                <td class="text-muted">{{ $bc->product_name }}</td>
                                                <td><span class="text-danger">"{{ $bc->comment }}"</span></td>
                                            </tr>
                                        @endforeach
                                    @else
                                        <tr>
                                            <td colspan="3" class="text-center text-success py-3">{{ __('messages.no_bad_comments') }}</td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="card shadow-sm border-0 p-4 bg-white rounded-4 h-100">
                        <h5 class="fw-bold text-dark mb-3"><i class="fa-solid fa-star-half-stroke text-warning me-2"></i>
                            {{ __('messages.low_ratings_title') }}</h5>
                        <div class="table-responsive" style="max-height: 300px; overflow-y: auto;">
                            <table class="table table-hover align-middle mb-0 small">
                                <thead class="table-light">
                                    <tr>
                                        <th>{{ __('messages.user') }}</th>
                                        <th>{{ __('messages.product') }}</th>
                                        <th class="text-center">{{ __('messages.rating') }}</th>
                                        <th class="text-end">{{ __('messages.date') }}</th>
                                    </tr>
                                </thead>
                                <tbody id="badRatingsTableBody">
                                    @if (!empty($userAnalytics['badRatings']))
                                        @foreach ($userAnalytics['badRatings'] as $br)
                                            <tr>
                                                <td>
                                                    <div class="fw-semibold text-dark">{{ $br->user_name }}</div>
                                                    <div class="text-muted" style="font-size: 10px;">{{ $br->email }}
                                                    </div>
                                                </td>
                                                <td class="text-muted">{{ $br->product_name }}</td>
                                                <td class="text-center"><span class="badge bg-danger">{{ $br->rating }}
                                                        <i class="fa-solid fa-star"></i></span></td>
                                                <td class="text-end text-muted">
                                                    {{ \Carbon\Carbon::parse($br->created_at)->format('M d, Y') }}</td>
                                            </tr>
                                        @endforeach
                                    @else
                                        <tr>
                                            <td colspan="4" class="text-center text-success py-3">{{ __('messages.no_low_ratings') }}</td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        const ctx = document.getElementById('reportCanvasChart').getContext('2d');
        let reportChart = null;
        let currentLabels = {!! json_encode($chartLabels) !!};
        let currentData = {!! json_encode($chartData) !!};

        const titleMap = {
            'order': "{{ __('messages.orders_status_breakdown') }}",
            'sales': "{{ __('messages.monthly_revenue_trend') }} (" + new Date().getFullYear() + ')',
            'product': "{{ __('messages.products_stock_overview') }}",
            'user': "{{ __('messages.user_roles_breakdown') }}",
            'category': "{{ __('messages.products_per_category') }}"
        };

        const defaultChartTypes = {
            'order': 'doughnut',
            'sales': 'line',
            'product': 'pie',
            'user': 'bar',
            'category': 'bar'
        };

        function renderChart(labels, data, reportType) {
            if (reportChart) {
                reportChart.destroy();
            }

            const actualChartType = defaultChartTypes[reportType] || 'bar';
            const isPieOrDoughnut = actualChartType === 'pie' || actualChartType === 'doughnut';

            const orderStatusColors = {
                'Pending': '#ffc107',
                'Approved': '#0891b2',
                'Shipped': '#0d6efd',
                'Completed': '#198754',
                'Cancelled': '#dc3545'
            };

            const productPieColors = ['#198754', '#ffc107', '#dc3545'];
            const colorPalette = [
                'rgba(13, 110, 253, 0.75)', 'rgba(25, 135, 84, 0.75)',
                'rgba(255, 193, 7, 0.75)', 'rgba(220, 53, 69, 0.75)',
                'rgba(13, 202, 240, 0.75)', 'rgba(111, 66, 193, 0.75)'
            ];

            let dynamicColors = labels.map(label => orderStatusColors[label] || '#198754');
            let bgColors = 'rgba(25, 135, 84, 0.2)';

            if (isPieOrDoughnut) {
                if (reportType === 'order') bgColors = dynamicColors;
                else if (reportType === 'product') bgColors = productPieColors;
                else bgColors = colorPalette;
            } else if (actualChartType === 'bar') {
                bgColors = colorPalette;
            }

            reportChart = new Chart(ctx, {
                type: actualChartType,
                data: {
                    labels: labels,
                    datasets: [{
                        label: reportType === 'sales' ? "{{ __('messages.revenue_dollar') }}" : (reportType === 'category' ||
                            reportType === 'user' ? "{{ __('messages.count') }}" : "{{ __('messages.count_quantity') }}"),
                        data: data,
                        backgroundColor: bgColors,
                        borderColor: isPieOrDoughnut ? '#ffffff' : 'rgba(25, 135, 84, 1)',
                        borderWidth: 2,
                        fill: actualChartType === 'line',
                        tension: 0.35,
                        borderRadius: actualChartType === 'bar' ? 6 : 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: isPieOrDoughnut ? {} : {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                precision: reportType === 'sales' ? 2 : 0
                            },
                            grid: {
                                color: 'rgba(0, 0, 0, 0.05)'
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            }
                        }
                    },
                    plugins: {
                        legend: {
                            display: true,
                            position: isPieOrDoughnut ? 'right' : 'top'
                        }
                    }
                }
            });
        }

        renderChart(currentLabels, currentData, '{{ $type }}');

        document.getElementById('reportType').addEventListener('change', function() {
            const selectedType = this.value;
            document.getElementById('hiddenReportType').value = selectedType;
            document.getElementById('chartTitle').innerText = titleMap[selectedType] || "{{ __('messages.analytics_overview') }}";

            document.getElementById('dateFilterSection').style.display =
                (selectedType === 'order' || selectedType === 'sales') ? 'block' : 'none';

            document.getElementById('productDetailedInsights').style.display =
                (selectedType === 'product') ? 'block' : 'none';
            document.getElementById('userDetailedInsights').style.display =
                (selectedType === 'user') ? 'block' : 'none';

            fetchReportData();
        });

        function toggleCustomDate(value) {
            const customBox = document.getElementById('customDateRangeBox');
            if (value === 'custom') {
                customBox.style.setProperty('display', 'flex', 'important');
            } else {
                customBox.style.setProperty('display', 'none', 'important');
            }
        }

        function updateExportLink() {
            const type = document.getElementById('reportType').value;
            const dateFilter = document.getElementById('mainDateFilter').value;
            const startDate = document.getElementById('startDate').value;
            const endDate = document.getElementById('endDate').value;

            let exportUrl = `{{ route('admin.reports.export') }}?type=${type}`;
            if (type === 'order' || type === 'sales') {
                exportUrl += `&date_filter=${dateFilter}`;
                if (dateFilter === 'custom') {
                    exportUrl += `&start_date=${startDate}&end_date=${endDate}`;
                }
            }
            document.getElementById('exportExcelBtn').href = exportUrl;
        }

        document.getElementById('mainDateFilter').addEventListener('change', updateExportLink);
        document.getElementById('startDate').addEventListener('change', updateExportLink);
        document.getElementById('endDate').addEventListener('change', updateExportLink);

        function fetchReportData() {
            const type = document.getElementById('reportType').value;
            const dateFilter = document.getElementById('mainDateFilter').value;
            const startDate = document.getElementById('startDate').value;
            const endDate = document.getElementById('endDate').value;

            let url = `{{ route('admin.reports.index') }}?type=${type}`;
            if (type === 'order' || type === 'sales') {
                url += `&date_filter=${dateFilter}`;
                if (dateFilter === 'custom') {
                    url += `&start_date=${startDate}&end_date=${endDate}`;
                }
            }

            updateExportLink();

            fetch(url, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(response => {
                    if (!response.ok) throw new Error('Server returned status ' + response.status);
                    return response.json();
                })
                .then(res => {
                    let cardsHtml = '';
                    if (res.counts) {
                        for (const [key, val] of Object.entries(res.counts)) {
                            if (key !== 'Stock Value') {
                                cardsHtml += `
                                <div class="col-xl col-md-4 col-6">
                                    <div class="card p-3 border-0 shadow-sm bg-white rounded-3">
                                        <span class="text-muted small d-block mb-1 text-truncate">${key}</span>
                                        <h4 class="fw-bold text-dark mb-0">${val}</h4>
                                    </div>
                                </div>`;
                            }
                        }
                    }
                    document.getElementById('summaryCardsContainer').innerHTML = cardsHtml;

                    let breakdownHtml = '';
                    if (type === 'product') {
                        if (res.lowStockProducts && res.lowStockProducts.length > 0) {
                            breakdownHtml +=
                                `<div class="small fw-bold text-danger mb-1">{{ __('messages.low_stock_alert') }}</div>`;
                            res.lowStockProducts.forEach(item => {
                                let badgeClass = item.stock <= 0 ? 'bg-danger' : 'bg-warning text-dark';
                                let stockText = item.stock <= 0 ? "{{ __('messages.out_of_stock') }}" : `${item.stock} {{ __('messages.left') }}`;
                                breakdownHtml += `
                                <div class="d-flex justify-content-between align-items-center small py-1 border-bottom">
                                    <span class="text-dark fw-semibold text-truncate" style="max-width: 65%;" title="${item.name}">${item.name}</span>
                                    <span class="badge ${badgeClass}">${stockText}</span>
                                </div>`;
                            });
                        } else {
                            breakdownHtml =
                                `<div class="text-muted small py-2">{{ __('messages.sufficient_stock_msg') }}</div>`;
                        }

                        if (res.productAnalytics) {
                            let topHtml = '';
                            if (res.productAnalytics.topSelling && res.productAnalytics.topSelling.length > 0) {
                                res.productAnalytics.topSelling.forEach((item, idx) => {
                                    topHtml += `
                                    <tr>
                                        <td class="fw-bold">${idx + 1}</td>
                                        <td class="fw-semibold text-dark">${item.name}</td>
                                        <td class="text-center"><span class="badge bg-success">${item.total_sold}</span></td>
                                        <td class="text-end fw-bold">$${parseFloat(item.total_revenue).toFixed(2)}</td>
                                    </tr>`;
                                });
                            } else {
                                topHtml =
                                    `<tr><td colspan="4" class="text-center text-muted py-3">{{ __('messages.no_sales_data') }}</td></tr>`;
                            }
                            document.getElementById('topSellingTableBody').innerHTML = topHtml;

                            let catHtml = '';
                            if (res.productAnalytics.stockByCategory && res.productAnalytics.stockByCategory.length >
                                0) {
                                res.productAnalytics.stockByCategory.forEach(cat => {
                                    let badge = cat.total_stock <= 5 ? 'bg-warning text-dark' : 'bg-primary';
                                    catHtml += `
                                    <tr>
                                        <td class="fw-semibold text-dark">${cat.category_name}</td>
                                        <td class="text-center">${cat.product_count} {{ __('messages.items') }}</td>
                                        <td class="text-end"><span class="badge ${badge}">${cat.total_stock} {{ __('messages.units') }}</span></td>
                                    </tr>`;
                                });
                            } else {
                                catHtml =
                                    `<tr><td colspan="3" class="text-center text-muted py-3">{{ __('messages.no_categories_found') }}</td></tr>`;
                            }
                            document.getElementById('stockByCategoryTableBody').innerHTML = catHtml;

                            let deadHtml = '';
                            if (res.productAnalytics.deadStock && res.productAnalytics.deadStock.length > 0) {
                                res.productAnalytics.deadStock.forEach(dead => {
                                    deadHtml += `
                                    <tr>
                                        <td class="fw-semibold text-dark">${dead.name}</td>
                                        <td class="text-muted">${dead.category}</td>
                                        <td class="text-center">$${dead.price}</td>
                                        <td class="text-end"><span class="badge bg-secondary">${dead.stock} {{ __('messages.left') }}</span></td>
                                    </tr>`;
                                });
                            } else {
                                deadHtml =
                                    `<tr><td colspan="4" class="text-center text-success py-3">{{ __('messages.all_products_sold_msg') }}</td></tr>`;
                            }
                            document.getElementById('deadStockTableBody').innerHTML = deadHtml;

                            let histHtml = '';
                            if (res.productAnalytics.stockHistory && res.productAnalytics.stockHistory.length > 0) {
                                res.productAnalytics.stockHistory.forEach(hist => {
                                    let badge = hist.stock_quantity <= 0 ? 'bg-danger' : (hist.stock_quantity <
                                        3 ? 'bg-warning text-dark' : 'bg-success');
                                    histHtml += `
                                    <tr>
                                        <td class="fw-semibold text-dark">${hist.product_name}</td>
                                        <td class="text-center"><span class="badge ${badge}">${hist.stock_quantity}</span></td>
                                        <td class="text-end text-muted">${hist.updated_at}</td>
                                    </tr>`;
                                });
                            } else {
                                histHtml =
                                    `<tr><td colspan="3" class="text-center text-muted py-3">{{ __('messages.no_stock_history') }}</td></tr>`;
                            }
                            document.getElementById('stockHistoryTableBody').innerHTML = histHtml;
                        }
                    } else if (type === 'user') {
                        if (res.userAnalytics) {
                            let topCustHtml = '';
                            if (res.userAnalytics.topCustomers && res.userAnalytics.topCustomers.length > 0) {
                                res.userAnalytics.topCustomers.forEach((cust, idx) => {
                                    topCustHtml += `
                                    <tr>
                                        <td class="fw-bold">${idx + 1}</td>
                                        <td class="fw-semibold text-dark">${cust.name}</td>
                                        <td class="text-muted">${cust.email}</td>
                                        <td class="text-center"><span class="badge bg-primary">${cust.total_orders}</span></td>
                                        <td class="text-end fw-bold text-success">$${parseFloat(cust.total_spent).toFixed(2)}</td>
                                    </tr>`;
                                });
                            } else {
                                topCustHtml =
                                    `<tr><td colspan="5" class="text-center text-muted py-3">{{ __('messages.no_customer_spending_data') }}</td></tr>`;
                            }
                            document.getElementById('topCustomersTableBody').innerHTML = topCustHtml;

                            let badCommHtml = '';
                            if (res.userAnalytics.badComments && res.userAnalytics.badComments.length > 0) {
                                res.userAnalytics.badComments.forEach(bc => {
                                    badCommHtml += `
                                    <tr>
                                        <td>
                                            <div class="fw-semibold text-dark">${bc.user_name}</div>
                                            <div class="text-muted" style="font-size: 10px;">${bc.email}</div>
                                        </td>
                                        <td class="text-muted">${bc.product_name}</td>
                                        <td><span class="text-danger">"${bc.comment}"</span></td>
                                    </tr>`;
                                });
                            } else {
                                badCommHtml =
                                    `<tr><td colspan="3" class="text-center text-success py-3">{{ __('messages.no_bad_comments') }}</td></tr>`;
                            }
                            document.getElementById('badCommentsTableBody').innerHTML = badCommHtml;

                            let badRateHtml = '';
                            if (res.userAnalytics.badRatings && res.userAnalytics.badRatings.length > 0) {
                                res.userAnalytics.badRatings.forEach(br => {
                                    badRateHtml += `
                                    <tr>
                                        <td>
                                            <div class="fw-semibold text-dark">${br.user_name}</div>
                                            <div class="text-muted" style="font-size: 10px;">${br.email}</div>
                                        </td>
                                        <td class="text-muted">${br.product_name}</td>
                                        <td class="text-center"><span class="badge bg-danger">${br.rating} <i class="fa-solid fa-star"></i></span></td>
                                        <td class="text-end text-muted">${br.created_at}</td>
                                    </tr>`;
                                });
                            } else {
                                badRateHtml =
                                    `<tr><td colspan="4" class="text-center text-success py-3">{{ __('messages.no_low_ratings') }}</td></tr>`;
                            }
                            document.getElementById('badRatingsTableBody').innerHTML = badRateHtml;
                        }

                        for (const [key, val] of Object.entries(res.counts)) {
                            breakdownHtml += `
                        <div class="d-flex flex-column gap-1 mb-2">
                            <div class="d-flex justify-content-between small fw-semibold text-secondary">
                                <span>${key}</span>
                                <span>${val}</span>
                            </div>
                        </div>`;
                        }
                    } else if (type === 'sales' || type === 'category') {
                        for (const [key, val] of Object.entries(res.counts)) {
                            breakdownHtml += `
                        <div class="d-flex flex-column gap-1 mb-2">
                            <div class="d-flex justify-content-between small fw-semibold text-secondary">
                                <span>${key}</span>
                                <span>${val}</span>
                            </div>
                        </div>`;
                        }
                    } else {
                        let totalSum = 0;
                        for (const val of Object.values(res.counts)) {
                            let num = typeof val === 'number' ? val : parseFloat(val.toString().replace(/[^0-9.-]+/g,
                                "")) || 0;
                            totalSum += num;
                        }

                        const statusColors = {
                            'Pending': '#ffc107',
                            'Approved': '#0891b2',
                            'Shipped': '#0d6efd',
                            'Completed': '#198754',
                            'Cancelled': '#dc3545'
                        };

                        for (const [key, val] of Object.entries(res.counts)) {
                            let numericVal = typeof val === 'number' ? val : parseFloat(val.toString().replace(
                                /[^0-9.-]+/g, "")) || 0;
                            let percentage = totalSum > 0 ? Math.round((numericVal / totalSum) * 100) : 0;
                            let barColor = statusColors[key] || '#198754';

                            breakdownHtml += `
                            <div class="d-flex flex-column gap-1">
                                <div class="d-flex justify-content-between small fw-semibold text-secondary">
                                    <span>${key}</span>
                                    <span>${val} (${percentage}%)</span>
                                </div>
                                <div class="progress" style="height: 8px;">
                                    <div class="progress-bar" role="progressbar" style="width: ${percentage}%; background-color: ${barColor};"></div>
                                </div>
                            </div>`;
                        }
                    }
                    document.getElementById('statusBreakdownList').innerHTML = breakdownHtml;

                    renderChart(res.labels, res.data, type);
                })
                .catch(err => console.error('Error fetching report data:', err));
        }

        document.getElementById('filterForm').addEventListener('submit', function(e) {
            e.preventDefault();
            fetchReportData();
        });

        document.addEventListener("DOMContentLoaded", function() {
            const mainDateFilter = document.getElementById('mainDateFilter');
            if (mainDateFilter) {
                toggleCustomDate(mainDateFilter.value);
            }
            updateExportLink();
        });
    </script>
@endsection
