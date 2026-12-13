<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ ['sales' => 'Sales Report', 'products' => 'Product Sales', 'stock' => 'Stock', 'income' => 'Income', 'inventory' => 'Inventory Report'][$type] }} · AQUITIANE</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <style>
        body { background: #fff; }
        .print-page { max-width: 1100px; margin: 0 auto; padding: 24px; }
        .print-page h1 { font-size: 20px; margin-bottom: 2px; }
        .print-page .print-meta { color: #64787a; font-size: 13px; margin-bottom: 18px; line-height: 1.6; }
        .print-brand { display: flex; align-items: center; gap: 14px; margin-bottom: 12px; }
        .print-brand img { width: 58px; height: 58px; object-fit: contain; }
        .print-brand h1 { margin: 0; }
        .print-page table { font-size: 13px; }
        .print-page th, .print-page td { border: 1px solid #dce5e5; padding: 7px 9px; }
        .print-page th { background: #edf4f3; }
        .print-summary { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 16px; }
        .print-summary span { border: 1px solid #dce5e5; border-radius: 8px; padding: 8px 12px; font-size: 12px; }
        .print-footer { margin-top: 24px; padding-top: 10px; border-top: 1px solid #dce5e5; color: #64787a; font-size: 12px; display: flex; justify-content: space-between; gap: 16px; }
        @media print { .print-page { max-width: none; padding: 0; } .print-footer { break-inside: avoid; } }
    </style>
</head>
<body>
<div class="print-area print-page">
    <header class="print-brand">
        <img src="{{ $logoDataUri }}" alt="AQUITIANE logo">
        <div>
            <h1>AQUITIANE — {{ ['sales' => 'Sales Report', 'products' => 'Product Sales', 'stock' => 'Stock', 'income' => 'Income', 'inventory' => 'Inventory Report'][$type] }}</h1>
            <div class="print-meta">Integrated Retail Sales and Inventory Management System · Divine Word College of Calapan</div>
        </div>
    </header>
    <p class="print-meta">
        Period: {{ $type === 'stock' ? 'Current stock snapshot' : $rangeLabel }}
        @if($from || $to)
            · From {{ $from ? $from->format('M d, Y') : '—' }}
            to {{ $to ? $to->format('M d, Y') : '—' }}
        @endif
        @if($payment_method)
            · Payment: {{ $payment_method }}
        @endif
    </p>

    @if($type === 'stock')
        @php
            $outOfStockRows = $rows->filter(fn ($row) => $row->stock <= 0);
            $lowStockRows = $rows->filter(fn ($row) => $row->stock > 0);
        @endphp
        @if($stock_status !== 'low')
            <h2>Out of Stock</h2>
            <table>
                <thead><tr><th>Product</th><th>Product ID</th><th>Category</th><th class="num">Selling Price</th><th class="num">Stock</th><th class="num">Reorder Point</th><th>Status</th></tr></thead>
                <tbody>
                    @forelse($outOfStockRows as $row)
                        <tr><td>{{ $row->name }}</td><td>{{ $row->sku }}</td><td>{{ $row->category?->name ?? '—' }}</td><td class="num">{{ format_peso($row->selling_price) }}</td><td class="num">{{ number_format($row->stock) }}</td><td class="num">{{ number_format($row->reorder_point) }}</td><td>OUT OF STOCK</td></tr>
                    @empty
                        <tr class="empty-row"><td colspan="7">No out-of-stock products.</td></tr>
                    @endforelse
                </tbody>
            </table>
        @endif
        @if($stock_status !== 'out')
            <h2>Low Stock</h2>
            <table>
                <thead><tr><th>Product</th><th>Product ID</th><th>Category</th><th class="num">Selling Price</th><th class="num">Stock</th><th class="num">Reorder Point</th><th>Status</th></tr></thead>
                <tbody>
                    @forelse($lowStockRows as $row)
                        <tr><td>{{ $row->name }}</td><td>{{ $row->sku }}</td><td>{{ $row->category?->name ?? '—' }}</td><td class="num">{{ format_peso($row->selling_price) }}</td><td class="num">{{ number_format($row->stock) }}</td><td class="num">{{ number_format($row->reorder_point) }}</td><td>LOW STOCK</td></tr>
                    @empty
                        <tr class="empty-row"><td colspan="7">No low-stock products.</td></tr>
                    @endforelse
                </tbody>
            </table>
        @endif
    @else
    <table>
        @if($type === 'sales')
            <thead><tr><th>Receipt</th><th>Date</th><th>Cashier Name</th><th>Payment Method</th><th>GCash Reference</th><th class="num">Items</th><th class="num">Amount Paid</th><th class="num">Change</th><th class="num">Total</th><th>Status</th><th>Void Details</th></tr></thead>
            <tbody>
                @forelse($rows as $row)
                    <tr><td>{{ $row->receipt_no }}</td><td>{{ $row->created_at->timezone(config('app.timezone'))->format('M d, Y') }}</td><td>{{ $row->cashier_name }}</td><td>{{ $row->payment_method }}</td><td>{{ $row->payment_method === 'GCash' ? ($row->payment_reference ?: '—') : '—' }}</td><td class="num">{{ number_format($row->items_count) }}</td><td class="num">{{ format_peso($row->amount_tendered) }}</td><td class="num">{{ format_peso($row->change_given) }}</td><td class="num">{{ format_peso($row->total) }}</td><td>{{ $row->voided_at ? 'VOIDED' : 'COMPLETED' }}</td><td>{{ $row->voided_at ? ($row->voided_at->timezone(config('app.timezone'))->format('M d, Y H:i').' · '.$row->voided_by_name.' · '.$row->void_reason) : '—' }}</td></tr>
                @empty
                    <tr class="empty-row"><td colspan="11">No sales found.</td></tr>
                @endforelse
            </tbody>
        @elseif($type === 'products')
            <thead><tr><th>Product</th><th>Category</th><th class="num">Qty Sold</th><th class="num">Total Amount</th></tr></thead>
            <tbody>
                @forelse($rows as $row)
                    <tr><td>{{ $row->name }}</td><td>{{ $row->category ?? '—' }}</td><td class="num">{{ number_format($row->qty_sold) }}</td><td class="num">{{ format_peso($row->revenue) }}</td></tr>
                @empty
                    <tr class="empty-row"><td colspan="4">No product sales found.</td></tr>
                @endforelse
            </tbody>
        @elseif($type === 'income')
            <thead><tr><th>Period</th><th class="num">Transactions</th><th class="num">Items Sold</th><th class="num">Revenue</th><th class="num">Profit</th></tr></thead>
            <tbody>
                @forelse($rows as $row)
                    <tr><td>{{ $group_by === 'week' ? 'Week of '.\Carbon\Carbon::parse($row->date)->format('M d, Y') : \Carbon\Carbon::parse($row->date)->format($group_by === 'month' ? 'F Y' : 'M d, Y') }}</td><td class="num">{{ number_format($row->transactions) }}</td><td class="num">{{ number_format($row->items) }}</td><td class="num">{{ format_peso($row->sales) }}</td><td class="num">{{ format_peso($row->profit) }}</td></tr>
                @empty
                    <tr class="empty-row"><td colspan="5">No income records found.</td></tr>
                @endforelse
            </tbody>
        @else
            <thead><tr><th>Product</th><th>Product ID</th><th>Category</th><th class="num">Unit Price</th><th class="num">Selling Price</th><th class="num">Units Sold</th><th class="num">Current Stock</th><th>Status</th><th class="num">Stock Value</th></tr></thead>
            <tbody>
                @forelse($rows as $row)
                    <tr><td>{{ $row->name }}</td><td>{{ $row->sku }}</td><td>{{ $row->category?->name ?? '—' }}</td><td class="num">{{ format_peso($row->unit_price) }}</td><td class="num">{{ format_peso($row->selling_price) }}</td><td class="num">{{ number_format($row->units_sold) }}</td><td class="num">{{ number_format($row->stock) }}</td><td>{{ $row->stock <= 0 ? 'OUT OF STOCK' : ($row->stock <= $row->reorder_point ? 'LOW STOCK' : 'IN STOCK') }}</td><td class="num">{{ format_peso($row->stock_value) }}</td></tr>
                @empty
                    <tr class="empty-row"><td colspan="9">No inventory records found.</td></tr>
                @endforelse
            </tbody>
        @endif
    </table>
    @endif

    @if($type === 'sales' && $payment_method !== 'GCash' && $dailyCashBreakdown->isNotEmpty())
        <h2>Daily Cash Summary</h2>
        <table>
            <thead><tr><th>Date</th><th>Cashier Name</th><th class="num">Initial Cash Balance</th><th class="num">Cash Sales</th><th class="num">Expected Cash in Drawer</th></tr></thead>
            <tbody>
                @foreach($dailyCashBreakdown as $cashDay)
                    <tr><td>{{ \Carbon\Carbon::parse($cashDay->date)->format('M d, Y') }}</td><td>{{ $cashDay->cashier_name }}</td><td class="num">{{ format_peso($cashDay->opening_balance) }}</td><td class="num">{{ format_peso($cashDay->cash_sales) }}</td><td class="num">{{ format_peso($cashDay->expected_cash) }}</td></tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <div class="print-summary">
        @foreach($summary as $label => $value)
            <span><strong>{{ match ($label) {
                'gross_revenue' => 'Total Amount',
                'cash_sales' => 'Cash Sales · Latest Day',
                'initial_cash_balance' => 'Initial Cash Balance · Latest Day',
                'expected_cash_in_drawer' => 'Expected Cash in Drawer · Latest Day',
                default => ucwords(str_replace('_', ' ', $label)),
            } }}:</strong>
                {{ in_array($label, ['revenue', 'weekly_revenue', 'gross_revenue', 'profit', 'stock_value', 'amount_paid', 'change', 'cash_sales', 'initial_cash_balance', 'expected_cash_in_drawer'], true) ? format_peso($value) : number_format($value) }}
            </span>
        @endforeach
    </div>
    <footer class="print-footer">
        <span>Exported {{ $exportedAt->format('M d, Y · h:i A') }}</span>
        <span>Exported by {{ $exportedBy }}</span>
    </footer>
</div>

<script>
    window.addEventListener('load', function () { window.print(); });
</script>
</body>
</html>
