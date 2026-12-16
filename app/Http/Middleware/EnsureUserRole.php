<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserRole
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (!auth()->check()) {
            return redirect('/login');
        }

        $user = auth()->user();

        if ($role === 'admin') {
            if (strtolower($user->email) !== 'admin@gmail.com' || $user->role !== 'admin') {
                abort(403, 'សម្រាប់តែ Admin ប៉ុណ្ណោះ។');
            }
        } elseif ($role === 'user') {
            if ($user->role !== 'user') {
                return redirect('/admin/dashboard');
            }
        }

        return $next($request);
    }
}