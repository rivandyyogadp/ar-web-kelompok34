<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RouletteController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/wheel', [RouletteController::class, 'wheel']);
Route::post('/spin', [RouletteController::class, 'spin']);
