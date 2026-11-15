<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Portfolio Public API Routes
Route::get('/about', [\App\Http\Controllers\AboutInfoController::class, 'index']);
Route::get('/projects', [\App\Http\Controllers\ProjectController::class, 'index']);
Route::get('/skills', [\App\Http\Controllers\SkillController::class, 'index']);
Route::get('/social-links', [\App\Http\Controllers\SocialLinkController::class, 'index']);

// Contact specific route for frontend submissions
Route::post('/contact', [\App\Http\Controllers\ContactMessageController::class, 'store']);

// Full CRUD for backend admin panel (No auth yet, open for UTS purposes)
Route::apiResource('about-admin', \App\Http\Controllers\AboutInfoController::class)->except(['index', 'destroy']);
Route::apiResource('projects-admin', \App\Http\Controllers\ProjectController::class);
Route::apiResource('skills-admin', \App\Http\Controllers\SkillController::class);
Route::apiResource('social-links-admin', \App\Http\Controllers\SocialLinkController::class);
Route::apiResource('messages-admin', \App\Http\Controllers\ContactMessageController::class)->except(['store']);
