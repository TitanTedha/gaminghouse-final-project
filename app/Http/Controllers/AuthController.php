<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    // Menampilkan halaman login
    public function showLogin(): View
    {
        return view('auth.login');
    }

    // Proses autentikasi login
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            return $this->redirectByRole(Auth::user()->role);
        }

        return back()->withErrors([
            'email' => 'Email atau password yang Anda masukkan salah.',
        ])->onlyInput('email');
    }

    // Menampilkan halaman registrasi (khusus pendaftaran User baru)
    public function showRegister(): View
    {
        return view('auth.register');
    }

    // Proses registrasi akun User baru
    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'phone' => ['nullable', 'string', 'max:20'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'password' => Hash::make($validated['password']),
            'role' => 'user', // Pendaftaran publik otomatis sebagai 'user'
        ]);

        Auth::login($user);

        return redirect()->route('user.bookings.index')
                         ->with('success', 'Registrasi berhasil! Selamat datang di Gaming House.');
    }

    // Proses logout
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
                         ->with('success', 'Anda telah berhasil keluar.');
    }

    // Helper pengalihan halaman berdasarkan role
    private function redirectByRole(string $role): RedirectResponse
    {
        return match ($role) {
            'superadmin' => redirect()->intended(route('superadmin.users.index')),
            'admin'      => redirect()->intended(route('admin.bookings.index')),
            default      => redirect()->intended(route('user.bookings.index')),
        };
    }
}