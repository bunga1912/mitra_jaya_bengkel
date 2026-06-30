<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckRole
{
    public function handle(Request $request, Closure $next, $role)
    {
        if (!session('user') || session('user')['role'] !== $role) {
            return redirect()->route('login')->with('error', 'Akses ditolak.');
        }
        return $next($request);
    }
}