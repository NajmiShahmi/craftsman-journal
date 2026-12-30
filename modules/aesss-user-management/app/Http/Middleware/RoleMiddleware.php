<?php

namespace App\Http\Middleware;

use App\Support\Role;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Role-Based Access Control (DC-02, NFR-S06).
 * Used in routes/web.php like:  ->middleware(RoleMiddleware::class . ':staff')
 */
class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ?string $role = null)
    {
        if (! Auth::check()) {
            return redirect()->route('login');
        }

        // An account that was deactivated by staff is logged out straight away.
        if (! Auth::user()->isActive()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return redirect()->route('login')->with('error', 'Your account is inactive. Please contact the NGO staff.');
        }

        $current = Role::current();
        if ($current === null) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return redirect()->route('login')->with('error', 'This account has no available profile.');
        }

        if ($role !== null && $current !== $role) {
            return redirect()->route('dashboard')->with('error', 'You do not have permission to open that page.');
        }

        return $next($request);
    }
}
