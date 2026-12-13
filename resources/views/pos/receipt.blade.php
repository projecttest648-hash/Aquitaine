@extends('layouts.app')

@section('title', 'Receipt ' . $sale->receipt_no)
@section('page-title', 'Receipt')

@section('content')
<div class="receipt-back no-print">
    <button type="button" class="btn btn-outline" onclick="window.history.back()">← Back</button>
</div>

<div class="print-area">
    <div class="receipt">
        <div class="receipt-brand">
            <img src="{{ asset('images/logo.png') }}" alt="AQUITIANE logo">
            <h1>AQUITIANE</h1>
            <p class="receipt-sub">Retail Sales &amp; Inventory</p>
        </div>

        <div class="receipt-heading">CASH RECEIPT</div>
        @if($sale->voided_at)
            <div class="alert-box" style="margin:12px 0;color:#a12622;border-color:#efc1bd;text-align:center;">
                <strong>VOIDED</strong><br>
                {{ $sale->voided_at->timezone(config('app.timezone'))->format('M d, Y · h:i A') }} by {{ $sale->voided_by_name }}<br>
                Reason: {{ $sale->void_reason }}
            </div>
        @endif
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
                <div class="sale-row"><span>Amount Paid</span><span>{{ format_peso($sale->amount_tendered ?? $sale->total) }}</span></div>
                <div class="sale-row"><span>Change</span><span>{{ format_peso($sale->change_given ?? max((int) $sale->amount_tendered - (int) $sale->total, 0)) }}</span></div>
            @else
                <div class="sale-row"><span>Amount Paid</span><span>{{ format_peso($sale->amount_tendered ?? $sale->total) }}</span></div>
                <div class="sale-row"><span>GCash Reference</span><span class="receipt-reference">{{ $sale->payment_reference }}</span></div>
            @endif
        </div>

        <p class="receipt-thanks">THANK YOU!</p>
    </div>
</div>

<div class="receipt-toolbar no-print">
    <button type="button" class="btn btn-primary" onclick="window.print()">Print</button>
</div>

@endsection
