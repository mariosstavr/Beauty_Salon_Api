<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\SpecialistController;
use App\Http\Controllers\AuthController;

// Public routes (no auth required)
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Protected routes (require auth)
Route::middleware('auth:sanctum')->group(function () {
    // Logout
    Route::post('/logout', [AuthController::class, 'logout']);

    // Specialists & Services
    Route::get('/specialists', [SpecialistController::class, 'index']);
    Route::get('/services', [ServiceController::class, 'index']);

    // Appointments
    Route::get('/specialists', [SpecialistController::class, 'index']);
    Route::get('/services', [ServiceController::class, 'index']);
    Route::get('/slots', [AppointmentController::class, 'listSlots']);
    Route::post('/book', [AppointmentController::class, 'bookAppointment']);
    Route::delete('/cancel/{id}', [AppointmentController::class, 'cancelAppointment']);
});
