<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class isStaff
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::guard('staff')->check() || Auth::guard('staff')->user()->role !== 'staff') {
            return redirect()->route('admin.login')->with('error', 'Anda harus login sebagai staff!');
        }

        return $next($request);
    }
}
