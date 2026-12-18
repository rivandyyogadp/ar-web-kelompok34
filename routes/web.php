<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/hasil', [\App\Http\Controllers\HasilController::class, 'index']);
