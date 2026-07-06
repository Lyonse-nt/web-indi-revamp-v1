<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware to ensure the authenticated user has staff or admin privileges.
 *
 * This middleware checks if the current user is authenticated and has either the 'staff' 
 * or 'admin' role. If not, it returns a 403 Forbidden response with an appropriate error message.
 *
 * Usage in routes:
 *
 * Single route:
 *   Route::get('/admin/leads', [LeadController::class, 'index'])
 *       ->middleware(['auth', 'staff']);
 *
 * Route group:
 *   Route::middleware(['auth', 'staff'])->prefix('admin')->group(function () {
 *       Route::resource('leads', LeadController::class);
 *       Route::resource('berita', BeritaController::class);
 *   });
 *
 * @see \App\Models\User::isStaff()
 * @see Requirements 2.2 - Role-based access control for staff users
 */
class EnsureUserIsStaff
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!$request->user() || !$request->user()->isStaff()) {
            abort(403, 'Access denied. Staff privileges required.');
        }

        return $next($request);
    }
}
