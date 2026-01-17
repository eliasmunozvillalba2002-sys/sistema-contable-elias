<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Estudiante extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombres', 'apellidos', 'tipo_documento', 'numero_documento',
        'lugar_expedicion', 'fecha_expedicion', 'pais_origen', 'lugar_nacimiento',
        'fecha_nacimiento', 'genero', 'tipo_sangre', 'direccion', 'municipio_residencia',
        'telefono', 'correo_electronico', 'estrato',
    ];

    public function matriculas()
    {
        return $this->hasMany(Matricula::class);
    }
}
