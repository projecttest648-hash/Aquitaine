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
        .print-page table { font-size: 13px; }
        .print-summary { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 16px; }
        .print-summary span { border: 1px solid #dce5e5; border-radius: 8px; padding: 8px 12px; font-size: 12px; }
        @media print { .print-page { max-width: none; padding: 0; } }
    </style>
</head>
<body>
<div class="print-area print-page">
    <h1>AQUITIANE — {{ ['sales' => 'Sales Report', 'products' => 'Product Sales', 'stock' => 'Stock', 'income' => 'Income', 'inventory' => 'Inventory Report'][$type] }}</h1>
    <p class="print-meta">
        Integrated Retail Sales and Inventory Management System · Divine Word College of Calapan<br>
        Period: {{ $type === 'stock' ? 'Current stock snapshot' : $rangeLabel }}
        @if($from || $to)
            · From {{ $from ? \Carbon\Carbon::createFromFormat('Y-m-d\\TH:i', $from, config('app.timezone'))->format('M d, Y · h:i A') : '—' }}
            to {{ $to ? \Carbon\Carbon::createFromFormat('Y-m-d\\TH:i', $to, config('app.timezone'))->format('M d, Y · h:i A') : '—' }}
        @endif
        @if($payment_method)
            · Payment: {{ $payment_method }}
        @endif
        · Printed {{ now(config('app.timezone'))->format('M d, Y · h:i A') }}
    </p>

    <table>
        @if($type === 'sales')
            <thead><tr><th>Receipt</th><th>Date &amp; Time</th><th>Payment Method</th><th>GCash Reference</th><th class="num">Items</th><th class="num">Amount Paid</th><th class="num">Change</th><th class="num">Total</th></tr></thead>
            <tbody>
                @forelse($rows as $row)
                    <tr><td>{{ $row->receipt_no }}</td><td>{{ $row->created_at->timezone(config('app.timezone'))->format('M d, Y · h:i A') }}</td><td>{{ $row->payment_method }}</td><td>{{ $row->payment_method === 'GCash' ? ($row->payment_reference ?: '—') : '—' }}</td><td class="num">{{ number_format($row->items_count) }}</td><td class="num">{{ format_peso($row->amount_tendered) }}</td><td class="num">{{ format_peso($row->change_given) }}</td><td class="num">{{ format_peso($row->total) }}</td></tr>
                @empty
                    <tr class="empty-row"><td colspan="8">No sales found.</td></tr>
                @endforelse
            </tbody>
        @elseif($type === 'products')
            <thead><tr><th>Product</th><th>Category</th><th class="num">Qty Sold</th><th class="num">Gross Revenue</th></tr></thead>
            <tbody>
                @forelse($rows as $row)
                    <tr><td>{{ $row->name }}</td><td>{{ $row->category ?? '—' }}</td><td class="num">{{ number_format($row->qty_sold) }}</td><td class="num">{{ format_peso($row->revenue) }}</td></tr>
                @empty
                    <tr class="empty-row"><td colspan="4">No product sales found.</td></tr>
                @endforelse
            </tbody>
        @elseif($type === 'stock')
            <thead><tr><th>Product</th><th>Product ID</th><th>Category</th><th class="num">Selling Price</th><th class="num">Stock</th><th class="num">Reorder Point</th><th>Status</th></tr></thead>
            <tbody>
                @forelse($rows as $row)
                    <tr><td>{{ $row->name }}</td><td>{{ $row->sku }}</td><td>{{ $row->category?->name ?? '—' }}</td><td class="num">{{ format_peso($row->selling_price) }}</td><td class="num">{{ number_format($row->stock) }}</td><td class="num">{{ number_format($row->reorder_point) }}</td><td>{{ $row->stock <= 0 ? 'OUT OF STOCK' : 'LOW STOCK' }}</td></tr>
                @empty
                    <tr class="empty-row"><td colspan="7">No low or out-of-stock products.</td></tr>
                @endforelse
            </tbody>
        @elseif($type === 'income')
            <thead><tr><th>Period</th><th class="num">Transactions</th><th class="num">Items Sold</th><th class="num">Revenue</th><th class="num">Profit</th></tr></thead>
            <tbody>
                @forelse($rows as $row)
                    <tr><td>{{ \Carbon\Carbon::parse($row->date)->format($group_by === 'month' ? 'F Y' : 'M d, Y') }}{{ $group_by === 'week' ? ' (week)' : '' }}</td><td class="num">{{ number_format($row->transactions) }}</td><td class="num">{{ number_format($row->items) }}</td><td class="num">{{ format_peso($row->sales) }}</td><td class="num">{{ format_peso($row->profit) }}</td></tr>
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

    <div class="print-summary">
        @foreach($summary as $label => $value)
            <span><strong>{{ ucwords(str_replace('_', ' ', $label)) }}:</strong>
                {{ in_array($label, ['revenue', 'gross_revenue', 'profit', 'stock_value', 'amount_paid', 'change'], true) ? format_peso($value) : number_format($value) }}
            </span>
        @endforeach
    </div>
</div>

<script>
    window.addEventListener('load', function () { window.print(); });
</script>
</body>
</html>
