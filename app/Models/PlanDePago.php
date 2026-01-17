<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlanDePago extends Model // 👈 Nombre en singular
{
    use HasFactory;

    protected $table = 'planes_de_pago'; // Nombre de la tabla en BD (plural)
    
    protected $fillable = ['nombre_plantilla'];

    // Relación: Un plan tiene muchos detalles (cuotas)
    public function detalles()
    {
        return $this->hasMany(DetallePlanDePago::class, 'plan_de_pagos_id');
    }
}