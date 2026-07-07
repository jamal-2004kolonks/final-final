<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (!auth()->check()) {
            if (in_array('admin', $roles, true)) {
                return redirect('/admin/login');
            }

            if (in_array('donor', $roles, true)) {
                return redirect('/donor/login');
            }

            return redirect('/login');
        }

        $user = auth()->user();
        $allowedRoles = $roles;

        if (!in_array($user->role, $allowedRoles)) {
            abort(403, 'غير مصرح لك بالوصول.');
        }

        return $next($request);
    }
}
