<?php

namespace App\Traits;

use App\Models\Matricula;
use App\Models\Deuda;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

trait GeneradorDeudaTrait
{
    /**
     * Genera automáticamente las deudas según el Plan de Pagos vinculado a la Matrícula.
     *
     * @param Matricula $matricula La instancia de la Matrícula recién creada o actualizada.
     * @return void
     */
    protected function generarDeudasPagar(Matricula $matricula): void
    {
        // 1. Obtener la Tarifa de Pensión vinculada
        $tarifa = $matricula->tarifa;

        if (!$tarifa) {
            Log::warning("La Matrícula #{$matricula->id} no tiene una Tarifa (ConfiguracionTarifa) asignada.");
            return; // No genera deuda si no hay tarifa
        }
        
        // 2. Obtener los detalles de las cuotas del plan
        if (!$tarifa->PlanDePago) {
            Log::warning("La Tarifa #{$tarifa->id} '{$tarifa->nombre_concepto}' no tiene un Plan de Pagos asignado.");
            return; // No genera deuda si no hay plan
        }
        
        $detallesPlan = $tarifa->PlanDePago->detalles ?? collect(); 

        if ($detallesPlan->isEmpty()) {
            Log::warning("La Tarifa '{$tarifa->nombre_concepto}' no tiene Cuotas (Detalles) configuradas en su Plan de Pagos.");
            return; // No genera deuda si no hay detalles
        }

        $anioLectivo = $matricula->anio_lectivo;
        $montoTotalBruto = $tarifa->monto_total_bruto;
        $porcentajeDescuento = $matricula->descuento_fijo_porcentaje ?? 0;

        // 3. Calcular el Monto total de Descuento Fijo
        $descuentoFijoMontoTotal = ($montoTotalBruto * $porcentajeDescuento) / 100;

        // 4. Iterar y Crear las Deudas basadas en los porcentajes
        foreach ($detallesPlan as $detalleCuota) {
            
            // a) Calcular el monto BRUTO de esta cuota
            $montoBrutoCuota = ($montoTotalBruto * $detalleCuota->porcentaje_del_total) / 100;
            
            // b) Calcular el monto de DESCUENTO de esta cuota (proporcional al porcentaje)
            $montoDescuentoCuota = ($descuentoFijoMontoTotal * $detalleCuota->porcentaje_del_total) / 100;
            
            // c) Monto Neto a Pagar
            $montoAPagar = $montoBrutoCuota - $montoDescuentoCuota;
            
            // d) Fecha de Vencimiento - Manejo seguro de fechas
            // Validar que el día sea válido para el mes
            $diaVencimiento = (int)$detalleCuota->dia_vencimiento;
            $mesVencimiento = (int)$detalleCuota->mes_vencimiento;
            
            // Obtener el número de días del mes usando el método correcto
            $primerDiaDelMes = Carbon::create($anioLectivo, $mesVencimiento, 1);
            $diasDelMes = $primerDiaDelMes->copy()->endOfMonth()->day;
            
            // Si el día es mayor que los días disponibles, usar el último día del mes
            if ($diaVencimiento > $diasDelMes) {
                $diaVencimiento = $diasDelMes;
            }
            
            $fechaVencimiento = Carbon::create($anioLectivo, $mesVencimiento, $diaVencimiento);
            
            // e) Crear el registro de Deuda
            Deuda::create([
                'estudiante_id' => $matricula->estudiante_id,
                'matricula_id' => $matricula->id,
                'tarifa_id' => $tarifa->id,
                'periodo' => $detalleCuota->nombre_cuota . ' ' . $anioLectivo,
                'fecha_vencimiento' => $fechaVencimiento,
                'monto_bruto' => $montoBrutoCuota,
                'descuento_fijo_monto' => $montoDescuentoCuota,
                'monto_a_pagar' => $montoAPagar,
                'saldo_pendiente' => $montoAPagar,
                'estado' => 'Pendiente',
            ]);
        }
    }
}