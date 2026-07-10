<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Oei extends Model
{
    use HasFactory;

    protected $table = 'oeis';

    protected $fillable = [
        'opnd_id', 'user_id', 'nombre', 'descripcion', 'estado',
    ];

    protected function casts(): array
    {
        return ['estado' => 'boolean'];
    }

    public function opnd()
    {
        return $this->belongsTo(Opnd::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function proyectos()
    {
        return $this->hasMany(Proyecto::class, 'oei_id');
    }

    public function metas()
    {
        return $this->hasMany(Meta::class);
    }

    public function indicadores()
    {
        return $this->hasManyThrough(Indicador::class, Meta::class);
    }
}
