<?php

use App\Http\Controllers\Api\CourseClassApiController;
use App\Http\Controllers\Api\GradeSyncApiController;
use App\Http\Controllers\Api\HealthApiController;
use App\Http\Controllers\Api\StudentApiController;
use App\Http\Controllers\Api\StudentKrsApiController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| SIAKAD UKRI REST API Gateway Routes
|--------------------------------------------------------------------------
|
| Base URL: /api/v1/...
| Authentication: Header X-API-KEY or Bearer Token
|
*/

Route::prefix('v1')->group(function () {
    // 1. Healthcheck Gateway (Bisa diakses publik / monitoring)
    Route::get('/health', [HealthApiController::class, 'index']);

    // 2. Protected Endpoints (Memerlukan API Key valid)
    Route::middleware('siakad.api')->group(function () {
        // Master Kelas & Roster Perwalian
        Route::get('/classes', [CourseClassApiController::class, 'index']);
        Route::get('/classes/{classId}/roster', [CourseClassApiController::class, 'roster']);

        // Data Master Mahasiswa (SIAKAD <-> LMS)
        Route::get('/students', [StudentApiController::class, 'index']);
        Route::post('/students/sync', [StudentApiController::class, 'sync']);

        // Data KRS Mahasiswa & Approval Perwalian
        Route::get('/students/{npm}/krs', [StudentKrsApiController::class, 'krs']);
        Route::post('/perwalian/approve', [StudentKrsApiController::class, 'approvePerwalian']);

        // Outbound & Inbound Sync Nilai Perkuliahan dari LMS UKRI
        Route::post('/grades/sync', [GradeSyncApiController::class, 'sync']);
    });
});
