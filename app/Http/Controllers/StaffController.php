<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class StaffController extends Controller
{

    public function index(Request $request)
    {
        $tab = $request->query('tab', 'active');
        if (! in_array($tab, ['active', 'deactivated'], true)) {
            $tab = 'active';
        }

        $staff = User::where('role', 'cashier')
            ->when($tab === 'active', fn ($q) => $q->where('is_active', true), fn ($q) => $q->where('is_active', false))
            ->orderBy('name')
            ->get();

        $activeCount = User::where('role', 'cashier')->where('is_active', true)->count();
        $deactivatedCount = User::where('role', 'cashier')->where('is_active', false)->count();

        return view('staff.index', compact('staff', 'activeCount', 'deactivatedCount', 'tab'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', 'regex:/^\S+$/'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        if (User::whereRaw('LOWER(username) = ?', [strtolower($validated['username'])])->exists()) {
            return back()->withErrors(['username' => 'This username is already taken.'])->withInput();
        }

        $user = User::create([
            'name' => $validated['name'],
            'username' => $validated['username'],
            'password' => Hash::make($validated['password']),
            'role' => 'cashier',
            'is_active' => true,
        ]);

        return redirect()->route('staff.index')->with('success', 'Staff account created successfully.');
    }

    public function deactivate(User $user)
    {
        abort_unless($user->role === 'cashier', 403);
        $user->update(['is_active' => false]);

        return back()->with('success', 'Staff account deactivated.');
    }

    public function reactivate(User $user)
    {
        abort_unless($user->role === 'cashier', 403);
        $user->update(['is_active' => true]);

        return back()->with('success', 'Staff account reactivated.');
    }
}
