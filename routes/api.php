<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CategoriaController;
use App\Http\Controllers\Api\ProductoController;

/*
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
*/

//Declarar las rutas de categorías
//Route::apiResource('categorias', CategoriaController::class);
Route::get('/consultar-todas-categorias', [CategoriaController::class,'index']);
Route::get('/consultar-una-categoria/{id}', [CategoriaController::class,'show']);
Route::post('/guardar-todas-categorias', [CategoriaController::class,'store']);
Route::put('/actualizar-todas-categorias/{id}', [CategoriaController::class,'update']);
Route::delete('/eliminar-todas-categorias/{id}', [CategoriaController::class,'destroy']);

//Declarar las rutas de productos
Route::get('/consultar-todos-productos', [ProductoController::class, 'index']);
Route::get('/consultar-un-producto/{id}', [ProductoController::class, 'show']);
Route::post('/guardar-todos-productos', [ProductoController::class, 'store']);
Route::put('/actualizar-todos-productos/{id}', [ProductoController::class, 'update']);
Route::delete('/eliminar-todos-productos/{id}', [ProductoController::class, 'destroy']);