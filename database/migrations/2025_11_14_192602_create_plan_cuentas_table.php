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
        Schema::create('plan_cuentas', function (Blueprint $table) {
            $table->id();
            
            // 1. Identificación y estructura de la cuenta
            $table->string('codigo', 10)->unique()->comment('Código contable (Ej: 1105, 417005).');
            $table->string('nombre')->comment('Nombre descriptivo de la cuenta.');
            
            // 2. Clasificación contable
            $table->enum('tipo_cuenta', ['Activo', 'Pasivo', 'Patrimonio', 'Ingreso', 'Gasto', 'Costo'])
                  ->comment('Clase de la cuenta (según PUC).');
            $table->enum('naturaleza', ['Debito', 'Credito'])
                  ->comment('Determina si la cuenta aumenta por el débito o el crédito.');
            $table->boolean('es_auxiliar')
                  ->default(true)
                  ->comment('Indica si se puede mover dinero directamente a esta cuenta (Hoja final del árbol).');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('plan_cuentas');
    }
};