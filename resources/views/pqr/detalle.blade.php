@extends('layouts.app')

@section('title', 'Detalle de PQR')

@section('content')
<link rel="stylesheet" href="{{ asset('css/detalle.css') }}">

<div class="contenedor">
    <h1>Detalle de PQR</h1>

    <table class="detalle">
        <tr>
            <th>Radicado</th>
            <td>{{ $pqr->numero_radicado }}</td>
        </tr>
        <tr>
            <th>Tipo de PQR</th>
            <td>{{ $pqr->tipo }}</td>
        </tr>
        <tr>
            <th>Estado</th>
            <td>{{ $pqr->estado ?? 'Pendiente' }}</td>
        </tr>
        <tr>
            <th>Fecha de radicación</th>
            <td>{{ \Carbon\Carbon::parse($pqr->fecha_radicacion)->format('d/m/Y H:i') }}</td>
        </tr>
        <tr>
            <th>Asunto</th>
            <td>{{ $pqr->asunto }}</td>
        </tr>
        <tr>
            <th>Descripción</th>
            <td>{!! nl2br(e($pqr->descripcion)) !!}</td>
        </tr>

        @if ($pqr->tipo_solicitante !== 'anonimo')
            <tr><th>Tipo de solicitante</th><td>{{ $pqr->tipo_solicitante }}</td></tr>
            <tr><th>Tipo de identificación</th><td>{{ $pqr->tipo_identificacion ?? 'N/A' }}</td></tr>
            <tr><th>Número de identificación</th><td>{{ $pqr->numero_identificacion ?? 'N/A' }}</td></tr>
            <tr><th>Nombre</th><td>{{ $pqr->nombres }} {{ $pqr->apellido1 }}</td></tr>
            <tr><th>Dirección</th><td>{{ $pqr->direccion ?? 'N/A' }}</td></tr>
            <tr><th>Teléfono</th><td>{{ $pqr->telefono ?? 'N/A' }}</td></tr>
            <tr><th>Correo</th><td>{{ $pqr->correo ?? 'N/A' }}</td></tr>
        @else
            <tr><th>Solicitante</th><td>Anónimo</td></tr>
        @endif

        @if (!empty($pqr->archivo))
            <tr>
                <th>Archivo adjunto</th>
                <td>
                    <a href="{{ asset('storage/' . $pqr->archivo) }}" target="_blank">
                        {{ basename($pqr->archivo) }}
                    </a>
                </td>
            </tr>
        @endif
    </table>

    <div class="acciones">
        <a class="btn" href="{{ route('pqr.detalle', $pqr->id_pqr) }}">Responder PQR</a>
        <a class="btn volver" href="{{ url()->previous() }}">← Volver</a>
    </div>
</div>
@endsection
