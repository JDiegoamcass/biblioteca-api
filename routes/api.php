<?php

use App\Http\Controllers\LibroController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UsuarioController;

Route::apiResource('usuarios', UsuarioController::class);


Route::apiResource('usuarios', UsuarioController::class);

Route::get('/',function ()  {
    
});

route::apiResource('libros',LibroController::class);