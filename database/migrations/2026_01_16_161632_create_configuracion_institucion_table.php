<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('configuracion_institucion', function (Blueprint $table) {
        $table->id();
        $table->string('nombre_institucion')->default('NOMBRE DEL COLEGIO');
        $table->string('nit')->nullable();
        $table->string('direccion')->nullable();
        $table->string('telefono')->nullable();
        $table->string('email')->nullable();
        $table->string('resolucion_aprobacion')->nullable(); // Para diplomas y recibos
        $table->text('pie_pagina_recibos')->nullable(); // Mensaje legal abajo de facturas
        $table->string('logo_path')->nullable(); // Para subir logo después
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('configuracion_institucion');
    }
};
