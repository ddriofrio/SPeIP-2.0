<?php

namespace App\Models;

use App\Models\Permiso;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Rol extends Model
{
    use HasFactory;

    protected $table = 'roles';

    protected $fillable = [
        'nombre_rol',
        'descripcion',
    ];

    public function usuarios(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(User::class);
    }

    public function permisos(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(Permiso::class, 'rol_permiso');
    }

    public function tienePermiso(string $accion): bool
    {
        return $this->permisos()
                    ->where('accion', $accion)
                    ->where('estado_permiso', true)
                    ->exists();
    }
}