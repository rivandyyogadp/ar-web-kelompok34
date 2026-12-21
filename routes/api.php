<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RouletteController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::view('/', 'roulette-home');
Route::get('/wheel', [RouletteController::class, 'wheel']);
Route::post('/sessions', [RouletteController::class, 'createSession']);
Route::get('/sessions/{sessionId}', [RouletteController::class, 'showSession']);
Route::put('/sessions/{sessionId}', [RouletteController::class, 'updateSession']);
Route::delete('/sessions/{sessionId}', [RouletteController::class, 'deleteSession']);
Route::post('/sessions/{sessionId}/spin', [RouletteController::class, 'spin']);
Route::post('/feedback', [\App\Http\Controllers\FeedbackController::class, 'store']);
Route::get('/feedback', [\App\Http\Controllers\FeedbackController::class, 'index']);

// City DNA Scan
Route::get('/city', [\App\Http\Controllers\CityController::class, 'index']);
Route::post('/city', [\App\Http\Controllers\CityController::class, 'store']);
