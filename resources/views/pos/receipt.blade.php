@extends('layouts.app')

@section('title', 'Receipt ' . $sale->receipt_no)
@section('page-title', 'Receipt')

@section('content')
<div class="print-area">
    <div class="receipt">
        <div class="receipt-brand">
            <img src="{{ asset('images/logo.png') }}" alt="AQUITIANE logo">
            <h1>AQUITIANE</h1>
            <p class="receipt-sub">Retail Sales &amp; Inventory</p>
        </div>

        <div class="receipt-heading">CASH RECEIPT</div>
        <div class="receipt-meta">
            <div class="sale-row"><span>Receipt No.</span><strong class="receipt-number">{{ $sale->receipt_no }}</strong></div>
            <div class="sale-row"><span>Date</span><span>{{ $sale->created_at->format('M d, Y · h:i A') }}</span></div>
            <div class="sale-row"><span>Cashier</span><span>{{ $sale->cashier_name }}</span></div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Description</th>
                    <th class="num">Qty</th>
                    <th class="num">Price</th>
                    <th class="num">Amount</th>
                </tr>
            </thead>
            <tbody>
                @foreach($sale->items as $item)
                    <tr>
                        <td>{{ $item->product_name }}</td>
                        <td class="num">{{ $item->quantity }}</td>
                        <td class="num">{{ format_peso($item->unit_price) }}</td>
                        <td class="num">{{ format_peso($item->line_total) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="receipt-total">
            <div class="sale-row"><span>Subtotal</span><span>{{ format_peso($sale->subtotal) }}</span></div>
            @if($sale->discount_amount > 0)
                <div class="sale-row"><span>{{ $sale->discount_type }} Discount (20%)</span><span>−{{ format_peso($sale->discount_amount) }}</span></div>
            @endif
            <div class="sale-row grand"><span>Total</span><span>{{ format_peso($sale->total) }}</span></div>
            <div class="receipt-divider"></div>
            <div class="sale-row"><span>Payment</span><span>{{ $sale->payment_method }}</span></div>
            @if($sale->payment_method === 'Cash')
                <div class="sale-row"><span>Cash</span><span>{{ format_peso($sale->amount_tendered) }}</span></div>
                <div class="sale-row"><span>Change</span><span>{{ format_peso($sale->change_given) }}</span></div>
            @else
                <div class="sale-row"><span>GCash Paid</span><span>{{ format_peso($sale->amount_tendered) }}</span></div>
                <div class="sale-row"><span>GCash Reference</span><span class="receipt-reference">{{ $sale->payment_reference }}</span></div>
            @endif
        </div>

        <p class="receipt-thanks">THANK YOU!</p>
    </div>
</div>

<div class="receipt-actions no-print">
    <button type="button" class="btn btn-primary" onclick="window.print()">Print</button>
    <a href="{{ route('pos.index') }}" class="btn btn-outline">Back to POS</a>
    <a href="{{ route('sales.index') }}" class="btn btn-outline">Sales History</a>
</div>
@endsection
