<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MusicaController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');



Route::get('/musica', [MusicaController::class, 'ListarRegistros']);
Route::post('/musica', [MusicaController::class, 'CrearRegistro']);
Route::get('/musica/{id}', [MusicaController::class, 'ConsultarRegistro']);
Route::put('/musica/{id}', [MusicaController::class, 'ActualizarRegistro']);
Route::delete('/musica/{id}', [MusicaController::class, 'EliminarRegistros']);