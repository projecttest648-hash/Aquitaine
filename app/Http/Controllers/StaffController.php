<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class StaffController extends Controller
{
    public function index(Request $request)
    {
        $staff = User::whereIn('role', ['admin', 'cashier'])->where('is_active', true)->orderBy('role')->orderBy('name')->get();
        $archivedStaff = User::where('role', 'cashier')->where('is_active', false)->orderBy('name')->get();
        $activeCount = User::where('role', 'cashier')->where('is_active', true)->count();
        $deactivatedCount = User::where('role', 'cashier')->where('is_active', false)->count();

        return view('staff.index', compact('staff', 'archivedStaff', 'activeCount', 'deactivatedCount'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', 'regex:/^\S+$/'],
            'role' => ['required', 'in:admin,cashier'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        if (User::whereRaw('LOWER(username) = ?', [strtolower($validated['username'])])->exists()) {
            return back()->withErrors(['username' => 'This username is already taken.'])->withInput();
        }

        $user = User::create([
            'name' => $validated['name'],
            'username' => $validated['username'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'is_active' => true,
        ]);

        $accountType = $user->isAdmin() ? 'Admin' : 'Cashier';
        $actor = Auth::user();
        AuditLog::create([
            'user_id' => $actor?->id,
            'name' => $actor?->name ?? 'System',
            'role' => $actor?->role ?? 'system',
            'action' => 'Created staff account',
            'details' => $accountType.' account: '.$user->name.' · Username: '.$user->username,
        ]);

        return redirect()->route('staff.index')->with('success', $accountType.' account created successfully.');
    }

    public function deactivate(User $user)
    {
        abort_unless($user->role === 'cashier', 403);
        $user->update(['is_active' => false]);
        $this->recordStaffStatusChange($user->name, $user->username, 'Deactivated staff account');

        return back()->with('success', 'Staff account deactivated.');
    }

    public function reactivate(User $user)
    {
        abort_unless($user->role === 'cashier', 403);
        $user->update(['is_active' => true]);
        $this->recordStaffStatusChange($user->name, $user->username, 'Reactivated staff account');

        return back()->with('success', 'Staff account reactivated.');
    }

    private function recordStaffStatusChange(string $staffName, string $username, string $action): void
    {
        $actor = Auth::user();
        AuditLog::create([
            'user_id' => $actor?->id,
            'name' => $actor?->name ?? 'System',
            'role' => $actor?->role ?? 'system',
            'action' => $action,
            'details' => 'Staff: '.$staffName.' · Username: '.$username,
        ]);
    }
}
