<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\GenreController;
use App\Http\Controllers\AuthController;

// -------------------------------------------------
// 🔐 Auth Routes
// -------------------------------------------------
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');

// =====================================================================
// 📚 Author Routes
//
// - Read All  -> hanya admin
// - Destroy   -> hanya admin
// - Create, Update, Show -> hanya customer yang sudah login
// =====================================================================

// ---- Customer-only (auth required) ----
Route::middleware(['auth:sanctum', 'customer'])->group(function () {
    Route::post('/authors', [AuthorController::class, 'store']);       // Create
    Route::put('/authors/{id}', [AuthorController::class, 'update']);  // Update
    Route::get('/authors/{id}', [AuthorController::class, 'show']);    // Show
});

// ---- Admin-only ----
Route::middleware(['auth:sanctum', 'admin'])->group(function () {
    Route::get('/authors', [AuthorController::class, 'index']);        // Read All
    Route::delete('/authors/{id}', [AuthorController::class, 'destroy']); // Destroy
});

// =====================================================================
// 🎭 Genre Routes
//
// - Read All  -> admin
// - Destroy   -> admin
// - Create, Update, Show -> customer authenticated
// =====================================================================

// ---- Customer-only ----
Route::middleware(['auth:sanctum', 'customer'])->group(function () {
    Route::post('/genres', [GenreController::class, 'store']);         // Create
    Route::put('/genres/{id}', [GenreController::class, 'update']);    // Update
    Route::get('/genres/{id}', [GenreController::class, 'show']);      // Show
});

// ---- Admin-only ----
Route::middleware(['auth:sanctum', 'admin'])->group(function () {
    Route::get('/genres', [GenreController::class, 'index']);          // Read All
    Route::delete('/genres/{id}', [GenreController::class, 'destroy']); // Destroy
});