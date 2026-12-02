<?php

namespace App\Http\Middleware;

use App\Services\Audit;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureTenantIsActive
{
    /**
     * Runs on every web request. If the press of the logged-in user is
     * suspended, cancelled, expired or its trial ended, the user is logged out.
     * Platform admins have no tenant and are never blocked here.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && $user->tenant_id) {
            $tenant = $user->tenant;

            if (!$tenant || !$tenant->canAccess()) {
                Audit::log(
                    'auth.blocked',
                    null,
                    'Session ended: printing press account is not active',
                    ['tenant_status' => $tenant->status ?? 'missing'],
                    $user->tenant_id
                );

                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()->route('login')->withErrors([
                    'email' => 'Your printing press account is not active. Please contact support.',
                ]);
            }
        }

        return $next($request);
    }
}