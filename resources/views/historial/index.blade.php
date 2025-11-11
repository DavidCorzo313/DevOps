@extends('layouts.app')

@section('title', 'Historial de PQRs')

@section('content')
<link rel="stylesheet" href="{{ asset('css/historial.css') }}">

<div class="historial-container">
    {{-- 🧭 Encabezado --}}
    <header class="modulo-header">
        <a href="{{ url('/dashboard') }}" class="btn-volver">← Volver</a>
        <h1>Consulta de Historial de PQRs</h1>
    </header>

    {{-- 🔍 Filtro de búsqueda --}}
    <h2>🔍 Filtrar por Documento</h2>

    <form method="GET" action="{{ route('historial.index') }}">
        <label for="tipo">Tipo de documento:</label>
        <select id="tipo" name="tipo" required>
            <option value="">Seleccione</option>
            <option value="cc" {{ $tipo == 'cc' ? 'selected' : '' }}>Cédula de Ciudadanía</option>
            <option value="ce" {{ $tipo == 'ce' ? 'selected' : '' }}>Cédula de Extranjería</option>
            <option value="pasaporte" {{ $tipo == 'pasaporte' ? 'selected' : '' }}>Pasaporte</option>
            <option value="nit" {{ $tipo == 'nit' ? 'selected' : '' }}>NIT</option>
        </select>

        <label for="numero">Número de documento:</label>
        <input 
            type="text" 
            id="numero" 
            name="numero" 
            placeholder="Ej: 12345678" 
            value="{{ $numero }}" 
            required
        >

        <button type="submit">Buscar</button>
    </form>

    {{-- 💬 Mensaje si no hay resultados --}}
    @if ($mensaje)
        <p class="mensaje">{{ $mensaje }}</p>
    @endif

    {{-- 📋 Tabla de resultados --}}
    @if ($resultados->count() > 0)
        <h3>📋 Resultados encontrados:</h3>
        <table>
            <thead>
                <tr>
                    <th>N° Radicado</th>
                    <th>Nombres</th>
                    <th>Tipo</th>
                    <th>Asunto</th>
                    <th>Descripción</th>
                    <th>Estado</th>
                    <th>Fecha Radicación</th>
                    <th>Respuesta</th>
                    <th>Fecha Respuesta</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($resultados as $row)
                    <tr>
                        <td>{{ $row->id_pqr }}</td>
                        <td>{{ $row->nombres ?? '-' }}</td>
                        <td>{{ $row->tipo }}</td>
                        <td>{{ $row->asunto }}</td>
                        <td>{{ $row->descripcion }}</td>
                        <td>{{ $row->estado ?? 'Pendiente' }}</td>
                        <td>{{ $row->fecha_radicacion }}</td>
                        <td>{{ $row->respuesta ?? 'Sin respuesta' }}</td>
                        <td>{{ $row->fecha_respuesta ?? 'N/A' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>

{{-- 🧩 Validación JS --}}
<script>
    const tipoSelect = document.getElementById('tipo');
    const numeroInput = document.getElementById('numero');

    function validarNumeroDocumento() {
        const tipo = tipoSelect.value;
        let valor = numeroInput.value;

        if (tipo === 'cc') {
            valor = valor.replace(/\D/g, '').slice(0, 10);
        } else if (tipo === 'nit') {
            valor = valor.replace(/\D/g, '').slice(0, 9);
        } else if (tipo === 'ce' || tipo === 'pasaporte') {
            valor = valor.replace(/[^a-zA-Z0-9]/g, '');
        }

        numeroInput.value = valor;
    }

    numeroInput.addEventListener('input', validarNumeroDocumento);

    tipoSelect.addEventListener('change', () => {
        numeroInput.value = '';
        switch (tipoSelect.value) {
            case 'cc': numeroInput.placeholder = 'Ej: 1234567890'; break;
            case 'nit': numeroInput.placeholder = 'Ej: 123456789'; break;
            default: numeroInput.placeholder = 'Ej: AB123456';
        }
    });
</script>
@endsection
