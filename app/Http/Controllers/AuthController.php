<?php

namespace App\Http\Controllers;

use App\Helpers\LogHelper;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;


class AuthController extends Controller
{
    // 1. Tampilkan Form Register
    public function showRegisterForm()
    {
        return view('auth.register');
    }
    // 2. Proses Registrasi User
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:staff,admin',
        ]);
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);
        return redirect()->route('login')->with('success', 'Registrasi berhasil! Silakan login.');
    }
    // 3. Tampilkan Form Login
    public function showLoginForm()
    {
        return view('auth.login');
    }
    // 4. Proses Otentikasi Login
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials, $request->remember)) {
            $request->session()->regenerate();

            LogHelper::record('Login user berhasil!');

            return redirect()->route('dashboard');
        }

        // Catat percobaan login gagal
        LogHelper::record(
            'Percobaan Login Gagal Email: ' . $request->email
        );

        return back()
            ->withErrors([
                'email' => 'Email atau password yang Anda masukkan salah.',
            ])
            ->onlyInput('email');
    }
    // 5. Proses Logout
    public function logout(Request $request)
    {
        // Catat logout sebelum session dihancurkan
        LogHelper::record('User Logout Dari Aplikasi');

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('success', 'Anda telah berhasil logout.');
    }
}

