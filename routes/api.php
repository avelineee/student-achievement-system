
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AchievementController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\StudentController;
use App\Http\Controllers\Api\AdminController;

// Public routes (tanpa token)
Route::post('/register', [AuthController::class, 'register']);
Route::post('/register-admin', [AuthController::class, 'registerAdmin']);
Route::post('/login', [AuthController::class, 'login']);

// Protected routes (wajib token)
Route::middleware('auth:api')->group(function () {

    // Logout
    Route::post('/logout', [AuthController::class, 'logout']);

    // Student dan Admin
    Route::get('/achievements', [AchievementController::class, 'index']);

    // Khusus Student
    Route::middleware('role:STUDENT')->group(function () {
        Route::post('/achievements', [AchievementController::class, 'store']);
    });

    // Khusus Admin
    Route::middleware('role:ADMIN')->group(function () {
        Route::patch('/achievements/{id}/verify', [AchievementController::class, 'verify']);
    });

    Route::get('/achievements/{id}', [AchievementController::class, 'show']);

    // Category: Admin dan Student
Route::get('/categories', [CategoryController::class, 'index']);
Route::get('/categories/{id}', [CategoryController::class, 'show']);

// Khusus Admin
Route::middleware('role:ADMIN')->group(function () {
    Route::post('/categories', [CategoryController::class, 'store']);
    Route::put('/categories/{id}', [CategoryController::class, 'update']);
    Route::patch('/categories/{id}', [CategoryController::class, 'update']);
    Route::delete('/categories/{id}', [CategoryController::class, 'destroy']);
});

    // Student profil 
    Route::middleware('role:STUDENT')->group(function () {
    Route::get('/student/profile', [StudentController::class, 'profile']);
    Route::put('/student/profile', [StudentController::class, 'updateProfile']);
});

// Khusus Admin: Mengelola data siswa
Route::middleware('role:ADMIN')->group(function () {
    Route::get('/admin/students', [AdminController::class, 'students']);
    Route::get('/admin/students/{id}', [AdminController::class, 'studentDetail']);
});

});
