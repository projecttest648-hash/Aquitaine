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
            </a>
            <a href="{{ route('inventory.index') }}" class="nav-link {{ request()->routeIs('inventory.*') ? 'active' : '' }}" @if(request()->routeIs('inventory.*')) aria-current="page" @endif>
                <span class="nav-icon" aria-hidden="true"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M11 21.73a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73z"/><path d="M12 22V12"/><path d="m3.3 7 7.703 4.734a2 2 0 0 0 1.994 0L20.7 7"/><path d="m7.5 4.27 9 5.15"/></svg></span>
                <span>Inventory</span>
            </a>
            @if(auth()->user() && auth()->user()->isAdmin())
                <a href="{{ route('reports.index') }}" class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}" @if(request()->routeIs('reports.*')) aria-current="page" @endif>
                    <span class="nav-icon" aria-hidden="true"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3v16a2 2 0 0 0 2 2h16"/><path d="M18 17V9"/><path d="M13 17V5"/><path d="M8 17v-3"/></svg></span>
                    <span>Reports</span>
                </a>
            @endif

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
                    @if(($lowStockCount ?? 0) > 0)
                        <span class="bell-badge">{{ $lowStockCount }}</span>
                    @endif
                </button>
                <div class="bell-dropdown" id="bellDropdown" role="menu">
                    <div class="bell-head">Low Stock Alerts</div>
                    @if(($lowStock ?? collect())->count() > 0)
                        <ul>
                            @foreach($lowStock as $item)
                                <li>{{ $item->name }} &middot; {{ $item->stock }} left &middot; reorder at {{ $item->reorder_point }}</li>
                            @endforeach
                        </ul>
                        <div class="bell-foot">
                            @if(auth()->user() && auth()->user()->isAdmin())
                                <a href="{{ route('reports.index', ['type' => 'low_stock']) }}">View low stock report</a>
                            @else
                                <a href="{{ route('inventory.index', ['stock' => 'low']) }}">View low stock items</a>
                            @endif
                        </div>
                    @else
                        <div class="bell-empty">No low stock alerts. All products are above their reorder points.</div>
                    @endif
                </div>
            </div>

            <div class="user-menu" id="userMenu">
                <div class="user-chip">
                    <div class="user-meta">
                        <span class="user-name">{{ auth()->user()->name ?? '' }}</span>
                        <span class="user-role">{{ auth()->user() && auth()->user()->isAdmin() ? 'Administrator' : 'Cashier' }}</span>
                    </div>
                    <button type="button" class="avatar-btn" id="avatarBtn" aria-label="Open user menu" aria-haspopup="true" aria-expanded="false">
                        <span class="user-avatar">{{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}</span>
                    </button>
                </div>
                <div class="user-dropdown" id="userDropdown" role="menu" aria-label="User menu">
                    <div class="user-dropdown-head">
                        <span class="user-name">{{ auth()->user()->name ?? '' }}</span>
                        <span class="user-role">{{ auth()->user() && auth()->user()->isAdmin() ? 'Administrator' : 'Cashier' }}</span>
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
                    <div class="flash-msg flash-success">
                        <span>{{ session('success') }}</span>
                        <button type="button" class="flash-close" onclick="this.parentElement.remove()" aria-label="Dismiss">&times;</button>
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
</script>
@stack('scripts')
</body>
</html>
