<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CuentaController;

Route::get('cuenta', [CuentaController::class, 'index']);
Route::get('cuenta/{cuenta}', [CuentaController::class, 'show']);
Route::put('cuenta/{cuenta}', [CuentaController::class, 'update']);
