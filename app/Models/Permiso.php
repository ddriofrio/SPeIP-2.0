<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Permiso extends Model
{
    use HasFactory;

    protected $table = 'permisos';

    protected $fillable = [
        'nombre_permiso',
        'accion',
        'descripcion_permiso',
        'estado_permiso',
    ];

    protected function casts(): array
    {
        return [
            'estado_permiso' => 'boolean',
        ];
    }

    public function roles(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(Rol::class, 'rol_permiso');
    }
}