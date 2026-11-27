<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class AutoLoginAdmin
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        if ($request->isSecure() || $request->header('x-forwarded-proto') === 'https' || !in_array($request->getHost(), ['localhost', '127.0.0.1'])) {
            \Illuminate\Support\Facades\URL::forceScheme('https');
        }

        // Jangan auto-login jika sedang di halaman login/logout atau jika pengguna sengaja klik logout
        if ($request->is('login', 'logout') || $request->session()->get('manual_logout') || $request->has('manual')) {
            return $next($request);
        }

        if (!Auth::check()) {
            $user = User::where('role', 'admin')->first() ?? User::first();
            if ($user) {
                Auth::login($user);
            }
        }

        return $next($request);
    }
}

