<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\GenreController;
use App\Http\Controllers\SaleController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
| Semua route API diarahkan ke sini.
| Aturan baru:
| - Create, Update, dan Show hanya untuk customer yang sudah autentikasi.
| - Read All (index) dan Destroy hanya untuk admin.
|--------------------------------------------------------------------------
*/

// 🔐 Autentikasi
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// ==============================
// 📚 AUTHORS
// ==============================

// 👉 Read All (Index) — hanya admin
Route::middleware(['auth:sanctum', 'isAdmin'])->get('/authors', [AuthorController::class, 'index']);

// 👉 Destroy — hanya admin
Route::middleware(['auth:sanctum', 'isAdmin'])->delete('/authors/{id}', [AuthorController::class, 'destroy']);

// 👉 Create, Update, Show — hanya customer login
Route::middleware(['auth:sanctum', 'isCustomer'])->group(function () {
    Route::post('/authors', [AuthorController::class, 'store']);
    Route::put('/authors/{id}', [AuthorController::class, 'update']);
    Route::get('/authors/{id}', [AuthorController::class, 'show']);
});

// ==============================
// 🎭 GENRES
// ==============================

// 👉 Read All (Index) — admin only
Route::middleware(['auth:sanctum', 'isAdmin'])->get('/genres', [GenreController::class, 'index']);

// 👉 Destroy — admin only
Route::middleware(['auth:sanctum', 'isAdmin'])->delete('/genres/{id}', [GenreController::class, 'destroy']);

// 👉 Create, Update, Show — customer only
Route::middleware(['auth:sanctum', 'isCustomer'])->group(function () {
    Route::post('/genres', [GenreController::class, 'store']);
    Route::put('/genres/{id}', [GenreController::class, 'update']);
    Route::get('/genres/{id}', [GenreController::class, 'show']);
});

// ==============================
// 📘 BOOKS (API Resource)
// ==============================

// 👉 Read All (index) — admin
Route::middleware(['auth:sanctum', 'isAdmin'])->get('/books', [BookController::class, 'index']);

// 👉 Destroy — admin
Route::middleware(['auth:sanctum', 'isAdmin'])->delete('/books/{book}', [BookController::class, 'destroy']);

// 👉 Create, Update, Show — customer
Route::middleware(['auth:sanctum', 'isCustomer'])->group(function () {
    Route::post('/books', [BookController::class, 'store']);
    Route::put('/books/{book}', [BookController::class, 'update']);
    Route::get('/books/{book}', [BookController::class, 'show']);
});

// ==============================
// 💰 SALES
// ==============================

// 👉 Read All — admin
Route::middleware(['auth:sanctum', 'isAdmin'])->get('/sales', [SaleController::class, 'index']);

// 👉 Destroy — admin
Route::middleware(['auth:sanctum', 'isAdmin'])->delete('/sales/{sale}', [SaleController::class, 'destroy']);

// 👉 Create, Update, Show — customer
Route::middleware(['auth:sanctum', 'isCustomer'])->group(function () {
    Route::post('/sales', [SaleController::class, 'store']);
    Route::put('/sales/{sale}', [SaleController::class, 'update']);
    Route::get('/sales/{sale}', [SaleController::class, 'show']);
});

?>