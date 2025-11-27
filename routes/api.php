<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\RegistroEntradaController;
use App\Http\Controllers\Api\ResumenAsistenciaController;
use App\Http\Controllers\Api\ImportRegistroEntradaController;
use App\Http\Controllers\Api\ExportReporteController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login',    [AuthController::class, 'login']);
Route::post('/asistencia', [RegistroEntradaController::class, 'marcarAsistencia']);
Route::post('/cargar-entradas', [ImportRegistroEntradaController::class, 'importar']);

Route::get('/resumen-locales', [ResumenAsistenciaController::class, 'resumenTodos']);
Route::get('/resumen-local/{codLocal}', [ResumenAsistenciaController::class, 'resumenPorCodigo']);

Route::get('/registros/pendientes',               [RegistroEntradaController::class, 'pendientes']);
Route::get('/registros/pendientes/{localId}',     [RegistroEntradaController::class, 'pendientesPorLocal']);
Route::get('/registros/asistidos',                [RegistroEntradaController::class, 'asistidos']);
Route::get('/registros/asistidos/{localId}',      [RegistroEntradaController::class, 'asistidosPorLocal']);

Route::get('/export/resumen-locales',          [ExportReporteController::class, 'resumenLocalesExcel']);
Route::get('/export/resumen-local/{codLocal}', [ExportReporteController::class, 'resumenLocalExcel']);
Route::get('/export/registros/pendientes',          [ExportReporteController::class, 'pendientesExcel']);
Route::get('/export/registros/pendientes/{localId}', [ExportReporteController::class, 'pendientesPorLocalExcel']);
Route::get('/export/registros/asistidos',           [ExportReporteController::class, 'asistidosExcel']);
Route::get('/export/registros/asistidos/{localId}', [ExportReporteController::class, 'asistidosPorLocalExcel']);


