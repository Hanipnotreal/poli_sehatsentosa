<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes — Website Poliklinik
|--------------------------------------------------------------------------
| Untuk kebutuhan tugas IMK, route ini hanya mengarah ke tampilan (view).
| Belum ada logika autentikasi/database — fokus murni pada UI.
*/

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::get('/register', function () {
    return view('auth.register');
})->name('register');

// Contoh handler dummy jika form di-submit (opsional, untuk demo)
Route::post('/login', function () {
    return redirect('/')->with('status', 'Login berhasil (demo).');
})->name('login.post');

Route::post('/register', function () {
    return redirect('/login')->with('status', 'Registrasi berhasil (demo).');
})->name('register.post');