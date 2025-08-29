<?php

use Illuminate\Support\Facades\Route;

// Menggunakan middleware 'auth' untuk memeriksa status login
Route::get('/', function () {
  // Jika user sudah login, redirect ke halaman admin
  if (auth()->check()) {
    return redirect('/admin');
  }
  // Jika belum login, redirect ke halaman login
  return redirect('/admin/login');
});

// Add this in your routes/web.php
Route::get('/login', function () {
  return redirect('/admin/login'); // Adjust this as per your Filament setup
})->name('login');