<?php

/**
 * =====================================================
 * EJEMPLOS DE USO - MÓDULO DE PAGOS MEJORADO
 * =====================================================
 * 
 * Este archivo contiene ejemplos prácticos de cómo usar
 * el nuevo sistema de pagos con soporte para pagos parciales,
 * descuentos y auditoría.
 * 
 * @author Sistema Contable
 * @version 2.0
 */

// =====================================================
// 1. CREAR UN PAGO SIMPLE (PAGO TOTAL)
// =====================================================

use App\Services\PagoService;
use App\Models\Deuda;

// Inyectar el servicio en tu controlador:
class MiControlador extends Controller 
{
    protected $pagoService;
    
    public function __construct(PagoService $pagoService)
    {
        $this->pagoService = $pagoService;
    }
}

// Crear pago total
$pago = $this->pagoService->crearPago(
    estudiante_id: 1,
    deudas_a_pagar: [
        1 => 1000,  // Deuda ID 1: pagar $1000
        2 => 500,   // Deuda ID 2: pagar $500
    ],
    metodo_pago: 'Efectivo',
    usuario_id: auth()->id(),
    descuento_total: 0,
    observaciones: 'Pago en ventanilla'
);

// Resultado:
// $pago->numero_recibo = 'REC-000001'
// $pago->monto_total = 1500
// Deudas: saldo_pendiente = 0, estado = 'Pagado Total'


// =====================================================
// 2. CREAR PAGO PARCIAL (LO NUEVO!)
// =====================================================

// Estudiante con deuda de $1000, paga solo $300
$pago = $this->pagoService->crearPago(
    estudiante_id: 1,
    deudas_a_pagar: [
        1 => 300,  // Paga $300 de los $1000
    ],
    metodo_pago: 'Transferencia',
    usuario_id: auth()->id(),
    descuento_total: 0,
    referencia_externa: 'Transf. Bancolombia #123456'
);

// Resultado:
// $pago->numero_recibo = 'REC-000002'
// Deuda ID 1:
//   - saldo_pendiente = 700 (1000 - 300)
//   - estado = 'Pagado Parcial'
// AuditoriaDeuda registra automáticamente el cambio


// =====================================================
// 3. PAGO CON DESCUENTO
// =====================================================

// Pagar 2 deudas ($1000 + $2000) con descuento de $300
$pago = $this->pagoService->crearPago(
    estudiante_id: 1,
    deudas_a_pagar: [
        1 => 1000,
        2 => 2000,
    ],
    metodo_pago: 'Efectivo',
    usuario_id: auth()->id(),
    descuento_total: 300,  // $300 descuento total
    observaciones: 'Beca por buen rendimiento'
);

// El descuento se distribuye proporcionalmente:
// - Deuda 1: $100 descuento (1000/3000 * 300)
// - Deuda 2: $200 descuento (2000/3000 * 300)
// 
// Resultado final:
// Deuda 1: paga $900 de $1000
// Deuda 2: paga $1800 de $2000
// $pago->monto_total = 2700 (3000 - 300)


// =====================================================
// 4. PAGO PARCIAL CON DESCUENTO
// =====================================================

// Lo más realista: pago parcial con descuento
$pago = $this->pagoService->crearPago(
    estudiante_id: 1,
    deudas_a_pagar: [
        1 => 500,  // Pago parcial de $500
    ],
    metodo_pago: 'Tarjeta',
    usuario_id: auth()->id(),
    descuento_total: 50,  // $50 descuento
    observaciones: 'Promo de Enero'
);

// Resultado:
// Deuda 1:
//   - original: $1000
//   - pago: $500
//   - descuento: $50
//   - saldo_pendiente: $450 (1000 - 500 - 50)
//   - estado: 'Pagado Parcial'


// =====================================================
// 5. TRABAJAR CON MODELOS DIRECTAMENTE
// =====================================================

$deuda = Deuda::find(1);  // Deuda con saldo $1000

// Registrar pago directo en modelo
$deuda->registrarPago(
    montoPagado: 250,
    descuento: 50,
    observaciones: 'Pago parcial'
);

// Ahora:
// $deuda->saldo_pendiente = 700
// $deuda->estado = 'Pagado Parcial'
// $deuda->registrosAuditoria contiene el registro


// =====================================================
// 6. APLICAR DESCUENTO MANUAL
// =====================================================

$deuda = Deuda::find(1);  // Deuda con saldo $1000

$deuda->aplicarDescuento(
    montoDescuento: 100,
    razon: 'Cortesía administrativa',
    usuarioId: auth()->id()
);

// Resultado:
// $deuda->saldo_pendiente = 900
// RegistroDescuento registra el descuento
// AuditoriaDeuda registra el cambio


// =====================================================
// 7. ANULAR UN PAGO
// =====================================================

$pagoId = 1;
$this->pagoService->anularPago(
    pago_id: $pagoId,
    razon: 'Error del operador - se registró el pago duplicado',
    usuario_id: auth()->id()
);

// Resultado:
// Pago ID 1:
//   - estado_pago = 'Anulado'
//   - fecha_anulacion = now()
//   - usuario_anulacion_id = auth()->id()
//   - razon_anulacion = 'Error del operador...'
// 
// Deudas asociadas:
//   - saldo_pendiente se REVIERTE al valor anterior
//   - estado se RESTAURA al anterior
//   - AuditoriaDeuda registra la anulación


// =====================================================
// 8. OBTENER DEUDAS PENDIENTES
// =====================================================

$deudas = $this->pagoService->obtenerDeudasPendientes(
    estudiante_id: 1
);

// Retorna Collection de deudas en estado:
// 'Pendiente' o 'Pagado Parcial'

foreach ($deudas as $deuda) {
    echo $deuda->periodo;  // "2026-01"
    echo $deuda->saldo_pendiente;  // 500
    echo $deuda->estado;  // "Pagado Parcial"
    echo $deuda->estaVencida();  // true/false
    echo $deuda->obtenerPorcentajePagado();  // 75.5
}


// =====================================================
// 9. OBTENER ESTADO DE CUENTA
// =====================================================

$estadoCuenta = $this->pagoService->obtenerEstadoCuenta(
    estudiante_id: 1
);

// Resultado:
$estadoCuenta = [
    'total_deuda' => 5000.00,        // Sum de saldos pendientes
    'deudas_pendientes' => 3,        // Cantidad de Pendiente + Parcial
    'deudas_vencidas' => 1,          // Cantidad vencidas
    'deudas_pagadas' => 2,           // Cantidad Pagado Total
    'deudas' => [...],               // Collection de todas
];


// =====================================================
// 10. TRABAJAR CON MÉTODOS DEL MODELO DEUDA
// =====================================================

$deuda = Deuda::find(1);

// Información del estado
$deuda->estaVencida();                    // true/false
$deuda->estaPagada();                     // true/false
$deuda->estaPagadaParcial();              // true/false
$deuda->obtenerDiasAlVencimiento();       // -5 (vencida hace 5 días)
$deuda->obtenerPorcentajePagado();        // 75.5

// Actualizar estado automáticamente
$deuda->actualizarEstado();  // Marca como Pagado Total si saldo <= 0

// Ver historial de pagos
$pagos = $deuda->obtenerHistorialPagos();
// Retorna:
// - fecha_pago
// - numero_recibo
// - monto_pagado
// - metodo_pago


// =====================================================
// 11. VALIDACIONES AUTOMÁTICAS
// =====================================================

try {
    // Intentar pagar más de lo adeudado
    $this->pagoService->crearPago(
        estudiante_id: 1,
        deudas_a_pagar: [1 => 2000],  // Deuda tiene $1000
        metodo_pago: 'Efectivo',
        usuario_id: auth()->id()
    );
} catch (\Exception $e) {
    // Exception: "Monto a pagar (2000) excede el saldo pendiente (1000)..."
    echo $e->getMessage();
}


// =====================================================
// 12. NÚMEROS DE RECIBO SECUENCIALES
// =====================================================

// El sistema genera automáticamente:
// REC-000001
// REC-000002
// REC-000003
// ...

// Método para obtener próximo:
$proximoRecibo = $this->pagoService->generarNumeroRecibo();
// Retorna: "REC-000004"


// =====================================================
// 13. API JSON (AJAX)
// =====================================================

// En tu vista JavaScript:
fetch('/api/pagos/deudas/1')
    .then(r => r.json())
    .then(data => {
        // data.deudas contiene:
        // [
        //   {
        //     id: 1,
        //     periodo: "2026-01",
        //     monto_a_pagar: 1000,
        //     saldo_pendiente: 500,
        //     estado: "Pagado Parcial",
        //     fecha_vencimiento: "15/01/2026",
        //     dias_vencimiento: -1,
        //     tarifa: "Pensión"
        //   },
        //   ...
        // ]
    });


// =====================================================
// 14. VALIDAR PAGO ANTES DE PROCESAR
// =====================================================

fetch('/api/pagos/validar', {
    method: 'POST',
    body: JSON.stringify({
        deudas_seleccionadas: ['1:300', '2:500'],
        descuento_total: 50
    })
})
.then(r => r.json())
.then(data => {
    // {
    //   success: true,
    //   monto_subtotal: 800,
    //   monto_total: 750,
    //   cantidad_deudas: 2
    // }
});


// =====================================================
// 15. AUDITORÍA - VER HISTORIAL
// =====================================================

$deuda = Deuda::find(1);

// Ver todos los cambios
foreach ($deuda->registrosAuditoria as $registro) {
    echo $registro->accion;              // "pago_registrado"
    echo $registro->saldo_anterior;      // 1000
    echo $registro->saldo_nuevo;         // 700
    echo $registro->usuario->nombre;     // "Juan Pérez"
    echo $registro->created_at;          // "2026-01-16 14:30:00"
    echo $registro->ip_address;          // "192.168.1.100"
    echo $registro->detalles;            // "Pago recibo #REC-000001..."
}


// =====================================================
// 16. DESCUENTOS - VER REGISTRO
// =====================================================

// Ver todos los descuentos aplicados a una deuda
foreach ($deuda->registrosDescuentos as $desc) {
    echo $desc->tipo_descuento;       // "Monto Fijo", "Porcentaje", "Beca"
    echo $desc->obtenerMontoFormato();  // "$100" o "10%"
    echo $desc->razon;                // "Cortesía de la institución"
    echo $desc->usuario->nombre;      // "María Admin"
}


// =====================================================
// TIPS Y BUENAS PRÁCTICAS
// =====================================================

/**
 * 1. SIEMPRE USAR EL SERVICIO
 *    - El PagoService garantiza consistencia de datos
 *    - Usa transacciones para evitar registros incompletos
 * 
 * 2. VALIDAR ANTES DE CREAR PAGO
 *    - Usa /api/pagos/validar en el frontend
 *    - El controlador valida nuevamente por seguridad
 * 
 * 3. AUDITORÍA AUTOMÁTICA
 *    - No necesitas registrar manualmente
 *    - Se registra: quién, cuándo, qué cambió, desde dónde
 * 
 * 4. MANEJO DE EXCEPCIONES
 *    - Siempre usa try-catch al crear pagos
 *    - Las excepciones dan mensajes descriptivos
 * 
 * 5. NÚMEROS ÚNICOS
 *    - numero_recibo es UNIQUE
 *    - No puede haber dos recibos con el mismo número
 * 
 * 6. SOFT DELETES
 *    - Los pagos no se eliminan, se "marcan como eliminados"
 *    - Útil para auditoría
 * 
 * 7. DESCUENTOS DISTRIBUIDOS
 *    - Los descuentos se distribuyen proporcionalmente
 *    - Cada deuda recibe una parte del descuento
 */

?>
