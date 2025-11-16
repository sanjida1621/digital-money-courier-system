<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('api')->group(function () {
    Route::post('/login', [AuthController::class, 'login']);
});
