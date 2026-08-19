@extends('layouts.base')

@section('content')

    <p>Ferretería El Tornillo donde si le falta un tornillo nostros lo tenemos.</p>

    <p>Hay {{ count($herramientas) }} herramientas en el inventario.</p>

    <ul>
        @foreach ($herramientas as $herramienta)
            <li>{{ $herramienta->nombre }} - Bs {{ $herramienta->precio }}</li>
        @endforeach
    </ul>

    <p>Inventario atendido por [Gustavo ernesto mamani cutipa]</p>

    <a href="/herramientas/nuevo">Registrar nueva herramienta</a>

@endsection