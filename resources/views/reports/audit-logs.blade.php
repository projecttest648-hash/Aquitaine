@extends('layouts.app')

@section('title', 'Audit Logs')
@section('page-title', 'Audit Logs')

@section('content')
<div class="page-head">
    <div class="tabs">
        @if(auth()->user()?->canViewStoreReports())
            <a href="{{ route('reports.index') }}" class="tab">Reports</a>
        @endif
        <a href="{{ route('reports.audit-logs') }}" class="tab active" aria-current="page">Audit Logs</a>
    </div>
</div>

<div class="card mb-4">
    <form method="GET" action="{{ route('reports.audit-logs') }}" class="filter-card" id="auditLogFilters">
        <div class="filter-field">
            <label for="auditSearch">Search</label>
            <input type="search" id="auditSearch" name="search" class="form-control" value="{{ $filters['search'] ?? '' }}" placeholder="Person, action, item, amount...">
        </div>
        @if(auth()->user()?->canViewStoreReports())
            <div class="filter-field" style="flex:0 1 160px;">
                <label for="auditRole">Role</label>
                <select id="auditRole" name="role" class="form-select">
                    <option value="">All roles</option>
                    @foreach(['admin' => 'Admin', 'cashier' => 'Cashier', 'owner' => 'Store Owner'] as $value => $label)
                        <option value="{{ $value }}" {{ ($filters['role'] ?? '') === $value ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
        @endif
        <div class="filter-field" style="flex:0 1 190px;">
            <label for="auditAction">Action</label>
            <select id="auditAction" name="action" class="form-select">
                <option value="">All actions</option>
                @foreach($actions as $action)
                    <option value="{{ $action }}" {{ ($filters['action'] ?? '') === $action ? 'selected' : '' }}>{{ $action }}</option>
                @endforeach
            </select>
        </div>
        <div class="filter-field" style="flex:0 1 160px;">
            <label for="auditFrom">From</label>
            <input type="date" id="auditFrom" name="from" class="form-control" value="{{ $filters['from'] ?? '' }}">
        </div>
        <div class="filter-field" style="flex:0 1 160px;">
            <label for="auditTo">To</label>
            <input type="date" id="auditTo" name="to" class="form-control" value="{{ $filters['to'] ?? '' }}">
        </div>
        <button type="submit" class="btn btn-black">Filter</button>
        @if(collect($filters)->filter()->isNotEmpty())
            <a href="{{ route('reports.audit-logs') }}" class="btn btn-outline">Reset</a>
        @endif
    </form>
</div>

<p class="info-line">{{ number_format($auditLogs->total()) }} audit event(s)</p>
<div class="card mb-0">
    <div class="table-wrap">
        <table>
            <thead>
                <tr><th>Timestamp</th><th>Person</th><th>Role</th><th>Action</th><th>Processed Details</th></tr>
            </thead>
            <tbody>
                @forelse($auditLogs as $log)
                    <tr>
                        <td style="white-space:nowrap">{{ $log->created_at->timezone(config('app.timezone'))->format('M d, Y · h:i A') }}</td>
                        <td>{{ $log->name }}</td>
                        <td><span class="pill {{ $log->role === 'admin' ? 'pill-green' : ($log->role === 'system' ? 'pill-amber' : 'pill-blue') }}">{{ $log->role === 'owner' ? 'Store Owner' : ucfirst($log->role) }}</span></td>
                        <td><strong>{{ $log->action }}</strong></td>
                        <td class="audit-processed-details">
                            @forelse($log->processed_detail_parts as $detail)
                                <span class="audit-detail-chip">{{ $detail }}</span>
                            @empty
                                —
                            @endforelse
                        </td>
                    </tr>
                @empty
                    <tr class="empty-row"><td colspan="5">No audit events match these filters.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @include('components.pagination', ['paginator' => $auditLogs])
</div>
@endsection

@push('scripts')
<script>
(function () {
    var form = document.getElementById('auditLogFilters');
    var search = document.getElementById('auditSearch');
    var timer;
    if (search) {
        search.addEventListener('input', function () {
            window.clearTimeout(timer);
            timer = window.setTimeout(function () { form.requestSubmit(); }, 350);
        });
    }
    form.querySelectorAll('select, input[type="date"]').forEach(function (field) {
        field.addEventListener('change', function () { form.requestSubmit(); });
    });
})();
</script>
@endpush
