<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'AQUITIANE') - AQUITIANE</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @stack('styles')
</head>
<body>
<div class="app-shell">
    <div class="sidebar-backdrop" id="sidebarBackdrop" onclick="toggleSidebar(false)"></div>

    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <img src="{{ asset('images/logo.png') }}" alt="AQUITIANE logo">
            <div>
                <div class="brand-name">AQUITIANE</div>
                <div class="brand-sub">Retail Sales &amp; Inventory</div>
            </div>
        </div>

        <nav>
            <div class="nav-section">Overview</div>
            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" @if(request()->routeIs('dashboard')) aria-current="page" @endif>
                <span class="nav-icon" aria-hidden="true"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/></svg></span>
                <span>Dashboard</span>
            </a>

            <div class="nav-section">Operations</div>
            @if(auth()->user() && auth()->user()->isCashier())
                <a href="{{ route('pos.index') }}" class="nav-link {{ request()->routeIs('pos.*') ? 'active' : '' }}" @if(request()->routeIs('pos.*')) aria-current="page" @endif>
                    <span class="nav-icon" aria-hidden="true"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="8" cy="21" r="1"/><circle cx="19" cy="21" r="1"/><path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"/></svg></span>
                    <span>POS</span>
                </a>
            @endif
            <a href="{{ route('sales.index') }}" class="nav-link {{ request()->routeIs('sales.*') ? 'active' : '' }}" @if(request()->routeIs('sales.*')) aria-current="page" @endif>
                <span class="nav-icon" aria-hidden="true"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 2v20l2-1 2 1 2-1 2 1 2-1 2 1 2-1 2 1V2l-2 1-2-1-2 1-2-1-2 1-2-1-2 1Z"/><path d="M14 8H8"/><path d="M16 12H8"/><path d="M13 16H8"/></svg></span>
                <span>Sales History</span>
                @if(($pendingVoidCount ?? 0) > 0)
                    <span class="pill pill-amber" title="Pending void requests">{{ $pendingVoidCount }}</span>
                @endif
            </a>
            <a href="{{ route('inventory.index') }}" class="nav-link {{ request()->routeIs('inventory.*') ? 'active' : '' }}" @if(request()->routeIs('inventory.*')) aria-current="page" @endif>
                <span class="nav-icon" aria-hidden="true"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M11 21.73a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73z"/><path d="M12 22V12"/><path d="m3.3 7 7.703 4.734a2 2 0 0 0 1.994 0L20.7 7"/><path d="m7.5 4.27 9 5.15"/></svg></span>
                <span>Inventory</span>
            </a>
            <a href="{{ route('reports.audit-logs') }}" class="nav-link {{ request()->routeIs('reports.audit-logs') ? 'active' : '' }}" @if(request()->routeIs('reports.audit-logs')) aria-current="page" @endif>
                <span class="nav-icon" aria-hidden="true"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M8 3H5a2 2 0 0 0-2 2v16h18V5a2 2 0 0 0-2-2h-3"/><path d="M8 3a2 2 0 0 0 2 2h4a2 2 0 0 0 2-2 2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2Z"/><path d="M7 11h10M7 15h10M7 19h6"/></svg></span>
                <span>Audit Logs</span>
            </a>
            @php $reportRoute = auth()->user()->canViewStoreReports() ? 'reports.index' : 'cashier.reports'; @endphp
            <a href="{{ route($reportRoute) }}" class="nav-link {{ request()->routeIs($reportRoute) ? 'active' : '' }}" @if(request()->routeIs($reportRoute)) aria-current="page" @endif>
                    <span class="nav-icon" aria-hidden="true"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3v16a2 2 0 0 0 2 2h16"/><path d="M18 17V9"/><path d="M13 17V5"/><path d="M8 17v-3"/></svg></span>
                    <span>Reports</span>
                </a>

            @if(auth()->user() && auth()->user()->isAdmin())
                <div class="nav-section">System</div>
                <a href="{{ route('staff.index') }}" class="nav-link {{ request()->routeIs('staff.*') ? 'active' : '' }}" @if(request()->routeIs('staff.*')) aria-current="page" @endif>
                    <span class="nav-icon" aria-hidden="true"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg></span>
                    <span>Staff Management</span>
                </a>
            @endif
        </nav>
    </aside>

    <div class="main">
        <header class="topbar">
            <button class="hamburger" type="button" onclick="toggleSidebar()" aria-label="Toggle menu" aria-controls="sidebar">
                <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="4" x2="20" y1="6" y2="6"/><line x1="4" x2="20" y1="12" y2="12"/><line x1="4" x2="20" y1="18" y2="18"/></svg>
            </button>
            <h1>@yield('page-title', 'Dashboard')</h1>
            <div class="topbar-spacer"></div>

            <div class="bell-wrap">
                <button class="bell-btn" type="button" id="bellBtn" aria-label="Low stock notifications" aria-haspopup="true">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 8a6 6 0 1 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/></svg>
                    @if(($notificationCount ?? 0) > 0)
                        <span class="bell-badge">{{ $notificationCount }}</span>
                    @endif
                </button>
                <div class="bell-dropdown" id="bellDropdown" role="menu">
                    <div class="bell-head">
                        <span>Notifications</span>
                        <button type="button" class="bell-expand-btn" id="bellExpandBtn" aria-expanded="false">Expand</button>
                    </div>
                    <div class="bell-purchase-notice hidden" id="bellPurchaseNotice"></div>
                    <div class="bell-notification-list" id="bellNotificationList">
                        <section class="bell-section">
                            <h3>Low Stock</h3>
                            <ul id="lowStockList" class="{{ ($lowStock ?? collect())->count() ? '' : 'hidden' }}">
                                @foreach($lowStock as $item)
                                    <li>
                                        <strong>{{ $item->name }}</strong> &middot; {{ $item->stock }} left<br>
                                        <span>{{ $item->category?->name ?? 'Uncategorized' }} &middot; reorder at {{ $item->reorder_point }}</span>
                                    </li>
                                @endforeach
                            </ul>
                            <div class="bell-empty {{ ($lowStock ?? collect())->count() ? 'hidden' : '' }}" id="lowStockEmpty">No low stock items.</div>
                        </section>
                        <section class="bell-section">
                            <h3>Expiring Within 7 Days</h3>
                            <ul>
                                @forelse($expiringProducts ?? collect() as $item)
                                    <li>
                                        <strong>{{ $item->name }}</strong><br>
                                        <span>{{ $item->category?->name ?? 'Uncategorized' }} &middot;
                                            Expires {{ $item->expires_at->format('M d, Y') }}
                                        </span>
                                    </li>
                                @empty
                                    <li>No products expiring within 7 days.</li>
                                @endforelse
                            </ul>
                        </section>
                        @if(($expiredProducts ?? collect())->isNotEmpty())
                            <section class="bell-section">
                                <h3>Expired Stock</h3>
                                <ul>
                                    @foreach($expiredProducts as $item)
                                        <li>
                                            <strong>{{ $item->name }}</strong> <span class="pill pill-red">EXPIRED</span><br>
                                            <span>{{ $item->category?->name ?? 'Uncategorized' }} · Expired {{ $item->expires_at->format('M d, Y') }} · {{ number_format($item->stock) }} in archive</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </section>
                        @endif
                        @if(($notificationMode ?? '') === 'admin_activity')
                            <section class="bell-section">
                                <h3>Admin Updates</h3>
                                <ul>
                                    @forelse($adminNotifications as $notification)
                                        <li>
                                            <strong>{{ $notification->action }}</strong><br>
                                            {{ $notification->details }}<br>
                                            <span>{{ $notification->created_at->timezone(config('app.timezone'))->format('M d, Y · h:i A') }}</span>
                                        </li>
                                    @empty
                                        <li>No new updates from the administrator.</li>
                                    @endforelse
                                </ul>
                            </section>
                        @else
                            <section class="bell-section">
                                <h3>Items Purchased</h3>
                                <ul id="purchaseNotificationList" class="{{ ($recentPurchases ?? collect())->count() ? '' : 'hidden' }}">
                                    @foreach($recentPurchases as $purchase)
                                        <li>
                                            <strong>{{ $purchase->receipt_no }}</strong> &middot; {{ $purchase->cashier_name }}<br>
                                            <span>{{ $purchase->created_at->timezone(config('app.timezone'))->format('M d, Y · h:i A') }}</span><br>
                                            @foreach($purchase->items as $purchasedItem)
                                                {{ $purchasedItem->product_name }} × {{ $purchasedItem->quantity }}@if(! $loop->last), @endif
                                            @endforeach
                                        </li>
                                    @endforeach
                                </ul>
                                <div class="bell-empty {{ ($recentPurchases ?? collect())->count() ? 'hidden' : '' }}" id="purchaseNotificationEmpty">No purchases yet.</div>
                            </section>
                        @endif
                    </div>
                </div>
            </div>

            <div class="user-menu" id="userMenu">
                <div class="user-chip">
                    <div class="user-meta">
                        <span class="user-name">{{ auth()->user()->name ?? '' }}</span>
                        <span class="user-role">{{ auth()->user()->roleLabel() }}</span>
                    </div>
                    <button type="button" class="avatar-btn" id="avatarBtn" aria-label="Open user menu" aria-haspopup="true" aria-expanded="false">
                        <span class="user-avatar">{{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}</span>
                    </button>
                </div>
                <div class="user-dropdown" id="userDropdown" role="menu" aria-label="User menu">
                    <div class="user-dropdown-head">
                        <span class="user-name">{{ auth()->user()->name ?? '' }}</span>
                        <span class="user-role">{{ auth()->user()->roleLabel() }}</span>
                    </div>
                    <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                        @csrf
                        <button type="submit" class="user-dropdown-item" role="menuitem">
                            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" x2="9" y1="12" y2="12"/></svg>
                            <span>Log out</span>
                        </button>
                    </form>
                </div>
            </div>
        </header>

        <main class="content">
            @if(session('success'))
                <div class="flash">
                    <div class="flash-msg flash-success" role="status" aria-live="polite">
                        <span>{{ session('success') }}</span>
                        <button type="button" class="flash-close" onclick="this.closest('.flash').remove()" aria-label="Dismiss">&times;</button>
                    </div>
                </div>
            @endif
            @if(session('error'))
                <div class="flash">
                    <div class="flash-msg flash-error">
                        <span>{{ session('error') }}</span>
                        <button type="button" class="flash-close" onclick="this.parentElement.remove()" aria-label="Dismiss">&times;</button>
                    </div>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

<script>
function toggleSidebar(force) {
    var sidebar = document.getElementById('sidebar');
    var backdrop = document.getElementById('sidebarBackdrop');
    var open = typeof force === 'boolean' ? force : !sidebar.classList.contains('open');
    sidebar.classList.toggle('open', open);
    backdrop.classList.toggle('open', open);
}

(function () {
    var bellBtn = document.getElementById('bellBtn');
    var bellDropdown = document.getElementById('bellDropdown');
    var avatarBtn = document.getElementById('avatarBtn');
    var userDropdown = document.getElementById('userDropdown');

    function closeBell() { if (bellDropdown) bellDropdown.classList.remove('open'); }
    function closeUser() { if (userDropdown) userDropdown.classList.remove('open'); if (avatarBtn) avatarBtn.setAttribute('aria-expanded', 'false'); }

    if (bellBtn && bellDropdown) {
        bellBtn.addEventListener('click', function (e) {
            e.stopPropagation();
            var open = bellDropdown.classList.toggle('open');
            if (open) {
                var badge = bellBtn.querySelector('.bell-badge');
                if (badge) badge.remove();
            }
            if (open) closeUser();
        });
    }

    if (avatarBtn && userDropdown) {
        avatarBtn.addEventListener('click', function (e) {
            e.stopPropagation();
            var open = userDropdown.classList.toggle('open');
            avatarBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
            if (open) closeBell();
        });
    }

    document.addEventListener('click', function (e) {
        if (bellDropdown && bellBtn && !bellDropdown.contains(e.target) && !bellBtn.contains(e.target)) closeBell();
        if (userDropdown && avatarBtn && !userDropdown.contains(e.target) && !avatarBtn.contains(e.target)) closeUser();
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') { closeBell(); closeUser(); }
    });
})();

function updateLowStockNotifications(data) {
    var badge = document.querySelector('.bell-badge');
    var bellBtn = document.getElementById('bellBtn');
    var dropdown = document.getElementById('bellDropdown');
    var list = document.getElementById('lowStockList');
    var empty = document.getElementById('lowStockEmpty');
    var purchaseList = document.getElementById('purchaseNotificationList');
    var purchaseEmpty = document.getElementById('purchaseNotificationEmpty');
    var notice = document.getElementById('bellPurchaseNotice');
    var expandBtn = document.getElementById('bellExpandBtn');
    var notificationList = document.getElementById('bellNotificationList');
    var items = data.low_stock_items || [];
    var purchasedLowStock = data.purchased_low_stock || [];

    if (!dropdown || !bellBtn) return;

    var totalCount = (data.low_stock_count || 0) + (data.purchase_count || 0) + @json($expirationNotificationCount ?? 0);
    if (totalCount > 0) {
        if (!badge) {
            badge = document.createElement('span');
            badge.className = 'bell-badge';
            bellBtn.appendChild(badge);
        }
        badge.textContent = totalCount;
    } else if (badge) {
        badge.remove();
    }

    if (list) {
        list.replaceChildren();
        items.forEach(function (item) {
            var row = document.createElement('li');
            row.textContent = item.name + ' · ' + item.stock + ' left · reorder at ' + item.reorder_point;
            list.appendChild(row);
        });
        list.classList.toggle('hidden', items.length === 0);
    }
    if (empty) empty.classList.toggle('hidden', items.length > 0);

    if (data.purchase_notification && purchaseList) {
        var purchase = data.purchase_notification;
        var purchaseRow = document.createElement('li');
        var receipt = document.createElement('strong');
        receipt.textContent = purchase.receipt_no;
        purchaseRow.appendChild(receipt);
        purchaseRow.append(' · ' + purchase.cashier_name);
        purchaseRow.appendChild(document.createElement('br'));
        purchaseRow.append(document.createTextNode(purchase.created_at));
        purchaseRow.appendChild(document.createElement('br'));
        purchaseRow.append(document.createTextNode(purchase.items.map(function (item) { return item.name + ' × ' + item.quantity; }).join(', ')));
        purchaseList.prepend(purchaseRow);
        purchaseList.classList.remove('hidden');
        if (purchaseEmpty) purchaseEmpty.classList.add('hidden');
    }

    if (expandBtn && notificationList) {
        expandBtn.textContent = 'Expand';
        expandBtn.setAttribute('aria-expanded', 'false');
        notificationList.classList.remove('expanded');
    }

    if (notice) {
        if (data.purchase_notification) {
            var purchase = data.purchase_notification;
            var purchasedItems = purchase.items.map(function (item) { return item.name + ' × ' + item.quantity; }).join(', ');
            notice.textContent = 'Purchase by ' + purchase.cashier_name + ': ' + purchasedItems + '.';
            if (purchasedLowStock.length) notice.textContent += ' Low stock: ' + purchasedLowStock.join(', ') + '.';
            notice.classList.remove('hidden');
            dropdown.classList.add('open');
        } else {
            notice.textContent = '';
            notice.classList.add('hidden');
        }
    }
}

var bellExpandBtn = document.getElementById('bellExpandBtn');
var bellNotificationList = document.getElementById('bellNotificationList');
if (bellExpandBtn && bellNotificationList) {
    bellExpandBtn.addEventListener('click', function () {
        var expanded = bellNotificationList.classList.toggle('expanded');
        bellExpandBtn.textContent = expanded ? 'Collapse' : 'Expand';
        bellExpandBtn.setAttribute('aria-expanded', expanded ? 'true' : 'false');
    });
}
</script>
<script>
document.querySelectorAll('.flash-success').forEach(function (alert) {
    window.setTimeout(function () {
        var container = alert.closest('.flash');
        if (container) {
            container.remove();
        }
    }, 5000);
});
</script>
@stack('scripts')
</body>
</html>
