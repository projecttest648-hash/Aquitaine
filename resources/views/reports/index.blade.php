@extends('layouts.app')

@section('title', 'Reports')
@section('page-title', 'Reports')

@php
    $reportTabs = [
        'sales' => 'Sales Report',
        'products' => 'Product Sales',
        'stock' => 'Stock',
        'income' => 'Income',
        'inventory' => 'Inventory Report',
    ];
    $query = request()->query();
    $sharedTabQuery = array_intersect_key($query, array_flip(['from', 'to', 'search', 'payment_method']));
    $usesDateRange = $type !== 'stock';
@endphp

@section('content')
<div class="page-head">
    <div class="tabs">
        @foreach($reportTabs as $key => $label)
            <a href="{{ route('reports.index', array_merge($sharedTabQuery, ['type' => $key])) }}" class="tab {{ $type === $key ? 'active' : '' }}">{{ $label }}</a>
        @endforeach
    </div>
    <div class="page-actions">
        <a href="{{ route('reports.print', $query) }}" target="_blank" class="btn btn-outline">Print</a>
        <button type="submit" form="selectedReportExport" class="btn btn-primary">Export CSV</button>
    </div>
</div>

<div class="card mb-4">
    @if($errors->any())
        <div class="alert-box"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif
    <form method="GET" action="{{ route('reports.index') }}" class="filter-card report-filters" id="reportFilterForm">
        <input type="hidden" name="type" value="{{ $type }}">

        <div class="filter-field report-search-field">
            <label for="search">Search</label>
            <input type="search" id="search" name="search" class="form-control" placeholder="{{ $type === 'sales' ? 'Receipt or payment reference' : 'Search report...' }}" value="{{ $search }}">
        </div>

        @if($usesDateRange)
            <div class="filter-field report-control-field">
                <label for="from">From</label>
                <input type="datetime-local" id="from" name="from" class="form-control" value="{{ $from ?? now(config('app.timezone'))->copy()->subDays(6)->startOfDay()->format('Y-m-d\\TH:i') }}">
            </div>
            <div class="filter-field report-control-field">
                <label for="to">To</label>
                <input type="datetime-local" id="to" name="to" class="form-control" value="{{ $to ?? now(config('app.timezone'))->format('Y-m-d\\TH:i') }}">
            </div>
        @endif

        @if(in_array($type, ['sales', 'products', 'income', 'inventory'], true))
            <div class="filter-field report-control-field">
                <label for="payment_method">Payment Method</label>
                <select id="payment_method" name="payment_method" class="form-select">
                    <option value="">All Methods</option>
                    <option value="Cash" {{ ($payment_method ?? '') === 'Cash' ? 'selected' : '' }}>Cash</option>
                    <option value="GCash" {{ ($payment_method ?? '') === 'GCash' ? 'selected' : '' }}>GCash</option>
                </select>
            </div>
        @endif

        @if($type === 'sales')
            <div class="filter-field report-control-field">
                <label for="min_total">Minimum Bill</label>
                <input type="number" id="min_total" name="min_total" class="form-control" min="0" step="0.01" placeholder="₱0.00" value="{{ $min_total ?? '' }}">
            </div>
            <div class="filter-field report-control-field">
                <label for="max_total">Maximum Bill</label>
                <input type="number" id="max_total" name="max_total" class="form-control" min="0" step="0.01" placeholder="No limit" value="{{ $max_total ?? '' }}">
            </div>
        @endif

        @if(in_array($type, ['products', 'stock', 'inventory'], true))
            <div class="filter-field report-control-field">
                <label for="category">Category</label>
                <select id="category" name="category" class="form-select">
                    <option value="">All Categories</option>
                    @foreach($categories as $reportCategory)
                        <option value="{{ $reportCategory->id }}" {{ (string) ($category ?? '') === (string) $reportCategory->id ? 'selected' : '' }}>{{ $reportCategory->name }}</option>
                    @endforeach
                </select>
            </div>
        @endif

        @if(in_array($type, ['stock', 'inventory'], true))
            <div class="filter-field report-control-field">
                <label for="stock_status">Stock Status</label>
                <select id="stock_status" name="stock_status" class="form-select">
                    @if($type === 'stock')
                        <option value="all" {{ $stock_status === 'all' ? 'selected' : '' }}>Low and Out of Stock</option>
                        <option value="low" {{ $stock_status === 'low' ? 'selected' : '' }}>Low Stock</option>
                        <option value="out" {{ $stock_status === 'out' ? 'selected' : '' }}>Out of Stock</option>
                    @else
                        <option value="all" {{ $stock_status === 'all' ? 'selected' : '' }}>All Stock Levels</option>
                        <option value="in" {{ $stock_status === 'in' ? 'selected' : '' }}>In Stock</option>
                        <option value="low" {{ $stock_status === 'low' ? 'selected' : '' }}>Low Stock</option>
                        <option value="out" {{ $stock_status === 'out' ? 'selected' : '' }}>Out of Stock</option>
                    @endif
                </select>
            </div>
        @endif

        @if($type === 'inventory')
            <p class="report-filter-note">Current stock is a snapshot; Units Sold follows the selected date and time range.</p>
        @elseif($type === 'products')
            <p class="report-filter-note">Gross Revenue is based on item line totals before sale-level discounts.</p>
        @elseif($type === 'income')
            <p class="report-filter-note">Revenue uses completed sale totals after discounts; Profit subtracts recorded item cost.</p>
        @endif
    </form>
</div>

<div id="reportLiveResults">
<div class="report-grand-total">
    <div class="report-grand-total-heading">
        <h2>Grand Total</h2>
        <span>Across all rows matching the current filters</span>
    </div>
    <div class="report-grand-total-grid">
        @foreach($summary as $label => $value)
            <div class="report-grand-total-item">
                <span>{{ ucwords(str_replace('_', ' ', $label)) }}</span>
                <strong>{{ in_array($label, ['revenue', 'gross_revenue', 'profit', 'stock_value', 'amount_paid', 'change'], true) ? format_peso($value) : number_format($value) }}</strong>
            </div>
        @endforeach
    </div>
</div>

<p class="info-line">{{ $showing }}</p>

<div class="card mb-0">
    <form method="GET" action="{{ route('reports.export', $query) }}" id="selectedReportExport"></form>
    <div class="table-wrap">
        @if($type === 'sales')
            <table>
                <thead><tr><th><input type="checkbox" class="report-select-all" aria-label="Select all rows on this page"></th><th>Date &amp; Time</th><th>Payment Method</th><th>GCash Reference</th><th class="num">Items</th><th class="num">Amount Paid</th><th class="num">Change</th><th class="num">Total</th><th>Action</th></tr></thead>
                <tbody>
                    @forelse($rows as $row)
                        <tr>
                            <td><input type="checkbox" class="report-row-select" name="selected[]" value="{{ $row->id }}" form="selectedReportExport" aria-label="Select {{ $row->receipt_no }}"></td>
                            <td>{{ $row->created_at->timezone(config('app.timezone'))->format('M d, Y · h:i A') }}</td>
                            <td>{{ $row->payment_method }}</td>
                            <td>{{ $row->payment_method === 'GCash' ? ($row->payment_reference ?: '—') : '—' }}</td>
                            <td class="num">{{ number_format($row->items_count) }}</td>
                            <td class="num">{{ format_peso($row->amount_tendered) }}</td>
                            <td class="num">{{ format_peso($row->change_given) }}</td>
                            <td class="num"><strong>{{ format_peso($row->total) }}</strong></td>
                            <td><a href="{{ route('pos.receipt', $row->id) }}" class="btn btn-outline btn-sm">View</a></td>
                        </tr>
                    @empty
                        <tr class="empty-row"><td colspan="9">No sales found for these filters.</td></tr>
                    @endforelse
                </tbody>
            </table>
        @elseif($type === 'products')
            <table>
                <thead><tr><th><input type="checkbox" class="report-select-all" aria-label="Select all rows on this page"></th><th>Product</th><th>Category</th><th class="num">Qty Sold</th><th class="num">Gross Revenue</th></tr></thead>
                <tbody>
                    @forelse($rows as $row)
                        <tr>
                            <td><input type="checkbox" class="report-row-select" name="selected[]" value="{{ $row->product_id }}" form="selectedReportExport" aria-label="Select {{ $row->name }}"></td>
                            <td>{{ $row->name }}</td><td>{{ $row->category ?? '—' }}</td>
                            <td class="num">{{ number_format((int) $row->qty_sold) }}</td>
                            <td class="num"><strong>{{ format_peso((int) $row->revenue) }}</strong></td>
                        </tr>
                    @empty
                        <tr class="empty-row"><td colspan="5">No product sales found for these filters.</td></tr>
                    @endforelse
                </tbody>
            </table>
        @elseif($type === 'stock')
            <table>
                <thead><tr><th><input type="checkbox" class="report-select-all" aria-label="Select all rows on this page"></th><th>Product</th><th>Product ID</th><th>Category</th><th class="num">Selling Price</th><th class="num">Stock</th><th class="num">Reorder Point</th><th>Status</th></tr></thead>
                <tbody>
                    @forelse($rows as $row)
                        <tr>
                            <td><input type="checkbox" class="report-row-select" name="selected[]" value="{{ $row->id }}" form="selectedReportExport" aria-label="Select {{ $row->name }}"></td>
                            <td>{{ $row->name }}</td><td>{{ $row->sku }}</td><td>{{ $row->category?->name ?? '—' }}</td>
                            <td class="num">{{ format_peso($row->selling_price) }}</td><td class="num">{{ number_format($row->stock) }}</td>
                            <td class="num">{{ number_format($row->reorder_point) }}</td>
                            <td><span class="pill {{ $row->stock <= 0 ? 'pill-red' : 'pill-amber' }}">{{ $row->stock <= 0 ? 'OUT OF STOCK' : 'LOW STOCK' }}</span></td>
                        </tr>
                    @empty
                        <tr class="empty-row"><td colspan="8">No low or out-of-stock products found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        @elseif($type === 'income')
            <table>
                <thead><tr><th><input type="checkbox" class="report-select-all" aria-label="Select all rows on this page"></th><th>Period</th><th class="num">Transactions</th><th class="num">Items Sold</th><th class="num">Revenue</th><th class="num">Profit</th></tr></thead>
                <tbody>
                    @forelse($rows as $row)
                        <tr>
                            <td><input type="checkbox" class="report-row-select" name="selected[]" value="{{ $row->date }}" form="selectedReportExport" aria-label="Select {{ $row->date }}"></td>
                            <td>{{ \Carbon\Carbon::parse($row->date)->format('M d, Y') }}</td>
                            <td class="num">{{ number_format($row->transactions) }}</td><td class="num">{{ number_format($row->items) }}</td>
                            <td class="num">{{ format_peso($row->sales) }}</td><td class="num"><strong>{{ format_peso($row->profit) }}</strong></td>
                        </tr>
                    @empty
                        <tr class="empty-row"><td colspan="6">No income records found for these filters.</td></tr>
                    @endforelse
                </tbody>
            </table>
        @elseif($type === 'inventory')
            <table>
                <thead><tr><th><input type="checkbox" class="report-select-all" aria-label="Select all rows on this page"></th><th>Product</th><th>Product ID</th><th>Category</th><th class="num">Unit Price</th><th class="num">Selling Price</th><th class="num">Units Sold</th><th class="num">Current Stock</th><th>Status</th><th class="num">Stock Value</th></tr></thead>
                <tbody>
                    @forelse($rows as $row)
                        <tr>
                            <td><input type="checkbox" class="report-row-select" name="selected[]" value="{{ $row->id }}" form="selectedReportExport" aria-label="Select {{ $row->name }}"></td>
                            <td>{{ $row->name }}</td><td>{{ $row->sku }}</td><td>{{ $row->category?->name ?? '—' }}</td>
                            <td class="num">{{ format_peso($row->unit_price) }}</td><td class="num">{{ format_peso($row->selling_price) }}</td>
                            <td class="num">{{ number_format($row->units_sold) }}</td><td class="num">{{ number_format($row->stock) }}</td>
                            <td><span class="pill {{ $row->stock <= 0 ? 'pill-red' : ($row->stock <= $row->reorder_point ? 'pill-amber' : 'pill-green') }}">{{ $row->stock <= 0 ? 'OUT OF STOCK' : ($row->stock <= $row->reorder_point ? 'LOW STOCK' : 'IN STOCK') }}</span></td>
                            <td class="num"><strong>{{ format_peso($row->stock_value) }}</strong></td>
                        </tr>
                    @empty
                        <tr class="empty-row"><td colspan="10">No inventory records found for these filters.</td></tr>
                    @endforelse
                </tbody>
            </table>
        @endif
    </div>

    @include('components.pagination', ['paginator' => $rows])
</div>
</div>
@endsection

@push('scripts')
<script>
var reportFilterForm = document.getElementById('reportFilterForm');
if (reportFilterForm) {
    var reportSearch = document.getElementById('search');
    var reportSearchTimer;
    if (reportSearch) {
        reportSearch.addEventListener('input', function () {
            window.clearTimeout(reportSearchTimer);
            reportSearchTimer = window.setTimeout(function () { reportFilterForm.requestSubmit(); }, 350);
        });
    }

    reportFilterForm.querySelectorAll('select').forEach(function (select) {
        select.addEventListener('change', function () { reportFilterForm.requestSubmit(); });
    });

    reportFilterForm.querySelectorAll('input[type="datetime-local"]').forEach(function (timestamp) {
        timestamp.addEventListener('change', function () { reportFilterForm.requestSubmit(); });
    });

    reportFilterForm.querySelectorAll('#min_total, #max_total').forEach(function (amount) {
        amount.addEventListener('change', function () { reportFilterForm.requestSubmit(); });
        amount.addEventListener('keydown', function (event) {
            if (event.key === 'Enter') {
                event.preventDefault();
                reportFilterForm.requestSubmit();
            }
        });
    });
}

function bindReportSelection() {
    document.querySelectorAll('.report-select-all').forEach(function (selectAll) {
        selectAll.addEventListener('change', function () {
            document.querySelectorAll('.report-row-select').forEach(function (rowCheckbox) {
                rowCheckbox.checked = selectAll.checked;
            });
        });
    });

    document.querySelectorAll('.report-row-select').forEach(function (rowCheckbox) {
        rowCheckbox.addEventListener('change', function () {
            var selectAll = document.querySelector('.report-select-all');
            if (selectAll) {
                var rowCheckboxes = Array.from(document.querySelectorAll('.report-row-select'));
                selectAll.checked = rowCheckboxes.length > 0 && rowCheckboxes.every(function (checkbox) { return checkbox.checked; });
                selectAll.indeterminate = rowCheckboxes.some(function (checkbox) { return checkbox.checked; }) && !selectAll.checked;
            }
        });
    });
}

bindReportSelection();

var lastReportActivity = Date.now();
['pointerdown', 'keydown', 'input', 'change'].forEach(function (eventName) {
    document.addEventListener(eventName, function () { lastReportActivity = Date.now(); }, { passive: true });
});

window.setInterval(async function () {
    var currentResults = document.getElementById('reportLiveResults');
    if (!currentResults || document.visibilityState !== 'visible' || Date.now() - lastReportActivity < 30000) {
        return;
    }

    var selectedIds = Array.from(document.querySelectorAll('.report-row-select:checked')).map(function (checkbox) { return checkbox.value; });
    try {
        var response = await fetch(window.location.href, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            cache: 'no-store'
        });
        if (!response.ok) {
            return;
        }

        var documentText = await response.text();
        var refreshedDocument = new DOMParser().parseFromString(documentText, 'text/html');
        var refreshedResults = refreshedDocument.getElementById('reportLiveResults');
        if (!refreshedResults) {
            return;
        }

        currentResults.innerHTML = refreshedResults.innerHTML;
        document.querySelectorAll('.report-row-select').forEach(function (checkbox) {
            checkbox.checked = selectedIds.includes(checkbox.value);
        });
        bindReportSelection();
    } catch (error) {
        // Leave the current report visible if a background refresh cannot connect.
    }
}, 30000);
</script>
@endpush
