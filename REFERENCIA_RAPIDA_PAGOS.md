# 🔍 REFERENCIA RÁPIDA - MÓDULO DE PAGOS

## 📱 URLs Directas

```
Registrar Pago:        http://localhost:8000/pagos
Dashboard:             http://localhost:8000/pagos/dashboard
Deudores:              http://localhost:8000/pagos/deudores
Todos Estudiantes:     http://localhost:8000/pagos/estudiantes
Historial:             http://localhost:8000/pagos/historial-pagos
Estudiante (ID=1):     http://localhost:8000/estudiantes/1
```

---

## 🔗 Rutas Nombradas en Blade

```blade
{{ route('pagos.index') }}                      <!-- Registrar pago -->
{{ route('pagos.dashboard') }}                  <!-- Dashboard -->
{{ route('pagos.estudiantes-deudores') }}       <!-- Deudores -->
{{ route('pagos.estudiantes-general') }}        <!-- General -->
{{ route('pagos.historial') }}                  <!-- Historial -->
{{ route('estudiantes.show', $estudiante->id) }} <!-- Detalles -->
```

---

## 🎨 Colores en las Vistas

```
Dashboard:        Azul (#0d6efd) - Primario
Deudores:         Rojo (#dc3545) - Peligro
Estudiantes:      Cian (#0dcaf0) - Info
Historial:        Gris (#6c757d) - Secundario
Registro:         Verde (#198754) - Éxito
```

---

## 📋 Filtros Disponibles

### Dashboard
- ❌ Sin filtros (mostramos últimos 10 pagos)

### Deudores
```
búsqueda    → Nombre o cédula del estudiante
grado_id    → ID del grado (dropdown)
deuda_min   → Monto mínimo de deuda
```

### Estudiantes General
```
búsqueda    → Nombre o cédula
grado_id    → ID del grado (dropdown)
estado_pago → "Al Día" o "Deudor"
```

### Historial
```
estudiante_id → Búsqueda de estudiante
fecha_desde   → Fecha inicial (date picker)
fecha_hasta   → Fecha final (date picker)
metodo_pago   → Tipo de pago (dropdown)
```

---

## 🧩 Componentes y Partials

### Incluir Navegación Rápida
```blade
@include('components.pagos-nav')
```

### Incluir Historial de Estudiante
```blade
@include('pagos.partials.historial-estudiante', [
    'pagos' => $estudianteOrColeccion->pagos
])
```

---

## 📊 Datos en Vista (Variables)

### Dashboard
```php
$totalRecaudado           // int (suma de pagos del mes)
$totalDeudaPendiente      // int (suma de deudas pendientes)
$estudiantesDeudores      // int (cantidad de deudores)
$totalEstudiantes         // int (cantidad total)
$ultimosPagos             // Collection de Pago (10)
```

### Deudores
```php
$deudas                   // Paginated collection de Deuda
$grados                   // Collection de Grado
$busqueda                 // String (query param)
$grado_id                 // Int (query param)
$deuda_min                // Float (query param)
```

### Estudiantes General
```php
$estudiantes              // Paginated collection
$grados                   // Collection de Grado
$busqueda                 // String
$grado_id                 // Int
$estado_pago              // String ("Al Día" / "Deudor")
```

### Historial
```php
$pagos                    // Paginated collection de Pago
$metodos_pago             // Array de métodos
$estudiante_id            // Int
$fecha_desde              // Date
$fecha_hasta              // Date
$metodo_pago              // String
```

### Estudiante Show
```php
$estudiante               // Modelo Estudiante (cargado)
$pagos                    // Collection de Pago
$matriculas               // Collection de Matrícula
$deudas                   // Collection de Deuda
$totalDeuda               // Float
$totalPagado              // Float
$deudaPendiente           // Float
```

---

## 🎯 Botones y Acciones

### En Dashboard
```
[Dashboard] [Registrar] [Deudores] [Estudiantes] [Historial]
```

### En Deudores
```
[Pagar] → Ir a /pagos?numero_documento=...
```

### En Historial
```
[Anular] → Modal con textarea de motivo
[Ver Recibo] → /pagos/{id}/recibo
[Descargar] → /pagos/{id}/descargar-recibo
```

### En Estudiante Show
```
[Registrar Pago] → /pagos?numero_documento=...
[Editar] → /estudiantes/{id}/editar
[Volver] → /estudiantes (lista)
```

---

## 🔄 Flujos Comunes

### Búsqueda de Estudiante
```
URL: /pagos?numero_documento=1234567890
Controlador busca por numero_documento
Si existe → Muestra deudas
Si no → Muestra error
```

### Pre-carga de Estudiante
```
En show.blade.php:
[Registrar Pago] → /pagos?numero_documento={$estudiante->numero_documento}

En pagos/index.blade.php:
if ($numero_documento) {
    $estudiante = Estudiante::where(...)->first()
}
```

### Generación de PDF
```
Request: GET /pagos/{id}/descargar-recibo
Controlador: return Pdf::view('pagos.recibo', [...])
                      ->download("Recibo_{id}.pdf")
```

---

## 📝 Validaciones Importantes

### Buscar Estudiante
```php
request()->has('numero_documento')
Estudiante::where('numero_documento', '...')->first()
```

### Filtrar Deudores
```php
Deuda::where('estado', '!=', 'Pagado Total')
     ->when($busqueda, function($q) { ... })
     ->when($grado_id, function($q) { ... })
     ->paginate()
```

### Anular Pago
```php
if ($pago->estado_pago !== 'Anulado') {
    $pago->update(['estado_pago' => 'Anulado'])
}
```

---

## 🎨 Clases Bootstrap Usadas

```
Tipografía:
  .fw-bold            → Texto en negrita
  .text-primary       → Color primario
  .text-muted         → Texto gris
  .text-center        → Centrado

Espaciado:
  .mb-4               → Margen inferior
  .mt-3               → Margen superior
  .px-3               → Padding horizontal

Layout:
  .row                → Fila de grid
  .col-md-12          → Columna 12 (completa)
  .container-fluid    → Contenedor ancho

Botones:
  .btn .btn-primary   → Botón azul
  .btn-outline-*      → Botones sin relleno
  .btn-sm             → Botón pequeño

Cards:
  .card               → Contenedor
  .card-header        → Encabezado
  .card-body          → Cuerpo
  .card-title         → Título

Tablas:
  .table              → Tabla
  .table-hover       → Efecto hover
  .table-light        → Header light
  .table-sm           → Tabla compacta

Badges:
  .badge              → Badge
  .badge-danger       → Rojo
  .badge-warning      → Amarillo
  .badge-success      → Verde

Alerts:
  .alert              → Alerta
  .alert-danger       → Error (rojo)
  .alert-success      → Éxito (verde)
  .alert-info         → Info (azul)
```

---

## 🔧 Métodos Blade Útiles

```blade
<!-- Rutas -->
route('nombre.ruta', [$parametro])

<!-- Valores -->
{{ $variable }}
{{ $variable ?? 'default' }}
{{ $variable->metodo() }}

<!-- Condicionales -->
@if ($condicion)
@elseif
@else
@endif

@unless ($condicion)
@endunless

<!-- Loops -->
@foreach ($items as $item)
@endforeach

@forelse ($items as $item)
  <!-- items -->
@empty
  <!-- sin items -->
@endforelse

<!-- Auth -->
@auth
@endauth

@guest
@endguest

<!-- Include -->
@include('ruta.parcial')
@include('ruta.parcial', ['variable' => $valor])
```

---

## 📦 Relaciones Eloquent Usadas

```php
// Estudiante
$estudiante->matriculas()     // Matrículas activas
$estudiante->pagos()           // Pagos realizados
$estudiante->deudas()          // Deudas pendientes

// Pago
$pago->estudiante()            // Estudiante del pago
$pago->usuario()               // Usuario que registró
$pago->detalles()              // Detalles del pago

// Deuda
$deuda->estudiante()           // Estudiante deudor
$deuda->pagos()                // Pagos aplicados

// Matrícula
$matricula->grado()            // Grado matriculado
$matricula->grupo()            // Grupo de clase
$matricula->tarifa()           // Tarifa cobrada
```

---

## 🔐 Seguridad

```php
// Autenticación
auth()                         // Usuario actual
auth()->user()                 // Modelo User

// CSRF
@csrf                         // En formularios

// Validación
$request->validate([...])     // En controlador

// Autorización
Gate::authorize('...')        // Policies
```

---

## 🚀 Comandos Útiles

```bash
# Ver rutas
php artisan route:list

# Filtrar rutas de pagos
php artisan route:list | grep pagos

# Limpiar todo
php artisan cache:clear
php artisan route:cache
php artisan view:clear

# Ejecutar migraciones
php artisan migrate

# Crear modelo con migración
php artisan make:model Nombre -m

# Crear controlador
php artisan make:controller NombreController
```

---

## 📋 Checklist de Prueba

```
□ Navbar dropdown funciona
□ Dashboard carga sin errores
□ Filtros en todas las vistas funcionan
□ Búsqueda de estudiante funciona
□ Botón "Registrar Pago" pre-carga datos
□ Historial muestra todos los pagos
□ PDF se descarga correctamente
□ Modal de anulación funciona
□ Responsive en móviles
□ Sin errores en console del navegador
□ Logs limpios (sin errores)
```

---

## 🎯 Solución Rápida de Problemas

| Problema | Solución |
|----------|----------|
| Rutas no funcionan | `php artisan route:cache` |
| Vistas no se ven | `php artisan view:clear` |
| CSS roto | `npm run build` |
| PDF no se descarga | Verifica DomPDF instalado |
| Dropdown no abre | Verifica Bootstrap JS |
| Filtros sin datos | Verifica query params en URL |
| Base de datos vacía | Ejecuta seeders |

---

**Referencia Rápida - v1.0**  
**Última actualización:** 2025  
**Estado:** ✅ COMPLETADO
