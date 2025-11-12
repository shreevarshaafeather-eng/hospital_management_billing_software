<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// ----------------------
// Authentication Routes
// ----------------------

// Show login page
Route::get('/login', [AuthController::class, 'showLoginForm'])
    ->name('login')
    ->middleware('guest');

// Handle login form
Route::post('/login', [AuthController::class, 'login'])
    ->middleware('guest');

// Show registration page
Route::get('/register', [AuthController::class, 'showRegisterForm'])
    ->name('register')
    ->middleware('guest');

// Handle registration form
Route::post('/register', [AuthController::class, 'register'])
    ->middleware('guest');

// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout')
    ->middleware('auth');

// ----------------------
// Dashboard (Protected)
// ----------------------
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware('auth');

// Optional: Redirect root (/) to login page
Route::get('/', function () {
    return redirect('/login');
});
