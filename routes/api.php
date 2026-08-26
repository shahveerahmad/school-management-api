<?php

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Api\AuthController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\Admin\AcademicSessionController;
use App\Http\Controllers\Api\Admin\DepartmentController;
use App\Http\Controllers\Api\Admin\SectionController;
use App\Http\Controllers\Api\Admin\SubjectController;
use App\Http\Controllers\Api\Admin\TeacherController;


Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);


    Route::middleware('admin')->prefix('admin')->group(function () {
        Route::apiResource('academic-sessions', AcademicSessionController::class)->except(['show']);
        Route::apiResource('departments', DepartmentController::class)->except(['show']);
        Route::apiResource('sections', SectionController::class)->except(['show']);
        Route::apiResource('subjects', SubjectController::class)->except(['show']);
        Route::apiResource('teachers', TeacherController::class)->only(['index', 'store']);
    });
});
