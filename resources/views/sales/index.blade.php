@extends('layouts.app')

@section('title', 'Sales')
@section('page-title', 'Sales')

@section('content')
<div class="card mb-4">
    <form method="GET" action="{{ route('sales.index') }}" class="filter-card" style="align-items:flex-end; gap:12px;">
        <div class="filter-field" style="flex:0 1 320px; min-width:220px;">
            <label for="search">Search</label>
            <div style="display:flex; gap:8px; align-items:center;">
                <input type="search" id="search" name="search" class="form-control"
                       placeholder="Search by receipt no. or cashier..." value="{{ $search }}" style="min-width:0;">
                <button type="submit" class="btn btn-black" style="white-space:nowrap;">Search</button>
            </div>
        </div>

        <div style="display:flex; gap:10px; align-items:flex-end; flex-wrap:wrap; margin-left:auto;">
            <div class="filter-field" style="flex:0 0 170px; min-width:150px;">
                <label for="from">From</label>
                <input type="{{ $from ? 'date' : 'text' }}" id="from" name="from" class="form-control" value="{{ $from }}" placeholder="dd/mm/yyyy" onfocus="this.type='date'" onblur="if(!this.value)this.type='text'">
            </div>
            <div class="filter-field" style="flex:0 0 170px; min-width:150px;">
                <label for="to">To</label>
                <input type="{{ $to ? 'date' : 'text' }}" id="to" name="to" class="form-control" value="{{ $to }}" placeholder="dd/mm/yyyy" onfocus="this.type='date'" onblur="if(!this.value)this.type='text'">
            </div>
            @if($search || $from || $to)
                <div class="filter-actions" style="flex:0 0 auto;">
                    <a href="{{ route('sales.index') }}" class="icon-btn" title="Clear filters" aria-label="Clear filters">&#10005;</a>
                </div>
            @endif
        </div>
    </form>
</div>

<div class="card mb-0">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Receipt</th>
                    <th>Date &amp; Time</th>
                    <th>Cashier</th>
                    <th class="num">Items</th>
                    <th class="num">Cash Tendered</th>
                    <th class="num">Change</th>
                    <th class="num">Total</th>
                </tr>
            </thead>
            <tbody>
                @forelse($sales as $sale)
                    <tr>
                        <td><a href="{{ route('pos.receipt', $sale) }}">{{ $sale->receipt_no }}</a></td>
                        <td>{{ $sale->created_at->format('M d, Y · h:i A') }}</td>
                        <td>{{ $sale->user->name ?? '—' }}</td>
                        <td class="num">{{ $sale->items_count ?? $sale->items->count() }}</td>
                        <td class="num">{{ format_peso($sale->amount_tendered) }}</td>
                        <td class="num">{{ format_peso($sale->change_given) }}</td>
                        <td class="num"><strong>{{ format_peso($sale->total) }}</strong></td>
                    </tr>
                @empty
                    <tr class="empty-row"><td colspan="7">No sales found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @include('components.pagination', ['paginator' => $sales])
</div>
@endsection
