<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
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
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'estado' => 'boolean',
            'must_change_password' => 'boolean',
        ];
    }

    // ── RELACIONES ────────────────────────────────────────────

    public function rol(): BelongsTo
    {
        return $this->belongsTo(Rol::class);
    }

    // Relación directa (FK entidad_id en users)
    public function entidad(): BelongsTo
    {
        return $this->belongsTo(Entidad::class);
    }

    // Relación via pivot entidad_usuario
    public function entidades()
    {
        return $this->belongsToMany(Entidad::class, 'entidad_usuario')
            ->withPivot('estado')
            ->withTimestamps();
    }

    public function seguimientosPlanificacion(): HasMany
    {
        return $this->hasMany(SeguimientoPlanificacion::class);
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
        return in_array($this->rol->nombre_rol, ['auditor', 'auditor_interno'], true);
    }

    public function esRevisorInstitucional(): bool
    {
        return $this->rol->nombre_rol === 'revisor_institucional';
    }

    public function esAuditorInterno(): bool
    {
        return $this->rol->nombre_rol === 'auditor_interno';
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
