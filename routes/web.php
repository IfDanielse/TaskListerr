<?php

use App\Livewire\LoginForm;
use App\Livewire\SignupForm;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Livewire\Dashboard;

// Public routes
// Route::get('/signup', function () {
//     if (Auth::check()) {
//         return redirect()->route('dashboard');
//     }
//     return app(SignupForm::class); // render your Livewire signup
// })->name('signup');

// Route::get('/', function () {
//     if (Auth::check()) {
//         return redirect()->route('dashboard');
//     }
//     return app(LoginForm::class); // render your Livewire login
// })->name('login');

Route::get('/', LoginForm::class)->name('login');
Route::get('/signup', SignupForm::class)->name('signup');

// Protected routes
Route::middleware(['auth', 'verified'])->group(function () {
    // Route::get('/dashboard', function () {
    //     return view('dashboard');
    // })->name('dashboard');

    Route::get('/dashboard', Dashboard::class)->name('dashboard');

    Route::get('/projects/create', [App\Http\Controllers\ProjectController::class, 'create'])->name('projects.create');
    Route::post('/projects', [App\Http\Controllers\ProjectController::class, 'store'])->name('projects.store');

    // Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    // Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    // Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Keep password reset & email verification from auth.php
require __DIR__.'/auth.php';
