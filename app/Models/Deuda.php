<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Deuda extends Model
{
    use HasFactory;

    protected $table = 'deudas';

    /**
     * Atributos que se pueden asignar masivamente.
     */
    protected $fillable = [
        'estudiante_id',
        'matricula_id',
        'tarifa_id',
        'periodo',
        'fecha_vencimiento',
        'monto_bruto',
        'descuento_fijo_monto',
        'monto_a_pagar',
        'saldo_pendiente',
        'estado',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'fecha_vencimiento' => 'datetime',
    ];

    // =================== RELACIONES ===================

    public function estudiante(): BelongsTo
    {
        return $this->belongsTo(Estudiante::class);
    }

    public function matricula(): BelongsTo
    {
        return $this->belongsTo(Matricula::class);
    }

    public function tarifa(): BelongsTo
    {
        return $this->belongsTo(ConfiguracionTarifa::class, 'tarifa_id');
    }

    public function pagoDetalles(): HasMany
    {
        return $this->hasMany(DetallePago::class);
    }

    public function registrosAuditoria(): HasMany
    {
        return $this->hasMany(AuditoriaDeuda::class);
    }

    // =================== MÉTODOS DE ESTADO ===================

    /**
     * Obtener el estado actual de la deuda basado en el saldo
     */
    public function actualizarEstado()
    {
        if ($this->saldo_pendiente <= 0) {
            $this->estado = 'Pagado Total';
        } elseif ($this->saldo_pendiente < $this->monto_a_pagar) {
            $this->estado = 'Pagado Parcial';
        } else {
            $this->estado = 'Pendiente';
        }
        return $this;
    }

    /**
     * Verificar si la deuda está vencida
     */
    public function estaVencida()
    {
        return $this->fecha_vencimiento < now() && $this->saldo_pendiente > 0;
    }

    /**
     * Obtener días de vencimiento (negativo = vencido)
     */
    public function obtenerDiasAlVencimiento()
    {
        return $this->fecha_vencimiento->diffInDays(now(), false);
    }

    /**
     * Verificar si está totalmente pagada
     */
    public function estaPagada()
    {
        return $this->saldo_pendiente <= 0;
    }

    /**
     * Verificar si está pagada parcialmente
     */
    public function estaPagadaParcial()
    {
        return $this->saldo_pendiente > 0 && $this->saldo_pendiente < $this->monto_a_pagar;
    }

    /**
     * Obtener el porcentaje pagado
     */
    public function obtenerPorcentajePagado()
    {
        if ($this->monto_a_pagar == 0) return 0;
        return (($this->monto_a_pagar - $this->saldo_pendiente) / $this->monto_a_pagar) * 100;
    }

    // =================== MÉTODOS DE PAGO ===================

    /**
     * Registrar un pago parcial o total
     */
    public function registrarPago($montoPagado, $descuento = 0, $observaciones = null)
    {
        // Validar que no pague más de lo adeudado
        if ($montoPagado > $this->saldo_pendiente) {
            throw new \Exception("No puede pagar más de lo adeudado. Saldo: {$this->saldo_pendiente}");
        }

        // Guardar saldo anterior para auditoría
        $saldoAnterior = $this->saldo_pendiente;

        // Actualizar saldo
        $this->saldo_pendiente -= $montoPagado;
        $this->saldo_pendiente = max(0, $this->saldo_pendiente); // Evitar negativos
        
        // Actualizar estado automáticamente
        $this->actualizarEstado();

        // Guardar
        $this->save();

        // Registrar en auditoría
        $this->registrarAuditoria(
            'pago_registrado',
            $saldoAnterior,
            $this->saldo_pendiente,
            'Pendiente',
            $this->estado,
            auth()->id() ?? 1,
            "Monto pagado: {$montoPagado}, Descuento: {$descuento}. {$observaciones}"
        );

        return $this;
    }

    /**
     * Aplicar un descuento a la deuda
     */
    public function aplicarDescuento($montoDescuento, $razon, $usuarioId = null)
    {
        if ($montoDescuento <= 0) {
            throw new \Exception("El descuento debe ser mayor a 0");
        }

        if ($montoDescuento > $this->saldo_pendiente) {
            throw new \Exception("El descuento no puede ser mayor al saldo pendiente");
        }

        $saldoAnterior = $this->saldo_pendiente;
        $this->saldo_pendiente -= $montoDescuento;
        $this->actualizarEstado();
        $this->save();

        // Registrar descuento
        RegistroDescuento::create([
            'deuda_id' => $this->id,
            'usuario_id' => $usuarioId ?? auth()->id() ?? 1,
            'monto_descuento' => $montoDescuento,
            'tipo_descuento' => 'Monto Fijo',
            'valor_aplicado' => $montoDescuento,
            'razon' => $razon,
            'fecha_descuento' => now(),
        ]);

        // Registrar en auditoría
        $this->registrarAuditoria(
            'descuento_aplicado',
            $saldoAnterior,
            $this->saldo_pendiente,
            'Pendiente',
            $this->estado,
            $usuarioId ?? auth()->id() ?? 1,
            "Descuento de {$montoDescuento}: {$razon}"
        );

        return $this;
    }

    /**
     * Obtener el historial de pagos de esta deuda
     */
    public function obtenerHistorialPagos()
    {
        return $this->pagoDetalles()
            ->join('pagos', 'detalle_pagos.pago_id', '=', 'pagos.id')
            ->select('detalle_pagos.*', 'pagos.fecha_pago', 'pagos.numero_recibo', 'pagos.metodo_pago')
            ->orderBy('pagos.fecha_pago', 'desc')
            ->get();
    }

    // =================== MÉTODOS DE AUDITORÍA ===================

    /**
     * Registrar cambios en la deuda para auditoría
     */
    public function registrarAuditoria($accion, $saldoAnterior, $saldoNuevo, $estadoAnterior = null, $estadoNuevo = null, $usuarioId = null, $detalles = null)
    {
        AuditoriaDeuda::create([
            'deuda_id' => $this->id,
            'usuario_id' => $usuarioId ?? auth()->id() ?? 1,
            'accion' => $accion,
            'saldo_anterior' => $saldoAnterior,
            'saldo_nuevo' => $saldoNuevo,
            'estado_anterior' => $estadoAnterior,
            'estado_nuevo' => $estadoNuevo,
            'detalles' => $detalles,
            'ip_address' => request()->ip() ?? 'Sistema',
        ]);
    }
}