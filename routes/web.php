<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\CourseController as AdminCourseController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Teacher\CourseController as TeacherCourseController;
use App\Http\Controllers\Student\CourseController as StudentCourseController;
use App\Http\Controllers\Student\ProgressController;
use App\Http\Controllers\ProfileController;

// PUBLIC
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/courses', [HomeController::class, 'courses'])->name('courses.index');
Route::get('/courses/{course}', [HomeController::class, 'show'])->name('courses.show');

// DASHBOARD UMUM (dipakai Breeze di navigation.blade.php)
Route::get('/dashboard', function () {
    return redirect()->route('home'); // sementara redirect ke home
})->middleware(['auth', 'verified'])->name('dashboard');

// AUTH BREEZE
require __DIR__.'/auth.php';

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


// ADMIN
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', fn () => view('admin.dashboard'))->name('dashboard');
    Route::resource('users', AdminUserController::class);
    Route::resource('courses', AdminCourseController::class);
    Route::resource('categories', CategoryController::class);
});

// Student (update)
Route::middleware(['auth', 'student'])->prefix('student')->name('student.')->group(function () {
    Route::get('/dashboard', fn() => view('student.dashboard'))->name('dashboard');
    Route::get('/courses', [StudentCourseController::class, 'index'])->name('courses');
    Route::post('/courses/{course}/enroll', [StudentCourseController::class, 'enroll'])->name('courses.enroll');
    Route::get('/courses/{course}', [StudentCourseController::class, 'show'])->name('courses.show');
    
    // TAMBAHAN UNTUK LESSON
    Route::get('/lesson/{content}', [ProgressController::class, 'show'])->name('lesson.show');
    Route::patch('/lesson/{content}/complete', [ProgressController::class, 'update'])->name('progress.update');
});

// Teacher (update - tambah show)
Route::middleware(['auth', 'teacher'])->prefix('teacher')->name('teacher.')->group(function () {
    Route::resource('courses', \App\Http\Controllers\Teacher\CourseController::class);
    Route::resource('contents', \App\Http\Controllers\Teacher\ContentController::class)->except(['index', 'show', 'create', 'store']);
});


