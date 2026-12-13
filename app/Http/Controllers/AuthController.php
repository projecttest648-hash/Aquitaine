<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        $lowStock = Product::active()
            ->with('category')
            ->whereColumn('stock', '<=', 'reorder_point')
            ->orderBy('stock')
            ->get();

        $expiringSoon = Product::active()
            ->with('category')
            ->whereNotNull('expires_at')
            ->where('expires_at', '<=', today()->addDays(3)->endOfDay())
            ->orderBy('expires_at')
            ->get();

        return view('auth.login', compact('lowStock', 'expiringSoon'));
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $remember = $request->boolean('remember');

        if (Auth::attempt(['username' => $credentials['username'], 'password' => $credentials['password'], 'is_active' => true], $remember)) {
            $request->session()->regenerate();
            $user = Auth::user();
            AuditLog::create([
                'user_id' => $user->id,
                'name' => $user->name,
                'role' => $user->role,
                'action' => 'Signed in',
                'details' => 'User signed in successfully.',
            ]);

            return redirect()->intended('/dashboard');
        }

        AuditLog::create([
            'name' => $credentials['username'],
            'role' => 'guest',
            'action' => 'Failed sign-in attempt',
            'details' => 'Unsuccessful sign-in attempt for username: '.$credentials['username'],
        ]);

        return back()->withErrors(['username' => 'Invalid username or password.'])->onlyInput('username');
    }

    public function logout(Request $request)
    {
        $user = Auth::user();
        if ($user) {
            AuditLog::create([
                'user_id' => $user->id,
                'name' => $user->name,
                'role' => $user->role,
                'action' => 'Signed out',
                'details' => 'User signed out.',
            ]);
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
