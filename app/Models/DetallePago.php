<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetallePago extends Model
{
    protected $table = 'detalle_pagos';
    
    protected $fillable = [
        'pago_id', 
        'deuda_id', 
        'monto_pagado',
        'descuento_aplicado',
        'saldo_anterior',
        'saldo_posterior'
    ];

    // =================== RELACIONES ===================

    public function pago() {
        return $this->belongsTo(Pago::class);
    }

    public function deuda() {
        return $this->belongsTo(Deuda::class);
    }

    // =================== MÉTODOS ÚTILES ===================

    /**
     * Obtener el monto neto pagado (monto_pagado - descuento)
     */
    public function obtenerMontoNeto()
    {
        return $this->monto_pagado - ($this->descuento_aplicado ?? 0);
    }

    /**
     * Verificar si fue un pago parcial
     */
    public function esParciał()
    {
        return $this->saldo_posterior > 0;
    }

    /**
     * Obtener el porcentaje del monto cubierto
     */
    public function obtenerPorcentajeCubierto()
    {
        $deudaOriginal = $this->saldo_anterior + $this->monto_pagado;
        return ($this->monto_pagado / $deudaOriginal) * 100;
    }
}