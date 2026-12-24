<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminAuth
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check whether admin is logged in
        if (!$request->session()->has('admin_logged_in')) {

            return redirect('/admin/login')
                ->with('auth_required', 'Please login to access the admin panel.');
        }
        return $next($request);
    }
}
