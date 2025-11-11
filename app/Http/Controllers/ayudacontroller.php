<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AyudaController extends Controller
{
    /**
     * Mostrar la vista del Centro de Ayuda PQR
     */
    public function index()
    {
        // Retorna la vista ayuda.blade.php directamente
        return view('ayuda'); 
    }
}
