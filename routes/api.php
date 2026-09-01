<?php

use App\Http\Controllers\Api\RegistrationController;
use App\Http\Controllers\LoginController;
use Illuminate\Support\Facades\Route;

Route::middleware('web')->apiResource('register', RegistrationController::class)->only('store');
Route::post('login', [LoginController::class, 'store']);
