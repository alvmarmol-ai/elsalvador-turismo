<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DestinoController;

// Ruta principal: muestra todos los lugares
Route::get('/', [DestinoController::class, 'index']);

// Ruta de detalle: muestra un lugar específico
Route::get('/destinos/{id}', [DestinoController::class, 'show']);