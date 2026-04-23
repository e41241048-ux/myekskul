<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthTokenController;

Route::prefix('auth')->group(function () {
    Route::post('/token', [AuthTokenController::class, 'store'])
        ->middleware('throttle:api-auth');
    Route::post('/refresh', [AuthTokenController::class, 'refresh'])
        ->middleware('auth:sanctum');
    Route::post('/logout', [AuthTokenController::class, 'destroy'])
        ->middleware('auth:sanctum');
});

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::middleware(['auth:sanctum', 'ability:role:admin'])->get('/admin/ping', function () {
    return response()->json(['ok' => true]);
});
