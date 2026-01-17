<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Usuarios extends Model
{
    protected $table = 'usuarios'; // 👈 nombre exacto de la tabla en tu BD
    protected $fillable = ['usuario', 'clave', 'rol'];
    public $timestamps = false; // si tu tabla no tiene created_at / updated_at
}

