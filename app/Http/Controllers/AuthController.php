<?php

namespace App\Http\Controllers;

use App\Services\AuthService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function __construct(private AuthService $auth)
    {
    }

    public function showLogin(): View|RedirectResponse
    {
        if ($this->auth->check()) {
            return $this->redirectByRole($this->auth->role());
        }

        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_pengguna' => ['required', 'string'],
            'kata_sandi' => ['required', 'string'],
        ]);

        if (! $this->auth->attemptLogin($validated['nama_pengguna'], $validated['kata_sandi'])) {
            return back()->withErrors(['nama_pengguna' => 'Username atau kata sandi tidak sesuai.'])->withInput();
        }

        $request->session()->regenerate();

        return $this->redirectByRole($this->auth->role());
    }

    public function showRegister(): View|RedirectResponse
    {
        if ($this->auth->check()) {
            return $this->redirectByRole($this->auth->role());
        }

        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_lengkap' => ['required', 'string', 'min:3', 'max:100'],
            'nama_pengguna' => ['required', 'regex:/^[a-zA-Z0-9_]{4,20}$/', 'unique:pengadopsi,nama_pengguna', 'unique:pengguna,nama_pengguna'],
            'email' => ['required', 'email', 'max:100', 'unique:pengadopsi,email'],
            'no_hp' => ['required', 'regex:/^[0-9]{10,15}$/'],
            'alamat' => ['required', 'string', 'min:5'],
            'kata_sandi' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $this->auth->registerAdopter($validated);

        return redirect()->route('login')->with('success', 'Registrasi berhasil. Silakan login untuk melengkapi verifikasi KTP.');
    }

    public function logout(): RedirectResponse
    {
        $this->auth->logout();

        return redirect()->route('home')->with('success', 'Anda telah keluar dari sistem.');
    }

    private function redirectByRole(?string $role): RedirectResponse
    {
        return match ($role) {
            'SuperAdmin' => redirect()->route('dashboard.superadmin'),
            'Koordinator' => redirect()->route('dashboard.koordinator'),
            'Perawat Hewan' => redirect()->route('dashboard.perawat'),
            default => redirect()->route('dashboard.pengadopsi'),
        };
    }
}
