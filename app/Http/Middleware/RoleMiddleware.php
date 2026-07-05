<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, $role)
    {
        // Check if user is logged in using Session
        if (!Session::has('user_id')) {
            return redirect('/login');
        }

        $userType = Session::get('user_type');

        // Check if user has the correct role
        if ($userType !== $role) {
            abort(403, 'Unauthorized access.');
        }

        return $next($request);
    }
}