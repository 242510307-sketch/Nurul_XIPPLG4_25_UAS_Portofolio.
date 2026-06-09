<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ContactController;

Route::get('/', function () {
    return redirect('/login');
});

// tampilkan login
Route::get('/login', [LoginController::class, 'index'])->name('login');

// proses login
Route::post('/login', [LoginController::class, 'authenticate'])->name('login.post');

// route contact
Route::post('/contact', [ContactController::class, 'send'])
    ->name('contact.store');

// logout
Route::post('/logout', function () {
    Auth::logout();

    request()->session()->invalidate();
    request()->session()->regenerateToken();

    return redirect('/login');
})->name('logout');

// dashboard sederhana setelah login
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware('auth');