<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/hello', function () {
    return response()->json([
        'message' => 'Hello from the API',
    ]);
});

Route::prefix('v1')->group(function () {
    Route::apiResource('products', ProductController::class);
});