<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdminRole
{
    /**
     * Allow only 'admin' role users into the web administration panel.
     * Standard 'user' role accounts are restricted to the Android mobile app.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user || strtolower($user->role ?: 'user') !== 'admin') {
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()
                ->route('login')
                ->with('status', 'Web Admin Panel is restricted to Administrators only. Please sign in to the LITS Mock GPS Pro Android App with your User account.');
        }

        return $next($request);
    }
}
