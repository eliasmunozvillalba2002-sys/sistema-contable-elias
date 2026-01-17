<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('detalles_planes_de_pago', function (Blueprint $table) {
            $table->id();
            $table->foreignId('plan_de_pagos_id')->constrained('planes_de_pago')->onDelete('cascade');
            
            $table->string('nombre_cuota')->comment('Ej: Febrero, Corte 1, Cuota Validación');
            
            // Porcentaje del monto total que esta cuota representa
            $table->decimal('porcentaje_del_total', 5, 2)->comment('Ej: 10.00 (para 10%) o 25.00 (para 4 cortes)');
            
            // Lógica de Vencimiento
            $table->integer('mes_vencimiento')->comment('El mes del año (1 a 12)');
            $table->integer('dia_vencimiento')->comment('El día del mes (1 a 31)');
            
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('detalles_planes_de_pago');
    }
};