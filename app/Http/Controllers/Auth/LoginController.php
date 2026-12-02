<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\Audit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Too many wrong passwords: wait a minute
        $throttleKey = Str::lower($request->email) . '|' . $request->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            return back()->withErrors([
                'email' => "Too many login attempts. Try again in {$seconds} seconds.",
            ])->onlyInput('email');
        }

        $user = User::where('email', $request->email)->first();

        // Suspended user
        if ($user && !$user->isActive()) {
            Audit::log('auth.blocked', null, 'Login blocked: user account suspended', ['email' => $request->email], $user->tenant_id);

            return back()->withErrors([
                'email' => 'Your account is suspended.',
            ])->onlyInput('email');
        }

        // Suspended, cancelled or expired printing press
        if ($user && $user->tenant_id) {
            $tenant = $user->tenant;

            if (!$tenant || !$tenant->canAccess()) {
                Audit::log(
                    'auth.blocked',
                    null,
                    'Login blocked: printing press account is not active',
                    ['email' => $request->email, 'tenant_status' => $tenant->status ?? 'missing'],
                    $user->tenant_id
                );

                return back()->withErrors([
                    'email' => 'Your printing press account is not active. Please contact support.',
                ])->onlyInput('email');
            }
        }

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            RateLimiter::clear($throttleKey);
            $request->session()->regenerate();

            Audit::log('auth.login', Auth::user(), 'User logged in');

            return redirect()->intended('/dashboard');
        }

        RateLimiter::hit($throttleKey, 60);

        Audit::log('auth.login_failed', null, 'Failed login attempt', ['email' => $request->email], $user?->tenant_id);

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}