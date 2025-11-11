<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pqr;
use Illuminate\Support\Facades\File;

class PqrController extends Controller
{
    public function crear()
    {
        return view('pqr.formulario');
    }

    public function guardar(Request $request)
    {
        // ✅ Validación de campos
        $validated = $request->validate([
            'tipo-solicitante' => 'required|string',
            'tipo-identificacion' => 'nullable|string',
            'numero-identificacion' => 'nullable|string',
            'nombres' => 'nullable|string|max:255',
            'apellido1' => 'nullable|string|max:255',
            'direccion' => 'nullable|string|max:255',
            'telefono' => 'nullable|string|max:50',
            'correo' => 'nullable|email|max:255',
            'confirmar-correo' => 'nullable|same:correo',
            'tipo' => 'required|string',
            'asunto' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'archivo' => 'nullable|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:20480',
            'notificar' => 'nullable|boolean',
        ], [
            'confirmar-correo.same' => '⚠️ Los correos no coinciden.',
        ]);

        // ✅ Subir archivo si existe
        $archivo_nombre = null;

        if ($request->hasFile('archivo')) {
            $archivo = $request->file('archivo');

            if ($archivo->isValid()) {
                // 📁 Ruta real dentro de tu proyecto (evita rutas temporales)
                $rutaDestino = public_path('uploads');

                // Crear carpeta si no existe
                if (!File::exists($rutaDestino)) {
                    File::makeDirectory($rutaDestino, 0755, true);
                }

                // Verifica que la carpeta sea escribible
                if (!is_writable($rutaDestino)) {
                    chmod($rutaDestino, 0755);
                }

                // Nombre único del archivo
                $nombreArchivo = time() . '_' . preg_replace('/\s+/', '_', $archivo->getClientOriginalName());

                try {
                    // ✅ Mover archivo directamente a public/uploads
                    $archivo->move($rutaDestino, $nombreArchivo);
                    $archivo_nombre = 'uploads/' . $nombreArchivo;
                } catch (\Exception $e) {
                    // Si falla la subida, muestra mensaje detallado
                    return back()->withErrors(['archivo' => '⚠️ Error al subir el archivo: ' . $e->getMessage()]);
                }
            } else {
                return back()->withErrors(['archivo' => '⚠️ El archivo no es válido.']);
            }
        }

        // ✅ Generar número de radicado único
        $contador = Pqr::whereDate('fecha_radicacion', now())->count() + 1;
        $numero_radicado = now()->format('Ymd') . str_pad($contador, 4, "0", STR_PAD_LEFT);

        // ✅ Guardar en BD
        Pqr::create([
            'numero_radicado' => $numero_radicado,
            'tipo_solicitante' => $validated['tipo-solicitante'],
            'tipo_identificacion' => $validated['tipo-identificacion'] ?? null,
            'numero_identificacion' => $validated['numero-identificacion'] ?? null,
            'nombres' => $validated['nombres'] ?? null,
            'apellido1' => $validated['apellido1'] ?? null,
            'direccion' => $validated['direccion'] ?? null,
            'telefono' => $validated['telefono'] ?? null,
            'correo' => $validated['correo'] ?? null,
            'tipo' => $validated['tipo'],
            'asunto' => $validated['asunto'],
            'descripcion' => $validated['descripcion'],
            'archivo' => $archivo_nombre,
            'notificar' => $request->has('notificar') ? 1 : 0,
            'fecha_radicacion' => now(),
        ]);

        // ✅ Redirigir con mensaje
        return redirect()->route('dashboard')
                         ->with('success', "✅ Tu solicitud ha sido radicada exitosamente. Número de radicado: $numero_radicado");
    }

    public function detalle($id_pqr)
    {
        $pqr = Pqr::where('id_pqr', $id_pqr)->firstOrFail();
        return view('pqr.detalle', compact('pqr'));
    }

    public function ayuda()
    {
        return view('pqr.ayuda');
    }
}
