<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ServicioController extends Controller
{
    public function guardar(Request $request)
    {
        $nombre = $request->input('nombre');
        $ci = $request->input('ci');
        $telefono = $request->input('telefono');
        $correo = $request->input('correo');
        $servicio = $request->input('servicio');
        $fecha = $request->input('fecha');

        return "Solicitud recibida, gracias por escribirnos. Nombre: $nombre";
    }
}