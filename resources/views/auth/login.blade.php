@extends('layouts.guest')

@section('title', 'Sign in')

@section('content')
<div class="login-card">
    <div class="login-logo">
        <img src="{{ asset('images/logo.png') }}" alt="AQUITIANE logo">
        <div class="login-brand">AQUITAINE</div>
    </div>
    <h1>Sign in</h1>

    @if($errors->any())
        <div class="alert-box">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('login.store') }}">
        @csrf

        <div class="form-group">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" class="form-control"
                   value="{{ old('username') }}" required autofocus autocomplete="username"
                   placeholder="Enter your username">
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <div class="password-wrap">
                <input type="password" id="password" name="password" class="form-control"
                       required autocomplete="current-password" placeholder="Enter your password">
                <button type="button" class="eye-btn" id="togglePassword" aria-label="Show password" title="Show password">
                    <svg id="eyeOpen" class="hidden" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                    <svg id="eyeClosed" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/><path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/><path d="M14.12 14.12a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>
                </button>
            </div>
        </div>

        <div class="form-group">
            <label class="checkbox-row">
                <input type="checkbox" name="remember" value="1"> Keep me signed in
            </label>
        </div>

        <button type="submit" class="btn btn-primary btn-block">Sign in</button>
    </form>
</div>

@if($lowStock->isNotEmpty() || $expiringSoon->isNotEmpty())
    <div class="modal-backdrop" id="loginLowStockModal" role="dialog" aria-modal="true" aria-labelledby="loginLowStockTitle" onclick="if(event.target === this) this.classList.remove('open')">
        <section class="modal login-stock-modal">
            <button type="button" class="close-x" onclick="document.getElementById('loginLowStockModal').classList.remove('open')" aria-label="Close">&times;</button>
            <div class="login-stock-icon" aria-hidden="true">!</div>
            <h2 id="loginLowStockTitle">Inventory Alerts</h2>
            <p class="modal-sub">Review low-stock products and items nearing their expiration before signing in.</p>
            <div class="login-stock-list-wrap">
                <ul class="login-stock-list">
                    @if($lowStock->isNotEmpty())
                        <li class="inventory-alert-heading"><div><strong>Low Stock</strong><span>{{ $lowStock->count() }} product(s) at or below reorder level</span></div></li>
                        @foreach($lowStock as $item)
                            <li>
                                <div><strong>{{ $item->name }}</strong><span>{{ $item->category?->name ?? 'Uncategorized' }} &middot; Reorder at {{ $item->reorder_point }}</span></div>
                                <span class="login-stock-quantity">{{ number_format($item->stock) }} left</span>
                            </li>
                        @endforeach
                    @endif
                    @if($expiringSoon->isNotEmpty())
                        <li class="inventory-alert-heading"><div><strong>Expiring Within 3 Days</strong><span>Check these products as soon as possible</span></div></li>
                        @foreach($expiringSoon as $item)
                            <li>
                                <div><strong>{{ $item->name }}</strong><span>{{ $item->category?->name ?? 'Uncategorized' }} &middot; {{ $item->expires_at->format('M d, Y') }}</span></div>
                                <span class="login-stock-quantity">{{ $item->expires_at->isToday() ? 'Expires today' : 'Expiring' }}</span>
                            </li>
                        @endforeach
                    @endif
                </ul>
            </div>
            <div class="modal-actions">
                <button type="button" class="btn btn-primary" onclick="document.getElementById('loginLowStockModal').classList.remove('open')">Continue to Sign In</button>
            </div>
        </section>
    </div>
@endif
@endsection

@push('scripts')
<script>
(function () {
    var lowStockModal = document.getElementById('loginLowStockModal');
    if (lowStockModal) {
        lowStockModal.classList.add('open');
    }

    var btn = document.getElementById('togglePassword');
    var input = document.getElementById('password');
    var eyeOpen = document.getElementById('eyeOpen');
    var eyeClosed = document.getElementById('eyeClosed');
    if (!btn || !input) return;
    btn.addEventListener('click', function () {
        var showing = input.type === 'text';
        input.type = showing ? 'password' : 'text';
        eyeOpen.classList.toggle('hidden', showing);
        eyeClosed.classList.toggle('hidden', !showing);
        btn.setAttribute('aria-label', showing ? 'Show password' : 'Hide password');
        btn.setAttribute('title', showing ? 'Show password' : 'Hide password');
        input.focus();
    });
})();
</script>
@endpush
