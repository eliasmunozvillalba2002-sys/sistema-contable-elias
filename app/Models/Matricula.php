<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Matricula extends Model
{
    use HasFactory;

    protected $fillable = [
        'estudiante_id', 
        'fecha_matricula', 
        'anio_lectivo',
        'estado',
        'fecha_retiro',
        
        // --- CAMPOS NUEVOS (DEBEN ESTAR AQUÍ) ---
        'grado_id',                  // 👈 AGREGAR
        'grupo_id',                  // 👈 AGREGAR
        'tarifa_id',                 // 👈 AGREGAR
        'descuento_fijo_porcentaje', // 👈 AGREGAR

        // Campos antiguos (si aún los usas)
        'ciclo', 
        'grupo', 
        'semestre',
    ];
    
    // ... resto del código ...
    
    // ⚠️ Asegúrate de tener la relación 'grado' si tu Trait la usa
    public function grado()
    {
        return $this->belongsTo(Grado::class);
    }

    // ⚠️ Y la relación 'tarifa'
    public function tarifa()
    {
        return $this->belongsTo(ConfiguracionTarifa::class, 'tarifa_id');
    }
}