<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB; // Importante para insertar el usuario

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Crear la tabla 'usuarios'
        Schema::create('usuarios', function (Blueprint $table) {
            $table->id();
            $table->string('usuario')->unique();
            $table->string('clave'); // En texto plano según tu controlador actual
            $table->string('rol');
            // No ponemos timestamps() porque tu modelo Usuarios.php dice public $timestamps = false;
        });

        // 2. Insertar el usuario Administrador por defecto
        DB::table('usuarios')->insert([
            'usuario' => 'admin',
            'clave'   => '12345',
            'rol'     => 'Rector'
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('usuarios');
    }
};