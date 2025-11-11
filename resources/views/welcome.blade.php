@extends('layouts.app')

@section('title', 'Bienvenido | Sistema PQR')

@section('content')

{{-- ✅ Cargar CSS personalizado para esta vista --}}
<link rel="stylesheet" href="{{ asset('css/welcome.css') }}">

<div class="flex flex-col items-center justify-center text-center py-16 bg-gray-50 min-h-screen">

    {{-- Encabezado --}}
    <h1 class="text-5xl font-extrabold text-blue-600 mb-6 animate-fadeIn">
        🎉 Tailwind CSS funcionando correctamente
    </h1>

    {{-- Subtítulo --}}
    <p class="text-lg text-gray-700 mb-10 max-w-2xl leading-relaxed">
        Bienvenido al <span class="font-semibold text-blue-500">Sistema PQR</span>, 
        desarrollado en <span class="text-indigo-600 font-medium">Laravel + Vite + Tailwind CSS</span>.
        <br>Tu entorno está correctamente configurado y listo para construir tu aplicación.
    </p>

    {{-- Botones de ejemplo --}}
    <div class="flex flex-wrap justify-center gap-4">
        <a href="{{ url('/login') }}"
           class="px-6 py-3 bg-blue-600 text-white font-semibold rounded-xl shadow hover:bg-blue-700 transition transform hover:scale-105">
           Iniciar sesión
        </a>

        <a href="{{ url('/register') }}"
           class="px-6 py-3 bg-gray-200 text-gray-800 font-semibold rounded-xl shadow hover:bg-gray-300 transition transform hover:scale-105">
           Registrarse
        </a>
    </div>

    {{-- Footer interno --}}
    <footer class="mt-16 text-sm text-gray-500">
        <p>&copy; {{ date('Y') }} Sistema PQR — Todos los derechos reservados.</p>
    </footer>
</div>

{{-- ✅ Estilo interno opcional para animación --}}
<style>
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(-10px); }
    to { opacity: 1; transform: translateY(0); }
}
.animate-fadeIn {
    animation: fadeIn 1s ease-in-out;
}
</style>
@endsection
