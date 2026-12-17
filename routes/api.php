<?php

use App\Http\Controllers\Api\ProjectApiController;
use App\Http\Controllers\Api\SkillApiController;
use Illuminate\Support\Facades\Route;

Route::name('api.')->group(function (): void {
    Route::apiResource('projects', ProjectApiController::class);
    Route::apiResource('skills', SkillApiController::class);
});
