<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ControlAccesoController;

Route::get('/verificar/{dniExterno}', [ControlAccesoController::class, 'verificarAcceso']);
