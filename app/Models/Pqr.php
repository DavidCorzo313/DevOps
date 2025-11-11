<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pqr extends Model
{
    use HasFactory;

    protected $table = 'pqr';

    protected $fillable = [
        'numero_radicado',
        'tipo_solicitante',
        'tipo_identificacion',
        'numero_identificacion',
        'nombres',
        'apellido1',
        'direccion',
        'telefono',
        'correo',
        'tipo',
        'asunto',
        'descripcion',
        'archivo',
        'notificar',
        'fecha_radicacion',
    ];

    public $timestamps = false; // Como tu tabla usa fecha_radicacion manual
}
