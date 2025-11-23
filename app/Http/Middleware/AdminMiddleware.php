<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    public function handle($request, Closure $next)
    {
        // Jika belum login
        if (!Auth::check()) {
            return redirect('/login');
        }

        // Jika sudah login tetapi bukan admin
        if (!Auth::user()->is_admin) {
            return redirect()->route('member.dashboard')->with('error', 'Akses khusus Admin');
        }

        return $next($request);
    }
}
