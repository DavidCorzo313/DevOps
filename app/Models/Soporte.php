<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Soporte extends Model
{
    protected $table = 'soporte';  // Nombre exacto de tu tabla
    public $timestamps = false;    // No usas created_at / updated_at
    protected $fillable = ['nombre', 'correo', 'asunto', 'mensaje', 'fecha_envio'];
}
