<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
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

    // ── ACCESSOR: extrae el dominio del correo institucional ──────────────────
    public function getDominioAttribute(): string
    {
        return substr(strrchr($this->correo_institucional, '@'), 1);
    }

    // ── RELACIONES ────────────────────────────────────────────────────────────

    public function usuarios(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'entidad_usuario')
            ->withPivot('estado')
            ->withTimestamps();
    }

    public function usuariosActivos(): BelongsToMany
    {
        return $this->usuarios()->wherePivot('estado', true);
    }

    public function administrador(): BelongsToMany
    {
        return $this->usuarios()
            ->whereHas('rol', fn ($q) => $q->where('nombre_rol', 'administrador'))
            ->wherePivot('estado', true);
    }

    public function getAdministradorAttribute(): ?User
    {
        return $this->administrador()->first();
    }

    public function scopeActivas($query)
    {
        return $query->where('estado', true);
    }
}
