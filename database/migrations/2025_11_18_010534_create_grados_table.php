<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('grados', function (Blueprint $table) {
            $table->id();
            $table->foreignId('programa_id')->constrained('programas_academicos');
            $table->string('nombre')->comment('Ej: Ciclo 3, Semestre 1');
            $table->enum('duracion_tipo', ['Anual', 'Semestral']);
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('grados');
    }
};