@extends('layouts.app')

@section('title', 'Reports')
@section('page-title', 'Reports')

@php
    $reportTabs = [
        'sales' => 'Sales Report',
        'products' => 'Product Sales',
        'out_of_stock' => 'Out of Stocks',
        'low_stock' => 'Low Stocks',
        'income' => 'Income',
        'inventory' => 'Inventory Report',
    ];
    $query = request()->query();
    $sharedTabQuery = array_intersect_key($query, array_flip(['from', 'to', 'search', 'payment_method', 'cashier', 'category', 'sale_status']));
    $usesDateRange = $type !== 'stock';
@endphp

@section('content')
<div class="page-head">
    <div class="tabs">
        @foreach($reportTabs as $key => $label)
            @php
                $isStockTab = in_array($key, ['out_of_stock', 'low_stock'], true);
                $isActiveTab = $isStockTab
                    ? ($type === 'stock' && $stock_status === ($key === 'out_of_stock' ? 'out' : 'low'))
                    : $type === $key;
                $tabQuery = array_merge($sharedTabQuery, ['type' => $key]);
                if ($key === 'out_of_stock') {
                    $tabQuery['stock_status'] = 'out';
                } elseif ($key === 'low_stock') {
                    $tabQuery['stock_status'] = 'low';
                }
            @endphp
            <a href="{{ route('reports.index', $tabQuery) }}" class="tab {{ $isActiveTab ? 'active' : '' }}" @if($isActiveTab) aria-current="page" @endif>{{ $label }}</a>
        @endforeach
    </div>
    <div class="page-actions">
        <a href="{{ route('reports.print', $query) }}" target="_blank" class="btn btn-outline">Print</a>
        <button type="submit" form="selectedReportPdf" class="btn btn-outline">Export PDF</button>
        <button type="submit" form="selectedReportExcel" class="btn btn-primary">Export Excel</button>
    </div>
</div>

<div class="card mb-4">
    @if($errors->any())
        <div class="alert-box"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif
    <form method="GET" action="{{ route('reports.index') }}" class="filter-card report-filters" id="reportFilterForm">
        <input type="hidden" name="type" value="{{ $type === 'stock' ? ($stock_status === 'out' ? 'out_of_stock' : 'low_stock') : $type }}">

        <div class="filter-field report-search-field">
            <label for="search">Search</label>
            <input type="search" id="search" name="search" class="form-control" placeholder="{{ $type === 'sales' ? 'Receipt or payment reference' : 'Search report...' }}" value="{{ $search }}">
        </div>

        @if($usesDateRange)
            <div class="filter-field report-control-field">
                <label for="from">From</label>
                <input type="date" id="from" name="from" class="form-control" value="{{ $from ?? now(config('app.timezone'))->copy()->subDays(6)->toDateString() }}">
            </div>
            <div class="filter-field report-control-field">
                <label for="to">To</label>
                <input type="date" id="to" name="to" class="form-control" value="{{ $to ?? now(config('app.timezone'))->toDateString() }}">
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
                <label for="sale_status">Sale Status</label>
                <select id="sale_status" name="sale_status" class="form-select">
                    <option value="active" {{ $sale_status === 'active' ? 'selected' : '' }}>Completed Sales</option>
                    <option value="voided" {{ $sale_status === 'voided' ? 'selected' : '' }}>Voided Sales</option>
                    <option value="all" {{ $sale_status === 'all' ? 'selected' : '' }}>All Sales</option>
                </select>
            </div>
            <div class="filter-field report-control-field">
                <label for="cashier">Cashier / Staff</label>
                <select id="cashier" name="cashier" class="form-select">
                    <option value="">All Staff</option>
                    @foreach($cashiers as $cashierName)
                        <option value="{{ $cashierName }}" {{ ($cashier ?? '') === $cashierName ? 'selected' : '' }}>{{ $cashierName }}</option>
                    @endforeach
                </select>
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

        @if($type === 'inventory')
            <div class="filter-field report-control-field">
                <label for="stock_status">Stock Status</label>
                <select id="stock_status" name="stock_status" class="form-select">
                    <option value="all" {{ $stock_status === 'all' ? 'selected' : '' }}>All Stock Levels</option>
                    <option value="in" {{ $stock_status === 'in' ? 'selected' : '' }}>In Stock</option>
                    <option value="low" {{ $stock_status === 'low' ? 'selected' : '' }}>Low Stock</option>
                    <option value="out" {{ $stock_status === 'out' ? 'selected' : '' }}>Out of Stock</option>
                </select>
            </div>
        @endif

        @if($type === 'inventory')
            <p class="report-filter-note">Current stock is a snapshot; Units Sold follows the selected date range.</p>
        @elseif($type === 'products')
            <p class="report-filter-note">Total Amount is based on item line totals before sale-level discounts.</p>
        @elseif($type === 'income')
            <p class="report-filter-note">Revenue uses completed sale totals after discounts; Profit subtracts recorded item cost.</p>
        @endif
    </form>
</div>

<div id="reportLiveResults">
<div class="report-grand-total">
    <div class="report-grand-total-heading">
        <h2>{{ $type === 'sales' ? 'Sales Summary' : 'Grand Total' }}</h2>
        <span>{{ $type === 'sales' ? 'Completed sale totals follow the selected filters.' : 'Across all rows matching the current filters' }}</span>
    </div>
    @php
        $mainSummaryLabels = ['transactions', 'items', 'amount_paid', 'change', 'revenue'];
        $cashAndVoidSummaryLabels = ['voided_transactions', 'voided_amount_reversed', 'cash_sales', 'initial_cash_balance', 'expected_cash_in_drawer'];
    @endphp
    <div class="report-grand-total-grid">
        @foreach($summary as $label => $value)
            @if($type !== 'sales' || in_array($label, $mainSummaryLabels, true))
            <div class="report-grand-total-item">
                <span>{{ match ($label) {
                    'gross_revenue' => 'Total Amount',
                    'cash_sales' => 'Cash Sales · Latest Day',
                    'initial_cash_balance' => 'Initial Cash Balance · Latest Day',
                    'expected_cash_in_drawer' => 'Expected Cash in Drawer · Latest Day',
                    'voided_amount_reversed' => 'Voided Amount · Trace Only',
                    default => ucwords(str_replace('_', ' ', $label)),
                } }}</span>
                <strong>{{ in_array($label, ['revenue', 'weekly_revenue', 'gross_revenue', 'profit', 'stock_value', 'amount_paid', 'change', 'cash_sales', 'initial_cash_balance', 'expected_cash_in_drawer', 'voided_amount_reversed'], true) ? format_peso($value) : number_format($value) }}</strong>
            </div>
            @endif
        @endforeach
    </div>
    @if($type === 'sales')
        @php $hasCashAndVoidSummary = collect($cashAndVoidSummaryLabels)->contains(fn ($label) => array_key_exists($label, $summary)); @endphp
        @if($hasCashAndVoidSummary)
            <section class="report-secondary-summary" aria-labelledby="voidCashSummaryTitle">
                <div class="report-secondary-summary-heading">
                    <h3 id="voidCashSummaryTitle">Voids &amp; Cash Drawer</h3>
                    <span>Voided amounts are shown for tracking and excluded from completed revenue.</span>
                </div>
                <div class="report-grand-total-grid report-secondary-summary-grid">
                    @foreach($summary as $label => $value)
                        @if(in_array($label, $cashAndVoidSummaryLabels, true))
                            <div class="report-grand-total-item {{ str_starts_with($label, 'voided_') ? 'report-void-summary-item' : '' }}">
                                <span>{{ match ($label) {
                                    'cash_sales' => 'Cash Sales · Latest Day',
                                    'initial_cash_balance' => 'Initial Cash Balance · Latest Day',
                                    'expected_cash_in_drawer' => 'Expected Cash in Drawer · Latest Day',
                                    'voided_transactions' => 'Voided Transactions',
                                    'voided_amount_reversed' => 'Voided Amount · Trace Only',
                                    default => ucwords(str_replace('_', ' ', $label)),
                                } }}</span>
                                <strong>{{ in_array($label, ['cash_sales', 'initial_cash_balance', 'expected_cash_in_drawer', 'voided_amount_reversed'], true) ? format_peso($value) : number_format($value) }}</strong>
                            </div>
                        @endif
                    @endforeach
                </div>
            </section>
        @endif
    @endif
</div>

<p class="info-line">{{ $showing }}</p>

<div class="card mb-0">
    <form method="GET" action="{{ route('reports.export.pdf', $query) }}" id="selectedReportPdf" onsubmit="syncSelectedReportRows(event)"></form>
    <form method="GET" action="{{ route('reports.export.excel', $query) }}" id="selectedReportExcel" onsubmit="syncSelectedReportRows(event)"></form>
    <div class="table-wrap">
        @if($type === 'sales')
            <table>
                <thead><tr><th><input type="checkbox" class="report-select-all" aria-label="Select all rows on this page"></th><th>Date</th><th>Cashier Name</th><th>Payment Method</th><th>GCash Reference</th><th class="num">Items</th><th class="num">Amount Paid</th><th class="num">Change</th><th class="num">Total</th><th>Status / Void Trace</th><th>View</th></tr></thead>
                <tbody>
                    @forelse($rows as $row)
                        <tr>
                            <td><input type="checkbox" class="report-row-select" value="{{ $row->id }}" aria-label="Select {{ $row->receipt_no }}"></td>
                            <td>{{ $row->created_at->timezone(config('app.timezone'))->format('M d, Y') }}</td>
                            <td>{{ $row->cashier_name }}</td>
                            <td>{{ $row->payment_method }}</td>
                            <td>{{ $row->payment_method === 'GCash' ? ($row->payment_reference ?: '—') : '—' }}</td>
                            <td class="num">{{ number_format($row->items_count) }}</td>
                            <td class="num">{{ format_peso($row->amount_tendered) }}</td>
                            <td class="num">{{ format_peso($row->change_given) }}</td>
                            <td class="num"><strong>{{ format_peso($row->total) }}</strong></td>
                            <td>@if($row->voided_at)<span class="pill pill-red">VOIDED</span>@else<span class="pill pill-green">COMPLETED</span>@endif</td>
                            <td><a href="{{ route('pos.receipt', $row->id) }}" class="btn btn-outline btn-sm">View</a></td>
                        </tr>
                    @empty
                        <tr class="empty-row"><td colspan="11">No sales found for these filters.</td></tr>
                    @endforelse
                </tbody>
            </table>
        @elseif($type === 'products')
            <table>
                <thead><tr><th><input type="checkbox" class="report-select-all" aria-label="Select all rows on this page"></th><th>Product</th><th>Category</th><th class="num">Qty Sold</th><th class="num">Total Amount</th></tr></thead>
                <tbody>
                    @forelse($rows as $row)
                        <tr>
                            <td><input type="checkbox" class="report-row-select" value="{{ $row->product_id }}" aria-label="Select {{ $row->name }}"></td>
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
            @php
                $outOfStockRows = $rows->getCollection()->filter(fn ($row) => $row->stock <= 0);
                $lowStockRows = $rows->getCollection()->filter(fn ($row) => $row->stock > 0);
            @endphp
            @if($stock_status !== 'low')
                <h3 class="report-stock-section-title">Out of Stock</h3>
                <table class="report-stock-table">
                    <thead><tr><th><input type="checkbox" class="report-select-all" aria-label="Select all out-of-stock products"></th><th>Product</th><th>Product ID</th><th>Category</th><th class="num">Selling Price</th><th class="num">Stock</th><th class="num">Reorder Point</th><th>Status</th></tr></thead>
                    <tbody>
                        @forelse($outOfStockRows as $row)
                            <tr>
                                <td><input type="checkbox" class="report-row-select" value="{{ $row->id }}" aria-label="Select {{ $row->name }}"></td>
                                <td>{{ $row->name }}</td><td>{{ $row->sku }}</td><td>{{ $row->category?->name ?? '—' }}</td>
                                <td class="num">{{ format_peso($row->selling_price) }}</td><td class="num">{{ number_format($row->stock) }}</td>
                                <td class="num">{{ number_format($row->reorder_point) }}</td>
                                <td><span class="pill pill-red">OUT OF STOCK</span></td>
                            </tr>
                        @empty
                            <tr class="empty-row"><td colspan="8">No out-of-stock products found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            @endif
            @if($stock_status !== 'out')
                <h3 class="report-stock-section-title">Low Stock</h3>
                <table class="report-stock-table">
                    <thead><tr><th><input type="checkbox" class="report-select-all" aria-label="Select all low-stock products"></th><th>Product</th><th>Product ID</th><th>Category</th><th class="num">Selling Price</th><th class="num">Stock</th><th class="num">Reorder Point</th><th>Status</th></tr></thead>
                    <tbody>
                        @forelse($lowStockRows as $row)
                            <tr>
                                <td><input type="checkbox" class="report-row-select" value="{{ $row->id }}" aria-label="Select {{ $row->name }}"></td>
                                <td>{{ $row->name }}</td><td>{{ $row->sku }}</td><td>{{ $row->category?->name ?? '—' }}</td>
                                <td class="num">{{ format_peso($row->selling_price) }}</td><td class="num">{{ number_format($row->stock) }}</td>
                                <td class="num">{{ number_format($row->reorder_point) }}</td>
                                <td><span class="pill pill-amber">LOW STOCK</span></td>
                            </tr>
                        @empty
                            <tr class="empty-row"><td colspan="8">No low-stock products found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            @endif
        @elseif($type === 'income')
            <table>
                <thead><tr><th><input type="checkbox" class="report-select-all" aria-label="Select all rows on this page"></th><th>Period</th><th class="num">Transactions</th><th class="num">Items Sold</th><th class="num">Revenue</th><th class="num">Profit</th></tr></thead>
                <tbody>
                    @forelse($rows as $row)
                        <tr>
                            <td><input type="checkbox" class="report-row-select" value="{{ $row->date }}" aria-label="Select {{ $row->date }}"></td>
                            <td>{{ $group_by === 'week' ? 'Week of '.\Carbon\Carbon::parse($row->date)->format('M d, Y') : \Carbon\Carbon::parse($row->date)->format('M d, Y') }}</td>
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
                            <td><input type="checkbox" class="report-row-select" value="{{ $row->id }}" aria-label="Select {{ $row->name }}"></td>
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

    @if($type === 'sales' && $payment_method !== 'GCash')
        <section class="daily-cash-summary" aria-labelledby="dailyCashSummaryTitle">
            <div class="daily-cash-summary-head">
                <div>
                    <h3 id="dailyCashSummaryTitle">Daily Cash Summary</h3>
                    <p>Initial cash balance plus cash sales equals the expected cash in the drawer.</p>
                </div>
                <span class="pill pill-blue">Cash reconciliation</span>
            </div>
            <div class="table-wrap daily-cash-table-wrap">
            <table class="daily-cash-table">
                <thead><tr><th>Date</th><th>Cashier Name</th><th class="num">Initial Cash Balance</th><th class="num">Cash Sales</th><th class="num">Expected Cash in Drawer</th></tr></thead>
                <tbody>
                    @forelse($dailyCashBreakdown as $cashDay)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($cashDay->date)->format('M d, Y') }}</td>
                            <td>{{ $cashDay->cashier_name }}</td>
                            <td class="num">{{ format_peso($cashDay->opening_balance) }}</td>
                            <td class="num">{{ format_peso($cashDay->cash_sales) }}</td>
                            <td class="num"><strong class="daily-cash-total">{{ format_peso($cashDay->expected_cash) }}</strong></td>
                        </tr>
                    @empty
                        <tr class="empty-row"><td colspan="5">No cash sales or initial balances found for these filters.</td></tr>
                    @endforelse
                </tbody>
            </table>
            </div>
        </section>
    @endif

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

    reportFilterForm.querySelectorAll('input[type="date"]').forEach(function (date) {
        date.addEventListener('change', function () { reportFilterForm.requestSubmit(); });
    });

}

function bindReportSelection() {
    document.querySelectorAll('.report-select-all').forEach(function (selectAll) {
        selectAll.addEventListener('change', function () {
            var table = selectAll.closest('table');
            table.querySelectorAll('.report-row-select').forEach(function (rowCheckbox) {
                rowCheckbox.checked = selectAll.checked;
            });
        });
    });

    document.querySelectorAll('.report-row-select').forEach(function (rowCheckbox) {
        rowCheckbox.addEventListener('change', function () {
            var table = rowCheckbox.closest('table');
            var selectAll = table.querySelector('.report-select-all');
            if (selectAll) {
                var rowCheckboxes = Array.from(table.querySelectorAll('.report-row-select'));
                selectAll.checked = rowCheckboxes.length > 0 && rowCheckboxes.every(function (checkbox) { return checkbox.checked; });
                selectAll.indeterminate = rowCheckboxes.some(function (checkbox) { return checkbox.checked; }) && !selectAll.checked;
            }
        });
    });
}

function syncSelectedReportRows(event) {
    var form = event.target;
    form.querySelectorAll('.selected-report-row').forEach(function (input) { input.remove(); });
    document.querySelectorAll('.report-row-select:checked').forEach(function (checkbox) {
        var input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'selected[]';
        input.value = checkbox.value;
        input.className = 'selected-report-row';
        form.appendChild(input);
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
