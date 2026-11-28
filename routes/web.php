
<?php

use Illuminate\Support\Facades\Route;

// Halaman utama
Route::get('/', function () {
    return view('welcome');
});

// Halaman registrasi
Route::get('/register', function () {
    return view('auth.register');
});
