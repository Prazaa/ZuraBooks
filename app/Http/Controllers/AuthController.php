<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    /**
     * Menampilkan halaman login Admin.
     */
    public function showLoginForm(): View
    {
        return view('auth.login');
    }

    /**
     * Memproses login Admin.
     */
    public function login(Request $request): RedirectResponse
    {
        // Memvalidasi input email dan password.
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        // Memeriksa kecocokan email dan password.
        if (Auth::attempt($credentials)) {

            // Memperbarui session setelah login berhasil.
            $request->session()->regenerate();

            return redirect()->intended(
                route('admin.dashboard')
            )->with('success', 'Berhasil login ke ZuraBooks.');
        }

        // Mengembalikan pengguna ke halaman login jika gagal.
        return back()->withErrors([
            'email' => 'Email atau password yang dimasukkan tidak sesuai.',
        ])->onlyInput('email');
    }

    /**
     * Mengakhiri sesi login Admin.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        // Menghapus session login.
        $request->session()->invalidate();

        // Membuat ulang token keamanan session.
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')->with(
            'success',
            'Kamu berhasil logout.'
        );
    }
}