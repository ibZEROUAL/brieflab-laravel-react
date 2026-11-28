<?php

use App\Http\Controllers\AskController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BriefController;
use App\Http\Controllers\BriefGenerationController;
use App\Http\Controllers\CompetenceController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\DocumentIndexController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Routes publiques
|--------------------------------------------------------------------------
*/

Route::get('/health', fn () => ['status' => 'ok'])->name('health');

Route::prefix('auth')->name('auth.')->group(function () {
    Route::post('/register', [AuthController::class, 'register'])->name('register');
    Route::post('/login', [AuthController::class, 'login'])->name('login');
});

/*
|--------------------------------------------------------------------------
| Routes protégées (token Bearer Sanctum)
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/auth/me', [AuthController::class, 'me'])->name('auth.me');
    Route::post('/auth/logout', [AuthController::class, 'logout'])->name('auth.logout');

    Route::get('/competences', [CompetenceController::class, 'index'])->name('competences.index');

    Route::apiResource('documents', DocumentController::class);
    Route::post('/documents/{document}/index', DocumentIndexController::class)->name('documents.index-content');

    Route::post('/briefs/generate', BriefGenerationController::class)->name('briefs.generate');
    Route::patch('/briefs/{brief}/validate', [BriefController::class, 'markAsValidated'])->name('briefs.validate');
    Route::apiResource('briefs', BriefController::class);

    Route::post('/ask', AskController::class)->name('ask');
});
