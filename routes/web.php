<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ServicioController;
use App\Models\Herramienta;

Route::get('/', function () {
    return view('inicio');
});

Route::post('/solicitar', [ServicioController::class, 'guardar'])->name('servicio.guardar');

Route::get('/herramientas', function () {
    $herramientas = Herramienta::all();
    return view('herramientas.lista', ['herramientas' => $herramientas]);
});

Route::get('/herramientas/nuevo', function () {
    return view('herramientas.formulario');
});

Route::post('/herramientas/nuevo', function () {
    $datosValidados = request()->validate([
        'nombre' => 'required',
        'precio' => 'required|integer',
    ], [
        'nombre.required' => 'Escribí el nombre de la herramienta.',
        'precio.required' => 'Escribí el precio de la herramienta.',
        'precio.integer'  => 'El precio se anota solo con cifras.',
    ]);

    Herramienta::create($datosValidados);

    return redirect('/herramientas');
});