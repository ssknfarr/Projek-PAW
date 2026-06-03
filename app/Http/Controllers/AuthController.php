<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Menampilkan halaman login
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return view('auth.login');
    }

    // Memproses login
    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('dashboard');
        }

        return back()
            ->withInput()
            ->with('error', 'Email atau password salah.');
    }

    // Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }


    // Tampilkan halaman register
    public function showRegister()
    {
        if (Auth::check()) return redirect()->route('dashboard');
        return view('auth.register');
    }

    // Proses register
    public function register(Request $request)
    {
        $data = $request->validate([
            'full_name' => 'required|string|max:100',
            'email'     => 'required|email|unique:users,email',
            'password'  => 'required|min:8',
        ], [
            'full_name.required' => 'Nama wajib diisi.',
            'email.email'        => 'Email tidak valid.',
            'email.unique'       => 'Email sudah terdaftar. Silakan login.',
            'password.min'       => 'Password minimal 8 karakter.',
        ]);

        $user = \App\Models\User::create([
            'full_name'     => $data['full_name'],
            'email'         => $data['email'],
            'password_hash' => \Illuminate\Support\Facades\Hash::make($data['password']),
        ]);

        notify_user($user->user_id, 'Selamat datang di EverWear',
            'Akun kamu berhasil dibuat. Selamat menjelajah!', 'info');

        Auth::login($user);
        return redirect()->route('dashboard')
            ->with('flash', ['msg' => 'Akun berhasil dibuat. Selamat datang di EverWear!', 'type' => 'success']);
    }
}