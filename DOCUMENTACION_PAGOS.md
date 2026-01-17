# 🎯 Mejora del Módulo de Pagos - Documentación Técnica

## 📋 Resumen de Cambios

Se ha implementado un **sistema profesional de pagos** con soporte completo para **pagos parciales**, **auditoría**, **descuentos** y **control de deudas**. El módulo es robusto, escalable y sigue las mejores prácticas de Laravel.

---

## 🆕 Archivos Creados

### 1. **Migration Mejorada**
- **Archivo**: `database/migrations/2025_01_16_000001_improve_pagos_system.php`
- **Descripción**: Nueva estructura de BD con:
  - Tabla `pagos`: Mejorada con campos de descuento, auditoría y anulación
  - Tabla `detalle_pagos`: Ahora captura saldo anterior/posterior para pagos parciales
  - Tabla `registro_descuentos`: Tracking de todos los descuentos aplicados
  - Tabla `auditoria_deudas`: Historial completo de cambios en deudas

### 2. **Modelos Nuevos**
- **`app/Models/RegistroDescuento.php`**: Gestión de descuentos con razones y tipos
- **`app/Models/AuditoriaDeuda.php`**: Registro de cambios en deudas para auditoría

### 3. **Servicio de Negocio**
- **`app/Services/PagoService.php`**: Lógica centralizada para:
  - Crear pagos con validaciones avanzadas
  - Generar números de recibo secuenciales
  - Distribuir descuentos proporcionalmente
  - Anular pagos y revertir cambios
  - Obtener estado de cuenta

### 4. **Vista Mejorada**
- **`resources/views/pagos/index.blade.php`**: Interfaz moderna con:
  - Calculadora en tiempo real
  - Soporte para pagos parciales (entrada manual de montos)
  - Búsqueda por cédula o email
  - Resumen de estado de cuenta
  - Validaciones frontend robustas

---

## 🔄 Modelos Actualizados

### **Pago.php**
```php
// Nuevos campos
- monto_subtotal
- descuento_total
- estado_pago (Completado, Anulado, Pendiente)
- usuario_anulacion_id, fecha_anulacion, razon_anulacion

// Nuevos métodos
- anular($razon, $usuarioId)
- obtenerMontoPagado()
- cantidadDeudasCubiertas()
- estaPagado()
```

### **Deuda.php**
```php
// Nuevos métodos de estado
- actualizarEstado()          // Actualiza el estado basado en saldo
- estaVencida()               // Verifica si está vencida
- obtenerDiasAlVencimiento()  // Calcula días de vencimiento
- estaPagada()                // Boolean: saldo_pendiente <= 0
- estaPagadaParcial()         // Boolean: tiene saldo pero < monto_a_pagar
- obtenerPorcentajePagado()   // % de lo pagado

// Nuevos métodos de pago
- registrarPago($monto, $descuento, $observaciones)
- aplicarDescuento($monto, $razon, $usuarioId)
- obtenerHistorialPagos()

// Nuevos métodos de auditoría
- registrarAuditoria($accion, $saldoAnterior, $saldoNuevo, ...)
```

### **DetallePago.php**
```php
// Nuevos campos
- descuento_aplicado
- saldo_anterior
- saldo_posterior

// Nuevos métodos
- obtenerMontoNeto()
- esParciał()
- obtenerPorcentajeCubierto()
```

---

## 🎮 Controlador Actualizado

### **PagosController.php** - Nuevos métodos:

| Método | Descripción |
|--------|------------|
| `index()` | Búsqueda de estudiante y listado de deudas |
| `store()` | Procesar pago con soporte de pagos parciales |
| `verRecibo()` | Mostrar recibo en pantalla |
| `generarRecibo()` | PDF del recibo |
| `descargarRecibo()` | Descargar PDF |
| `anular()` | Anular un pago completamente |
| `obtenerDeudas()` | API JSON para AJAX |
| `validarPago()` | API de validación |
| `listado()` | Listado de pagos realizados con filtros |

---

## 🔧 Características Implementadas

### ✅ **1. Pagos Parciales**
```php
// Ahora el usuario puede pagar montos específicos por cada deuda
// Ejemplo:
- Deuda 1: $1000 → Pagar $500 (queda $500 pendiente)
- Deuda 2: $2000 → Pagar $2000 (completamente pagada)

// El sistema actualiza:
- saldo_pendiente de cada deuda
- estado → "Pagado Parcial" o "Pagado Total"
- Auditoría de cada cambio
```

### ✅ **2. Descuentos Dinámicos**
```php
// Descuentos totales distribuidos proporcionalmente:
$servicePago->crearPago(
    estudiante_id: 1,
    deudas_a_pagar: [1 => 500, 2 => 1000],
    descuento_total: 150,  // Se distribuye automáticamente
    metodo_pago: 'Efectivo'
);
```

### ✅ **3. Números de Recibo Secuenciales**
```php
// Formato automático: REC-000001, REC-000002, ...
// Método: $pagoService->generarNumeroRecibo()
```

### ✅ **4. Auditoría Completa**
```php
// Cada cambio en deudas queda registrado:
- Quién hizo el cambio (usuario_id)
- Saldo anterior y nuevo
- Fecha y hora exacta
- Dirección IP
- Detalles del cambio
- Razón o comentario

// Útil para:
- Auditorías internas
- Investigación de discrepancias
- Trazabilidad 100%
```

### ✅ **5. Anulación de Pagos**
```php
// Si se anula un pago:
// 1. Marca pago como "Anulado"
// 2. Revierte automáticamente el saldo de deudas
// 3. Restaura el estado anterior
// 4. Registra en auditoría quién lo anuló y por qué
```

### ✅ **6. Estado de Cuenta Completo**
```php
// El servicio calcula:
- Total de deuda pendiente
- Cantidad de deudas pendientes
- Cantidad de deudas vencidas
- Cantidad de deudas pagadas
- Historial de pagos por deuda
```

### ✅ **7. Calculadora en Tiempo Real**
```javascript
// El frontend:
- Calcula subtotal automáticamente
- Aplica descuentos en vivo
- Valida montos (no permitir > saldo)
- Muestra cantidad de deudas seleccionadas
- Deshabilita botón si no hay deudas
```

---

## 🛠️ Cómo Usar

### **1. Crear un Pago Normal (Total)**
```php
$pagoService = new PagoService();

$pago = $pagoService->crearPago(
    estudiante_id: 1,
    deudas_a_pagar: [1 => 1000, 2 => 500],  // Deuda 1: $1000, Deuda 2: $500
    metodo_pago: 'Efectivo',
    usuario_id: auth()->id(),
    descuento_total: 0,
    observaciones: 'Pago por ventanilla'
);

// Resultado: $pago->numero_recibo = 'REC-000001'
```

### **2. Crear Pago Parcial**
```php
$pago = $pagoService->crearPago(
    estudiante_id: 1,
    deudas_a_pagar: [1 => 500],  // Solo $500 de los $1000 adeudados
    metodo_pago: 'Transferencia',
    usuario_id: auth()->id(),
    descuento_total: 0,
    referencia_externa: 'Transferencia #123456'
);

// Resultado: 
// - Deuda 1 → saldo_pendiente = $500 (monto_a_pagar - pagado)
// - Deuda 1 → estado = 'Pagado Parcial'
// - AuditoriaDeuda registra el cambio
```

### **3. Pago con Descuento**
```php
$pago = $pagoService->crearPago(
    estudiante_id: 1,
    deudas_a_pagar: [1 => 1000, 2 => 1000],
    metodo_pago: 'Efectivo',
    usuario_id: auth()->id(),
    descuento_total: 200,  // $200 de descuento total
    observaciones: 'Cortesía por buen rendimiento'
);

// El $200 se distribuye proporcionalmente:
// - Deuda 1: $100 descuento (50% del total)
// - Deuda 2: $100 descuento (50% del total)
```

### **4. Anular Pago**
```php
$pagoService->anularPago(
    pago_id: 1,
    razon: 'Anulación por error del operador',
    usuario_id: auth()->id()
);

// Resultado:
// - Pago 1 → estado_pago = 'Anulado'
// - Deudas asociadas → saldo_pendiente restaurado
// - AuditoriaDeuda registra la anulación
```

### **5. Obtener Estado de Cuenta**
```php
$estadoCuenta = $pagoService->obtenerEstadoCuenta(estudiante_id: 1);

// Retorna:
[
    'total_deuda' => 5000.00,
    'deudas_pendientes' => 3,
    'deudas_vencidas' => 1,
    'deudas_pagadas' => 2,
    'deudas' => [...],  // Collection de todas las deudas
]
```

---

## 🗄️ Estructura de Base de Datos

### Tabla `pagos` (Mejorada)
```sql
- id
- estudiante_id
- usuario_id
- numero_recibo (UNIQUE)
- fecha_pago
- monto_subtotal
- descuento_total
- monto_total
- metodo_pago (ENUM)
- estado_pago (ENUM: Completado, Anulado, Pendiente)
- observaciones
- referencia_externa
- fecha_anulacion (nullable)
- usuario_anulacion_id (nullable)
- razon_anulacion (nullable)
- timestamps
- soft_deletes
```

### Tabla `detalle_pagos` (Mejorada)
```sql
- id
- pago_id
- deuda_id
- monto_pagado
- descuento_aplicado
- saldo_anterior
- saldo_posterior
- timestamps
```

### Tabla `registro_descuentos` (Nueva)
```sql
- id
- pago_id (nullable)
- deuda_id
- usuario_id
- monto_descuento
- tipo_descuento (ENUM: Porcentaje, Monto Fijo, Cortesía, Beca)
- valor_aplicado
- razon
- fecha_descuento
- timestamps
```

### Tabla `auditoria_deudas` (Nueva)
```sql
- id
- deuda_id
- usuario_id
- accion (ENUM: pago_registrado, descuento_aplicado, anulacion_pago, etc)
- saldo_anterior
- saldo_nuevo
- estado_anterior
- estado_nuevo
- detalles
- ip_address
- timestamps
```

---

## 🚀 Rutas Disponibles

```php
// Interfaz de pago
GET  /pagos                              → index()        [Búsqueda y formulario]
POST /pagos                              → store()        [Procesar pago]
GET  /pagos/recibo/{id}                  → verRecibo()    [Ver recibo]
GET  /pagos/recibo/{id}/descargar        → descargarRecibo() [PDF]
POST /pagos/{id}/anular                  → anular()       [Anular pago]
GET  /pagos/listado                      → listado()      [Historial]

// API (para AJAX)
GET  /api/pagos/deudas/{estudiante_id}   → obtenerDeudas()    [JSON]
POST /api/pagos/validar                  → validarPago()      [Validar]
```

---

## ✨ Próximas Mejoras (Fase 2)

- [ ] Generador de reportes PDF avanzados
- [ ] Dashboard con gráficos de recaudación
- [ ] Pagos automáticos por SMS/Email
- [ ] Integración con pasarelas de pago (MercadoPago, Paypal)
- [ ] Descuentos por volumen/periodo
- [ ] Notificaciones a estudiantes

---

## 📝 Notas Importantes

1. **Migración**: Ejecuta `php artisan migrate` para crear las nuevas tablas
2. **Servicio**: Inyecta `PagoService` en el controlador o donde lo necesites
3. **Transacciones**: El servicio usa `DB::transaction()` para garantizar consistencia
4. **Validaciones**: Se valida en controlador Y en modelo (defensa en profundidad)
5. **Auditoría**: Todos los cambios quedan registrados automáticamente

---

## 📧 Soporte

Para consultas o mejoras, revisa el archivo de documentación o contacta al equipo de desarrollo.

**Última actualización**: 16 de Enero, 2026
