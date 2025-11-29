<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HealthCheckController;
use App\Http\Controllers\Api\PeopleController;

// Health check endpoint
Route::get('/ping', [HealthCheckController::class, 'ping']);

// People API Endpoints (no authentication required as per user's request)
Route::get('/people/recommended', [PeopleController::class, 'recommended']);
Route::post('/people/{id}/like', [PeopleController::class, 'like']);
Route::post('/people/{id}/dislike', [PeopleController::class, 'dislike']);
Route::get('/people/liked', [PeopleController::class, 'liked']);
