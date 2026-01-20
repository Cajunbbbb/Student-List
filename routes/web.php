<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController; // <--- The line goes HERE

Route::get('/', function () {
    return view('welcome');
});

// This is the route for your student page
Route::get('/students', [StudentController::class, 'index']);

// Home page route
Route::get('/', function () {
    return view('home');
})->name('home');

// Student routes using StudentController
Route::get('/students', [StudentController::class, 'index'])->name('students.index');
Route::get('/students/create', [StudentController::class, 'create'])->name('students.create');
Route::post('/students', [StudentController::class, 'store'])->name('students.store');
Route::get('/students/{id}', [StudentController::class, 'show'])->name('students.show');
Route::get('/students/{id}/edit', [StudentController::class, 'edit'])->name('students.edit');
Route::put('/students/{id}', [StudentController::class, 'update'])->name('students.update');

