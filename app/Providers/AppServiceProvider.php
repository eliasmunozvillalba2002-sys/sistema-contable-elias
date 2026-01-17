<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Institucion; // Asegúrate de importar el modelo
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
class AppServiceProvider extends ServiceProvider
{
    
/**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Verificamos si la tabla existe para evitar errores en migraciones frescas
        if (Schema::hasTable('configuracion_institucion')) {
            // Obtenemos la primera fila (la única que habrá)
            $institucion = Institucion::first();
            
            // Si no existe, creamos un objeto con valores por defecto
            if (!$institucion) {
                $institucion = new Institucion();
                $institucion->nombre_institucion = 'Sistema Contable';
                $institucion->nit = 'N/A';
                $institucion->direccion = 'N/A';
                $institucion->telefono = 'N/A';
                $institucion->email = 'N/A';
                $institucion->pie_pagina_recibos = 'Sistema de Gestión Escolar';
                $institucion->logo_path = null;
            }
        } else {
            // Si la tabla no existe, creamos un objeto con valores por defecto
            $institucion = new \stdClass();
            $institucion->nombre_institucion = 'Sistema Contable';
            $institucion->nit = 'N/A';
            $institucion->direccion = 'N/A';
            $institucion->telefono = 'N/A';
            $institucion->email = 'N/A';
            $institucion->pie_pagina_recibos = 'Sistema de Gestión Escolar';
            $institucion->logo_path = null;
        }

        // Compartimos la variable $institucion con TODAS las vistas
        View::share('institucion', $institucion);
    }
}
