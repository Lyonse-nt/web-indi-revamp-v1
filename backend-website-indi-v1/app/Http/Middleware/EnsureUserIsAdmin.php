<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware to ensure the authenticated user has admin privileges.
 *
 * This middleware checks if the current user is authenticated and has the 'admin' role.
 * If not, it returns a 403 Forbidden response with an appropriate error message.
 *
 * Usage in routes:
 *
 * Single route:
 *   Route::get('/admin/dashboard', [DashboardController::class, 'index'])
 *       ->middleware(['auth', 'admin']);
 *
 * Route group:
 *   Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
 *       Route::resource('staff', StaffController::class);
 *       Route::resource('leads', LeadController::class);
 *   });
 *
 * @see \App\Models\User::isAdmin()
 * @see Requirements 2.2, 2.4 - Role-based access control and unauthorized access handling
 */
class EnsureUserIsAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!$request->user() || !$request->user()->isAdmin()) {
            abort(403, 'Access denied. Admin privileges required.');
        }

        return $next($request);
    }
}
