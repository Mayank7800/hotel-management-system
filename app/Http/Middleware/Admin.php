<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class Admin
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Please login to access this page.');
        }

        // Check if user has admin role (you can modify this logic based on your user roles)
        $user = Auth::user();
        if (!$this->isAdmin($user)) {
            return redirect()->route('dashboard')->with('error', 'Access denied. Admin privileges required.');
        }

        return $next($request);
    }

    /**
     * Check if user has admin privileges
     */
    private function isAdmin($user): bool
    {
        // Modify this logic based on your user role system
        // For now, we'll check if email contains 'admin' or user ID is 1
        return strpos($user->email, 'admin') !== false || $user->id === 1;
    }
}