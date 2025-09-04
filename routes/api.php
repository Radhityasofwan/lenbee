<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// API Controllers
use App\Http\Controllers\Api\DashboardController as ApiDashboardController;
use App\Http\Controllers\Api\ProgramController as ApiProgramController;
use App\Http\Controllers\Api\MaterialController as ApiMaterialController;
use App\Http\Controllers\Api\AssignmentController as ApiAssignmentController;
use App\Http\Controllers\Api\ScheduleController as ApiScheduleController;
use App\Http\Controllers\Api\ScoreController as ApiScoreController;
use App\Http\Controllers\Api\CertificateController as ApiCertificateController;

Route::middleware(['auth:sanctum', 'tenant.scope'])->group(function () {

    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    Route::get('/dashboard', [ApiDashboardController::class, 'index']);

    Route::apiResource('programs', ApiProgramController::class)->scoped();
    Route::apiResource('materials', ApiMaterialController::class)->scoped();

    Route::apiResource('assignments', ApiAssignmentController::class)->scoped();
    Route::post('assignments/{assignment}/submit', [ApiAssignmentController::class, 'submit']);

    Route::apiResource('schedules', ApiScheduleController::class)->scoped();

    Route::get('scores', [ApiScoreController::class, 'index']);
    Route::get('certificates', [ApiCertificateController::class, 'index']);
});
