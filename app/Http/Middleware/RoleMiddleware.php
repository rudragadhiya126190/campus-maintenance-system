<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        // Admin check: role admin hona chahiye aur email rudragadhiya1811@gmail.com
        if ($role === 'admin') {
            if ($user->role !== 'admin' || strtolower($user->email) !== 'rudragadhiya1811@gmail.com') {
                abort(403, 'Unauthorized access: You do not have administrator permissions.');
            }
        }

        // Student/User check
        if ($role === 'user' && $user->role !== 'user') {
            abort(403, 'Unauthorized access: Invalid role.');
        }

        return $next($request);
    }
}