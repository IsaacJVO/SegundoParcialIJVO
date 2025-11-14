<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CuentaController;

Route::get('/cuenta', [CuentaController::class, 'index']);
Route::get('/cuenta/{id}', [CuentaController::class, 'show']);
Route::put('/cuenta/{id}', [CuentaController::class, 'update']);
