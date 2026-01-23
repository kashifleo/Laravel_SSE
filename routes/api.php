<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/sse/stream', [\App\Http\Controllers\SSEController::class, 'stream']);
Route::get('get-data', [\App\Http\Controllers\SSEController::class, 'getData']);
