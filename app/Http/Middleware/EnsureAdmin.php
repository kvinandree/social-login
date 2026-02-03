<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureAdmin
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        if (! auth()->check()) {
            return redirect()->route('login');
        }

        if (! auth()->user()->is_admin) {
            return redirect()->route('dashboard')->withErrors(['admin' => 'You are not authorized to access the admin area.']);
        }

        return $next($request);
    }
}
