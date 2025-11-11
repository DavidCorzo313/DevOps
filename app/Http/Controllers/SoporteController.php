<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Soporte;

class SoporteController extends Controller
{
    // Mostrar el formulario
    public function crear()
    {
        return view('soporte.formulario'); // resources/views/soporte/formulario.blade.php
    }

    // Procesar el formulario
    public function guardar(Request $request)
    {
        // Validación de datos
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'correo' => 'required|email|max:255',
            'asunto' => 'required|string|max:255',
            'mensaje' => 'required|string',
            'archivo' => 'nullable|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:2048',
            'notificar' =>'required|boolean'
        ]);

        // Guardar en la base de datos
        Soporte::create([
            'nombre'     => $validated['nombre'],
            'correo'     => $validated['correo'],
            'asunto'     => $validated['asunto'],
            'mensaje'    => $validated['mensaje'],
            'fecha_envio'=> now(),
        ]);

        // Redirigir con mensaje de éxito
        return redirect()->route('soporte.crear')
                         ->with('success', '✅ Tu solicitud ha sido registrada correctamente. El equipo de soporte te contactará pronto.');
    }
}
