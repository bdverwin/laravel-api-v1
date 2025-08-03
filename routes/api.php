<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::middleware(['auth:sanctum'])->group(function(){
    
});

Route::prefix('/v1/auth')->group(base_path('routes/api/auth.route.php'));
