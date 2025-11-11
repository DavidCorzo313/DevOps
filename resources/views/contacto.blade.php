@extends('layouts.app')

@section('title', 'Contacto | Sistema PQR')

@section('content')
<link rel="stylesheet" href="{{ asset('css/contacto.css') }}">

<div class="contacto-container">
    <div class="contacto-card">
        <h1 class="titulo-contacto">📬 Contáctanos</h1>
        <p class="texto-contacto">
            Envíanos tus comentarios, dudas o sugerencias y te responderemos lo antes posible.
        </p>

        <form action="#" method="POST" class="form-contacto">
            @csrf
            <div class="campo-form">
                <label for="nombre">Nombre completo</label>
                <input type="text" id="nombre" name="nombre" required placeholder="Tu nombre...">
            </div>

            <div class="campo-form">
                <label for="correo">Correo electrónico</label>
                <input type="email" id="correo" name="correo" required placeholder="tuemail@ejemplo.com">
            </div>

            <div class="campo-form">
                <label for="mensaje">Mensaje</label>
                <textarea id="mensaje" name="mensaje" rows="4" required placeholder="Escribe tu mensaje..."></textarea>
            </div>

            <button type="submit" class="btn-enviar">Enviar mensaje</button>
        </form>

        <a href="{{ url('/dashboard') }}" class="btn-volver">⬅️ Volver al inicio</a>
    </div>
</div>
@endsection
