<?php

use App\Http\Controllers\SoapController;

Route::any('/soap', [SoapController::class, 'servidor']);
