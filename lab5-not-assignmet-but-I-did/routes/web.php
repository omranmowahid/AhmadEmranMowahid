<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Authcontroller;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('guest')->group(function() {
    Route::get('/login', [Authcontroller::class, 'showLogin'])->name('login');
    Route::get('/register', [Authcontroller::class, 'showRegister'])->name('register');
    Route::post('/register', [Authcontroller::class, 'register'])->middleware('throttle:5,1')->name('register.store');
    Route::post('/login', [Authcontroller::class, 'login'])->middleware('throttle:5,1')->name('login.store');
});

Route::middleware('auth')->group(function() {
    Route::get('/dashboard', function() {return view('dashboard');})->name('dashboard');
    Route::post('/logout', [Authcontroller::class, 'logout'])->name('logout');
});
