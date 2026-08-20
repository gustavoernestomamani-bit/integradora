<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reserva;

class ServicioController extends Controller
{
    public function index()
{
    $reservas = Reserva::latest()->get();

    return view('reservas', ['reservas' => $reservas]);
}
    public function store(Request $request)
    {
        $datos = $request->validate([
            'nombre'   => 'required|string|max:255',
            'ci'       => 'required|string|max:20',
            'telefono' => 'required|string|max:20',
            'correo'   => 'required|email',
            'servicio' => 'required|string',
            'fecha'    => 'nullable|date',
            'stock'    => 'required|integer|min:0',
        ], [
            'stock.required' => 'Tenes que indicar cuantos cupos hay disponibles.',
            'stock.integer'  => 'Los cupos disponibles deben ser un numero entero.',
            'stock.min'      => 'Los cupos disponibles no pueden ser un numero negativo.',
        ]);
    

        Reserva::create($datos);

        return redirect()->route('inicio')->with('mensaje', 'Tu solicitud fue registrada con éxito.');
    }
}