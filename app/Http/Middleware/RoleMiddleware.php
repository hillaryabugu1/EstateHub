<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(
        Request $request,
        Closure $next,
        string $role
    ): Response {

        // Check if the user is logged in
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = $request->user();

        // Confirm the account is a valid User
        if (!$user instanceof User) {
            abort(403, 'Unauthorized access.');
        }

        // Check whether the account is active
        if (!$user->isActive()) {
            Auth::logout();

            return redirect()->route('login');
        }

        // Check whether the user has the required role
        if ($user->role !== $role) {
            abort(403, 'You do not have permission to access this page.');
        }

        return $next($request);
    }
}