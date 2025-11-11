@extends('layouts.app')

@section('title', 'Radicar PQR | Sistema PQR')

@section('content')
<link rel="stylesheet" href="{{ asset('css/formulario.css') }}">


<div class="modulo-container">
    <header class="modulo-header">
        <h1>Formulario de Radicación de PQR</h1>
        <a href="{{ route('dashboard') }}" class="btn-volver">← Volver</a>
    </header>

    {{-- Mensaje de éxito --}}
    @if(session('success'))
        <div class="alerta-exito">
            {{ session('success') }}
        </div>
    @endif

    {{-- Errores de validación --}}
    @if ($errors->any())
        <div class="alerta-error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>⚠️ {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('pqr.guardar') }}" method="POST" enctype="multipart/form-data" class="formulario-container">
        @csrf

        {{-- Tipo de Solicitante --}}
        <fieldset>
            <legend>Tipo de Solicitante</legend>
            <select name="tipo-solicitante" id="tipo-solicitante" required>
                <option value="">Seleccione</option>
                <option value="ciudadano">Ciudadano</option>
                <option value="empresa">Empresa</option>
                <option value="anonimo">Anónimo</option>
            </select>
        </fieldset>

        {{-- Identificación --}}
        <fieldset id="identificacion-section">
            <legend>Identificación</legend>
            <select name="tipo-identificacion" id="tipo-identificacion">
                <option value="">Seleccione</option>
                <option value="cc">Cédula de ciudadanía</option>
                <option value="ce">Cédula de extranjería</option>
                <option value="pasaporte">Pasaporte</option>
                <option value="nit">NIT</option>
            </select>
            <input type="text" name="numero-identificacion" id="numero-identificacion" placeholder="Número de identificación">
        </fieldset>

        {{-- Datos Personales --}}
        <fieldset id="datos-personales">
            <legend>Datos del Solicitante</legend>
            <input type="text" name="nombres" placeholder="Nombres">
            <input type="text" name="apellido1" placeholder="Primer Apellido">
            <input type="text" name="direccion" placeholder="Dirección">
            <input type="text" name="telefono" placeholder="Teléfono">
            <input type="email" name="correo" placeholder="Correo electrónico">
            <input type="email" name="confirmar-correo" placeholder="Confirmar correo electrónico">
        </fieldset>

        {{-- Descripción del caso --}}
        <fieldset>
            <legend>Descripción del Caso</legend>
            <select name="tipo" id="tipo" required>
                <option value="">Seleccione</option>
                <option value="Petición">Petición</option>
                <option value="Queja">Queja</option>
                <option value="Reclamo">Reclamo</option>
                <option value="Sugerencia">Sugerencia</option>
            </select>
            <input type="text" name="asunto" placeholder="Asunto / Referencia" required>
            <textarea name="descripcion" rows="5" placeholder="Descripción del documento" required></textarea>
        </fieldset>

        {{-- Archivos y notificación --}}
        <fieldset>
            <legend>Adjuntos y Notificación</legend>
            <label>Adjuntar archivo (opcional):</label>
            <input type="file" name="archivo" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx">
            <label>
                <input type="hidden" name="notificar" value="0">
                <input type="checkbox" name="notificar" value="1">
                Deseo ser notificado por correo electrónico
            </label>
        </fieldset>

        <button type="submit" class="btn-enviar">Enviar Solicitud</button>
    </form>
</div>

{{-- JS de comportamiento dinámico --}}
<script>
document.addEventListener("DOMContentLoaded", function () {
    const tipoSolicitante = document.getElementById('tipo-solicitante');
    const tipoIdentificacion = document.getElementById('tipo-identificacion');
    const numeroIdentificacion = document.getElementById('numero-identificacion');
    const identificacionSection = document.getElementById('identificacion-section');
    const datosPersonales = document.getElementById('datos-personales');
    const tipoSolicitud = document.getElementById('tipo');

    let soloNumeros = false;
    let letrasYNumeros = false;

    tipoSolicitante.addEventListener('change', () => {
        const valor = tipoSolicitante.value;
        tipoSolicitud.value = '';

        if (valor === 'anonimo') {
            alert('Como solicitante anónimo solo puede registrar una SUGERENCIA.');
            tipoSolicitud.innerHTML = `<option value="Sugerencia">Sugerencia</option>`;
            identificacionSection.style.display = 'none';
            datosPersonales.style.display = 'none';
        } else {
            tipoSolicitud.innerHTML = `
                <option value="">Seleccione</option>
                <option value="Petición">Petición</option>
                <option value="Queja">Queja</option>
                <option value="Reclamo">Reclamo</option>
                <option value="Sugerencia">Sugerencia</option>`;
            identificacionSection.style.display = 'block';
            datosPersonales.style.display = 'block';

            if (valor === 'empresa') {
                tipoIdentificacion.innerHTML = `<option value="nit">NIT</option>`;
                soloNumeros = true;
                letrasYNumeros = false;
                numeroIdentificacion.placeholder = 'Solo números';
            } else if (valor === 'ciudadano') {
                tipoIdentificacion.innerHTML = `
                    <option value="">Seleccione</option>
                    <option value="cc">Cédula de ciudadanía</option>
                    <option value="ce">Cédula de extranjería</option>
                    <option value="pasaporte">Pasaporte</option>`;
                soloNumeros = false;
                letrasYNumeros = true;
                numeroIdentificacion.placeholder = 'Letras y números permitidos';
            }
        }
        numeroIdentificacion.value = '';
    });

    tipoIdentificacion.addEventListener('change', () => {
        const tipo = tipoIdentificacion.value;
        numeroIdentificacion.value = '';

        if (tipo === 'cc' || tipo === 'nit') {
            soloNumeros = true;
            letrasYNumeros = false;
        } else if (tipo === 'ce' || tipo === 'pasaporte') {
            soloNumeros = false;
            letrasYNumeros = true;
        }
    });

    numeroIdentificacion.addEventListener('input', () => {
        if (soloNumeros) numeroIdentificacion.value = numeroIdentificacion.value.replace(/[^0-9]/g, '');
        if (letrasYNumeros) numeroIdentificacion.value = numeroIdentificacion.value.replace(/[^a-zA-Z0-9]/g, '');
    });
});
</script>
@endsection
