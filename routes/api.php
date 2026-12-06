<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\LibroController;
use App\Http\Controllers\Api\AuthController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:api')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::apiResource('/libros', LibroController::class);
});

Route::get('/libros', [LibroController::class, 'index']);

Route::post('/libros', [LibroController::class, 'store']);

Route::get('/libros/{id}', [LibroController::class, 'show']);

Route::put('/libros/{id}', [LibroController::class, 'update']);

Route::delete('/libros/{id}', [LibroController::class, 'destroy']);

