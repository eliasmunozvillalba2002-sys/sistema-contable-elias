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
    Schema::create('estudiantes', function (Blueprint $table) {
        $table->id();
        $table->string('nombres');
        $table->string('apellidos');
        $table->string('tipo_documento')->nullable();
        $table->string('numero_documento')->unique();
        $table->string('lugar_expedicion')->nullable();
        $table->date('fecha_expedicion')->nullable();
        $table->string('pais_origen')->nullable();
        $table->string('lugar_nacimiento')->nullable();
        $table->date('fecha_nacimiento')->nullable();
        $table->string('genero')->nullable();
        $table->string('tipo_sangre')->nullable();
        $table->string('direccion')->nullable();
        $table->string('municipio_residencia')->nullable();
        $table->string('telefono')->nullable();
        $table->string('correo_electronico')->nullable();
        $table->tinyInteger('estrato')->nullable();

        $table->timestamps();
    });
}

};
