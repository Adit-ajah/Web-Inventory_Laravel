<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * RoleMiddleware
 *
 * Middleware untuk pembatasan akses berdasarkan role user.
 * Namespace: App\Http\Middleware (poin i)
 *
 * @package App\Http\Middleware
 */
class RoleMiddleware
{
    /**
     * Handle incoming request
     *
     * Menerapkan: Percabangan if-else untuk cek akses (poin d)
     *
     * @param  Request  $request
     * @param  Closure  $next
     * @param  string   ...$roles Role yang diizinkan
     * @return Response
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        // Cek apakah user sudah login
        if (!auth()->check()) {
            return redirect()->route('login')
                ->with('error', 'Silakan login terlebih dahulu.');
        }

        $user = auth()->user();

        // Cek apakah user aktif
        if (!$user->isActive()) {
            auth()->logout();
            return redirect()->route('login')
                ->with('error', 'Akun Anda tidak aktif. Hubungi administrator.');
        }

        // Cek apakah role user ada dalam daftar role yang diizinkan
        // Menerapkan: Loop foreach (poin d - pengulangan)
        foreach ($roles as $role) {
            if ($user->role === $role) {
                return $next($request);
            }
        }

        // Jika tidak ada role yang cocok, tolak akses
        if ($request->expectsJson()) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki akses ke halaman ini.',
            ], 403);
        }

        return redirect()->route('dashboard')
            ->with('error', 'Anda tidak memiliki hak akses untuk melakukan tindakan ini.');
    }
}
