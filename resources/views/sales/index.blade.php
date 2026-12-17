@extends('layouts.app')

@section('title', $reportMode ? 'Reports' : 'Sales')
@section('page-title', $reportMode ? 'Reports' : 'Sales')

@section('content')
@php $salesRoute = $reportMode ? 'cashier.reports' : 'sales.index'; @endphp
@if($reportMode)
    <div class="grid mb-4">
        @foreach([
            'Completed Transactions' => number_format($completedSalesCount),
            'Total Revenue' => format_peso($totalEarnings),
            'Cash Sales' => format_peso($cashSales),
            'GCash Sales' => format_peso($gcashSales),
        ] as $label => $value)
            <div class="card stat-card col-3">
                <div class="stat-label">{{ $label }}</div>
                <div class="stat-value">{{ $value }}</div>
            </div>
        @endforeach
    </div>
@elseif($isAdmin)
    <div class="mb-4">
        <a href="{{ route('sales.index', ['status' => 'pending']) }}" class="btn btn-outline">Pending Void Requests</a>
    </div>
@endif

<div class="card mb-4">
    <form method="GET" action="{{ route($salesRoute) }}" class="filter-card sales-filters">
        <div class="filter-field sales-filter-search">
            <label for="search">Search</label>
            <input type="search" id="search" name="search" class="form-control"
                       placeholder="Search by receipt or item..." value="{{ $search }}" style="min-width:0;">
        </div>

            <div class="filter-field">
                <label for="status">Sale Status</label>
                <select id="status" name="status" class="form-select">
                    <option value="all" {{ $status === 'all' ? 'selected' : '' }}>All Sales</option>
                    <option value="active" {{ $status === 'active' ? 'selected' : '' }}>Completed</option>
                    <option value="pending" @selected($status === 'pending')>Pending Void</option>
                    <option value="voided" {{ $status === 'voided' ? 'selected' : '' }}>Voided</option>
                </select>
            </div>
            <div class="filter-field">
                <label for="from">From</label>
                <input type="date" id="from" name="from" class="form-control" value="{{ $from }}">
            </div>
            <div class="filter-field">
                <label for="to">To</label>
                <input type="date" id="to" name="to" class="form-control" value="{{ $to }}">
            </div>
            @if($reportMode)
                <div class="filter-field">
                    <label for="payment">Payment Method</label>
                    <select id="payment" name="payment" class="form-select">
                        <option value="">All Methods</option>
                        <option value="Cash" @selected($payment === 'Cash')>Cash</option>
                        <option value="GCash" @selected($payment === 'GCash')>GCash</option>
                    </select>
                </div>
            @endif
        <div class="filter-actions">
            <button type="submit" class="btn btn-black">Filter</button>
            @if($search || $from || $to || $status !== 'all' || $payment)
                <a href="{{ route($salesRoute) }}" class="icon-btn" title="Clear filters" aria-label="Clear filters">&#10005;</a>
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
                    @unless($reportMode)<th class="num">Change</th>@endunless
                    <th class="num">Total</th>
                    <th>{{ $reportMode || auth()->user()->isOwner() ? 'View' : 'Action' }}</th>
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
                            @elseif($sale->void_requested_at)
                                <span class="pill pill-amber">PENDING VOID</span>
                                @if(auth()->user()->canViewStoreReports())
                                    <div class="muted small">{{ $sale->cashier_name }} · {{ $sale->void_requested_at->format('M d, Y · h:i A') }}</div>
                                    <div class="small">{{ $sale->void_request_reason }}</div>
                                    @unless($sale->isWithinVoidWindow())<div class="muted small">Void window closed</div>@endunless
                                @endif
                            @else
                                <span class="pill pill-green">COMPLETED</span>
                            @endif
                        </td>
                        <td class="num">{{ $sale->items_count ?? $sale->items->count() }}</td>
                        <td class="num">{{ format_peso($sale->amount_tendered) }}</td>
                        @unless($reportMode)<td class="num">{{ format_peso($sale->change_given) }}</td>@endunless
                        <td class="num"><strong>{{ format_peso($sale->total) }}</strong></td>
                        <td style="white-space:nowrap;">
                            <a href="{{ route('pos.receipt', $sale) }}" class="btn btn-outline btn-sm">View Receipt</a>
                            @if(! $reportMode && ! $sale->voided_at)
                                @if($isAdmin && $sale->void_requested_at)
                                    <form method="POST" action="{{ route('sales.void', $sale) }}" style="display:inline-flex; gap:4px;">
                                        @csrf
                                        <button type="submit" name="decision" value="approve" @disabled(! $sale->isWithinVoidWindow()) class="btn btn-danger-outline btn-sm" onclick="return confirm('Approve this void and reverse the sale?')">Approve Void</button>
                                        <button type="submit" name="decision" value="reject" class="btn btn-outline btn-sm" onclick="return confirm('Reject this void request?')">Reject</button>
                                    </form>
                                @elseif(auth()->user()->isCashier() && ! $sale->void_requested_at && $sale->isWithinVoidWindow())
                                    <button type="button" class="btn btn-danger-outline btn-sm open-void-sale" data-void-url="{{ route('sales.void', $sale) }}" data-receipt="{{ $sale->receipt_no }}">Request Void</button>
                                @endif
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr class="empty-row"><td colspan="{{ $reportMode ? 7 : 8 }}">No sales found.</td></tr>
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

@if(!$reportMode && auth()->user()->isCashier())
<div class="modal-backdrop" id="salesVoidModal" role="dialog" aria-modal="true" aria-labelledby="salesVoidTitle">
    <div class="modal" style="max-width:480px;">
        <button type="button" class="close-x" id="closeSalesVoidModal" aria-label="Close">&times;</button>
        <h2 id="salesVoidTitle">Request void for <span id="voidReceiptNo"></span>?</h2>
        <p class="modal-sub">An admin must approve the request on the day of the sale.</p>
        <form id="salesVoidForm" method="POST" action="">
            @csrf
            <input type="hidden" name="return_to" value="sales">
            <div class="form-group"><label for="salesVoidReason">Reason for void</label><textarea id="salesVoidReason" name="reason" class="form-control" rows="3" minlength="5" maxlength="500" required placeholder="Enter why this sale is being voided"></textarea></div>
            <div class="modal-actions"><button type="button" class="btn btn-outline" id="cancelSalesVoid">Keep Sale</button><button type="submit" class="btn btn-danger-outline">Send Request</button></div>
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
@endif

@endsection
