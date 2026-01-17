<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlanCuenta extends Model
{
    use HasFactory;
    
    // Indica el nombre de la tabla (Laravel lo infiere, pero es buena práctica)
    protected $table = 'plan_cuentas';
    
    // Campos que pueden ser llenados masivamente
    protected $fillable = [
        'codigo',
        'nombre',
        'tipo_cuenta',
        'naturaleza',
        'es_auxiliar',
    ];
    
    // Opcional: Define los casts si quieres que ciertos campos sean de tipos específicos
    protected $casts = [
        'es_auxiliar' => 'boolean',
    ];
    
    // No necesita relaciones por ahora, ya que otras tablas lo referencian.
}