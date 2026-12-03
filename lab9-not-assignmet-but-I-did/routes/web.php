<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Authcontroller;
use App\Http\Controllers\Coursecontroller;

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
    Route::get('/dashboard', [Coursecontroller::class, 'index'])->name('dashboard');
    Route::post('/courses', [Coursecontroller::class, 'store'])->name('courses.store');
    Route::get('/courses/{id}', [Coursecontroller::class, 'show'])->whereNumber('id')->name('courses.show');
    Route::get('/courses/{id}/edit', [Coursecontroller::class, 'edit'])->whereNumber('id')->name('courses.edit');
    Route::put('/courses/{id}', [Coursecontroller::class, 'update'])->whereNumber('id')->name('courses.update');
    Route::delete('/courses/{id}', [Coursecontroller::class, 'destroy'])->whereNumber('id')->name('courses.destroy');
    Route::post('/logout', [Authcontroller::class, 'logout'])->name('logout');
});

