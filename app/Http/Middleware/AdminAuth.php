<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware manual: melindungi halaman admin.
 * Pengguna dianggap login jika di Session terdapat data 'admin'
 * (diset oleh AuthController@login setelah Hash::check berhasil).
 */
class AdminAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        $sessionAdmin = $request->session()->get('admin');

        $user = $sessionAdmin ? User::find($sessionAdmin['id'] ?? 0) : null;

        if (! $user) {
            $request->session()->forget('admin');

            return redirect()
                ->route('admin.login')
                ->with('error', 'Silakan login terlebih dahulu.');
        }

        // Bagikan data admin ke semua view
        View::share('admin', $user);

        return $next($request);
    }
}
