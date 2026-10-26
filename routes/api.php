<?php

use App\Models\Court;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// TEMPORARY: replaced by a controller later. Returns every court so we can see the seeded data.
Route::get('/courts', function () {
    return Court::all();
});