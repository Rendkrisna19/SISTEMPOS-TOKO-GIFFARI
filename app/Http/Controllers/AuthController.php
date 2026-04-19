<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        $setting = Setting::first();
        return view('auth.login', compact('setting'));
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // 1. Cek apakah email terdaftar di database
        $user = User::where('email', $request->email)->first();

        if (!$user) {
            // Jika email tidak ada
            return back()->withErrors([
                'email' => 'Alamat email tidak terdaftar di sistem.',
            ])->onlyInput('email');
        }

        // 2. Cek apakah password cocok dengan email tersebut
        if (!Hash::check($request->password, $user->password)) {
            // Jika password salah
            return back()->withErrors([
                'password' => 'Kata sandi yang Anda masukkan salah.',
            ])->onlyInput('email');
        }

        // 3. Jika email dan password benar, lakukan login
        Auth::login($user);
        $request->session()->regenerate();

        if ($user->role === 'admin') {
            return redirect()->intended('/admin/dashboard');
        }
        
        return redirect()->intended('/admin/kasir');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}