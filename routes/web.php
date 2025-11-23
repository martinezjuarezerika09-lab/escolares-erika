<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SeleccionMateriasBajasController;


Route::get('/', function () {
    return view('layouts.app');
    });
//Route::get('/', function () {
   // return view('Index');
    
//});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});


    Route::resource('Seleccion', SeleccionMateriasBajasController::class);