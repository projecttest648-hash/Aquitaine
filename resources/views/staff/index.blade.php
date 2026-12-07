@extends('layouts.app')

@section('title', 'Staff Management')
@section('page-title', 'Staff Management')

@section('content')
<div style="display:flex;justify-content:space-between;align-items:flex-end;gap:12px;margin-bottom:12px;flex-wrap:wrap;">
    <div class="tabs" style="margin-bottom:0;">
        <a href="{{ route('staff.index', ['tab' => 'active']) }}" class="tab {{ $tab === 'active' ? 'active' : '' }}">
            Active <span class="count">{{ $activeCount }}</span>
        </a>
        <a href="{{ route('staff.index', ['tab' => 'deactivated']) }}" class="tab {{ $tab === 'deactivated' ? 'active' : '' }}">
            Deactivated <span class="count">{{ $deactivatedCount }}</span>
        </a>
    </div>
    <button type="button" class="btn btn-primary" onclick="openModal('addUserModal')">+ Add User</button>
</div>

<div class="card mb-0">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Username</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($staff as $user)
                    <tr>
                        <td><span class="cell-main">{{ $user->name }}</span></td>
                        <td>{{ $user->username }}</td>
                        <td>{{ $user->isAdmin() ? 'Administrator' : 'Cashier' }}</td>
                        <td>
                            @if($tab === 'deactivated')
                                <span class="pill pill-grey">DEACTIVATED</span>
                            @else
                                <span class="pill pill-green">ACTIVE</span>
                            @endif
                        </td>
                        <td>
                            @if($tab === 'deactivated')
                                <form method="POST" action="{{ route('staff.reactivate', $user) }}" class="reactivate-form" style="margin:0;">
                                    @csrf
                                    <button type="submit" class="btn btn-outline btn-sm">Reactivate</button>
                                </form>
                            @else
                                <form method="POST" action="{{ route('staff.deactivate', $user) }}" class="deactivate-form" style="margin:0;">
                                    @csrf
                                    <button type="submit" class="btn btn-danger-outline btn-sm">Deactivate</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr class="empty-row"><td colspan="5">{{ $tab === 'deactivated' ? 'No deactivated accounts.' : 'No active cashiers.' }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Add User modal --}}
<div class="modal-backdrop" id="addUserModal" role="dialog" aria-modal="true" aria-labelledby="addUserTitle">
    <div class="modal">
        <button type="button" class="close-x" onclick="closeModal('addUserModal')" aria-label="Close">&times;</button>
        <h2 id="addUserTitle">Add User</h2>
        <p class="modal-sub">Create a new cashier account. Accounts are created by the Administrator only.</p>

        @if($errors->any())
            <div class="alert-box">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('staff.store') }}">
            @csrf
            <div class="form-group">
                <label for="name">Full Name *</label>
                <input type="text" id="name" name="name" class="form-control" value="{{ old('name') }}" required maxlength="255" placeholder="e.g. Juan Dela Cruz">
                @error('name')<div class="field-error">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label for="username">Username *</label>
                <input type="text" id="username" name="username" class="form-control" value="{{ old('username') }}" required maxlength="100" placeholder="e.g. juandelacruz" autocomplete="off">
                @error('username')<div class="field-error">{{ $message }}</div>@enderror
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="password">Password *</label>
                    <input type="password" id="password" name="password" class="form-control" required autocomplete="new-password" placeholder="Minimum 8 characters">
                    @error('password')<div class="field-error">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label for="password_confirmation">Confirm Password *</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required autocomplete="new-password" placeholder="Repeat password">
                </div>
            </div>
            <div class="modal-actions">
                <button type="button" class="btn btn-outline" onclick="closeModal('addUserModal')">Cancel</button>
                <button type="submit" class="btn btn-primary">Create User</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function openModal(id) { var el = document.getElementById(id); if (el) el.classList.add('open'); }
function closeModal(id) { var el = document.getElementById(id); if (el) el.classList.remove('open'); }

document.querySelectorAll('.modal-backdrop').forEach(function (backdrop) {
    backdrop.addEventListener('click', function (e) {
        if (e.target === backdrop) backdrop.classList.remove('open');
    });
});

document.querySelectorAll('.deactivate-form').forEach(function (form) {
    form.addEventListener('submit', function (e) {
        if (!confirm('Are you sure you want to deactivate this account?')) e.preventDefault();
    });
});
document.querySelectorAll('.reactivate-form').forEach(function (form) {
    form.addEventListener('submit', function (e) {
        if (!confirm('Are you sure you want to reactivate this account?')) e.preventDefault();
    });
});

@if($errors->any())
openModal('addUserModal');
@endif
</script>
@endpush
