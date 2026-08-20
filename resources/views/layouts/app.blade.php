<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('titulo', 'DS_COMPUTER | Soluciones Tecnológicas')</title>

    <link rel="stylesheet" href="{{ asset('styles.css') }}">

</head>

<body>

    <header>
        <h1>DS_COMPUTER</h1>
        <p>Venta de Equipos Informáticos y Servicio Técnico Especializado</p>
    </header>

    <nav>
        <button id="btn-menu" aria-label="Abrir menú" aria-expanded="false">
            ☰
        </button>

        <ul id="menu-nav">
            <li><a href="{{ route('inicio') }}">Inicio</a></li>
            <li><a href="{{ route('reservas.index') }}">reservas</a></li>
            <li><a href="{{ route('servicios.info') }}">servicios</a></li>
            <li><a href="{{ route('nosotros') }}">Nosotros</a></li>
            <li><a href="{{ route('contacto') }}">Contacto</a></li>

        </ul>
    </nav>

    <main>
        @yield('contenido')
    </main>

    <footer>
        <h3>DS_COMPUTER</h3>
        <p>Tecnología • Servicio Técnico • Redes • Cámaras • Impresoras</p>
        <p>📞 +591 78611915</p>
        <p>📧 bgus1792@gmail.com</p>
        <p>📍 Oruro - Bolivia</p>
        <p>© 2026 DS_COMPUTER | Todos los derechos reservados.</p>
    </footer>

    <script src="{{ asset('script.js') }}"></script>

</body>

</html>