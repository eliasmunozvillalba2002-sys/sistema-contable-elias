<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('matriculas', function (Blueprint $table) {
            // Solo agregamos tarifa_id si no existe
            if (!Schema::hasColumn('matriculas', 'tarifa_id')) {
                $table->foreignId('tarifa_id')
                      ->nullable()
                      ->after('estado')
                      ->constrained('configuracion_tarifas');
            }
            
            // ELIMINAMOS LA LÍNEA DE 'descuento_fijo_porcentaje' PORQUE YA EXISTE
        });
    }

    public function down()
    {
        Schema::table('matriculas', function (Blueprint $table) {
            if (Schema::hasColumn('matriculas', 'tarifa_id')) {
                $table->dropForeign(['tarifa_id']);
                $table->dropColumn('tarifa_id');
            }
        });
    }
};