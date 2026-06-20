<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Entidad extends Model
{
    use HasFactory;

    protected $table = 'entidades';

    protected $fillable = [
        'ruc',
        'nombre',
        'tipo',
        'direccion',
        'correo',
        'telefono',
        'estado', // ACTIVO / INACTIVO
    ];

    // Relación: una entidad tiene muchos usuarios
    public function usuarios()
    {
        return $this->hasMany(User::class);
    }
}
