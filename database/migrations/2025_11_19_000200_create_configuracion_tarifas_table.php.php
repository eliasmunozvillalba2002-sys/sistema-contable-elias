<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('configuracion_tarifas', function (Blueprint $table) {
            $table->id();
            
            // 1. Vinculación Académica
            $table->foreignId('grado_id')->constrained('grados')->comment('A qué grado/nivel pertenece esta tarifa');
            
            // 2. Descripción
            $table->string('nombre_concepto')->comment('Ej: Pensión, Matrícula, Validacion');
            $table->decimal('monto_total_bruto', 12, 2)->comment('El valor TOTAL del concepto (Ej: 1.200.000 para la pensión anual)');

            // 3. Vinculación Plan de Pagos
            $table->foreignId('plan_de_pagos_id')->constrained('planes_de_pago')->comment('Cómo se debe dividir este monto total');

            // 4. Vinculación Contable (Se mantiene)
            $table->foreignId('cuenta_ingreso_id')->constrained('plan_cuentas');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('configuracion_tarifas');
    }
};