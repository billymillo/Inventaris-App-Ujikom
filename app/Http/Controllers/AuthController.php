<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /**
     * Logic Login
     */
    public function login(Request $request)
    {
        // 1. Validasi input
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ], 
        [
            'email.required' => 'Email tidak boleh kosong.',
            'email.email' => 'Format email salah.',
            'password.required' => 'Password tidak boleh kosong.',
        ]);
        if (Auth::attempt(['email' => $request->email, 'password' => $request->password, 'presence' => 1])) {
            $request->session()->regenerate();
            if (Auth::user()->role === 'admin') {
                return redirect()->intended('/dashboard')->with('success', 'Login berhasil sebagai Admin');
            } else {
                return redirect()->intended('/dashboard')->with('success', 'Login berhasil sebagai Operator');
            }
        }
        return back()->withErrors([
            'loginError' => 'Email atau password salah, atau akun Anda tidak aktif.',
        ])->withInput();
    }

    /**
     * Logic Logout
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'Berhasil keluar sistem.');
    }
}