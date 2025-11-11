@extends('layouts.app')

@section('title', 'Consulta de Estado de PQR')

@section('content')

{{-- ✅ Enlace a tu CSS personalizado --}}
<link rel="stylesheet" href="{{ asset('css/consulta.css') }}">

<div class="consulta-container">

    {{-- 🧭 Encabezado --}}
    <div class="consulta-header">
        <a href="{{ url('/dashboard') }}" class="btn-volver">
            ← Volver al panel
        </a>
        <h1 class="titulo-principal">Consulta de Estado de PQR</h1>
    </div>

    {{-- 📝 Formulario --}}
    <form action="{{ route('consulta.buscar') }}" method="POST" class="consulta-form" novalidate>
        @csrf

        <label for="radicado" class="form-label">
            Ingrese el número de radicado o documento:
        </label>

        <input 
            type="text" 
            id="radicado" 
            name="radicado"
            placeholder="Ej: 202510290001 o 1032456789"
            required
            class="input-text"
        >

        {{-- 🔒 reCAPTCHA --}}
        <div class="recaptcha-wrapper">
            <div class="g-recaptcha" data-sitekey="{{ $recaptchaSiteKey }}"></div>
        </div>

        <div class="btn-wrapper">
            <button type="submit" class="btn-consultar">
                Consultar
            </button>
        </div>
    </form>

    {{-- 📨 Mensaje sin resultados --}}
    @if(!empty($mensaje))
        <p class="mensaje-vacio">{{ $mensaje }}</p>
    @endif

    {{-- 📋 Tabla de resultados --}}
    @if(!empty($resultados) && count($resultados) > 0)
        <h2 class="titulo-secundario">📋 Resultados encontrados</h2>

        <div class="tabla-wrapper">
            <table class="tabla-consulta">
                <thead>
                    <tr>
                        <th>N° Radicado</th>
                        <th>Nombres</th>
                        <th>Tipo</th>
                        <th>Asunto</th>
                        <th>Estado</th>
                        <th>Fecha Radicación</th>
                        <th>Respuesta</th>
                        <th>Fecha Respuesta</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($resultados as $fila)
                        @php
                            $estado = strtolower(trim($fila->estado ?? 'pendiente'));
                            $claseEstado = match ($estado) {
                                'pendiente' => 'estado-pendiente',
                                'en proceso', 'proceso' => 'estado-proceso',
                                'resuelto', 'cerrado', 'completado' => 'estado-resuelto',
                                'rechazado', 'anulado' => 'estado-rechazado',
                                default => 'estado-default',
                            };
                        @endphp
                        <tr>
                            <td>{{ $fila->numero_radicado }}</td>
                            <td>{{ $fila->nombres ?? '-' }}</td>
                            <td>{{ $fila->tipo ?? '-' }}</td>
                            <td>{{ $fila->asunto ?? '-' }}</td>
                            <td>
                                <span class="estado {{ $claseEstado }}">
                                    {{ ucfirst($fila->estado ?? 'Pendiente') }}
                                </span>
                            </td>
                            <td>{{ $fila->fecha_radicacion ?? '-' }}</td>
                            <td>{{ $fila->respuesta ?? 'Sin respuesta' }}</td>
                            <td>{{ $fila->fecha_respuesta ?? '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

{{-- 🔐 Google reCAPTCHA --}}
<script src="https://www.google.com/recaptcha/api.js" async defer></script>

{{-- 🧩 Validación de input --}}
<script>
document.getElementById('radicado').addEventListener('input', function () {
    this.value = this.value.replace(/\s/g, '').replace(/[^0-9]/g, '');
});
</script>

@endsection
