<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class isAdmin
{
    public function handle(Request $request, Closure $next)
    {
        // cek guard 'staff'
        if (!Auth::guard('staff')->check() || Auth::guard('staff')->user()->role !== 'admin') {
            return redirect()->route('admin.login')->with('error', 'Anda harus login sebagai admin!');
        }

        return $next($request);
    }
}
