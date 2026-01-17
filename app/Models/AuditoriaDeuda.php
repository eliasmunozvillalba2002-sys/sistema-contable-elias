<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditoriaDeuda extends Model
{
    protected $table = 'auditoria_deudas';

    protected $fillable = [
        'deuda_id',
        'usuario_id',
        'accion',
        'saldo_anterior',
        'saldo_nuevo',
        'estado_anterior',
        'estado_nuevo',
        'detalles',
        'ip_address',
    ];

    protected $dates = ['created_at', 'updated_at'];

    // =================== RELACIONES ===================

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
     * Obtener descripción legible de la acción
     */
    public function obtenerDescripcionAccion()
    {
        $acciones = [
            'pago_registrado' => 'Pago Registrado',
            'descuento_aplicado' => 'Descuento Aplicado',
            'anulacion_pago' => 'Anulación de Pago',
            'ajuste_manual' => 'Ajuste Manual',
            'cambio_estado' => 'Cambio de Estado',
        ];

        return $acciones[$this->accion] ?? ucfirst(str_replace('_', ' ', $this->accion));
    }

    /**
     * Obtener el cambio de saldo
     */
    public function obtenerDiferenciaSaldo()
    {
        return $this->saldo_anterior - $this->saldo_nuevo;
    }

    /**
     * Verificar si fue una reducción del saldo
     */
    public function fueReduccion()
    {
        return $this->obtenerDiferenciaSaldo() > 0;
    }
}
