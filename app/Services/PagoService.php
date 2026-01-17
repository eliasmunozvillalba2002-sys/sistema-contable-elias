<?php

namespace App\Services;

use App\Models\Pago;
use App\Models\Deuda;
use App\Models\DetallePago;
use App\Models\RegistroDescuento;
use Illuminate\Support\Facades\DB;
use Exception;

class PagoService
{
    /**
     * Crear un pago con soporte para múltiples deudas y pagos parciales
     * 
     * @param int $estudiante_id
     * @param array $deudas_a_pagar Array con ['deuda_id' => monto_a_pagar, ...]
     * @param string $metodo_pago
     * @param int $usuario_id
     * @param float $descuento_total
     * @param string $observaciones
     * @return Pago
     */
    public function crearPago(
        $estudiante_id,
        $deudas_a_pagar,
        $metodo_pago = 'Efectivo',
        $usuario_id = null,
        $descuento_total = 0,
        $observaciones = null,
        $referencia_externa = null
    )
    {
        try {
            DB::beginTransaction();

            // Validaciones previas
            $this->validarDeudas($deudas_a_pagar);
            
            // Calcular montos
            $monto_subtotal = array_sum($deudas_a_pagar);
            $monto_total = $monto_subtotal - $descuento_total;

            if ($monto_total < 0) {
                throw new Exception("El monto total no puede ser negativo");
            }

            // Generar número de recibo secuencial
            $numero_recibo = $this->generarNumeroRecibo();

            // Crear la cabecera del pago
            $pago = Pago::create([
                'estudiante_id' => $estudiante_id,
                'numero_recibo' => $numero_recibo,
                'fecha_pago' => now(),
                'monto_subtotal' => $monto_subtotal,
                'descuento_total' => $descuento_total,
                'monto_total' => $monto_total,
                'metodo_pago' => $metodo_pago,
                'usuario_id' => $usuario_id ?? auth()->id() ?? 1,
                'estado_pago' => 'Completado',
                'observaciones' => $observaciones,
                'referencia_externa' => $referencia_externa,
            ]);

            // Procesar cada deuda
            $montoDescuentoPorDeuda = $this->distribuirDescuento($deudas_a_pagar, $descuento_total);

            foreach ($deudas_a_pagar as $deuda_id => $monto_a_pagar) {
                $deuda = Deuda::findOrFail($deuda_id);

                // Validar que el monto a pagar sea válido
                if ($monto_a_pagar > $deuda->saldo_pendiente) {
                    throw new Exception("Monto a pagar ({$monto_a_pagar}) excede el saldo pendiente ({$deuda->saldo_pendiente}) de la deuda {$deuda_id}");
                }

                // Guardar saldo anterior
                $saldo_anterior = $deuda->saldo_pendiente;

                // Descuento aplicado a esta deuda específica
                $descuento_deuda = $montoDescuentoPorDeuda[$deuda_id] ?? 0;

                // Actualizar saldo pendiente de la deuda
                $deuda->saldo_pendiente -= $monto_a_pagar;
                $deuda->saldo_pendiente = max(0, $deuda->saldo_pendiente);
                
                // Actualizar estado
                $estado_anterior = $deuda->estado;
                $deuda->actualizarEstado();
                $deuda->save();

                // Crear detalle del pago
                DetallePago::create([
                    'pago_id' => $pago->id,
                    'deuda_id' => $deuda->id,
                    'monto_pagado' => $monto_a_pagar,
                    'descuento_aplicado' => $descuento_deuda,
                    'saldo_anterior' => $saldo_anterior,
                    'saldo_posterior' => $deuda->saldo_pendiente,
                ]);

                // Registrar en auditoría
                $deuda->registrarAuditoria(
                    'pago_registrado',
                    $saldo_anterior,
                    $deuda->saldo_pendiente,
                    $estado_anterior,
                    $deuda->estado,
                    $usuario_id ?? auth()->id() ?? 1,
                    "Pago recibo #{$numero_recibo}. Monto: {$monto_a_pagar}, Descuento: {$descuento_deuda}"
                );
            }

            DB::commit();

            return $pago;

        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Validar que las deudas existan y sean válidas
     */
    private function validarDeudas($deudas_a_pagar)
    {
        if (empty($deudas_a_pagar)) {
            throw new Exception("Debe seleccionar al menos una deuda para pagar");
        }

        foreach ($deudas_a_pagar as $deuda_id => $monto) {
            $deuda = Deuda::find($deuda_id);
            
            if (!$deuda) {
                throw new Exception("Deuda {$deuda_id} no existe");
            }

            if ($deuda->saldo_pendiente <= 0) {
                throw new Exception("Deuda {$deuda_id} ya está completamente pagada");
            }

            if ($monto <= 0) {
                throw new Exception("El monto para la deuda {$deuda_id} debe ser mayor a 0");
            }
        }
    }

    /**
     * Generar número de recibo secuencial
     */
    public function generarNumeroRecibo()
    {
        $ultimoPago = Pago::orderBy('id', 'desc')->first();
        $numero = ($ultimoPago ? intval(substr($ultimoPago->numero_recibo, -6)) : 0) + 1;
        
        // Formato: REC-000001, REC-000002, etc
        return 'REC-' . str_pad($numero, 6, '0', STR_PAD_LEFT);
    }

    /**
     * Distribuir el descuento total entre las deudas (proporcionalmente)
     */
    private function distribuirDescuento($deudas_a_pagar, $descuento_total)
    {
        $distribucion = [];
        $monto_subtotal = array_sum($deudas_a_pagar);

        if ($monto_subtotal == 0 || $descuento_total == 0) {
            foreach ($deudas_a_pagar as $deuda_id => $monto) {
                $distribucion[$deuda_id] = 0;
            }
            return $distribucion;
        }

        // Distribuir proporcionalmente
        foreach ($deudas_a_pagar as $deuda_id => $monto) {
            $porcentaje = ($monto / $monto_subtotal);
            $distribucion[$deuda_id] = round($descuento_total * $porcentaje, 2);
        }

        return $distribucion;
    }

    /**
     * Anular un pago completamente
     */
    public function anularPago($pago_id, $razon, $usuario_id = null)
    {
        try {
            DB::beginTransaction();

            $pago = Pago::findOrFail($pago_id);

            if ($pago->estado_pago === 'Anulado') {
                throw new Exception("Este pago ya ha sido anulado");
            }

            // Anular el pago
            $pago->anular($razon, $usuario_id ?? auth()->id() ?? 1);

            DB::commit();

            return $pago;

        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Obtener deudas pendientes de un estudiante
     */
    public function obtenerDeudasPendientes($estudiante_id)
    {
        return Deuda::where('estudiante_id', $estudiante_id)
            ->whereIn('estado', ['Pendiente', 'Pagado Parcial'])
            ->with('tarifa')
            ->orderBy('fecha_vencimiento', 'asc')
            ->get();
    }

    /**
     * Obtener resumen de estado de cuenta
     */
    public function obtenerEstadoCuenta($estudiante_id)
    {
        $deudas = Deuda::where('estudiante_id', $estudiante_id)->get();

        return [
            'total_deuda' => $deudas->sum('saldo_pendiente'),
            'deudas_pendientes' => $deudas->whereIn('estado', ['Pendiente', 'Pagado Parcial'])->count(),
            'deudas_vencidas' => $deudas->where('estado', 'Pendiente')->filter(fn($d) => $d->estaVencida())->count(),
            'deudas_pagadas' => $deudas->where('estado', 'Pagado Total')->count(),
            'deudas' => $deudas,
        ];
    }
}
