<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\ClientController;

// Log when this file is loaded
Log::info('API routes file is being loaded');

// Test route with detailed response
Route::get('test', function() {
    Log::info('API test route was hit');
    return response()->json([
        'message' => 'API route test',
        'time' => now()->toDateTimeString(),
        'request_path' => request()->path(),
        'is_api' => request()->is('api/*'),
    ]);
});

// Catch-all route for API
Route::fallback(function() {
    Log::info('API fallback route was hit');
    return response()->json([
        'message' => 'API route not found',
        'path' => request()->path(),
        'method' => request()->method(),
    ], 404);
});

Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('clients', ClientController::class);
}); 