<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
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

    // ── Usuarios via pivot entidad_usuario ────────────────────
    public function usuarios(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(User::class, 'entidad_usuario')
                    ->withPivot('estado')
                    ->withTimestamps();
    }

    // ── Usuarios activos ──────────────────────────────────────
    public function usuariosActivos(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->usuarios()->wherePivot('estado', true);
    }

    // ── Administrador único de la entidad ─────────────────────
    public function administrador(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->usuarios()
                    ->whereHas('rol', fn($q) => $q->where('nombre_rol', 'administrador'))
                    ->wherePivot('estado', true);
    }

    public function getAdministradorAttribute(): ?User
    {
        return $this->administrador()->first();
    }

    // ── Scopes ────────────────────────────────────────────────
    public function scopeActivas($query)
    {
        return $query->where('estado', true);
    }
}