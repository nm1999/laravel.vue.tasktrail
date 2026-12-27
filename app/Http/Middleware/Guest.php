<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class Guest
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            $role = Auth::user()->roleName();

            return redirect(
                $role === 'super_admin'
                    ? '/super-admin/dashboard'
                    : ($role === 'admin' ? '/admin/dashboard' : '/employee/dashboard')
            );
        }

        return $next($request);
    }
}