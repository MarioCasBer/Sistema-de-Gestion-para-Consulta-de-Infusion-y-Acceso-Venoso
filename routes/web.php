<?php

use App\Http\Controllers\PacienteController;
use App\Http\Controllers\EmpleadoController;
use App\Http\Controllers\PeticionController;
use App\Http\Controllers\IntervencionController;
use App\Http\Controllers\AgendaController;
use App\Http\Controllers\LoginController;
use Illuminate\Support\Facades\Route;

//Rutas principales
Route::get('/login', [LoginController::class, 'index'])->name('login.index');
Route::post('/login', [LoginController::class, 'autentificar'])->name('login.autentificar');
Route::resource('pacientes', PacienteController::class);
Route::resource('empleados', EmpleadoController::class);
Route::resource('peticiones', PeticionController::class);
Route::resource('intervenciones', IntervencionController::class)->only(['index', 'show']);

//Generar intervención a partir de una petición
Route::post('/peticiones/{id_pet}/intervencion', [PeticionController::class, 'generarIntervencion'])
        ->name('peticiones.generarIntervencion');

//Asignar una petición a la agenda (desde la vista de peticiones)
Route::post('/peticiones/{peticion}/asignar-agenda', [PeticionController::class, 'asignarAgenda'])
        ->name('peticiones.asignarAgenda');

//Agenda
Route::get('/agenda', [AgendaController::class, 'index'])->name('agenda.index');


//Calcular hora
Route::post('/peticiones/calcular-hora', [PeticionController::class, 'calcularHora'])
        ->name('peticiones.calcularHora');


//Crear una intervención a partir de una petición
Route::get('/intervenciones/create/{peticion}', [IntervencionController::class, 'create'])
    ->name('intervenciones.create');

// Guardar intervención
Route::post('/intervenciones', [IntervencionController::class, 'store'])
    ->name('intervenciones.store');
