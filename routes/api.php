<?php

use App\Http\Controllers\ApiDocumentosController;
use App\Http\Controllers\AsistenciaController;
use App\Http\Controllers\AusentismoController;
use App\Http\Controllers\CotizacionesController;
use App\Http\Controllers\PreguntaController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::post('user/auth', [UserController::class, 'auth']);
Route::get('/preguntas', [PreguntaController::class, 'index']);
Route::post('/asistencia/save', [AsistenciaController::class, 'save']);
Route::get('/asistencia/get/{empleadoId}', [AsistenciaController::class, 'getAsistenciaEntrada']);
Route::get('/getAsistencias', [AsistenciaController::class, 'getAsistencias'])->name('asistencia.getAsistencias');
Route::post('/ausentismos/store', [AusentismoController::class, 'store']);
$tipos =
    Route::get('/ausentismos/getAll', [AusentismoController::class, 'getAll'])->name('ausentismo.getAll');
Route::get('/ausentismos/list', [AusentismoController::class, 'list'])->name('ausentismo.list');

Route::get('/cotizaciones', [CotizacionesController::class, 'getAll']);
Route::delete('/cotizaciones/delete/{id}', [CotizacionesController::class, 'destroy']);
Route::get('/cotizacion/defaults', [CotizacionesController::class, 'create']);
Route::post('/cotizaciones', [CotizacionesController::class, 'store']);
Route::post('/ruc', [ApiDocumentosController::class, 'getRuc']);
Route::post('/prueba/ruc', [ApiDocumentosController::class, 'getRuc']);
