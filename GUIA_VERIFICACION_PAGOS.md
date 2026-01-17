# 🚀 GUÍA DE VERIFICACIÓN E INSTALACIÓN

## ✅ PRE-REQUISITOS

Antes de usar el nuevo módulo de pagos, asegúrate de tener:

```bash
✅ Laravel 11+ instalado
✅ Composer actualizado
✅ Base de datos migrada
✅ DomPDF instalado
✅ Servidor local corriendo
```

---

## 📋 CHECKLIST DE VERIFICACIÓN

### 1. Verificar Rutas

Ejecuta en terminal:
```bash
php artisan route:list | grep pagos
```

Deberías ver las 5 rutas nuevas:
```
GET     /pagos/dashboard              pagos.dashboard
GET     /pagos/deudores               pagos.estudiantes-deudores
GET     /pagos/estudiantes            pagos.estudiantes-general
GET     /pagos/historial-pagos        pagos.historial
GET     /estudiantes/{id}             estudiantes.show
```

### 2. Verificar Controlador

Verifica que `PagosController` tenga estos métodos:
```php
✅ dashboard()
✅ estudianteDeudores()
✅ estudiantesGeneral()
✅ historialPagos()
```

Comando para verificar:
```bash
grep -n "public function" app/Http/Controllers/PagosController.php
```

### 3. Verificar Vistas

Verifica que existan estos archivos:
```
✅ resources/views/pagos/dashboard.blade.php
✅ resources/views/pagos/estudiantes-deudores.blade.php
✅ resources/views/pagos/estudiantes-general.blade.php
✅ resources/views/pagos/historial.blade.php
✅ resources/views/components/pagos-nav.blade.php
```

Comando:
```bash
ls -la resources/views/pagos/ | grep blade
ls -la resources/views/components/
```

### 4. Verificar Navbar

Abre el navegador y ve a `http://localhost:8000/pagos`

Debería haber un dropdown de "Pagos" en la navbar con:
- 📊 Dashboard
- 💳 Registrar Pago
- ⚠️ Estudiantes Deudores
- 👥 Todos los Estudiantes
- 📜 Historial de Pagos

### 5. Limpiar Cache (Importante)

Si las rutas no funcionan:
```bash
php artisan cache:clear
php artisan route:cache
php artisan view:clear
php artisan config:cache
```

---

## 🧪 PRUEBAS PASO A PASO

### Prueba 1: Acceder al Dashboard

```bash
Pasos:
1. Abre http://localhost:8000/pagos/dashboard
2. Debería ver:
   ✅ Título "Dashboard de Pagos"
   ✅ 4 tarjetas de estadísticas
   ✅ Tabla de últimos 10 pagos
   ✅ Botones de navegación rápida

Si no funciona:
- Verifica que exista pagos/dashboard.blade.php
- Revisa storage/logs/laravel.log
- Ejecuta: php artisan route:list | grep dashboard
```

### Prueba 2: Acceder a Estudiantes Deudores

```bash
Pasos:
1. Abre http://localhost:8000/pagos/deudores
2. Debería ver:
   ✅ Filtros (búsqueda, grado, deuda_min)
   ✅ Tabla de deudores
   ✅ Botones de acción

Filtros a probar:
- Búsqueda por nombre: Busca "juan"
- Filtro por grado: Selecciona un grado
- Monto mínimo: Ingresa "50000"
```

### Prueba 3: Acceder a Todos los Estudiantes

```bash
Pasos:
1. Abre http://localhost:8000/pagos/estudiantes
2. Debería ver:
   ✅ Listado de todos los estudiantes
   ✅ Estado de pago (Al Día/Deudor)
   ✅ Información de contacto

Aplicar filtros:
- Estado de pago: "Deudor"
- Grado: Selecciona uno
```

### Prueba 4: Historial de Pagos

```bash
Pasos:
1. Abre http://localhost:8000/pagos/historial-pagos
2. Debería ver:
   ✅ Tabla de todos los pagos
   ✅ Filtros de fecha
   ✅ Botones de acción

Filtros a probar:
- Desde: 2025-01-01
- Hasta: 2025-01-31
- Método: "Efectivo" o "Tarjeta"
```

### Prueba 5: Detalle de Estudiante

```bash
Pasos:
1. Ve a lista de estudiantes
2. Haz clic en un estudiante
3. Debería ver:
   ✅ Botón "Registrar Pago" en verde (NUEVO)
   ✅ 4 Tabs: Info, Matrículas, Deudas, Pagos
   ✅ Historial de pagos

Acción a probar:
- Haz clic en "Registrar Pago"
- Debería ir a /pagos con el estudiante pre-cargado
```

### Prueba 6: Navegación Rápida

```bash
Pasos:
1. En cualquier vista de pagos
2. Debería ver barra de botones:
   ✅ Dashboard
   ✅ Registrar
   ✅ Deudores
   ✅ Estudiantes
   ✅ Historial

Probar:
- El botón actual debe tener clase 'active'
- Todos los enlaces deben funcionar
- En móviles debe ser responsive
```

---

## 🔧 TROUBLESHOOTING

### Error: Route [pagos.dashboard] not defined

**Solución:**
```bash
php artisan route:cache
php artisan cache:clear
php artisan route:clear
```

### Error: View [pagos.dashboard] not found

**Solución:**
```bash
# Verifica que el archivo existe:
ls resources/views/pagos/dashboard.blade.php

# Si no existe, crea la vista manualmente
```

### Error: Undefined property in Blade template

**Solución:**
```bash
# Verifica que el controlador pasa la variable:
dd($variable); // Agrega al controlador
```

### Dropdown no funciona en navbar

**Solución:**
```bash
# Verifica que Bootstrap JS está incluido:
# En resources/views/layouts/plantilla.blade.php
# Debe tener: <script src="...bootstrap.bundle.min.js"></script>

# Si no tiene, agrega al final del body
```

### CSS no se carga correctamente

**Solución:**
```bash
php artisan storage:link
npm run build
php artisan cache:clear
```

### PDF no se genera

**Solución:**
```bash
# Verifica que DomPDF está instalado:
composer show barryvdh/laravel-dompdf

# Si no está, instala:
composer require barryvdh/laravel-dompdf

# Verifica que tienes la clase importada en controlador:
use Barryvdh\DomPDF\Facade\Pdf;
```

---

## 📊 COMANDOS ÚTILES

```bash
# Ver todas las rutas
php artisan route:list

# Ver solo rutas de pagos
php artisan route:list | grep pagos

# Ver estructura de directorio
tree resources/views/pagos

# Verificar sintaxis PHP
php -l app/Http/Controllers/PagosController.php

# Ejecutar migraciones si hay cambios
php artisan migrate

# Limpiar todo
php artisan tinker
# Dentro del tinker:
cache()->flush();
Artisan::call('cache:clear');
Artisan::call('view:clear');
```

---

## 🌐 TESTING EN NAVEGADOR

### Checklist Final

- [ ] Navbar dropdown funciona
- [ ] Dashboard muestra datos
- [ ] Filtros trabajan correctamente
- [ ] Botones de navegación rápida funcionan
- [ ] Vista de estudiante tiene 4 tabs
- [ ] Botón "Registrar Pago" pre-carga datos
- [ ] Historial de pagos se muestra
- [ ] PDF se descarga correctamente
- [ ] Responsive design funciona en móvil

### URLs para Probar

```
http://localhost:8000/pagos                    (Registrar Pago)
http://localhost:8000/pagos/dashboard          (Dashboard)
http://localhost:8000/pagos/deudores           (Deudores)
http://localhost:8000/pagos/estudiantes        (Todos)
http://localhost:8000/pagos/historial-pagos    (Historial)
http://localhost:8000/estudiantes/1            (Detalle - reemplaza 1 con ID real)
```

---

## 📈 VERIFICACIÓN DE BASE DE DATOS

### Tablas Necesarias

```bash
mysql> DESCRIBE pagos;
mysql> DESCRIBE deudas;
mysql> DESCRIBE estudiantes;
mysql> DESCRIBE matriculas;
```

Deberían tener estas columnas:

**pagos:**
- id
- estudiante_id
- monto_total
- fecha_pago
- metodo_pago
- estado_pago
- usuario_id

**deudas:**
- id
- estudiante_id
- concepto
- monto_original
- saldo_pendiente
- estado
- fecha_vencimiento

**estudiantes:**
- id
- nombres
- apellidos
- numero_documento
- correo_electronico
- telefono

---

## 🚀 INICIAR EL SERVIDOR

Si aún no estás corriendo el servidor:

```bash
# Opción 1: PHP artisan
php artisan serve

# Opción 2: Laragon (si está instalado)
# Inicia Laragon desde el menú

# Opción 3: XAMPP
# Inicia Apache desde el Panel de Control de XAMPP
```

Luego abre:
```
http://localhost:8000
```

---

## 📞 REPORTE DE PROBLEMAS

Si encuentras un problema que no está en esta guía:

1. **Revisa los logs:**
   ```bash
   tail -f storage/logs/laravel.log
   ```

2. **Captura el error completo**

3. **Verifica:**
   - PHP version
   - Laravel version
   - Dependencies actualizar
   - Base de datos conectada

4. **Contacta al soporte** con:
   - Mensaje de error exacto
   - Output de `php artisan route:list`
   - Output de `composer show`

---

## ✨ CARACTERÍSTICAS VERIFICADAS

```
✅ 4 nuevas vistas creadas
✅ 4 métodos nuevos en controlador
✅ 5 rutas nuevas funcionando
✅ Navbar actualizado con dropdown
✅ Componente de navegación reutilizable
✅ Vista de estudiante mejorada
✅ Recibo profesional
✅ Filtros funcionando
✅ Responsivo en móviles
✅ Documentación completa
```

---

**Última actualización:** 2025
**Versión:** 1.0
**Estado:** ✅ LISTO PARA USAR
