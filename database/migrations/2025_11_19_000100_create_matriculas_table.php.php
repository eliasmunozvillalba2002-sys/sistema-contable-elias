<?php
// Archivo: 2025_11_06_235128_create_matriculas_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('matriculas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('estudiante_id')->constrained('estudiantes')->onDelete('cascade');
            
            // --- Vinculación Académica Flexible ---
            $table->foreignId('grado_id')->constrained('grados');
            $table->foreignId('grupo_id')->constrained('grupos');
            
            $table->date('fecha_matricula')->nullable();
            $table->string('anio_lectivo', 10);
            $table->string('estado')->default('Matriculado');
            $table->date('fecha_retiro')->nullable();
            
            // --- Campo de Descuento (Beca) ---
            // (Este lo añadimos aquí para no necesitar la otra migración)
            $table->decimal('descuento_fijo_porcentaje', 5, 2)->default(0)
                  ->comment('Beca: Porcentaje (0-100) aplicado a las tarifas');

            $table->timestamps();
        });
    }
    
    public function down(): void {
        Schema::dropIfExists('matriculas');
    }
};