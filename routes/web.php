<?php

use App\Http\Controllers\exo2\CourseController;
use App\Http\Controllers\ProfileController;

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/acceuil',[CourseController::class, "index"])->name('admin.course.form') ;


Route::get('/admin/course/form' , [CourseController::class, "create"])->name('admin.course.form');

Route::post('/admin/course/createcourse' , [CourseController::class, "store"])->name('createcourse');

Route::get('/admin/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
