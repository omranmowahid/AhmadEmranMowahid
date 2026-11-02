<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\CourseController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');


Route::middleware('guest')->group(function () {
    Route::view('/register', 'auth.register')->name('register');
    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.store');

    Route::view('/login', 'auth.login')->name('login');
    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [BookController::class, 'index'])
        ->name('dashboard');

    Route::post('/books', [BookController::class, 'store'])
        ->name('books.store');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    //  register a course
    Route::post('/courses', [CourseController::class, 'store'])->name('courses.store');

    // display a course
    Route::get('/courses/{course}', [CourseController::class, 'show'])->name('courses.show');

    // edit a course
    Route::get('/courses/{course}/edit', [CourseController::class, 'edit'])->name('courses.edit');
    
    // delete a course
    Route::delete('/courses/{course}', [CourseController::class, 'destroy'])->name('courses.destroy');

    // save change of a course
    Route::put('/courses/{course}', [Coursecontroller::class, 'update'])->name('courses.update');
});

