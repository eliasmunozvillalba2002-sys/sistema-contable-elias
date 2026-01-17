<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Grado extends Model
{
    use HasFactory;
    protected $table = 'grados';
    protected $fillable = ['programa_id','nombre','duracion_tipo'];

    public function programa(): BelongsTo
    {
        return $this->belongsTo(ProgramaAcademico::class, 'programa_id');
    }

    public function tarifas(): HasMany
    {
        return $this->hasMany(ConfiguracionTarifa::class, 'grado_id');
    }

    public function grupos(): HasMany
    {
        return $this->hasMany(Grupo::class, 'grado_id');
    }
}