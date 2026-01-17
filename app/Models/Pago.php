<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pago extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'estudiante_id', 
        'numero_recibo', 
        'fecha_pago', 
        'monto_subtotal',
        'descuento_total',
        'monto_total', 
        'metodo_pago', 
        'usuario_id', 
        'estado_pago',
        'observaciones',
        'referencia_externa',
        'fecha_anulacion',
        'usuario_anulacion_id',
        'razon_anulacion'
    ];

    protected $dates = ['fecha_pago', 'fecha_anulacion', 'created_at', 'updated_at', 'deleted_at'];

    // =================== RELACIONES ===================

    public function estudiante() {
        return $this->belongsTo(Estudiante::class);
    }

    public function detalles() {
        return $this->hasMany(DetallePago::class);
    }
    
    public function usuario() {
        return $this->belongsTo(Usuarios::class, 'usuario_id');
    }

    public function usuarioAnulacion() {
        return $this->belongsTo(Usuarios::class, 'usuario_anulacion_id');
    }

    // =================== MÉTODOS ÚTILES ===================

    /**
     * Anular un pago completamente
     */
    public function anular($razon, $usuarioId)
    {
        $this->update([
            'estado_pago' => 'Anulado',
            'fecha_anulacion' => now(),
            'usuario_anulacion_id' => $usuarioId,
            'razon_anulacion' => $razon,
        ]);

        // Revertir los detalles del pago
        foreach ($this->detalles as $detalle) {
            $deuda = $detalle->deuda;
            $deuda->saldo_pendiente = $detalle->saldo_anterior;
            $deuda->estado = 'Pendiente';
            $deuda->save();

            // Registrar en auditoría
            $deuda->registrarAuditoria('anulacion_pago', $detalle->saldo_anterior, $deuda->saldo_pendiente, 'Pendiente', $usuarioId);
        }
    }

    /**
     * Obtener monto total pagado en este recibo
     */
    public function obtenerMontoPagado()
    {
        return $this->detalles()->sum('monto_pagado');
    }

    /**
     * Obtener cantidad de deudas cubiertas
     */
    public function cantidadDeudasCubiertas()
    {
        return $this->detalles()->distinct('deuda_id')->count();
    }

    /**
     * Verificar si el pago está completado
     */
    public function estaPagado()
    {
        return $this->estado_pago === 'Completado';
    }
}