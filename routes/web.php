<?php

use App\Http\Controllers\VideojuegoController;

Route::get('/', function () { return redirect('/videojuegos'); });
Route::resource('videojuegos', VideojuegoController::class);