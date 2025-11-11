@extends('layouts.app')

@section('title', 'Radicar PQR')

@section('content')

{{-- ✅ CSS del formulario (ruta pública con versión para evitar caché) --}}
<link rel="stylesheet" href="{{ url('css/formulario.css') }}?v={{ time() }}">

{{-- ✅ Overlay de carga animado (idéntico al dashboard) --}}
<div id="welcome-overlay"
     class="fixed inset-0 flex items-center justify-center bg-indigo-600 text-white z-50 transition-opacity duration-700 opacity-100">
    <div class="text-center animate-fadeIn">
        <h1 class="text-4xl md:text-5xl font-extrabold">Cargando módulo de Radicación...</h1>
        <p class="mt-4 text-lg text-indigo-100">Por favor espera un momento</p>
    </div>
</div>

{{-- ✅ Contenido principal --}}
<div id="formulario-content" class="hidden flex flex-col items-center justify-center py-10">

    <header class="modulo-header bg-indigo-600 text-white w-full py-4 shadow-md text-center relative">
        <h1 class="text-2xl font-bold">Módulo: Radicación de PQR</h1>
        <a href="{{ url('dashboard') }}"
           class="btn-volver absolute left-4 top-4 bg-white text-indigo-600 px-4 py-1 rounded-lg hover:bg-indigo-50 transition">
            ← Volver
        </a>
    </header>

    <main class="bg-white shadow-lg rounded-2xl p-8 mt-6 w-full max-w-lg">

        <h2 class="text-xl font-semibold text-gray-700 mb-4 text-center">Formulario de radicación</h2>

        {{-- ✅ Mensaje de éxito --}}
        @if(session('success'))
            <div class="alert-success text-green-600 mb-4 font-medium text-center">
                {{ session('success') }}
            </div>
        @endif

        {{-- ⚠️ Errores de validación --}}
        @if($errors->any())
            <div class="alert-error text-red-600 mb-4">
                <ul class="list-disc pl-5">
                    @foreach($errors->all() as $error)
                        <li>⚠️ {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- ✅ Formulario de PQR --}}
        <form action="{{ route('pqr.guardar') }}" method="POST" class="flex flex-col gap-4">
            @csrf

            <div>
                <label for="nombre" class="block font-medium text-gray-700">Nombre completo *</label>
                <input type="text" id="nombre" name="nombre" value="{{ old('nombre') }}"
                    class="w-full border-gray-300 rounded-lg shadow-sm mt-1 p-2 focus:ring-indigo-500 focus:border-indigo-500"
                    required>
            </div>

            <div>
                <label for="correo" class="block font-medium text-gray-700">Correo electrónico *</label>
                <input type="email" id="correo" name="correo" value="{{ old('correo') }}"
                    class="w-full border-gray-300 rounded-lg shadow-sm mt-1 p-2 focus:ring-indigo-500 focus:border-indigo-500"
                    required>
            </div>

            <div>
                <label for="tipo" class="block font-medium text-gray-700">Tipo de solicitud *</label>
                <select id="tipo" name="tipo"
                    class="w-full border-gray-300 rounded-lg shadow-sm mt-1 p-2 focus:ring-indigo-500 focus:border-indigo-500"
                    required>
                    <option value="">Seleccione una opción</option>
                    <option value="Petición" {{ old('tipo') == 'Petición' ? 'selected' : '' }}>Petición</option>
                    <option value="Queja" {{ old('tipo') == 'Queja' ? 'selected' : '' }}>Queja</option>
                    <option value="Reclamo" {{ old('tipo') == 'Reclamo' ? 'selected' : '' }}>Reclamo</option>
                </select>
            </div>

            <div>
                <label for="mensaje" class="block font-medium text-gray-700">Descripción *</label>
                <textarea id="mensaje" name="mensaje" rows="5"
                    class="w-full border-gray-300 rounded-lg shadow-sm mt-1 p-2 focus:ring-indigo-500 focus:border-indigo-500"
                    required>{{ old('mensaje') }}</textarea>
            </div>

            <button type="submit"
                class="bg-indigo-600 text-white font-semibold py-2 px-4 rounded-lg hover:bg-indigo-700 transition">
                Radicar PQR
            </button>
        </form>
    </main>
</div>

{{-- ✅ Script de animación de bienvenida (idéntico al dashboard) --}}
<script>
document.addEventListener("DOMContentLoaded", () => {
    const overlay = document.getElementById("welcome-overlay");
    const contenido = document.getElementById("formulario-content");

    // Mostrar overlay por 2 segundos
    setTimeout(() => {
        overlay.classList.add("opacity-0");
        setTimeout(() => {
            overlay.remove();
            contenido.classList.remove("hidden");
        }, 700);
    }, 2000);
});
</script>

{{-- ✅ Animación de entrada --}}
<style>
@keyframes fadeIn {
    from { opacity: 0; transform: scale(0.9); }
    to { opacity: 1; transform: scale(1); }
}
.animate-fadeIn {
    animation: fadeIn 1s ease-out forwards;
}
</style>

@endsection
