<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\AuthorCourtsController;
use App\Http\Controllers\Api\V1\AuthorsController;
use App\Http\Controllers\Api\V1\CourtController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\UserController;

// Public routes: no token needed
Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);
});

// Protected routes: the auth:api middleware rejects requests without a valid token (401)
Route::middleware('auth:api')->group(function () {
    Route::prefix('auth')->group(function () {
        Route::post('logout', [AuthController::class, 'logout']);
        Route::get('me', [AuthController::class, 'me']);
        Route::post('refresh', [AuthController::class, 'refresh']);
    });

    // GET /courts (list) and GET /courts/{court} (one court)
    Route::apiResource('courts', CourtController::class)->only(['index', 'show', 'store', 'destroy']);

    // PUT replaces the whole court (our own method name: replace)
    Route::put('courts/{court}', [CourtController::class, 'replace']);

    // PATCH changes only the fields that were sent
    Route::patch('courts/{court}', [CourtController::class, 'update']);

    // Authors are read only: list and show
    Route::apiResource('authors', AuthorsController::class)->only(['index', 'show']);

        // Courts of one author: GET /authors/{author}/courts
    Route::apiResource('authors.courts', AuthorCourtsController::class)
        ->only(['index', 'store', 'destroy'])
        ->scoped(); // the court must belong to the author in the URL (otherwise 404)

    // PUT and PATCH use our own method names, so they are registered by hand
    Route::put('authors/{author}/courts/{court}', [AuthorCourtsController::class, 'replace'])
        ->scopeBindings();
    Route::patch('authors/{author}/courts/{court}', [AuthorCourtsController::class, 'update'])
        ->scopeBindings();

    // Users (management): list, create, show and delete use the resource routes
    Route::apiResource('users', UserController::class)->except(['update']);
    Route::put('users/{user}', [UserController::class, 'replace']);
    Route::patch('users/{user}', [UserController::class, 'update']);
});

