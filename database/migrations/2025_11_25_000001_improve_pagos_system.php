<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Esta migration mejora la estructura para soportar:
     * - Pagos parciales de deudas
     * - Descuentos dinámicos
     * - Auditoría de cambios
     * - Estados avanzados
     */
    public function up(): void
    {
        // Dropear tablas si existen (evita conflictos)
        Schema::dropIfExists('auditoria_deudas');
        Schema::dropIfExists('registro_descuentos');
        Schema::dropIfExists('detalle_pagos');
        Schema::dropIfExists('pagos');
        
        // 1. Tabla de Pagos (Cabecera del Recibo)
        Schema::create('pagos', function (Blueprint $table) {
            $table->id();
            
            // Relaciones
            $table->foreignId('estudiante_id')->constrained('estudiantes')->onDelete('cascade');
            $table->foreignId('usuario_id')->constrained('usuarios')->onDelete('restrict');
            
            // Información del pago
            $table->string('numero_recibo')->unique();
            $table->dateTime('fecha_pago');
            $table->decimal('monto_subtotal', 12, 2)->comment('Suma de montos pagados sin descuentos');
            $table->decimal('descuento_total', 12, 2)->default(0)->comment('Descuento aplicado al pago completo');
            $table->decimal('monto_total', 12, 2)->comment('Monto final después de descuentos');
            
            // Método y estado
            $table->enum('metodo_pago', ['Efectivo', 'Transferencia', 'Tarjeta', 'Cheque', 'En Línea'])->default('Efectivo');
            $table->enum('estado_pago', ['Completado', 'Anulado', 'Pendiente'])->default('Completado');
            
            // Auditoría
            $table->text('observaciones')->nullable();
            $table->string('referencia_externa')->nullable()->comment('Ref. de transferencia, cheque, etc');
            $table->dateTime('fecha_anulacion')->nullable();
            $table->foreignId('usuario_anulacion_id')->nullable()->constrained('usuarios')->onDelete('set null');
            $table->text('razon_anulacion')->nullable();
            
            $table->timestamps();
            $table->softDeletes();
            
            // Índices para búsquedas rápidas
            $table->index('estudiante_id');
            $table->index('fecha_pago');
            $table->index('numero_recibo');
            $table->index('estado_pago');
        });

        // 2. Tabla Detalle de Pagos (Qué deudas se pagaron)
        Schema::create('detalle_pagos', function (Blueprint $table) {
            $table->id();
            
            // Relaciones
            $table->foreignId('pago_id')->constrained('pagos')->onDelete('cascade');
            $table->foreignId('deuda_id')->constrained('deudas')->onDelete('restrict');
            
            // Monto pagado (puede ser parcial)
            $table->decimal('monto_pagado', 12, 2)->comment('Monto abonado a esta deuda');
            $table->decimal('descuento_aplicado', 12, 2)->default(0)->comment('Descuento específico en esta deuda');
            
            // Información de auditoría
            $table->decimal('saldo_anterior', 12, 2)->comment('Saldo de la deuda antes del pago');
            $table->decimal('saldo_posterior', 12, 2)->comment('Saldo de la deuda después del pago');
            
            $table->timestamps();
            
            // Índices
            $table->index('pago_id');
            $table->index('deuda_id');
        });

        // 3. Tabla de Registro de Descuentos (para auditoría)
        Schema::create('registro_descuentos', function (Blueprint $table) {
            $table->id();
            
            $table->foreignId('pago_id')->nullable()->constrained('pagos')->onDelete('cascade');
            $table->foreignId('deuda_id')->constrained('deudas')->onDelete('cascade');
            $table->foreignId('usuario_id')->constrained('usuarios')->onDelete('restrict');
            
            $table->decimal('monto_descuento', 12, 2);
            $table->enum('tipo_descuento', ['Porcentaje', 'Monto Fijo', 'Cortesia', 'Beca'])->default('Monto Fijo');
            $table->decimal('valor_aplicado', 12, 2)->comment('% o $ según tipo');
            
            $table->text('razon')->nullable();
            $table->dateTime('fecha_descuento');
            
            $table->timestamps();
            
            $table->index('deuda_id');
            $table->index('fecha_descuento');
        });

        // 4. Tabla de Auditoría de cambios en Deudas
        Schema::create('auditoria_deudas', function (Blueprint $table) {
            $table->id();
            
            $table->foreignId('deuda_id')->constrained('deudas')->onDelete('cascade');
            $table->foreignId('usuario_id')->constrained('usuarios')->onDelete('restrict');
            
            $table->string('accion')->comment('Ej: pago_parcial, pago_total, descuento, anulacion');
            $table->decimal('saldo_anterior', 12, 2);
            $table->decimal('saldo_nuevo', 12, 2);
            $table->string('estado_anterior')->nullable();
            $table->string('estado_nuevo')->nullable();
            
            $table->text('detalles')->nullable();
            $table->text('ip_address')->nullable();
            
            $table->timestamps();
            
            $table->index('deuda_id');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('auditoria_deudas');
        Schema::dropIfExists('registro_descuentos');
        Schema::dropIfExists('detalle_pagos');
        Schema::dropIfExists('pagos');
    }
};
