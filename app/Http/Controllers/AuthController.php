<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * AuthController
 *
 * Controller untuk proses autentikasi.
 * Namespace: App\Http\Controllers (poin i)
 *
 * @package App\Http\Controllers
 */
class AuthController extends BaseController
{
    /**
     * Tampilkan halaman login
     *
     * @return View
     */
    public function showLogin(): View
    {
        return view('auth.login');
    }

    /**
     * Proses login
     * Menerapkan: if-else, validasi, auth attempt (poin d & e)
     *
     * @param  Request            $request
     * @return RedirectResponse
     */
    public function login(Request $request): RedirectResponse
    {
        // Validasi input
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required|min:6',
        ]);

        // Percabangan: cek apakah login berhasil
        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            $user = Auth::user();

            // Cek apakah user aktif
            if (!$user->is_active) {
                Auth::logout();
                return redirect()->back()
                    ->with('error', 'Akun Anda tidak aktif. Hubungi administrator.');
            }

            return redirect()->intended(route('dashboard'))
                ->with('success', "Selamat datang, {$user->name}!");
        }

        // Login gagal
        return redirect()->back()
            ->withInput($request->only('email'))
            ->with('error', 'Email atau password tidak valid.');
    }

    /**
     * Proses logout
     *
     * @param  Request            $request
     * @return RedirectResponse
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Anda telah berhasil logout.');
    }
}
