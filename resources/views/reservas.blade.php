@extends('layouts.app')

@section('titulo', 'DS_COMPUTER | Reservas')

@section('contenido')

    <section class="reservas">
        <h2>Solicitudes Recibidas</h2>

        @if ($reservas->isEmpty())
            <p>Todavía no hay reservas registradas.</p>
        @else
            <table>
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>CI</th>
                        <th>Teléfono</th>
                        <th>Correo</th>
                        <th>Servicio</th>
                        <th>Fecha</th>
                        <th>Stock</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($reservas as $reserva)
                        <tr>
                            <td>{{ $reserva->nombre }}</td>
                            <td>{{ $reserva->ci }}</td>
                            <td>{{ $reserva->telefono }}</td>
                            <td>{{ $reserva->correo }}</td>
                            <td>{{ $reserva->servicio }}</td>
                            <td>{{ $reserva->fecha }}</td>
                            <td>{{ $reserva->stock }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </section>

@endsection