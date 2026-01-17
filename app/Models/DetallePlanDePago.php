<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetallePlanDePago extends Model
{
    use HasFactory;

    // 1. Tabla exacta según tu migración
    protected $table = 'detalles_planes_de_pago';
    
    protected $fillable = [
        'plan_de_pagos_id', // <--- La columna con la 's'
        'nombre_cuota', 
        'porcentaje_del_total', 
        'mes_vencimiento', 
        'dia_vencimiento'
    ];

    // 2. Relación inversa: Un Detalle pertenece a un Plan
    public function plan()
    {
        return $this->belongsTo(PlanDePago::class, 'plan_de_pagos_id');
    }
}