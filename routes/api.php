<?php

use App\Http\Controllers\Api\VideojuegoController;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

//Envolvemos la ruta en un grupo con nombre 'api.'
Route::name('api.')->group(function () {
    Route::apiResource('videojuegos', VideojuegoController::class);
});