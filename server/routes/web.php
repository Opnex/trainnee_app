<?php

use Illuminate\Support\Facades\Route;

// API routes should be handled by api.php
Route::get('/api/{any}', function () {
    return response()->json(['error' => 'API route not found'], 404);
})->where('any', '.*');

// For all other routes, return a simple message
Route::get('/{any}', function () {
    return response()->json([
        'message' => 'Laravel API Server is running',
        'note' => 'Frontend should be accessed at http://localhost:5174',
        'api_docs' => 'API endpoints are available at /api/*',
        'test_api' => 'http://localhost:8000/api/test',
        'training_centers' => 'http://localhost:8000/api/training-centers'
    ]);
})->where('any', '.*');
