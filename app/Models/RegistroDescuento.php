<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RegistroDescuento extends Model
{
    protected $table = 'registro_descuentos';

    protected $fillable = [
        'pago_id',
        'deuda_id',
        'usuario_id',
        'monto_descuento',
        'tipo_descuento',
        'valor_aplicado',
        'razon',
        'fecha_descuento',
    ];

    protected $dates = ['fecha_descuento', 'created_at', 'updated_at'];

    // =================== RELACIONES ===================

    public function pago()
    {
        return $this->belongsTo(Pago::class);
    }

    public function deuda()
    {
        return $this->belongsTo(Deuda::class);
    }

    public function usuario()
    {
        return $this->belongsTo(Usuarios::class);
    }

    // =================== MÉTODOS ÚTILES ===================

    /**
     * Obtener texto descriptivo del tipo de descuento
     */
    public function obtenerDescripcionTipo()
    {
        $tipos = [
            'Porcentaje' => 'Descuento por Porcentaje',
            'Monto Fijo' => 'Descuento por Monto Fijo',
            'Cortesia' => 'Cortesía de la Institución',
            'Beca' => 'Beca Estudiantil'
        ];

        return $tipos[$this->tipo_descuento] ?? $this->tipo_descuento;
    }

    /**
     * Obtener el monto formateado
     */
    public function obtenerMontoFormato()
    {
        if ($this->tipo_descuento === 'Porcentaje') {
            return "{$this->valor_aplicado}%";
        }
        return "$ {$this->monto_descuento}";
    }
}
