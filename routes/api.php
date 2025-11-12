<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ColaboradorController;
use App\Http\Controllers\AtivoController;
use App\Http\Controllers\TransferenciaController;

Route::post('/registro', [AuthController::class, 'registro']);
Route::post('/acesso',   [AuthController::class, 'acesso']);

Route::middleware('auth:sanctum')->group(function () {
    Route::put('/colaboradores/{id}/localizacao', [ColaboradorController::class, 'atualizarLocalizacao']);
    Route::get('/colaboradores/{id}',             [ColaboradorController::class, 'detalhes']);
    Route::get('/colaboradores/{id}/historico',   [ColaboradorController::class, 'historico']);
    Route::post('/ativos',                        [AtivoController::class, 'store']);
    Route::post('/transferencia',                 [TransferenciaController::class, 'transferir']);
});