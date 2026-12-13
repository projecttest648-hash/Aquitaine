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
                       placeholder="Search by receipt, cashier, or item..." value="{{ $search }}" style="min-width:0;">
                <button type="submit" class="btn btn-black" style="white-space:nowrap;">Search</button>
            </div>
        </div>

        <div style="display:flex; gap:10px; align-items:flex-end; flex-wrap:wrap; margin-left:auto;">
            <div class="filter-field" style="flex:0 0 150px; min-width:140px;">
                <label for="status">Sale Status</label>
                <select id="status" name="status" class="form-select">
                    <option value="all" {{ $status === 'all' ? 'selected' : '' }}>All Sales</option>
                    <option value="active" {{ $status === 'active' ? 'selected' : '' }}>Completed</option>
                    <option value="voided" {{ $status === 'voided' ? 'selected' : '' }}>Voided</option>
                </select>
            </div>
            <div class="filter-field" style="flex:0 0 170px; min-width:150px;">
                <label for="from">From</label>
                <input type="date" id="from" name="from" class="form-control" value="{{ $from }}">
            </div>
            <div class="filter-field" style="flex:0 0 170px; min-width:150px;">
                <label for="to">To</label>
                <input type="date" id="to" name="to" class="form-control" value="{{ $to }}">
            </div>
            <button type="submit" class="btn btn-black" style="white-space:nowrap;">Filter</button>
            @if($search || $from || $to || $status !== 'all')
                <a href="{{ route('sales.index') }}" class="icon-btn" title="Clear filters" aria-label="Clear filters">&#10005;</a>
            @endif
        </div>
    </form>
</div>

<div class="card mb-0">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Date &amp; Time</th>
                    <th>Mode of Payment</th>
                    <th>Status</th>
                    <th class="num">Items</th>
                    <th class="num">Amount Paid</th>
                    <th class="num">Change</th>
                    <th class="num">Total</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($sales as $sale)
                    <tr>
                        <td>{{ $sale->created_at->format('M d, Y · h:i A') }}</td>
                        <td>{{ $sale->payment_method ?: 'Cash' }}</td>
                        <td>
                            @if($sale->voided_at)
                                <span class="pill pill-red" title="{{ $sale->void_reason }}">VOIDED</span>
                                <div class="muted small">{{ $sale->voided_at->timezone(config('app.timezone'))->format('M d, Y · h:i A') }} · {{ $sale->voided_by_name }}</div>
                            @else
                                <span class="pill pill-green">COMPLETED</span>
                            @endif
                        </td>
                        <td class="num">{{ $sale->items_count ?? $sale->items->count() }}</td>
                        <td class="num">{{ format_peso($sale->amount_tendered) }}</td>
                        <td class="num">{{ format_peso($sale->change_given) }}</td>
                        <td class="num"><strong>{{ format_peso($sale->total) }}</strong></td>
                        <td style="white-space:nowrap;">
                            <a href="{{ route('pos.receipt', $sale) }}" class="btn btn-outline btn-sm">View Receipt</a>
                            @if(!$sale->voided_at && (auth()->user()->isAdmin() || (int) $sale->user_id === (int) auth()->id()))
                                <button type="button" class="btn btn-danger-outline btn-sm open-void-sale" data-void-url="{{ route('sales.void', $sale) }}" data-receipt="{{ $sale->receipt_no }}">Void</button>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr class="empty-row"><td colspan="8">No sales found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @include('components.pagination', ['paginator' => $sales])
    <div class="sales-total-footer">
        <span>Completed Sales Earnings for filtered results</span>
        <strong>{{ format_peso($totalEarnings) }}</strong>
    </div>
</div>

<div class="modal-backdrop" id="salesVoidModal" role="dialog" aria-modal="true" aria-labelledby="salesVoidTitle">
    <div class="modal" style="max-width:480px;">
        <button type="button" class="close-x" id="closeSalesVoidModal" aria-label="Close">&times;</button>
        <h2 id="salesVoidTitle">Void <span id="voidReceiptNo"></span>?</h2>
        <p class="modal-sub">The record will stay in history, the amount will be reversed from sales totals, and available products will return to inventory. Any GCash refund must be processed separately.</p>
        <form id="salesVoidForm" method="POST" action="">
            @csrf
            <input type="hidden" name="return_to" value="sales">
            <div class="form-group"><label for="salesVoidReason">Reason for void</label><textarea id="salesVoidReason" name="reason" class="form-control" rows="3" minlength="5" maxlength="500" required placeholder="Enter why this sale is being voided"></textarea></div>
            <div class="modal-actions"><button type="button" class="btn btn-outline" id="cancelSalesVoid">Keep Sale</button><button type="submit" class="btn btn-danger-outline">Confirm Void</button></div>
        </form>
    </div>
</div>

@push('scripts')
<script>
document.querySelectorAll('.open-void-sale').forEach(function (button) {
    button.addEventListener('click', function () {
        document.getElementById('salesVoidForm').action = button.dataset.voidUrl;
        document.getElementById('voidReceiptNo').textContent = button.dataset.receipt;
        document.getElementById('salesVoidReason').value = '';
        document.getElementById('salesVoidModal').classList.add('open');
        document.getElementById('salesVoidReason').focus();
    });
});
function closeSalesVoidModal() { document.getElementById('salesVoidModal').classList.remove('open'); }
document.getElementById('closeSalesVoidModal').addEventListener('click', closeSalesVoidModal);
document.getElementById('cancelSalesVoid').addEventListener('click', closeSalesVoidModal);
document.getElementById('salesVoidModal').addEventListener('click', function (event) { if (event.target === this) closeSalesVoidModal(); });
document.getElementById('status').addEventListener('change', function () { this.form.requestSubmit(); });
</script>
@endpush

@endsection
