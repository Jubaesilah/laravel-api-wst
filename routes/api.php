<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

// Routes untuk CRUD Users
Route::apiResource('users', UserController::class);

// Route untuk mendapatkan user yang sedang login (jika menggunakan auth)
// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');
