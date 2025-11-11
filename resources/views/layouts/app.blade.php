<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistema PQR')</title>

    {{-- Importar estilos y scripts de Tailwind mediante Vite --}}
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <script src="{{ asset('js/app.js') }}" defer></script>
</head>

<body class="bg-gray-100 text-gray-900 font-sans antialiased">

    {{-- Contenedor principal --}}
    <div class="min-h-screen flex flex-col">

        {{-- Encabezado --}}
        <header class="bg-blue-600 text-white shadow-md">
            <div class="container mx-auto px-6 py-4 flex justify-between items-center">
                <h1 class="text-2xl font-semibold">Sistema PQR</h1>

                {{-- Menú de navegación --}}
                <nav class="space-x-4">
                    <a href="{{ url('/') }}" class="hover:underline hover:text-gray-200">Inicio</a>
                    <a href="{{ url('/ayuda') }}" class="hover:underline hover:text-gray-200">Ayuda</a>
                    <a href="{{ url('/contacto') }}" class="hover:underline hover:text-gray-200">Contacto</a>
                </nav>
            </div>
        </header>

        {{-- Contenido dinámico --}}
        <main class="flex-1 container mx-auto px-6 py-8">
            @yield('content')
        </main>

        {{-- Pie de página --}}
        <footer class="bg-gray-800 text-white text-center py-4 text-sm">
            &copy; {{ date('Y') }} Sistema PQR — Todos los derechos reservados.
        </footer>
    </div>

</body>
</html>
