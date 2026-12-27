<?php

use App\Http\Controllers\GeoController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return response()->json($request->user()->only(['id', 'name', 'display_name', 'email', 'username', 'avatar', 'telefono', 'qualifica', 'ruolo', 'ruolo_operativo', 'struttura_id', 'proprietario_id']));
});

Route::prefix('geo')->group(function () {
    Route::get('/nazioni', [GeoController::class, 'nazioni']);
    Route::get('/regioni', [GeoController::class, 'regioni']);
    Route::get('/province', [GeoController::class, 'province']);
    Route::get('/comuni', [GeoController::class, 'comuni']);
    Route::get('/cap', [GeoController::class, 'cap']);
    Route::get('/resolve', [GeoController::class, 'resolve']);
});

// Importazione indipendente Access: solo bozza, autenticazione vincolata alla struttura.
Route::post('/access/v1/checkin', [\App\Http\Controllers\AccessImportazioneController::class, 'storeAccess'])
    ->middleware(\App\Http\Middleware\AutenticaAccess::class);

// Stesse credenziali e stesse revoche dell'importazione; nessun dato degli ospiti.
Route::post('/access/v1/profilo', [\App\Http\Controllers\AccessImportazioneController::class, 'profiloAccess'])
    ->middleware(\App\Http\Middleware\AutenticaAccess::class);

Route::prefix('access/v1/sessione')->withoutMiddleware('throttle:api')->middleware([\App\Http\Middleware\AutenticaAccessPortale::class, 'throttle:600,1'])->group(function () {
    Route::post('/scambia', [\App\Http\Controllers\AccessPortaleController::class, 'scambia']);
    Route::post('/verifica', [\App\Http\Controllers\AccessPortaleController::class, 'verifica']);
});

// Attivazione commerciale dedicata: disabilitata fino alla configurazione esplicita.
Route::prefix('tanggo/v1')->withoutMiddleware('throttle:api')->middleware([\App\Http\Middleware\AutenticaTanggoCommercio::class, 'throttle:600,1'])->group(function () {
    Route::post('/abbonamento', [\App\Http\Controllers\TanggoAbbonamentoController::class, 'store']);
    Route::post('/verifica', [\App\Http\Controllers\TanggoAbbonamentoController::class, 'verifica']);
    Route::post('/disponibilita', [\App\Http\Controllers\TanggoAbbonamentoController::class, 'disponibilita']);
});
