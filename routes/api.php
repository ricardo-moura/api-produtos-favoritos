<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ClientesController;
use App\Http\Controllers\Api\ProdutosFavoritosController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/health-check', function () {
    return response()->json([
        'status' => 'ok',
        'datetime' => now()->toIso8601String(),
    ]);
});

Route::apiResource('clientes', ClientesController::class);

Route::prefix('clientes/{cliente}/produtos-favoritos')
    ->controller(ProdutosFavoritosController::class)
    ->group(function () {
        Route::get('/', 'index');
        Route::post('/', 'store');
        Route::delete('{produto}', 'destroy');
    });