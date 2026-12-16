<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', function () {
    // 1. Jika belum login, langsung tampilkan halaman welcome
    if (!Auth::check()) {
        return view('welcome');
    }

    // 2. Jika sudah login, arahkan sesuai role pengguna
    return match (Auth::user()->role) {
        'peserta' => redirect('/student'),
        'admin'   => redirect('/admin'), // Sesuaikan dengan URL panel admin (misal: /dashboard atau /admin)
        default   => view('welcome'),
    };
});
