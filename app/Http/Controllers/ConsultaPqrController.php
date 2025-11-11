<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ConsultaPqrController extends Controller
{
    public function index()
    {
        // Clave de sitio de prueba reCAPTCHA
        $recaptchaSiteKey = "6LeIxAcTAAAAAJcZVRqyHh71UMIEGNQ_MXjiZKhI";

        return view('consulta', compact('recaptchaSiteKey'));
    }

    public function buscar(Request $request)
    {
        $recaptchaSiteKey = "6LeIxAcTAAAAAJcZVRqyHh71UMIEGNQ_MXjiZKhI";
        $recaptchaSecret = "6LeIxAcTAAAAAGG-vFI1TnRWxMZNFuojJ4WifJWe";

        $mensaje = "";
        $resultados = [];

        $radicado = preg_replace('/\s+/', '', $request->input('radicado', ''));
        $recaptchaResponse = $request->input('g-recaptcha-response');

        if (empty($recaptchaResponse)) {
            $mensaje = "⚠️ Por favor completa el CAPTCHA (No soy un robot).";
        } else {
            // Validar el reCAPTCHA
            $verify = file_get_contents("https://www.google.com/recaptcha/api/siteverify?secret={$recaptchaSecret}&response={$recaptchaResponse}");
            $resp = json_decode($verify, true);

            if (!$resp || empty($resp['success'])) {
                $mensaje = "⚠️ Falló la verificación del CAPTCHA. Intenta de nuevo.";
            } elseif (!empty($radicado)) {
                // Consulta en la base de datos
                $resultados = DB::table('pqr')
                    ->where('numero_radicado', $radicado)
                    ->orWhere('numero_identificacion', $radicado)
                    ->orderBy('fecha_radicacion', 'desc')
                    ->get();

                if ($resultados->isEmpty()) {
                    $mensaje = "❌ No se encontró ninguna PQR con ese número de radicado o documento.";
                }
            } else {
                $mensaje = "⚠️ Debe ingresar un número de radicado o documento.";
            }
        }

        return view('consulta', compact('mensaje', 'resultados', 'recaptchaSiteKey'));
    }
}
