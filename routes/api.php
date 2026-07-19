<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum', 'tenant.scope'])->group(function () {

    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // API controllers (App\Http\Controllers\Api\) not yet built.
    // Uncomment and implement when ready:
    // Route::get('/dashboard', [ApiDashboardController::class, 'index']);
    // Route::apiResource('programs', ApiProgramController::class)->scoped();
    // Route::apiResource('materials', ApiMaterialController::class)->scoped();
    // Route::apiResource('assignments', ApiAssignmentController::class)->scoped();
    // Route::post('assignments/{assignment}/submit', [ApiAssignmentController::class, 'submit']);
    // Route::apiResource('schedules', ApiScheduleController::class)->scoped();
    // Route::get('scores', [ApiScoreController::class, 'index']);
    // Route::get('certificates', [ApiCertificateController::class, 'index']);
});
