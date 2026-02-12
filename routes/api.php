<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PatientController;
use App\Http\Controllers\Api\ConsultationController;
use App\Http\Controllers\Api\AuthController;
/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/patients/create-account', [PatientController::class, 'createAccount']);
});


Route::apiResource('patients', PatientController::class);

Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout']);
// Patients
Route::get('/patients', [PatientController::class, 'index']);
Route::post('/patients', [PatientController::class, 'store']);
Route::get('/patients/{id}', [PatientController::class, 'show']);
Route::get('/scan-qr/{token}', [PatientController::class, 'scanQr']);

// Consultations
Route::post('/consultations', [ConsultationController::class, 'store']);
Route::get('/consultations/{id}', [ConsultationController::class, 'show']);

// Consultations d’un patient
Route::get(
    '/patients/{patientId}/consultations',
    [ConsultationController::class, 'indexByPatient']
);

// Modifier une consultation
Route::put('/consultations/{id}', [ConsultationController::class, 'update']);

// Supprimer une consultation
Route::delete('/consultations/{id}', [ConsultationController::class, 'destroy']);

// Modifier une consultation
Route::patch('/consultations/{id}', [ConsultationController::class, 'update']);


Route::put('/patients/{id}', [PatientController::class, 'update']);

// ✅ SUPPRIMER
Route::delete('/patients/{id}', [PatientController::class, 'destroy']);