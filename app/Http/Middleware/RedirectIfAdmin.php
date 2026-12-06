<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Jika sudah login, halaman login tidak perlu ditampilkan lagi.
 */
class RedirectIfAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->session()->has('admin')) {
            return redirect()->route('admin.dashboard');
        }

        return $next($request);
    }
}
