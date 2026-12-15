<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * CheckRole Middleware
 *
 * Restricts route access to one or more named roles.
 * Usage in routes:  ->middleware('role:admin')
 *                   ->middleware('role:admin,director')
 *
 * Super Admin (role_name === 'admin') always passes.
 */
class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  ...$roles  One or more allowed role names (comma-separated in route definition)
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        // Must be authenticated first (belt-and-suspenders – auth middleware should already guard).
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $userRole = Auth::user()?->role?->role_name;

        if (!$userRole || !in_array($userRole, $roles, true)) {
            abort(403, 'អ្នកមិនមានសិទ្ធិចូលដំណើរការទំព័រនេះទេ។ (Access Denied – Insufficient Role)');
        }

        return $next($request);
    }
}
