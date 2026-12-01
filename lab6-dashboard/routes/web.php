<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Authcontroller;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('guest')->group(function() {
    Route::view('/register', 'auth.register')->name('register');
    Route::view('/login', 'auth.login')->name('login');

    Route::post('login', [Authcontroller::class, 'login'])->middleware('throttle:5,1')->name('login.store');
    Route::post('register', [Authcontroller::class, 'register'])->middleware('throttle:5,1')->name('register.store');

});


Route::middleware('auth')->group(function() {
    Route::get('/dashboard', function() {
        return view('dashboard');
    })->name('dashboard');

    Route::post('/logout', [Authcontroller::class, 'logout'])->name('logout');
});

