<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            if (Auth::user()->role === 'admin') {
                return redirect()->intended('/admin/dashboard');
            }
            return redirect()->intended('/dashboard');
        }

        return back()->with('error', 'Email atau password salah!')->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }

    public function handleGoogleCallback(Request $request)
    {
        $idToken = $request->input('id_token');
        
        if (!$idToken) {
            return redirect()->route('login')->with('error', 'Token Google tidak ditemukan.');
        }

        // Decode JWT payload (Firebase ID Token is a JWT)
        // In production, YOU MUST verify the token signature using a library like kreait/firebase-php
        try {
            $parts = explode('.', $idToken);
            if (count($parts) < 2) throw new \Exception('Token tidak valid');
            $payload = json_decode(base64_decode($parts[1]), true);
            
            $email = $payload['email'];
            $name = $payload['name'] ?? 'Google User';
        } catch (\Exception $e) {
            return redirect()->route('login')->with('error', 'Gagal memverifikasi akun Google.');
        }

        $user = \App\Models\User::where('email', $email)->first();

        if (!$user) {
            // Register new user
            $user = \App\Models\User::create([
                'name' => $name,
                'email' => $email,
                'password' => bcrypt(\Illuminate\Support\Str::random(16)), 
                'role' => 'mahasiswa',
            ]);
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->intended('/dashboard');
    }
}
