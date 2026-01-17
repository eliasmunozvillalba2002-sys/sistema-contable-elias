<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Institucion extends Model
{
    protected $table = 'configuracion_institucion';
    
    protected $fillable = [
        'nombre_institucion', 'nit', 'direccion', 
        'telefono', 'email', 'resolucion_aprobacion', 
        'pie_pagina_recibos', 'logo_path'
    ];
}
