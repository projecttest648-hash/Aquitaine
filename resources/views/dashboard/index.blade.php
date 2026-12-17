@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
{{-- Summary cards --}}
<div class="grid mb-4">
    <div class="card stat-card {{ $showWeeklyStats ? 'col-4' : 'col-3' }}">
        <div class="stat-label">Today Revenue</div>
        <div class="stat-value" data-dashboard-stat="todayRevenue">{{ format_peso($todaySales) }}</div>
        <div class="stat-sub">Resets every day</div>
    </div>
    @if($showWeeklyStats)
        <div class="card stat-card col-4">
            <div class="stat-label">Weekly Revenue</div>
            <div class="stat-value" data-dashboard-stat="weeklyRevenue">{{ format_peso($weeklyRevenue) }}</div>
            <div class="stat-sub">Resets every Monday</div>
        </div>
    @endif
    <div class="card stat-card {{ $showWeeklyStats ? 'col-4' : 'col-3' }}">
        <div class="stat-label">Monthly Revenue</div>
        <div class="stat-value" data-dashboard-stat="monthlyRevenue">{{ format_peso($monthlyRevenue) }}</div>
        <div class="stat-sub">Resets every month</div>
    </div>
    <div class="card stat-card {{ $showWeeklyStats ? 'col-4' : 'col-3' }}">
        <div class="stat-label">Today Transactions</div>
        <div class="stat-value" data-dashboard-stat="todayTransactions">{{ number_format($todayTransactions) }}</div>
        <div class="stat-sub">Resets every day</div>
    </div>
    @if($showWeeklyStats)
        <div class="card stat-card col-4">
            <div class="stat-label">Weekly Transactions</div>
            <div class="stat-value" data-dashboard-stat="weeklyTransactions">{{ number_format($weeklyTransactions) }}</div>
            <div class="stat-sub">Resets every Monday</div>
        </div>
    @endif
    <div class="card stat-card {{ $showWeeklyStats ? 'col-4' : 'col-3' }}">
        <div class="stat-label">Monthly Transactions</div>
        <div class="stat-value" data-dashboard-stat="monthlyTransactions">{{ number_format($monthlyTransactions) }}</div>
        <div class="stat-sub">Resets every month</div>
    </div>
</div>

{{-- Sales trend + low stock --}}
<div class="grid mb-4">
    <div class="card col-8">
        <div class="card-head">
            <div>
                <h2>Sales Trend</h2>
                <div class="muted">{{ $trendMonthStart->format('F Y') }}</div>
            </div>
            <form method="GET" action="{{ route('dashboard') }}" class="dashboard-month-picker">
                <label for="dashboardTrendMonth">Month</label>
                <input type="month" id="dashboardTrendMonth" name="month" value="{{ $trendMonthStart->format('Y-m') }}" max="{{ now('Asia/Manila')->format('Y-m') }}" onchange="this.form.submit()">
            </form>
        </div>
        <div class="chart-wrap">
            <canvas id="trendChart"></canvas>
        </div>
    </div>

    <div class="card col-4">
        <div class="card-head">
            <div>
                <h2>Low Stock Alerts</h2>
                <div class="muted">{{ number_format($lowStockCount) }} product{{ $lowStockCount === 1 ? '' : 's' }} need attention</div>
            </div>
        </div>
        @if($lowStock->count() > 0)
            <ul class="list-plain dashboard-scroll-list">
                @foreach($lowStock as $product)
                    <li>
                        @if(auth()->user() && auth()->user()->isAdmin())
                        <a class="dashboard-low-stock-link" href="{{ route('inventory.index', ['adjust' => $product->id]) }}" aria-label="Adjust stock for {{ $product->name }}">
                        @else
                        <span class="dashboard-low-stock-link">
                        @endif
                        <span>
                            <span class="list-main">{{ $product->name }}</span>
                            <span class="list-sub dashboard-product-category">Category: {{ $product->category?->name ?? 'Uncategorized' }}</span>
                            <span class="list-sub">Reorder at {{ $product->reorder_point }}</span>
                        </span>
                        <span style="text-align:right;">
                            <span class="pill {{ $product->stock <= 0 ? 'pill-red' : 'pill-amber' }}">
                                {{ $product->stock <= 0 ? 'OUT OF STOCK' : 'LOW STOCK' }}
                            </span>
                            <span class="list-sub" style="display:block; margin-top:4px;">{{ $product->stock }} left</span>
                        </span>
                        @if(auth()->user() && auth()->user()->isAdmin())
                        </a>
                        @else
                        </span>
                        @endif
                    </li>
                @endforeach
            </ul>
        @else
            <p class="muted mb-0">All products are above their reorder points.</p>
        @endif
    </div>
</div>

{{-- Best sellers + recent sales --}}
<div class="grid mb-4">
    <div class="card col-4">
        <div class="card-head">
            <div>
                <h2>Best Sellers</h2>
                <div class="muted">Top 5 products by quantity sold</div>
            </div>
        </div>
        @if(count($bestSellers) > 0)
            <ul class="list-plain dashboard-scroll-list">
                @foreach($bestSellers as $i => $item)
                    <li>
                        <span style="display:flex;align-items:center;gap:12px;min-width:0;">
                            <span class="rank-badge">{{ $i + 1 }}</span>
                            <span>
                                <span class="list-main">{{ $item['name'] }}</span>
                                <span class="list-sub">{{ number_format($item['qty_sold']) }} sold</span>
                            </span>
                        </span>
                        <span class="list-value">{{ format_peso($item['revenue']) }}</span>
                    </li>
                @endforeach
            </ul>
        @else
            <p class="muted mb-0">No sales recorded yet.</p>
        @endif
    </div>

    <div class="card col-8 mb-0">
        <div class="card-head">
            <div>
                <h2>Recent Sales</h2>
                <div class="muted">Latest transactions</div>
            </div>
            <a href="{{ route('sales.index') }}" class="btn btn-outline btn-sm">View all sales</a>
        </div>
        <div class="table-wrap dashboard-scroll-list dashboard-recent-sales">
            <table>
                <thead>
                    <tr>
                        <th>Receipt</th>
                        <th>Date &amp; Time</th>
                        <th class="num">Items</th>
                        <th class="num">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentSales as $sale)
                        <tr>
                            <td><a href="{{ route('pos.receipt', $sale) }}">{{ $sale->receipt_no }}</a></td>
                            <td>{{ $sale->created_at->format('M d, Y h:i A') }}</td>
                            <td class="num">{{ $sale->items->count() }}</td>
                            <td class="num" style="font-weight:600;">{{ format_peso($sale->total) }}</td>
                        </tr>
                    @empty
                        <tr class="empty-row"><td colspan="4">No sales recorded yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    async function refreshDashboardStats() {
        if (document.hidden) return;

        try {
            const response = await fetch(@js(route('dashboard', [], false)), {
                headers: { Accept: 'application/json' },
                cache: 'no-store',
            });
            if (!response.ok || response.redirected) return;

            const stats = await response.json();
            document.querySelectorAll('[data-dashboard-stat]').forEach((card) => {
                const value = stats[card.dataset.dashboardStat];
                if (typeof value === 'string') card.textContent = value;
            });
        } catch {
            // Keep the previous totals and retry on the next refresh.
        }
    }

    window.setInterval(refreshDashboardStats, 15000);
    document.addEventListener('visibilitychange', refreshDashboardStats);
</script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
(function () {
    var trendLabels = @json($trendLabels);
    var trendValues = @json(array_map(function ($v) { return $v / 100; }, $trendValues));
    var largestTrendValue = Math.max(0, ...trendValues);
    var trendAxisMax = Math.max(5000, Math.ceil(largestTrendValue / 5000) * 5000);
    new Chart(document.getElementById('trendChart'), {
        type: 'line',
        data: {
            labels: trendLabels,
            datasets: [{
                label: 'Sales (₱)',
                data: trendValues,
                borderColor: '#0e7a74',
                backgroundColor: 'rgba(14, 122, 116, 0.10)',
                fill: true,
                tension: 0.35,
                pointRadius: 3,
                pointBackgroundColor: '#0e7a74',
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: function (ctx) {
                            return '₱' + Number(ctx.parsed.y).toLocaleString('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    min: 0,
                    max: trendAxisMax,
                    ticks: {
                        stepSize: 1000,
                        callback: function (v) {
                            return '₱' + (Number(v) / 1000) + 'k';
                        }
                    },
                    grid: { color: '#eef2f2' }
                },
                x: { grid: { display: false } }
            }
        }
    });
})();
</script>
@endpush
