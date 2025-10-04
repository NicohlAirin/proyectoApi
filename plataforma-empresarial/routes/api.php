<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmpleadoController;
use App\Http\Controllers\AuthController;

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// ✅ Rutas CRUD Empleados
Route::get('/empleados', [EmpleadoController::class, 'index']);       // Listar todos
Route::post('/empleados', [EmpleadoController::class, 'store']);      // Crear nuevo
Route::get('/empleados/{id}', [EmpleadoController::class, 'show']);   // Ver uno
Route::put('/empleados/{id}', [EmpleadoController::class, 'update']); // Actualizar
Route::delete('/empleados/{id}', [EmpleadoController::class, 'destroy']); // Eliminar

// ✅ Rutas Usuarios inicio sesion
Route::post('/login', [AuthController::class, 'login']);

// Ruta de prueba para verificar que la API responde
Route::get('/prueba', function () {
    return response()->json(['mensaje' => 'API funcionando 👌']);
});
