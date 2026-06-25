<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable([
    'cedula',
    'nombres',
    'apellidos',
    'username',
    'email',
    'telefono',
    'cargo',
    'password',
    'estado',
    'must_change_password',
    'motivo_baja',
    'rol_id',
    'entidad_id',
])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, SoftDeletes;

    protected function casts(): array
    {
        return [
            'email_verified_at'    => 'datetime',
            'password'             => 'hashed',
            'estado'               => 'boolean',
            'must_change_password' => 'boolean',
        ];
    }

    // ── RELACIONES ────────────────────────────────────────────

    public function rol(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Rol::class);
    }

    // Relación directa (FK entidad_id en users)
    public function entidad(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Entidad::class);
    }

    // Relación via pivot entidad_usuario
    public function entidades(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(Entidad::class, 'entidad_usuario')
                    ->withPivot('estado')
                    ->withTimestamps();
    }

    // ── HELPERS DE ROL ────────────────────────────────────────

    public function esSuperAdmin(): bool
    {
        return $this->rol->nombre_rol === 'super_administrador';
    }

    public function esAdministrador(): bool
    {
        return $this->rol->nombre_rol === 'administrador';
    }

    public function esOperativo(): bool
    {
        return $this->rol->nombre_rol === 'operativo';
    }

    public function esAuditor(): bool
    {
        return $this->rol->nombre_rol === 'auditor';
    }

    public function puedeHacer(string $accion): bool
    {
        return $this->rol->tienePermiso($accion);
    }

    // ── ACCESSOR ──────────────────────────────────────────────
    public function getNombreCompletoAttribute(): string
    {
        return "{$this->nombres} {$this->apellidos}";
    }
}