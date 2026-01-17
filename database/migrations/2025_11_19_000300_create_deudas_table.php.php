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
        Schema::create('deudas', function (Blueprint $table) {
            $table->id();
            
            // 1. Relaciones
            $table->foreignId('estudiante_id')->constrained()->comment('FK al estudiante.');
            $table->foreignId('matricula_id')->constrained()->comment('FK a la matrícula que generó esta deuda.');
            $table->foreignId('tarifa_id')->constrained('configuracion_tarifas')->comment('FK al concepto de la tarifa (Pensión, Matrícula).');
            
            // 2. Datos del Cargo
            $table->string('periodo', 50)->comment('Ej: Enero 2026, Matrícula 2026.');
            $table->date('fecha_vencimiento')->comment('Fecha límite para el pago.');
            
            // 3. Montos
            $table->decimal('monto_bruto', 12, 2)->comment('Valor original de la tarifa.');
            $table->decimal('descuento_fijo_monto', 12, 2)->default(0)->comment('Monto del descuento anual (ej: 50%) aplicado.');
            $table->decimal('monto_a_pagar', 12, 2)->comment('Monto Neto (Bruto - Descuento Fijo).');
            $table->decimal('saldo_pendiente', 12, 2)->comment('Lo que queda por pagar. Inicialmente igual a monto_a_pagar.');

            // 4. Estado
            $table->enum('estado', ['Pendiente', 'Pagado Parcial', 'Pagado Total', 'Vencido'])
                  ->default('Pendiente');
                  
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('deudas');
    }
};