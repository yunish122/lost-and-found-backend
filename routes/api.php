<?php

use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegistrationController;
use Illuminate\Support\Facades\Route;

Route::middleware('web')->group(function () {
    Route::post('/register', [RegistrationController::class, 'store'])->name('register');
    Route::post('/login', [LoginController::class, 'login'])->name('login');
    Route::middleware('auth:sanctum')->get('/me', [LoginController::class, 'me'])->name('me');
});
