<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\QuestionController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\TeacherAccountController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Student\AttemptController;
use App\Http\Controllers\Teacher\DashboardController as TeacherDashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AttemptController::class, 'entry'])->name('student.entry');
Route::post('/start', [AttemptController::class, 'start'])->middleware('throttle:10,1')->name('student.start');
Route::get('/attempt', [AttemptController::class, 'show'])->name('student.attempt');
Route::get('/attempt/state', [AttemptController::class, 'state'])->name('student.state');
Route::get('/attempt/media/{question}/{index}', [AttemptController::class, 'media'])->whereNumber('question')->whereNumber('index')->name('student.media');
Route::put('/attempt/answer', [AttemptController::class, 'answer'])->middleware('throttle:60,1')->name('student.answer');
Route::post('/attempt/navigate', [AttemptController::class, 'navigate'])->name('student.navigate');
Route::post('/attempt/submit', [AttemptController::class, 'submit'])->name('student.submit');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->middleware('throttle:5,1')->name('login.store');
});
Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->middleware('auth')->name('logout');
Route::middleware('auth')->group(function () {
    Route::get('/password/change', [AuthenticatedSessionController::class, 'editPassword'])->name('password.change');
    Route::put('/password/change', [AuthenticatedSessionController::class, 'updatePassword'])->name('password.update');
});

Route::middleware(['auth', 'password.changed', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', AdminDashboardController::class)->name('dashboard');
    Route::get('/questions', [QuestionController::class, 'index'])->name('questions.index');
    Route::get('/questions/create', [QuestionController::class, 'create'])->name('questions.create');
    Route::post('/questions', [QuestionController::class, 'store'])->name('questions.store');
    Route::get('/questions/{question}/edit', [QuestionController::class, 'edit'])->name('questions.edit');
    Route::put('/questions/{question}', [QuestionController::class, 'update'])->name('questions.update');
    Route::delete('/questions/{question}', [QuestionController::class, 'destroy'])->name('questions.destroy');
    Route::delete('/questions/{question}/media/{media}', [QuestionController::class, 'destroyMedia'])->name('questions.media.destroy');
    Route::get('/settings', [SettingsController::class, 'edit'])->name('settings.edit');
    Route::put('/settings', [SettingsController::class, 'update'])->name('settings.update');
    Route::get('/teachers', [TeacherAccountController::class, 'index'])->name('teachers.index');
    Route::get('/teachers/create', [TeacherAccountController::class, 'create'])->name('teachers.create');
    Route::post('/teachers', [TeacherAccountController::class, 'store'])->name('teachers.store');
    Route::patch('/teachers/{teacher}/status', [TeacherAccountController::class, 'updateStatus'])->name('teachers.status');
});
Route::middleware(['auth', 'password.changed', 'role:teacher,admin'])->prefix('teacher')->name('teacher.')->group(function () {
    Route::get('/', TeacherDashboardController::class)->name('dashboard');
});
