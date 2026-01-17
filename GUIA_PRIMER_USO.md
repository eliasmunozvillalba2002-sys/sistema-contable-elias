# 🚀 GUÍA DE PRIMER USO - MÓDULO DE PAGOS v2.0

## ⚡ COMENZAR EN 5 MINUTOS

### **Paso 1: Ejecutar Migración (1 min)**
```bash
cd c:\laragon\www\SISTEMA_CONTABLE-laravel

# Ejecutar migración
php artisan migrate
```

✅ Se crearán 4 tablas automáticamente:
- `pagos` (mejorada)
- `detalle_pagos` (mejorada)
- `registro_descuentos` (nueva)
- `auditoria_deudas` (nueva)

---

### **Paso 2: Verificar Instalación (1 min)**

En tu navegador, ve a:
```
http://tu-servidor/pagos
```

Deberías ver:
- Caja de búsqueda
- Mensaje: "Ingresa la cédula del estudiante"

---

### **Paso 3: Hacer tu Primer Pago (3 min)**

1. **Ingresa una cédula existente**
   ```
   Ejemplo: 1234567890
   ```

2. **Presiona "Buscar"**
   - Debe cargar los datos del estudiante
   - Debe mostrar sus deudas pendientes

3. **Selecciona deudas**
   - Marca checkboxes de deudas
   - Los montos aparecen automáticamente

4. **Ingresa montos** (NUEVO!)
   - Puedes cambiar los montos
   - Permite pagos parciales
   - Calcula en tiempo real

5. **Aplica descuento** (NUEVO!)
   - Ingresa descuento total (opcional)
   - Se distribuye automáticamente

6. **Selecciona método de pago**
   - Efectivo, Transferencia, Tarjeta, etc.

7. **Presiona "Procesar Pago"**
   - Se crea el pago
   - Se genera recibo automático (REC-000001)
   - Redirige a la vista del recibo

8. **Ver recibo**
   - Muestra detalles de lo pagado
   - Opción descargar PDF

---

## 🎯 CASOS DE USO PRÁCTICOS

### **Caso 1: Estudiante Paga Pensión Completa**
```
1. Busca estudiante
2. Marca "Pensión Enero 2026" ($1000)
3. Monto a pagar: $1000 (automático)
4. Descuento: $0
5. Método: Efectivo
6. Procesa → Deuda PAGADA TOTAL
```

### **Caso 2: Estudiante Paga Parcialmente**
```
1. Busca estudiante
2. Marca "Pensión Enero 2026" ($1000)
3. Monto a pagar: CAMBIAS A $300
4. Descuento: $0
5. Método: Transferencia
6. Procesa → Deuda PAGADA PARCIAL ($700 pendiente)
```

### **Caso 3: Descuento por Promo**
```
1. Busca estudiante
2. Marca:
   - Pensión Enero ($1000)
   - Pensión Febrero ($1000)
3. Monto subtotal: $2000
4. Descuento: $200 (10%)
5. Monto final: $1800
6. Procesa → Ambas deudas PAGADAS
```

### **Caso 4: Anular Pago (ERROR)**
```
1. Busca el pago en la sección "Historial"
2. Click "Anular"
3. Ingresa razón: "Se pagó por error"
4. Confirma
5. El pago se marca como ANULADO
6. Saldos se restauran automáticamente
```

---

## 📊 VER ESTADO DE CUENTA

Cuando buscas un estudiante, ves:

```
┌─────────────────────────────────┐
│  INFORMACIÓN DEL ESTUDIANTE     │
├─────────────────────────────────┤
│  Nombre: Juan Pérez García      │
│  Cédula: 1234567890             │
│  Email: juan@correo.com         │
└─────────────────────────────────┘

┌──────────────────────────────────────────────┐
│  Total Deuda: $5,000.00                      │
├──────────────────────────────────────────────┤
│  Pendientes: 3 │ Pagadas: 2 │ Vencidas: 1   │
└──────────────────────────────────────────────┘

┌─────────────────────────────────────────────────────────┐
│  DEUDAS PENDIENTES                                      │
├────┬───────────────┬────────┬──────┬──────┬────────┤
│ ✓  │ Concepto      │ Período│Monto │Saldo │Venc.  │
├────┼───────────────┼────────┼──────┼──────┼────────┤
│    │ Pensión       │ 2026-01│$1000 │$1000 │Vencida│
│    │ Matrícula     │ 2026   │$500  │$300  │OK     │
│    │ Uniforme      │ 2026   │$200  │$200  │OK     │
└────┴───────────────┴────────┴──────┴──────┴────────┘
```

---

## 🔍 ENTENDER LOS ESTADOS

### Estados de Deuda

| Estado | Significado | Acción |
|--------|------------|--------|
| **Pendiente** | No se ha pagado nada | Recibir pago |
| **Pagado Parcial** | Se pagó parte | Recibir más pagos |
| **Pagado Total** | Completamente pagada | ✅ Fin |

### Colores en Interfaz

| Color | Significado |
|-------|------------|
| 🔴 Rojo | Vencida / Total Deuda |
| 🟡 Amarillo | Pendiente de pago |
| 🟢 Verde | Pagada completamente |

---

## 💡 TIPS Y TRUCOS

### **1. Pago Rápido**
- Si pagas el saldo completo, marca el checkbox
- Automáticamente coloca el monto total

### **2. Cambiar Monto**
- Puedes editar el monto input
- Máximo es el saldo pendiente
- Mínimo es $0.01

### **3. Seleccionar Todo**
- Marca el checkbox de la primera columna
- Selecciona automáticamente todas las deudas

### **4. Validaciones**
Si ves error rojo:
- "Deuda no existe" → Cédula incorrecta
- "No tiene deudas" → Está al día
- "Monto excede" → Intenta pagar más del debido

### **5. Descargar Recibo**
- Después de pagar, puedes descargar PDF
- Guarda para registros

---

## 🔧 MANTENIMIENTO

### **Ver Todos los Pagos**
```
Menú → Pagos → Historial
```
- Filtra por fecha, estudiante, recibo
- Busca pagos anteriores

### **Auditoría (Para Administrador)**
```
Base de datos → Tabla auditoria_deudas
```
Muestra:
- Quién pagó
- Cuándo
- Qué cambió
- Desde dónde

### **Descuentos Aplicados**
```
Base de datos → Tabla registro_descuentos
```
Muestra:
- Descuentos manuales
- Razón del descuento
- Quién los aplicó

---

## ⚠️ ERRORES COMUNES

### **"Estudiante no encontrado"**
❌ Ingresaste mal la cédula
✅ Verifica el número documento

### **"Deuda ya está pagada"**
❌ Intentas pagar una deuda completa
✅ Busca otras deudas pendientes

### **"El monto no puede ser negativo"**
❌ Ingresaste descuento mayor al total
✅ Reduce el descuento

### **Montos no cuadran**
❌ Navegador en caché
✅ Presiona F5 para refrescar

---

## 📱 DESDE MOBILE

La interfaz funciona en celular:
- Tabla se adapta automáticamente
- Inputs son táciles de usar
- Botones accesibles

---

## 🎓 EJEMPLOS REALES

### **Escenario 1: Semana de Pagos**
```
Lunes 9am:  Hemos cobrado $15,000 en pagos
Martes 9am: $8,000 en pagos nuevos
Miércoles:  2 anulaciones por error

Resultado: $21,000 en recaudación
```

### **Escenario 2: Promoción**
```
Enero: Ofrecemos 10% descuento
Estudiante tiene $2000 de deuda
Paga con descuento: $1800 (ahorra $200)
```

### **Escenario 3: Plan de Pagos**
```
Deuda: $1000
Paga: 
  - Enero: $300 (Parcial)
  - Febrero: $400 (Parcial)
  - Marzo: $300 (Total)
  
Sistema registra todo automáticamente
```

---

## 🔐 SEGURIDAD

El sistema automáticamente:
- ✅ Registra quién paga
- ✅ Registra cuándo
- ✅ Registra desde dónde (IP)
- ✅ Crea copia de seguridad en auditoría
- ✅ Previene pagos duplicados
- ✅ Permite anular si hay error

---

## 📞 SOPORTE RÁPIDO

Si algo falla:

1. **Refresca el navegador** (F5)
2. **Limpia caché** (Ctrl+Shift+Delete)
3. **Verifica conexión a BD**
4. **Revisa DOCUMENTACION_PAGOS.md**
5. **Contacta al equipo técnico**

---

## ✅ CHECKLIST DE PRIMER USO

- [ ] Migración ejecutada
- [ ] Página /pagos carga
- [ ] Puedo buscar estudiante
- [ ] Veo deudas pendientes
- [ ] Puedo hacer pago
- [ ] Recibo se genera
- [ ] Saldos se actualizan
- [ ] Puedo ver historial
- [ ] Puedo descargar PDF

---

## 🎉 ¡LISTO!

Ya tienes el módulo de pagos funcionando. 

**Próximos pasos:**
1. Usar en producción
2. Entrenar al equipo
3. Recopilar feedback
4. Mejoras en Fase 2

---

**¿Preguntas?** Revisa:
- `DOCUMENTACION_PAGOS.md` - Técnico
- `EJEMPLOS_PAGOS.php` - Código
- `CHECKLIST_INSTALACION.md` - Pasos

**Soporte:** equipo-desarrollo@institucion.edu.co

---

*Última actualización: 16 de Enero, 2026*
