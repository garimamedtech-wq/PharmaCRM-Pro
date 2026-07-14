<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\DoctorController;
use App\Http\Controllers\Api\HospitalController;
use App\Http\Controllers\Api\ClinicController;
use App\Http\Controllers\Api\PharmacyController;
use App\Http\Controllers\Api\PatientController;
use App\Http\Controllers\Api\AuthController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

// Public routes
Route::post('/auth/login', [AuthController::class, 'login']);
Route::post('/auth/register', [AuthController::class, 'register']);

// Protected routes (require authentication)
Route::middleware('auth:sanctum')->group(function () {
    // Auth routes
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::get('/auth/profile', [AuthController::class, 'profile']);
    Route::put('/auth/profile', [AuthController::class, 'updateProfile']);

    // Doctor routes
    Route::apiResource('doctors', DoctorController::class);

    // Hospital routes
    Route::apiResource('hospitals', HospitalController::class);

    // Clinic routes
    Route::apiResource('clinics', ClinicController::class);

    // Pharmacy routes
    Route::apiResource('pharmacies', PharmacyController::class);

    // Patient routes
    Route::apiResource('patients', PatientController::class);

    // Dashboard routes
    Route::prefix('dashboard')->group(function () {
        Route::get('stats', [DashboardController::class, 'stats']);
        Route::get('charts', [DashboardController::class, 'charts']);
    });

    // Reports routes
    Route::prefix('reports')->group(function () {
        Route::get('dcr', [ReportController::class, 'dcr']);
        Route::get('mtp', [ReportController::class, 'mtp']);
        Route::get('sales', [ReportController::class, 'sales']);
    });
});

// Health check endpoint
Route::get('/health', function () {
    return response()->json([
        'status' => 'ok',
        'message' => 'PharmaCRM API is running',
        'timestamp' => now()
    ]);
});
