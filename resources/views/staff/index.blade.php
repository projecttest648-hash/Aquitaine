@extends('layouts.app')

@section('title', 'Staff Management')
@section('page-title', 'Staff Management')

@section('content')
<div style="display:flex;justify-content:space-between;align-items:flex-end;gap:12px;margin-bottom:12px;flex-wrap:wrap;">
    <div style="display:flex;gap:8px;flex-wrap:wrap;">
        <button type="button" class="btn btn-outline" onclick="openModal('archivedUsersModal')">Archive <span class="count">{{ $deactivatedCount }}</span></button>
        <button type="button" class="btn btn-primary" onclick="openModal('addUserModal')">+ Add User</button>
    </div>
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
                        <td>{{ $user->roleLabel() }}</td>
                        <td>
                            <span class="pill pill-green">ACTIVE</span>
                        </td>
                        <td>
                            @if($user->isCashier())
                                <button type="button" class="btn btn-danger-outline btn-sm deactivate-button" data-action="{{ route('staff.deactivate', $user) }}" data-name="{{ $user->name }}">Deactivate</button>
                            @else
                                <span class="modal-sub">Admin account</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr class="empty-row"><td colspan="5">No active cashiers.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="modal-backdrop" id="deactivateUserModal" role="dialog" aria-modal="true" aria-labelledby="deactivateUserTitle">
    <div class="modal" style="max-width:440px;">
        <button type="button" class="close-x" onclick="closeModal('deactivateUserModal')" aria-label="Close">&times;</button>
        <div style="width:44px;height:44px;border-radius:50%;display:flex;align-items:center;justify-content:center;background:#fff1f0;color:#c0392b;font-size:22px;margin-bottom:14px;" aria-hidden="true">!</div>
        <h2 id="deactivateUserTitle">Deactivate staff account?</h2>
        <p class="modal-sub" style="margin-bottom:8px;">You are about to deactivate <strong id="deactivateUserName"></strong>.</p>
        <p class="modal-sub">This account and its records will stay saved in Archive. The staff member will not be able to sign in until you reactivate the account.</p>
        <form method="POST" id="deactivateUserForm" action="">
            @csrf
            <div class="modal-actions">
                <button type="button" class="btn btn-outline" onclick="closeModal('deactivateUserModal')">Keep Account Active</button>
                <button type="submit" class="btn btn-danger-outline">Deactivate Account</button>
            </div>
        </form>
    </div>
</div>

<div class="modal-backdrop" id="archivedUsersModal" role="dialog" aria-modal="true" aria-labelledby="archivedUsersTitle">
    <div class="modal" style="max-width:760px;">
        <button type="button" class="close-x" onclick="closeModal('archivedUsersModal')" aria-label="Close">&times;</button>
        <h2 id="archivedUsersTitle">Archived Staff Accounts</h2>
        <p class="modal-sub">Deactivated accounts stay saved here. Reactivate an account to allow that staff member to sign in again.</p>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Name</th><th>Username</th><th>Status</th><th>Action</th></tr></thead>
                <tbody>
                    @forelse($archivedStaff as $archivedUser)
                        <tr>
                            <td><span class="cell-main">{{ $archivedUser->name }}</span></td>
                            <td>{{ $archivedUser->username }}</td>
                            <td><span class="pill pill-grey">DEACTIVATED</span></td>
                            <td>
                                <button type="button" class="btn btn-outline btn-sm reactivate-button" data-action="{{ route('staff.reactivate', $archivedUser) }}" data-name="{{ $archivedUser->name }}">Reactivate</button>
                            </td>
                        </tr>
                    @empty
                        <tr class="empty-row"><td colspan="4">No archived accounts.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="modal-actions">
            <button type="button" class="btn btn-outline" onclick="closeModal('archivedUsersModal')">Close</button>
        </div>
    </div>
</div>

<div class="modal-backdrop" id="reactivateUserModal" role="dialog" aria-modal="true" aria-labelledby="reactivateUserTitle">
    <div class="modal" style="max-width:440px;">
        <button type="button" class="close-x" onclick="closeModal('reactivateUserModal')" aria-label="Close">&times;</button>
        <div style="width:44px;height:44px;border-radius:50%;display:flex;align-items:center;justify-content:center;background:#eaf7ef;color:#21834a;font-size:22px;margin-bottom:14px;" aria-hidden="true">✓</div>
        <h2 id="reactivateUserTitle">Reactivate staff account?</h2>
        <p class="modal-sub" style="margin-bottom:8px;">You are about to reactivate <strong id="reactivateUserName"></strong>.</p>
        <p class="modal-sub">This account will be moved out of Archive, and the staff member will be able to sign in again.</p>
        <form method="POST" id="reactivateUserForm" action="">
            @csrf
            <div class="modal-actions">
                <button type="button" class="btn btn-outline" onclick="closeModal('reactivateUserModal')">Cancel</button>
                <button type="submit" class="btn btn-primary">Reactivate Account</button>
            </div>
        </form>
    </div>
</div>

{{-- Add User modal --}}
<div class="modal-backdrop" id="addUserModal" role="dialog" aria-modal="true" aria-labelledby="addUserTitle">
    <div class="modal">
        <button type="button" class="close-x" onclick="closeModal('addUserModal')" aria-label="Close">&times;</button>
        <h2 id="addUserTitle">Add User</h2>
        <p class="modal-sub">Create an administrator, cashier, or view-only store owner account. Accounts are created by an administrator only.</p>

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
            <div class="form-group">
                <label for="role">Account Role *</label>
                <select id="role" name="role" class="form-select" required>
                    <option value="cashier" {{ old('role', 'cashier') === 'cashier' ? 'selected' : '' }}>Cashier / Staff</option>
                    <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Administrator</option>
                    <option value="owner" @selected(old('role') === 'owner')>Store Owner</option>
                </select>
                @error('role')<div class="field-error">{{ $message }}</div>@enderror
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

document.querySelectorAll('.deactivate-button').forEach(function (button) {
    button.addEventListener('click', function () {
        document.getElementById('deactivateUserName').textContent = button.dataset.name;
        document.getElementById('deactivateUserForm').action = button.dataset.action;
        openModal('deactivateUserModal');
    });
});
document.querySelectorAll('.reactivate-button').forEach(function (button) {
    button.addEventListener('click', function () {
        document.getElementById('reactivateUserName').textContent = button.dataset.name;
        document.getElementById('reactivateUserForm').action = button.dataset.action;
        openModal('reactivateUserModal');
    });
});

@if($errors->any())
openModal('addUserModal');
@endif
</script>
@endpush
