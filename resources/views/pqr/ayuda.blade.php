@extends('layouts.app')

@section('title', 'Centro de Ayuda PQR')

@section('content')

{{-- ✅ Enlace al CSS personalizado --}}
<link rel="stylesheet" href="{{ asset('css/ayuda.css') }}">

<div id="loader" class="fixed inset-0 flex items-center justify-center bg-gray-100 z-50 transition-opacity duration-700 opacity-100">
    <div class="loader-spinner"></div>
</div>

<div id="ayuda-content" class="hidden">
    <div class="bg-white rounded-2xl shadow-lg p-8 max-w-4xl mx-auto mt-10 mb-12 ayuda-container">
        <div class="flex items-center justify-between mb-6 border-b border-gray-200 pb-3">
            <a href="{{ url('dashboard') }}" 
               class="text-blue-600 hover:text-blue-800 font-medium flex items-center transition">
                ← Volver
            </a>
            <h1 class="text-3xl font-bold text-blue-700 text-center flex-1">Centro de Ayuda - PQR</h1>
        </div>

        <p class="mb-6 text-gray-700 text-justify leading-relaxed">
            En esta sección encontrarás información detallada para registrar, consultar y hacer seguimiento
            a tus <strong>Peticiones, Quejas y Reclamos (PQR)</strong>. Aquí podrás conocer los pasos y los tiempos estimados
            de respuesta según el tipo de solicitud.
        </p>

        <h2 class="titulo-seccion">¿Qué es una PQR?</h2>
        <p class="mb-6 text-gray-700 text-justify">
            Una PQR es un mecanismo mediante el cual los ciudadanos pueden presentar
            <strong>peticiones, quejas, reclamos o sugerencias</strong> relacionadas con los servicios ofrecidos por la entidad.
        </p>

        <h2 class="titulo-seccion">¿Cómo radicar una PQR?</h2>
        <ol class="list-decimal list-inside mb-6 text-gray-700 space-y-1 leading-relaxed">
            <li>Accede al formulario en la sección <a href="{{ route('pqr.crear') }}" class="text-blue-600 underline">Registrar PQR</a>.</li>
            <li>Selecciona el tipo de solicitud (Petición, Queja, Reclamo o Sugerencia).</li>
            <li>Completa los campos obligatorios o marca “anónimo” si no deseas identificarte.</li>
            <li>Describe claramente el motivo de tu solicitud.</li>
            <li>Adjunta archivos o evidencia si es necesario.</li>
            <li>Haz clic en “Enviar” para generar tu número de radicado.</li>
        </ol>

        <h2 class="titulo-seccion">¿Cómo consultar el estado de una PQR?</h2>
        <p class="mb-6 text-gray-700 text-justify leading-relaxed">
            Con el número de radicado que obtuviste al enviar tu solicitud, puedes hacer seguimiento en la sección
            <a href="{{ route('consulta.index') }}" class="text-blue-600 underline">Consultar PQR</a>.  
            Solo debes ingresar el número y podrás ver el estado, las respuestas y las fechas de actualización.
        </p>

        <h2 class="titulo-seccion">Tiempos de respuesta</h2>
        <ul class="list-disc list-inside mb-6 text-gray-700 space-y-1 leading-relaxed">
            <li><strong>Petición:</strong> hasta 15 días hábiles.</li>
            <li><strong>Queja o Reclamo:</strong> hasta 15 días hábiles.</li>
            <li><strong>Sugerencia:</strong> hasta 10 días hábiles.</li>
        </ul>

        <p class="mb-6 text-gray-700 text-justify leading-relaxed">
            Si se requiere información adicional, recibirás una notificación al correo o medio de contacto que registraste.
        </p>

        <h2 class="titulo-seccion">Canales de atención</h2>
        <ul class="list-disc list-inside mb-6 text-gray-700 space-y-1 leading-relaxed">
            <li><strong>Correo:</strong> <a href="mailto:soporte@empresa.com" class="text-blue-600 underline">soporte@empresa.com</a></li>
            <li><strong>Teléfono:</strong> (601) 123 4567</li>
            <li><strong>Horario:</strong> Lunes a Viernes, 8:00 a.m. - 5:00 p.m.</li>
        </ul>

        <div class="text-center mt-10 space-x-4">
            <a href="{{ route('pqr.crear') }}" class="boton-principal">📩 Registrar nueva PQR</a>
            <a href="{{ route('consulta.index') }}" class="boton-secundario">🔎 Consultar estado</a>
        </div>
    </div>
</div>

{{-- ✅ Script de animación de carga --}}
<script>
document.addEventListener("DOMContentLoaded", () => {
    const loader = document.getElementById("loader");
    const content = document.getElementById("ayuda-content");

    setTimeout(() => {
        loader.classList.add("opacity-0");
        setTimeout(() => {
            loader.remove();
            content.classList.remove("hidden");
        }, 700);
    }, 1500);
});
</script>

@endsection
