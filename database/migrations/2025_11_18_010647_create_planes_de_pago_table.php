<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('planes_de_pago', function (Blueprint $table) {
            $table->id();
            $table->string('nombre_plantilla')->comment('Ej: Pensión Anual (10 Cuotas), Técnico (4 Cortes)');
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('planes_de_pago');
    }
};