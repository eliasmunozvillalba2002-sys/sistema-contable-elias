<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProgramaAcademico extends Model
{
    use HasFactory;
    protected $table = 'programas_academicos';
    protected $fillable = ['nombre','tipo'];

    public function grados(): HasMany
    {
        return $this->hasMany(Grado::class, 'programa_id');
    }
}