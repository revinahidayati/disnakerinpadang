<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureLoggedIn
{
    public function handle(Request $request, Closure $next)
    {
        // Kompatibel dengan sesi lama & baru
        $hasUser  = $request->session()->has('user');
        $hasLogin = (bool) $request->session()->get('login', false);

        if (!$hasUser && !$hasLogin) {
            // Simpan intended URL supaya habis login bisa balik
            $request->session()->put('url.intended', $request->fullUrl());
            return redirect()->route('login');
        }
        return $next($request);
    }
}
