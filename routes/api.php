<?php

use App\Http\Controllers\ProductoController;
use Illuminate\Support\Facades\Route;

// Ruta de prueba
Route::get('/health', function () {
    return response()->json([
        'status' => 'OK',
        'message' => 'API funcionando correctamente',
        'version' => '1.0',
    ]);
});

// Rutas CRUD de productos
Route::apiResource('productos', ProductoController::class);