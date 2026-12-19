<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;

class AuthController extends Controller
{
    // Menampilkan halaman login
    public function showLogin()
    {
        return view('auth.login');
    }

    // Memproses login semua pengguna
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Hanya akun yang aktif yang boleh login
        $credentials['status'] = true;

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $user = Auth::user();

            // Admin masuk ke Dashboard Admin
            if ($user->role === 'admin') {
                return redirect()->route('admin.dashboard');
            }

            // Pelanggan masuk ke Dashboard Pelanggan
            if ($user->role === 'pelanggan') {
                return redirect()->route('dashboard');
            }

            // Staff Gudang masuk ke Dashboard Staff Gudang
            if ($user->role === 'staff_gudang') {
                if (Route::has('staff.dashboard')) {
                    return redirect()->route('staff.dashboard');
                }
            }

            // Owner masuk ke Dashboard Owner
            if ($user->role === 'owner') {
                if (Route::has('owner.dashboard')) {
                    return redirect()->route('owner.dashboard');
                }
            }

            // Logout jika role belum memiliki dashboard
            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors([
                'email' => 'Dashboard untuk akun ini belum tersedia.',
            ]);
        }

        return back()->withErrors([
            'email' => 'Email atau password salah, atau akun sudah dinonaktifkan.',
        ])->onlyInput('email');
    }

    // Menampilkan halaman registrasi
    public function showRegister()
    {
        return view('auth.register');
    }

    // Memproses registrasi pelanggan
    public function register(Request $request)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'no_telepon' => ['nullable', 'string', 'max:20'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::create([
            'nama' => $validated['nama'],
            'no_telepon' => $validated['no_telepon'] ?? null,
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'pelanggan',
            'status' => true,
        ]);

        Auth::login($user);

        $request->session()->regenerate();

        return redirect()->route('dashboard');
    }

    // Memproses logout
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
