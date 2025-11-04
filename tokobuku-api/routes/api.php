<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\GenreController;
use App\Http\Controllers\TransactionController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// USER (optional, bisa dihapus)
Route::get('/user', function (Request $request) {
    return $request->user();
});

// AUTH (tetap biar bisa login/register jika nanti perlu)
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout']);

// GENRES
Route::apiResource('genres', GenreController::class);

// AUTHORS
Route::apiResource('authors', AuthorController::class);

// BOOKS
Route::apiResource('books', BookController::class);

// TRANSACTIONS
Route::apiResource('transactions', TransactionController::class);
