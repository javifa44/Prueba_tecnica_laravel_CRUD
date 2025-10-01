<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\EquipoController;
use App\Http\Controllers\MarcaController;
use App\Http\Controllers\TecnicoController;
use App\Http\Controllers\ServicioController;

// Ruta principal -> menú principal
Route::get('/', function () {
    return view('home'); // 👈 este archivo lo vas a crear en resources/views/home.blade.php
});

// Rutas RESTful para todas las entidades
Route::resource('clientes', ClienteController::class);
Route::resource('equipos', EquipoController::class);
Route::resource('marcas', MarcaController::class);
Route::resource('tecnicos', TecnicoController::class);
Route::resource('servicios', ServicioController::class);
