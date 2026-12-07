@extends('layouts.app')

@section('title', 'Reports')
@section('page-title', 'Reports')

@php
    $reportTabs = [
        'sales' => 'Sales Report',
        'products' => 'Product Sales / Best Sellers',
        'out_of_stock' => 'Out of Stock',
        'low_stock' => 'Low Stock',
        'trend' => 'Income / Revenue Trend',
        'inventory' => 'Inventory Report',
    ];
    $query = request()->query();
@endphp

@section('content')
<div class="page-head">
    <div class="tabs">
        @foreach($reportTabs as $key => $label)
            <a href="{{ route('reports.index', array_merge($query, ['type' => $key])) }}" class="tab {{ $type === $key ? 'active' : '' }}">{{ $label }}</a>
        @endforeach
    </div>
    <div class="page-actions">
        <a href="{{ route('reports.print', $query) }}" target="_blank" class="btn btn-outline">Print</a>
        <a href="{{ route('reports.export', $query) }}" class="btn btn-primary">Export to Excel</a>
    </div>
</div>

<div class="card mb-4">
    <form method="GET" action="{{ route('reports.index') }}" class="filter-card" id="reportFilterForm" style="align-items:flex-end; gap:12px;">
        <input type="hidden" name="type" value="{{ $type }}">
        <div class="filter-field" style="flex:0 1 320px; min-width:220px;">
            <label for="search">Search</label>
            <div style="display:flex; gap:8px; align-items:center;">
                <input type="search" id="search" name="search" class="form-control"
                       placeholder="Search..." value="{{ $search }}" style="min-width:0;">
                <button type="submit" class="btn btn-black" style="white-space:nowrap;">Search</button>
            </div>
        </div>

        <div class="filter-field" style="flex:0 0 200px; min-width:180px; margin-left:auto;">
            <label for="preset">Date Range</label>
            <select id="preset" name="preset" class="form-select" onchange="onPresetChange()">
                <option value="today" {{ $preset === 'today' ? 'selected' : '' }}>Today</option>
                <option value="7d" {{ $preset === '7d' ? 'selected' : '' }}>Last 7 Days</option>
                <option value="month" {{ $preset === 'month' ? 'selected' : '' }}>This Month</option>
                <option value="all" {{ $preset === 'all' ? 'selected' : '' }}>All Time</option>
                <option value="custom" {{ $preset === 'custom' ? 'selected' : '' }}>Custom</option>
            </select>
        </div>
        <div class="filter-field hidden" id="customFrom" style="flex:0 0 170px; min-width:150px;">
            <label for="from">From</label>
            <input type="date" id="from" name="from" class="form-control" value="{{ $from }}">
        </div>
        <div class="filter-field hidden" id="customTo" style="flex:0 0 170px; min-width:150px;">
            <label for="to">To</label>
            <input type="date" id="to" name="to" class="form-control" value="{{ $to }}">
        </div>
        @if($search || ($preset && $preset !== 'today'))
            <div class="filter-actions" style="flex:0 0 auto;">
                <a href="{{ route('reports.index', ['type' => $type]) }}" class="icon-btn" title="Clear filters" aria-label="Clear filters">&#10005;</a>
            </div>
        @endif
    </form>
</div>

<p class="info-line">Showing: {{ $showing }}</p>

<div class="card mb-0">
    <div class="table-wrap">
        @if($type === 'sales')
            <table>
                <thead><tr><th>Receipt</th><th>Date &amp; Time</th><th>Cashier</th><th class="num">Items</th><th class="num">Total</th></tr></thead>
                <tbody>
                    @forelse($rows as $row)
                        <tr>
                            <td><a href="{{ route('pos.receipt', data_get($row, 'id')) }}">{{ data_get($row, 'receipt_no') }}</a></td>
                            <td>{{ \Carbon\Carbon::parse(data_get($row, 'created_at'))->format('M d, Y · h:i A') }}</td>
                            <td>{{ data_get($row, 'cashier_name', '—') }}</td>
                            <td class="num">{{ data_get($row, 'items_count', 0) }}</td>
                            <td class="num"><strong>{{ format_peso((int) data_get($row, 'total', 0)) }}</strong></td>
                        </tr>
                    @empty
                        <tr class="empty-row"><td colspan="5">No sales found for this period.</td></tr>
                    @endforelse
                </tbody>
            </table>
        @elseif($type === 'products')
            <table>
                <thead><tr><th>Product</th><th>Category</th><th class="num">Qty Sold</th><th class="num">Revenue</th></tr></thead>
                <tbody>
                    @forelse($rows as $row)
                        <tr>
                            <td>{{ data_get($row, 'name') }}</td>
                            <td>{{ data_get($row, 'category', data_get($row, 'category.name', '—')) }}</td>
                            <td class="num">{{ number_format((int) data_get($row, 'qty_sold', 0)) }}</td>
                            <td class="num"><strong>{{ format_peso((int) data_get($row, 'revenue', 0)) }}</strong></td>
                        </tr>
                    @empty
                        <tr class="empty-row"><td colspan="4">No product sales found for this period.</td></tr>
                    @endforelse
                </tbody>
            </table>
        @elseif($type === 'out_of_stock')
            <table>
                <thead><tr><th>Product</th><th>Category</th><th class="num">Price</th><th class="num">Stock</th><th>Status</th></tr></thead>
                <tbody>
                    @forelse($rows as $row)
                        <tr>
                            <td>{{ data_get($row, 'name') }}</td>
                            <td>{{ data_get($row, 'category.name', '—') }}</td>
                            <td class="num">{{ format_peso((int) data_get($row, 'selling_price', 0)) }}</td>
                            <td class="num">{{ number_format((int) data_get($row, 'stock', 0)) }}</td>
                            <td><span class="pill pill-red">OUT OF STOCK</span></td>
                        </tr>
                    @empty
                        <tr class="empty-row"><td colspan="5">No out-of-stock products.</td></tr>
                    @endforelse
                </tbody>
            </table>
        @elseif($type === 'low_stock')
            <table>
                <thead><tr><th>Product</th><th>Category</th><th class="num">Price</th><th class="num">Stock</th><th class="num">Reorder Point</th><th>Status</th></tr></thead>
                <tbody>
                    @forelse($rows as $row)
                        <tr>
                            <td>{{ data_get($row, 'name') }}</td>
                            <td>{{ data_get($row, 'category.name', '—') }}</td>
                            <td class="num">{{ format_peso((int) data_get($row, 'selling_price', 0)) }}</td>
                            <td class="num">{{ number_format((int) data_get($row, 'stock', 0)) }}</td>
                            <td class="num">{{ number_format((int) data_get($row, 'reorder_point', 0)) }}</td>
                            <td><span class="pill pill-amber">LOW STOCK</span></td>
                        </tr>
                    @empty
                        <tr class="empty-row"><td colspan="6">No low-stock products.</td></tr>
                    @endforelse
                </tbody>
            </table>
        @elseif($type === 'trend')
            <table>
                <thead><tr><th>Date</th><th class="num">Transactions</th><th class="num">Items</th><th class="num">Sales</th><th class="num">Profit</th></tr></thead>
                <tbody>
                    @forelse($rows as $row)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse(data_get($row, 'date'))->format('M d, Y') }}</td>
                            <td class="num">{{ number_format((int) data_get($row, 'transactions', 0)) }}</td>
                            <td class="num">{{ number_format((int) data_get($row, 'items', 0)) }}</td>
                            <td class="num">{{ format_peso((int) data_get($row, 'sales', 0)) }}</td>
                            <td class="num"><strong>{{ format_peso((int) data_get($row, 'profit', 0)) }}</strong></td>
                        </tr>
                    @empty
                        <tr class="empty-row"><td colspan="5">No trend data found for this period.</td></tr>
                    @endforelse
                </tbody>
            </table>
        @elseif($type === 'inventory')
            <table>
                <thead><tr><th>Product</th><th>Category</th><th class="num">Price</th><th class="num">Stock</th><th class="num">Units Sold</th><th class="num">Stock Value</th></tr></thead>
                <tbody>
                    @forelse($rows as $row)
                        <tr>
                            <td>{{ data_get($row, 'name') }}</td>
                            <td>{{ data_get($row, 'category.name', '—') }}</td>
                            <td class="num">{{ format_peso((int) data_get($row, 'selling_price', 0)) }}</td>
                            <td class="num">{{ number_format((int) data_get($row, 'stock', 0)) }}</td>
                            <td class="num">{{ number_format((int) data_get($row, 'units_sold', 0)) }}</td>
                            <td class="num"><strong>{{ format_peso((int) data_get($row, 'stock_value', 0)) }}</strong></td>
                        </tr>
                    @empty
                        <tr class="empty-row"><td colspan="6">No inventory records found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        @endif
    </div>

    @include('components.pagination', ['paginator' => $rows])
</div>
@endsection

@push('scripts')
<script>
function onPresetChange() {
    var sel = document.getElementById('preset');
    var custom = sel.value === 'custom';
    document.getElementById('customFrom').classList.toggle('hidden', !custom);
    document.getElementById('customTo').classList.toggle('hidden', !custom);
}
onPresetChange();
</script>
@endpush
