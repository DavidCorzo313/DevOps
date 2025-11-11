<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HistorialPqrController extends Controller
{
    public function index(Request $request)
    {
        $tipo = $request->query('tipo');
        $numero = $request->query('numero');
        $mensaje = "";
        $resultados = collect();

        if ($tipo && $numero) {
            try {
                $resultados = DB::table('pqr')
                    ->select(
                        'id_pqr',
                        'nombres',
                        'tipo',
                        'asunto',
                        'descripcion',
                        'estado',
                        'fecha_radicacion',
                        'respuesta',
                        'fecha_respuesta'
                    )
                    ->where('tipo_identificacion', $tipo)
                    ->where('numero_identificacion', $numero)
                    ->orderByDesc('fecha_radicacion')
                    ->get();

                if ($resultados->isEmpty()) {
                    $mensaje = "❌ No se encontraron PQRs con los datos ingresados.";
                }
            } catch (\Exception $e) {
                $mensaje = "❌ Error al consultar la base de datos.";
            }
        }

        return view('historial.index', compact('resultados', 'mensaje', 'tipo', 'numero'));
    }
}
