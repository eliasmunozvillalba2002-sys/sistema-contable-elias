# 📋 CHECKLIST DE INSTALACIÓN - MÓDULO DE PAGOS v2.0

## ✅ PASO A PASO PARA IMPLEMENTAR

### 1. **Ejecutar Migración** 
```bash
php artisan migrate
```
**Resultado esperado:**
- ✅ Tablas `pagos` (mejorada)
- ✅ Tabla `detalle_pagos` (mejorada)
- ✅ Tabla `registro_descuentos` (nueva)
- ✅ Tabla `auditoria_deudas` (nueva)

---

### 2. **Verificar Archivos Creados**

#### Modelos ✅
- [ ] `app/Models/Pago.php` (actualizado)
- [ ] `app/Models/Deuda.php` (actualizado)
- [ ] `app/Models/DetallePago.php` (actualizado)
- [ ] `app/Models/RegistroDescuento.php` (nuevo)
- [ ] `app/Models/AuditoriaDeuda.php` (nuevo)

#### Servicios ✅
- [ ] `app/Services/PagoService.php` (nuevo)

#### Controladores ✅
- [ ] `app/Http/Controllers/PagosController.php` (actualizado)

#### Vistas ✅
- [ ] `resources/views/pagos/index.blade.php` (actualizado)

#### Migraciones ✅
- [ ] `database/migrations/2025_01_16_000001_improve_pagos_system.php` (nuevo)

#### Rutas ✅
- [ ] `routes/web.php` (actualizado con nuevas rutas)

---

### 3. **Verificar Relaciones en Modelos**

#### Pago.php
```php
- estudiante() ✅
- detalles() ✅
- usuario() ✅
- usuarioAnulacion() ✅
```

#### Deuda.php
```php
- estudiante() ✅
- matricula() ✅
- tarifa() ✅
- pagoDetalles() ✅
- registrosAuditoria() ✅
```

#### DetallePago.php
```php
- pago() ✅
- deuda() ✅
```

#### RegistroDescuento.php
```php
- pago() ✅
- deuda() ✅
- usuario() ✅
```

#### AuditoriaDeuda.php
```php
- deuda() ✅
- usuario() ✅
```

---

### 4. **Validar Métodos Nuevos en Deuda**

```php
$deuda = Deuda::find(1);

// Métodos de estado
$deuda->actualizarEstado();              // ✅
$deuda->estaVencida();                   // ✅
$deuda->obtenerDiasAlVencimiento();      // ✅
$deuda->estaPagada();                    // ✅
$deuda->estaPagadaParcial();             // ✅
$deuda->obtenerPorcentajePagado();       // ✅

// Métodos de pago
$deuda->registrarPago(500, 0);           // ✅
$deuda->aplicarDescuento(100, 'Beca');   // ✅
$deuda->obtenerHistorialPagos();         // ✅

// Auditoría
$deuda->registrarAuditoria(...);         // ✅
```

---

### 5. **Probar el Servicio**

En tu controlador o tinker:

```php
use App\Services\PagoService;

$pagoService = new PagoService();

// Crear pago simple
$pago = $pagoService->crearPago(
    estudiante_id: 1,
    deudas_a_pagar: [1 => 500],
    metodo_pago: 'Efectivo',
    usuario_id: 1
);

// Resultado esperado:
echo $pago->numero_recibo;  // REC-000001 ✅
echo $pago->monto_total;    // 500 ✅
```

---

### 6. **Probar Pagos Parciales**

```php
$deuda = Deuda::find(1);
echo $deuda->saldo_pendiente;  // 1000

// Registrar pago parcial
$deuda->registrarPago(300, 0);

// Verificar cambios
echo $deuda->saldo_pendiente;  // 700 ✅
echo $deuda->estado;           // Pagado Parcial ✅
```

---

### 7. **Probar Anulación de Pagos**

```php
$pagoService = new PagoService();

$pago = Pago::find(1);
echo $pago->estado_pago;  // Completado

// Anular
$pagoService->anularPago(1, 'Error', auth()->id());

// Verificar
echo $pago->estado_pago;  // Anulado ✅
```

---

### 8. **Probar Auditoría**

```php
$deuda = Deuda::find(1);

foreach ($deuda->registrosAuditoria as $registro) {
    echo $registro->accion;          // ✅
    echo $registro->saldo_anterior;  // ✅
    echo $registro->saldo_nuevo;     // ✅
    echo $registro->usuario->nombre; // ✅
}
```

---

### 9. **Probar Interfaz Web**

1. **Ir a `/pagos`** ✅
   - Debe mostrar formulario de búsqueda

2. **Buscar estudiante** ✅
   - Ingresa cédula
   - Debe cargar datos del estudiante

3. **Seleccionar deudas** ✅
   - Las deudas deben aparecer en tabla
   - Debe permitir seleccionar múltiples

4. **Ingresar montos parciales** ✅
   - Debe permitir ingresar monto menor al saldo
   - Debe calcular automáticamente

5. **Aplicar descuento** ✅
   - Ingresa descuento total
   - Debe restar del total

6. **Procesar pago** ✅
   - Click en "Procesar Pago"
   - Debe redirigir a recibo

7. **Ver recibo** ✅
   - Debe mostrar detalles del pago
   - Número de recibo secuencial
   - Deudas pagadas

---

### 10. **Validar Base de Datos**

```sql
-- Verificar pagos
SELECT * FROM pagos;
-- Debe tener: numero_recibo, monto_subtotal, descuento_total, etc.

-- Verificar detalles de pagos
SELECT * FROM detalle_pagos;
-- Debe tener: saldo_anterior, saldo_posterior, descuento_aplicado

-- Verificar auditoría
SELECT * FROM auditoria_deudas;
-- Debe registrar todos los cambios

-- Verificar descuentos
SELECT * FROM registro_descuentos;
-- Debe registrar todos los descuentos aplicados
```

---

### 11. **Validar Rutas**

```bash
php artisan route:list | grep pagos
```

Debe mostrar:
- [ ] `GET  /pagos` → index
- [ ] `POST /pagos` → store
- [ ] `GET  /pagos/recibo/{id}` → verRecibo
- [ ] `GET  /pagos/recibo/{id}/descargar` → descargarRecibo
- [ ] `POST /pagos/{id}/anular` → anular
- [ ] `GET  /pagos/listado` → listado
- [ ] `GET  /api/pagos/deudas/{id}` → obtenerDeudas
- [ ] `POST /api/pagos/validar` → validarPago

---

### 12. **Documentación**

- [ ] `DOCUMENTACION_PAGOS.md` - Documentación técnica completa
- [ ] `EJEMPLOS_PAGOS.php` - Ejemplos de uso

---

## 🔍 VALIDACIONES FINALES

### Funcionalidad
- [ ] ✅ Pagos totales funcionan
- [ ] ✅ Pagos parciales funcionan
- [ ] ✅ Descuentos se distribuyen proporcionalmente
- [ ] ✅ Anulación de pagos revierte cambios
- [ ] ✅ Números de recibo son secuenciales
- [ ] ✅ Auditoría registra todos los cambios

### Datos
- [ ] ✅ No se permite pagar más de lo adeudado
- [ ] ✅ Estados se actualizan automáticamente
- [ ] ✅ Saldos pendientes se calculan correctamente
- [ ] ✅ Porcentajes pagados son precisos

### Interfaz
- [ ] ✅ Calculadora en tiempo real funciona
- [ ] ✅ Validaciones frontend funcionan
- [ ] ✅ Búsqueda de estudiante funciona
- [ ] ✅ Tabla de deudas se carga correctamente
- [ ] ✅ Botones responden adecuadamente

### Seguridad
- [ ] ✅ Transactions garantizan consistencia
- [ ] ✅ Auditoría registra IP y usuario
- [ ] ✅ Soft deletes protegen datos
- [ ] ✅ Validaciones en múltiples niveles

---

## 🚨 POSIBLES ERRORES Y SOLUCIONES

### Error: "Class not found"
```
Solución: Ejecuta php artisan config:cache
```

### Error: "Table doesn't exist"
```
Solución: Ejecuta php artisan migrate
```

### Error: "Service not found"
```
Solución: Asegúrate que la ruta sea app\Services\PagoService
```

### Error: "Foreign key constraint"
```
Solución: Verifica que estudiante_id y usuario_id existan en BD
```

### Error: "Undefined method"
```
Solución: Verifica que los métodos están en el modelo correcto
```

---

## ✨ FINAL CHECKLIST

- [ ] Migración ejecutada
- [ ] Todos los archivos creados/actualizados
- [ ] Modelos tienen nuevas relaciones y métodos
- [ ] Servicio PagoService funciona
- [ ] Controlador actualizado
- [ ] Vistas mejoradas
- [ ] Rutas configuradas
- [ ] Base de datos correcta
- [ ] Interfaz web funcional
- [ ] Auditoría registra cambios
- [ ] Documentación actualizada
- [ ] Ejemplos funcionan

---

## 📞 SIGUIENTES PASOS

1. **Fase 2**: Reportes y dashboards
2. **Fase 3**: Integración con pasarelas de pago
3. **Fase 4**: Notificaciones automáticas

---

**Última actualización**: 16 de Enero, 2026
**Estado**: LISTO PARA PRODUCCIÓN ✅
