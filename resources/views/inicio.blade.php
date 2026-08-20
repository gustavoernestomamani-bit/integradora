@extends('layouts.app')

@section('titulo', 'DS_COMPUTER | Inicio')

@section('contenido')

    <section class="portada">
        <h2>Bienvenido a DS_COMPUTER</h2>
        <img src="{{ asset('img/portada.png') }}" alt="Portada DS_COMPUTER">
        <p>
            Somos una empresa especializada en venta de equipos de
            computación y servicio técnico profesional.
            Brindamos soluciones informáticas para hogares,
            empresas e instituciones con atención rápida,
            segura y garantizada.
        </p>
    </section>


    <section class="contacto">
        <h2>Solicitar un Servicio Técnico</h2>

        @if (session('mensaje'))
            <p class="mensaje-formulario">{{ session('mensaje') }}</p>
        @endif

        <form action="{{ route('servicio.store') }}" method="POST" novalidate>
            @csrf

            <label for="nombre">Nombre Completo</label>
            <input type="text" id="nombre" name="nombre" required>

            <label for="ci">Carnet de Identidad</label>
            <input type="text" id="ci" name="ci" required>

            <label for="telefono">Teléfono</label>
            <input type="tel" id="telefono" name="telefono" required>

            <label for="correo">Correo Electrónico</label>
            <input type="email" id="correo" name="correo" required>

            <label for="servicio">Servicio</label>
            <select id="servicio" name="servicio">
                <option>Seleccione un servicio</option>
                <option>Mantenimiento de Computadoras</option>
                <option>Reparación de Laptops</option>
                <option>Mantenimiento de Impresoras</option>
                <option>Instalación de Cámaras</option>
                <option>Redes Informáticas</option>
                <option>Venta de Equipos</option>
            </select>

            <label for="fecha">Fecha de Visita</label>
            <input type="date" id="fecha" name="fecha">
            <label for="stock">Cupos Disponibles</label>
            <input type="number" id="stock" name="stock" min="0" required>

            <input type="submit" value="Solicitar Servicio">

            <p id="mensaje-formulario" class="mensaje-formulario"></p>

        </form>

    </section>

@endsection