@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
{{-- Summary cards --}}
<div class="grid mb-4">
    <div class="card stat-card col-3">
        <div class="stat-label">Today&rsquo;s Sales</div>
        <div class="stat-value">{{ format_peso($todaySales) }}</div>
        <div class="stat-sub">{{ number_format($todayTransactions) }} transaction{{ $todayTransactions === 1 ? '' : 's' }} today</div>
    </div>
    <div class="card stat-card col-3">
        <div class="stat-label">Today&rsquo;s Transactions</div>
        <div class="stat-value">{{ number_format($todayTransactions) }}</div>
        <div class="stat-sub">Sales recorded today</div>
    </div>
    <div class="card stat-card col-3">
        <div class="stat-label">Today&rsquo;s Profit</div>
        <div class="stat-value">{{ format_peso($todayProfit) }}</div>
        <div class="stat-sub">Revenue minus cost of goods</div>
    </div>
    <div class="card stat-card col-3">
        <div class="stat-label">Inventory Value</div>
        <div class="stat-value">{{ format_peso($inventoryValue) }}</div>
        <div class="stat-sub">{{ number_format($productCount) }} products &middot; {{ number_format($lowStockCount) }} low stock</div>
    </div>
</div>

{{-- Sales trend + low stock --}}
<div class="grid mb-4">
    <div class="card col-8">
        <div class="card-head">
            <div>
                <h2>Sales Trend</h2>
                <div class="muted">Total for selected month: <strong>{{ format_peso($trendTotal) }}</strong></div>
                <div style="margin-top:4px; font-size:13px; font-weight:600; color:var(--text);">{{ $monthLabel }}</div>
            </div>
            <form method="GET" action="{{ route('dashboard') }}" class="filter-card" style="margin:0;">
                <div class="filter-field" style="min-width:170px;">
                    <input type="month" name="month" class="form-control" value="{{ $monthInput }}" aria-label="Select month" onchange="this.form.submit()">
                </div>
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
            @if(auth()->user() && auth()->user()->isAdmin())
                <a href="{{ route('reports.index', ['type' => 'low_stock']) }}" class="btn btn-outline btn-sm">View report</a>
            @else
                <a href="{{ route('inventory.index', ['stock' => 'low']) }}" class="btn btn-outline btn-sm">View inventory</a>
            @endif
        </div>
        @if($lowStock->count() > 0)
            <ul class="list-plain">
                @foreach($lowStock->take(5) as $product)
                    <li>
                        <span>
                            <span class="list-main">{{ $product->name }}</span>
                            <span class="list-sub">Reorder at {{ $product->reorder_point }}</span>
                        </span>
                        <span style="text-align:right;">
                            <span class="pill {{ $product->stock <= 0 ? 'pill-red' : 'pill-amber' }}">
                                {{ $product->stock <= 0 ? 'OUT OF STOCK' : 'LOW STOCK' }}
                            </span>
                            <span class="list-sub" style="display:block; margin-top:4px;">{{ $product->stock }} left</span>
                        </span>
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
            <ul class="list-plain">
                @foreach(array_slice($bestSellers, 0, 5) as $i => $item)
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
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Receipt</th>
                        <th>Date &amp; Time</th>
                        <th>Cashier</th>
                        <th class="num">Items</th>
                        <th class="num">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentSales as $sale)
                        <tr>
                            <td><a href="{{ route('pos.receipt', $sale) }}">{{ $sale->receipt_no }}</a></td>
                            <td>{{ $sale->created_at->format('M d, Y h:i A') }}</td>
                            <td>{{ $sale->user->name ?? '—' }}</td>
                            <td class="num">{{ $sale->items->count() }}</td>
                            <td class="num" style="font-weight:600;">{{ format_peso($sale->total) }}</td>
                        </tr>
                    @empty
                        <tr class="empty-row"><td colspan="5">No sales recorded yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
(function () {
    var trendLabels = @json($trendLabels);
    var trendValues = @json(array_map(function ($v) { return $v / 100; }, $trendValues));
    var maxVal = Math.max.apply(null, trendValues.concat([0]));
    var step = 500;
    if (maxVal > 2000) step = 1000;
    if (maxVal > 10000) step = 5000;
    if (maxVal > 50000) step = 10000;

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
                    ticks: {
                        stepSize: step,
                        callback: function (v) { return '₱' + Number(v).toLocaleString('en-PH'); }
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
