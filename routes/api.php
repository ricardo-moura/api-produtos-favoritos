<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ClienteController;
use App\Http\Controllers\Api\ProdutosFavoritosController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::apiResource('clientes', ClienteController::class);

Route::prefix('clientes/{cliente}/produtos-favoritos')
    ->name('clientes.produtos-favoritos.')
    ->controller(ProdutosFavoritosController::class)
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/', 'store')->name('store');
        Route::get('/{produto}', 'show')->name('show');
        Route::delete('/{produto}', 'destroy')->name('destroy');
    });