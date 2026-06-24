<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Entidad extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'entidades';

    protected $fillable = [
        'ruc',
        'razon_social',
        'tipo_entidad',
        'correo_institucional',
        'estado',
        'motivo_baja',
    ];

    protected function casts(): array
    {
        return [
            'estado' => 'boolean',
        ];
    }

    // ── RELACIONES ────────────────────────────────────────────

    public function usuarios(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function administrador(): HasOne
    {
        return $this->hasOne(User::class)
            ->whereHas('rol', fn ($q) => $q->where('nombre_rol', 'administrador'));
    }

    // ── SCOPES ────────────────────────────────────────────────

    public function scopeActivas($query)
    {
        return $query->where('estado', true);
    }

    public function scopeInactivas($query)
    {
        return $query->where('estado', false);
    }
}
