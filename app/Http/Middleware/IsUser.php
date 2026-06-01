<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class IsUser
{
    public function handle(Request $request, Closure $next): Response
    {
        // Cek hanya di guard 'web'
        if (!Auth::guard('web')->check()) {
            return redirect()->route('login')->with('error', 'Akses ditolak. Silakan login sebagai Pelanggan.');
        }

        return $next($request);
    }
}