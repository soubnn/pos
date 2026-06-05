@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<div class="page-header">
    <div>
        <h1>Dashboard</h1>
        <small class="text-muted">Welcome back, {{ auth()->user()->name }}!</small>
    </div>
    <div>
        <span class="text-muted"><i class="bi bi-calendar3 me-1"></i> {{ now()->format('l, F j, Y') }}</span>
    </div>
</div>

{{-- KPI Cards --}}
<div class="row g-3 mb-4">
    <div class="col-xl-2 col-md-4 col-sm-6">
        <div class="kpi-card kpi-primary fade-in-up">
            <div class="kpi-info-section">
                <div class="kpi-label">Today's Sales</div>
                <div class="kpi-value">${{ number_format($todaySales, 2) }}</div>
                <div class="kpi-sub">{{ $todaySalesCount }} transactions</div>
            </div>
            <div class="kpi-icon icon-primary">
                <i class="bi bi-currency-dollar"></i>
            </div>
        </div>
    </div>
    <div class="col-xl-2 col-md-4 col-sm-6">
        <div class="kpi-card kpi-success fade-in-up">
            <div class="kpi-info-section">
                <div class="kpi-label">Monthly Sales</div>
                <div class="kpi-value">${{ number_format($monthlySales, 2) }}</div>
                <div class="kpi-sub">{{ now()->format('F Y') }}</div>
            </div>
            <div class="kpi-icon icon-success">
                <i class="bi bi-graph-up-arrow"></i>
            </div>
        </div>
    </div>
    <div class="col-xl-2 col-md-4 col-sm-6">
        <div class="kpi-card kpi-info fade-in-up">
            <div class="kpi-info-section">
                <div class="kpi-label">Total Products</div>
                <div class="kpi-value">{{ number_format($totalProducts) }}</div>
                <div class="kpi-sub">In catalog</div>
            </div>
            <div class="kpi-icon icon-info">
                <i class="bi bi-box-seam"></i>
            </div>
        </div>
    </div>
    <div class="col-xl-2 col-md-4 col-sm-6">
        <div class="kpi-card kpi-secondary fade-in-up">
            <div class="kpi-info-section">
                <div class="kpi-label">Customers</div>
                <div class="kpi-value">{{ number_format($totalCustomers) }}</div>
                <div class="kpi-sub">Registered</div>
            </div>
            <div class="kpi-icon icon-secondary">
                <i class="bi bi-people"></i>
            </div>
        </div>
    </div>
    <div class="col-xl-2 col-md-4 col-sm-6">
        <div class="kpi-card kpi-warning fade-in-up">
            <div class="kpi-info-section">
                <div class="kpi-label">Low Stock</div>
                <div class="kpi-value">{{ $lowStockProducts->count() }}</div>
                <div class="kpi-sub">Products</div>
            </div>
            <div class="kpi-icon icon-warning">
                <i class="bi bi-exclamation-triangle"></i>
            </div>
        </div>
    </div>
    <div class="col-xl-2 col-md-4 col-sm-6">
        <div class="kpi-card kpi-danger fade-in-up">
            <div class="kpi-info-section">
                <div class="kpi-label">Expenses</div>
                <div class="kpi-value">${{ number_format($totalExpenses, 2) }}</div>
                <div class="kpi-sub">This month</div>
            </div>
            <div class="kpi-icon icon-danger">
                <i class="bi bi-cash-stack"></i>
            </div>
        </div>
    </div>
</div>

{{-- Charts --}}
<div class="row g-3 mb-4">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <span><i class="bi bi-graph-up me-2"></i>Revenue Overview (12 Months)</span>
            </div>
            <div class="card-body">
                <div class="chart-container">
                    <canvas id="revenueChart"></canvas>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <span><i class="bi bi-bar-chart me-2"></i>Sales (Last 7 Days)</span>
            </div>
            <div class="card-body">
                <div class="chart-container">
                    <canvas id="salesChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Tables --}}
<div class="row g-3">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <span><i class="bi bi-receipt me-2"></i>Recent Sales</span>
                <a href="{{ route('sales.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Invoice</th>
                                <th>Customer</th>
                                <th>Amount</th>
                                <th>Payment</th>
                                <th>Status</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentSales as $sale)
                            <tr>
                                <td><strong>{{ $sale->invoice_number }}</strong></td>
                                <td>{{ $sale->customer->customer_name ?? 'Walk-in' }}</td>
                                <td class="fw-bold">${{ number_format($sale->grand_total, 2) }}</td>
                                <td><span class="text-capitalize">{{ str_replace('_', ' ', $sale->payment_method) }}</span></td>
                                <td>
                                    <span class="badge badge-{{ $sale->payment_status }}">
                                        {{ ucfirst($sale->payment_status) }}
                                    </span>
                                </td>
                                <td>{{ $sale->created_at->format('M d, H:i') }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">No sales recorded yet</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <span><i class="bi bi-exclamation-triangle text-warning me-2"></i>Low Stock Alert</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Stock</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($lowStockProducts->take(8) as $product)
                            <tr>
                                <td>
                                    <div class="fw-medium">{{ Str::limit($product->product_name, 22) }}</div>
                                    <small class="text-muted">{{ $product->category->category_name ?? '' }}</small>
                                </td>
                                <td>
                                    <span class="badge {{ $product->stock <= 0 ? 'bg-danger' : 'bg-warning' }}">
                                        {{ $product->stock }}
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="2" class="text-center text-muted py-4">All products well stocked 👍</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<script>
    // Revenue Chart
    new Chart(document.getElementById('revenueChart'), {
        type: 'line',
        data: {
            labels: @json($revenueLabels),
            datasets: [{
                label: 'Revenue ($)',
                data: @json($revenueData),
                borderColor: '#8B0000',
                backgroundColor: 'rgba(139, 0, 0, 0.08)',
                borderWidth: 2.5,
                fill: true,
                tension: 0.4,
                pointBackgroundColor: '#8B0000',
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                pointRadius: 4,
                pointHoverRadius: 6,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#0B1F3A',
                    titleFont: { family: 'Inter' },
                    bodyFont: { family: 'Inter' },
                    padding: 12,
                    cornerRadius: 8,
                    callbacks: {
                        label: (ctx) => `Revenue: $${ctx.parsed.y.toLocaleString(undefined, {minimumFractionDigits: 2})}`
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: 'rgba(0,0,0,0.04)' },
                    ticks: {
                        font: { family: 'Inter', size: 11 },
                        callback: (v) => '$' + v.toLocaleString()
                    }
                },
                x: {
                    grid: { display: false },
                    ticks: { font: { family: 'Inter', size: 11 } }
                }
            }
        }
    });

    // Sales Chart
    new Chart(document.getElementById('salesChart'), {
        type: 'bar',
        data: {
            labels: @json($salesChartLabels),
            datasets: [{
                label: 'Sales',
                data: @json($salesChartData),
                backgroundColor: [
                    'rgba(139, 0, 0, 0.85)',
                    'rgba(11, 31, 58, 0.85)',
                    'rgba(16, 185, 129, 0.85)',
                    'rgba(59, 130, 246, 0.85)',
                    'rgba(245, 158, 11, 0.85)',
                    'rgba(139, 0, 0, 0.65)',
                    'rgba(11, 31, 58, 0.65)',
                ],
                borderRadius: 8,
                borderSkipped: false,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#0B1F3A',
                    padding: 12,
                    cornerRadius: 8,
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: 'rgba(0,0,0,0.04)' },
                    ticks: { font: { family: 'Inter', size: 11 }, stepSize: 1 }
                },
                x: {
                    grid: { display: false },
                    ticks: { font: { family: 'Inter', size: 10 }, maxRotation: 45 }
                }
            }
        }
    });
</script>
@endpush
