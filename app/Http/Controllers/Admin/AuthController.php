<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Database\Seeders\AdminUserSeeder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check() && Auth::user()?->is_admin) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt([
            'email' => $credentials['email'],
            'password' => $credentials['password'],
            'is_admin' => true,
        ], $request->boolean('remember'))) {
            return back()
                ->withErrors(['email' => 'Invalid administrator credentials.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()->intended(route('admin.dashboard'))
            ->with('status', 'Welcome back to the Web Wing Admin Console.');
    }

    public function demoLogin(Request $request): RedirectResponse
    {
        abort_unless(config('webwing.demo_admin_enabled', true), 403, 'Demo access is disabled.');

        $demoEmail = (string) config('webwing.demo_admin_email', 'demo@webwing.co.uk');
        $admin = User::query()->where('email', $demoEmail)->where('is_admin', true)->first();

        if ($admin === null) {
            (new AdminUserSeeder)->run();
            $admin = User::query()->where('email', $demoEmail)->where('is_admin', true)->firstOrFail();
        }

        Auth::login($admin);
        $request->session()->regenerate();

        return redirect()->route('admin.dashboard')
            ->with('status', 'Signed in with Portfolio Demo Admin access. Feel free to explore inquiries, CRUD, and CSV exports.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')
            ->with('status', 'You have been signed out safely.');
    }
}
