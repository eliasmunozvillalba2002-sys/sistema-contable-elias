<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('grupos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('grado_id')->constrained('grados');
            $table->string('nombre')->comment('Ej: 301, S1-A');
            $table->string('anio_lectivo', 10);
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('grupos');
    }
};