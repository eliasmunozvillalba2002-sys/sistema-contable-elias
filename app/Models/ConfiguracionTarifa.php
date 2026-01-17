<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ConfiguracionTarifa extends Model
{
    use HasFactory;

    protected $table = 'configuracion_tarifas';

    protected $fillable = [
        'grado_id',
        'nombre_concepto',
        'monto_total_bruto',
        'plan_de_pagos_id', // 👈 Clave foránea importante
        'cuenta_ingreso_id',
    ];

    // RELACIONES

    public function PlanDePago(): BelongsTo // 👈 Nombre de la función en singular
    {
        // Usamos PlanDePago::class (Singular, que coincide con el archivo del Paso 1)
        return $this->belongsTo(PlanDePago::class, 'plan_de_pagos_id');
    }
    
    public function cuentaIngreso(): BelongsTo
    {
        return $this->belongsTo(PlanCuenta::class, 'cuenta_ingreso_id');
    }
    
    public function grado(): BelongsTo
    {
        return $this->belongsTo(Grado::class, 'grado_id');
    }
}