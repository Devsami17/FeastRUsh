<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;
use App\Models\User;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (Auth::check()) {
            $userRole = Auth::user()->role;

            // Map role names to constants from User model
            $roles = [
                'customer' => User::ROLE_CUSTOMER,
                'admin'    => User::ROLE_ADMIN,
                'pos'      => User::ROLE_POS,
            ];

            // If user has correct role → allow
            if ($userRole === $roles[$role]) {
                return $next($request);
            }
        }

        // If not authorized → redirect home with error
        return redirect('/')->with('error', 'Unauthorized access');
    }
}
