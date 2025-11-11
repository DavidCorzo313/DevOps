@extends('layouts.app')

@section('title', 'Dashboard PQR')

@section('content')

{{-- ✅ CSS con ruta absoluta y funcional (desde public/css/dashboard.css) --}}
<link rel="stylesheet" href="{{ url('css/dashboard.css') }}?v={{ time() }}">

{{-- ✅ Overlay de bienvenida animado (solo aparece una vez por sesión) --}}
<div id="welcome-overlay"
     class="fixed inset-0 flex items-center justify-center bg-blue-600 text-white z-50 transition-opacity duration-700 opacity-100">
    <div class="text-center animate-fadeIn">
        <h1 class="text-4xl md:text-5xl font-extrabold">¡Bienvenido al Sistema PQR!</h1>
        <p class="mt-4 text-lg text-blue-100">Cargando tu panel de control...</p>
    </div>
</div>

{{-- ✅ Contenido principal del dashboard --}}
<div id="dashboard-content" class="text-center py-16 dashboard-container hidden">
    <h2 class="text-2xl font-bold text-gray-800 mb-8">
        Selecciona una opción para continuar:
    </h2>

    {{-- 🔹 Menú de módulos --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-6 max-w-6xl mx-auto px-6">

        {{-- 📄 Registrar PQR --}}
        <a href="{{ route('pqr.crear') }}"
           class="modulo block bg-blue-600 text-white py-6 rounded-2xl shadow-md hover:bg-blue-700 transition transform hover:scale-105">
           📄 Registrar PQR
        </a>

        {{-- 🔍 Consultar Estado --}}
        <a href="{{ route('consulta.index') }}"
           class="modulo block bg-green-600 text-white py-6 rounded-2xl shadow-md hover:bg-green-700 transition transform hover:scale-105">
           🔍 Consultar Estado
        </a>

        {{-- 📁 Historial --}}
        <a href="{{ route('historial.index') }}"
           class="modulo block bg-yellow-500 text-white py-6 rounded-2xl shadow-md hover:bg-yellow-600 transition transform hover:scale-105">
           📁 Historial de PQRs
        </a>

        {{-- 📚 Guía de uso --}}
        <a href="{{ route('pqr.ayuda') }}"
           class="modulo block bg-purple-600 text-white py-6 rounded-2xl shadow-md hover:bg-purple-700 transition transform hover:scale-105">
           📚 Guía de uso
        </a>

        {{-- 🛠️ Soporte --}}
        <a href="{{ route('soporte.crear') }}"
           class="modulo block bg-red-600 text-white py-6 rounded-2xl shadow-md hover:bg-red-700 transition transform hover:scale-105">
           🛠️ Soporte 
        </a>

    </div>
</div>

{{-- ✅ Script de animación de bienvenida --}}
<script>
window.addEventListener("load", () => {
  const overlay = document.getElementById("welcome-overlay");
  const dashboard = document.getElementById("dashboard-content");

  // Verifica si ya se mostró el mensaje de bienvenida
  const yaEntro = localStorage.getItem("pqrBienvenidaMostrada");

  if (!yaEntro) {
    // Mantener el mensaje visible por más tiempo (5 segundos)
  setTimeout(() => {
      overlay.classList.add("fade-out");
      setTimeout(() => {
        overlay.remove();
        dashboard.classList.remove("hidden");
      }, 1800); // duración del fade-out
    }, 12000); // visible por 12 segundos

    // Guardar que ya se mostró
    localStorage.setItem("pqrBienvenidaMostrada", "true");
  } else {
    // Si ya entró antes, eliminar el overlay inmediatamente
    overlay.remove();
    dashboard.classList.remove("hidden");
  }
});
</script>

@endsection
