<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\RegistroEntradaController;
use App\Http\Controllers\Api\ResumenAsistenciaController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login',    [AuthController::class, 'login']);
Route::post('/asistencia', [RegistroEntradaController::class, 'marcarAsistencia']);

Route::get('/resumen-locales', [ResumenAsistenciaController::class, 'resumenTodos']);
Route::get('/resumen-local/{codLocal}', [ResumenAsistenciaController::class, 'resumenPorCodigo']);

Route::get('/registros/pendientes',               [RegistroEntradaController::class, 'pendientes']);
Route::get('/registros/pendientes/{localId}',     [RegistroEntradaController::class, 'pendientesPorLocal']);
Route::get('/registros/asistidos',                [RegistroEntradaController::class, 'asistidos']);
Route::get('/registros/asistidos/{localId}',      [RegistroEntradaController::class, 'asistidosPorLocal']);

