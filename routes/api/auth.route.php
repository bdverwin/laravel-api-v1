<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;

//public api
Route::group(function(){
    Route::post('/login', [AuthController::class, 'store'])->name('auth.store');
    Route::post('/register', [AuthController::class, 'register'])->name('auth.register');
});

//Authenticated
Route::middleware('auth:sanctum')->group(function(){
    Route::post('/logout', [AuthController::class, 'logout']);
});