@extends('layouts.app')

@section('title', 'Stock Movement History')
@section('page-title', 'Stock Movement History')

@section('content')
<a href="{{ route('inventory.index') }}" class="back-link">&larr; Back to Inventory</a>

<div class="card mb-4">
    <form method="GET" action="{{ route('inventory.stock-history') }}" class="filter-card">
        <div class="filter-field">
            <label for="search">Search</label>
            <input type="search" id="search" name="search" class="form-control"
                   placeholder="Search by product name..." value="{{ $search }}">
        </div>
        <div class="filter-field" style="flex:0 1 200px;">
            <label for="type">Type</label>
            <select id="type" name="type" class="form-select">
                <option value="">All Types</option>
                <option value="sale" {{ $type === 'sale' ? 'selected' : '' }}>Sale</option>
                <option value="initial" {{ $type === 'initial' ? 'selected' : '' }}>Initial</option>
                <option value="adjustment" {{ $type === 'adjustment' ? 'selected' : '' }}>Adjustment</option>
                <option value="delivery" {{ $type === 'delivery' ? 'selected' : '' }}>Delivery</option>
                <option value="spoilage" {{ $type === 'spoilage' ? 'selected' : '' }}>Spoilage</option>
            </select>
        </div>
        <div class="filter-actions">
            @if($search || $type)
                <a href="{{ route('inventory.stock-history') }}" class="icon-btn" title="Clear filters" aria-label="Clear filters">&#10005;</a>
            @endif
            <button type="submit" class="btn btn-black">Search</button>
        </div>
    </form>
</div>

<div class="card mb-4">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Date &amp; Time</th>
                    <th>Product</th>
                    <th>Type</th>
                    <th class="num">Qty Change</th>
                    <th class="num">Stock Before &rarr; After</th>
                    <th>Reason / Note</th>
                </tr>
            </thead>
            <tbody>
                @forelse($movements as $movement)
                    <tr>
                        <td>{{ $movement->created_at->format('M d, Y · h:i A') }}</td>
                        <td>{{ $movement->product_name ?? '—' }}</td>
                        <td><span class="pill pill-grey">{{ ucfirst($movement->type) }}</span></td>
                        <td class="num">
                            <strong style="color: {{ $movement->qty_change > 0 ? '#166534' : ($movement->qty_change < 0 ? '#991b1b' : 'inherit') }};">
                                {{ $movement->qty_change > 0 ? '+' : '' }}{{ number_format($movement->qty_change) }}
                            </strong>
                        </td>
                        <td class="num">{{ number_format($movement->stock_before) }} &rarr; {{ number_format($movement->stock_after) }}</td>
                        <td>{{ $movement->note ?? $movement->reason ?? '—' }}</td>
                    </tr>
                @empty
                    <tr class="empty-row"><td colspan="6">No stock movements found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @include('components.pagination', ['paginator' => $movements])
</div>

<a href="{{ route('inventory.index') }}" class="btn btn-outline">&larr; Back to Inventory</a>
@endsection
