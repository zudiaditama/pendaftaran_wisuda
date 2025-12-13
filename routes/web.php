<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BerkasController;
use App\Http\Controllers\PendaftaranController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::post('/login', function () {
    $credentials = request()->only('email', 'password');

    if (Auth::attempt($credentials)) {
        request()->session()->regenerate();
        return redirect()->intended('/dashboard');
    }

    return back()->with('error', 'Email atau password salah!');
})->name('login');

Route::get('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect()->route('login');
});

Route::get('/dashboard', [DashboardController::class, 'dashboard']);
Route::get('/pendaftaran', [DashboardController::class, 'pendaftaran'])->name('pendaftaran.index');
Route::post('/pendaftaran', [PendaftaranController::class, 'store'])->name('pendaftaran.store');
Route::get('/pembayaran', [DashboardController::class, 'pembayaran']);
Route::get('/notifikasi', [DashboardController::class, 'notifikasi']);
Route::get('/pengumuman', [DashboardController::class, 'pengumuman']);

Route::get('/upload-berkas', function() {
    return view('berkas.index');
})->name('berkas.index');
Route::post('/berkas', [BerkasController::class, 'store'])->name('berkas.store');  

Route::get('/kehadiran', function () {
    return view('kehadiran.index', ['title' => 'Kehadiran Wisuda']);
});

Route::get('/syarat', function () {
    return view('syaratdanketentuan.index', ['title' => 'Syarat & Ketentuan']);
});

Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::get('/register', function () {
    return view('auth.register'); 
})->name('register');
