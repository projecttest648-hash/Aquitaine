<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ ucfirst(str_replace('_', ' ', $type)) }} Report · AQUITIANE</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <style>
        body { background: #fff; }
        .print-page { max-width: 900px; margin: 0 auto; padding: 24px; }
        .print-page h1 { font-size: 20px; margin-bottom: 2px; }
        .print-page .print-meta { color: #64787a; font-size: 13px; margin-bottom: 18px; }
        .print-page table { font-size: 13px; }
        .print-totals {
            margin-top: 16px;
            padding-top: 12px;
            border-top: 2px solid #16282a;
            font-size: 14px;
            font-weight: 700;
            font-variant-numeric: tabular-nums;
        }
    </style>
</head>
<body>
<div class="print-area print-page">
    <h1>AQUITIANE — {{ ucfirst(str_replace('_', ' ', $type)) }} Report</h1>
    <p class="print-meta">
        Integrated Retail Sales and Inventory Management System · Divine Word College of Calapan<br>
        @if($from || $to)
            Period: {{ $from ?? '—' }} to {{ $to ?? '—' }}
        @else
            Period: All Time
        @endif
        · Printed {{ now()->format('M d, Y · h:i A') }}
    </p>

    @if($type === 'sales')
        <table>
            <thead><tr><th>Receipt</th><th>Date &amp; Time</th><th>Cashier</th><th class="num">Items</th><th class="num">Total</th></tr></thead>
            <tbody>
                @forelse($rows as $row)
                    <tr>
                        <td>{{ data_get($row, 'receipt_no') }}</td>
                        <td>{{ \Carbon\Carbon::parse(data_get($row, 'created_at'))->format('M d, Y · h:i A') }}</td>
                        <td>{{ data_get($row, 'cashier_name', '—') }}</td>
                        <td class="num">{{ data_get($row, 'items_count', 0) }}</td>
                        <td class="num">{{ format_peso((int) data_get($row, 'total', 0)) }}</td>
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
                        <td class="num">{{ format_peso((int) data_get($row, 'revenue', 0)) }}</td>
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
                        <td>OUT OF STOCK</td>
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
                        <td>LOW STOCK</td>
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
                        <td class="num">{{ format_peso((int) data_get($row, 'profit', 0)) }}</td>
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
                        <td class="num">{{ format_peso((int) data_get($row, 'stock_value', 0)) }}</td>
                    </tr>
                @empty
                    <tr class="empty-row"><td colspan="6">No inventory records found.</td></tr>
                @endforelse
            </tbody>
        </table>
    @endif

    <div class="print-totals">
        Total &middot; {{ number_format($totals['transactions']) }} transactions &middot; {{ number_format($totals['items']) }} items &middot; {{ format_peso($totals['profit']) }} &middot; {{ format_peso($totals['sales']) }}
    </div>
</div>

<script>
    window.addEventListener('load', function () { window.print(); });
</script>
</body>
</html>
