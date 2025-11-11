@extends('layouts.app')

@section('title', 'Dashboard PQR')

@section('content')
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">

<!-- MENSAJE DE BIENVENIDA A PANTALLA COMPLETA -->
<div id="welcome-overlay">
    <div class="welcome-box">
        <h1>¡Bienvenido al sistema PQR!</h1>
    </div>
    <div class="particles">
        @for ($i = 0; $i < 10; $i++)
            <span></span>
        @endfor
    </div>
</div>

<!-- DASHBOARD PRINCIPAL -->
<div class="dashboard-container">
    <h2>Selecciona una opción para continuar:</h2>

    <div class="modulos">
        <a href="{{ route('pqr.crear') }}" class="modulo">📄 Registrar PQR</a>
        <a href="{{ route('consulta.index') }}" class="modulo">🔍 Consultar Estado</a>
        <a href="{{ route('historial.index') }}" class="modulo">📁 Historial de PQRs</a>
        <a href="{{ route('pqr.ayuda') }}" class="modulo">📚 Guía de uso</a>
    </div>
</div>

<script>
window.addEventListener("load", () => {
    const overlay = document.getElementById("welcome-overlay");

    const yaEntro = localStorage.getItem("pqrBienvenidaMostrada");

    if (!yaEntro) {
        setTimeout(() => {
            overlay.classList.add("fade-out");
            setTimeout(() => overlay.remove(), 1000);
        }, 2500);

        localStorage.setItem("pqrBienvenidaMostrada", "true");
    } else {
        overlay.remove();
    }
});
</script>
@endsection
