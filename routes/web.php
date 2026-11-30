<?php

use App\Http\Controllers\CourseController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', function () {
        return redirect()->route('courses.index');
    })->name('dashboard');

    Route::resource('courses', CourseController::class);
    Route::resource('students', StudentController::class);
});

require __DIR__.'/auth.php';