<?php

use App\Http\Controllers\Api\V1\CourtController;
use Illuminate\Support\Facades\Route;

// apiResource creates the standard REST routes; only() keeps just the ones we have built.
// GET /api/v1/courts -> CourtController@index
Route::apiResource('courts', CourtController::class)->only(['index']);