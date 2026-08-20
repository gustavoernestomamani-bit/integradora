<?php


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ServicioController;


Route::get('/', function () {
    return view('inicio');
})->name('inicio');



Route::post('/solicitar', [ServicioController::class, 'guardar'])->name('servicio.guardar');
Route::post('/solicitar', [ServicioController::class, 'store'])->name('servicio.store');
Route::get('/reservas', [ServicioController::class, 'index'])->name('reservas.index');

Route::get('/servicios-info', function () {
    return view('servicios-info');
})->name('servicios.info');

Route::get('/nosotros', function () {
    return view('nosotros');
})->name('nosotros');

Route::get('/contacto', function () {
    return view('contacto');
})->name('contacto');