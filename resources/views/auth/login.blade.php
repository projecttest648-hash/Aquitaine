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
@endsection

@push('scripts')
<script>
(function () {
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
