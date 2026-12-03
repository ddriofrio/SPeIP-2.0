<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Indicador extends Model
{
    use HasFactory;

    protected $table = 'indicadores';

    protected $fillable = [
        'meta_id', 'nombre_indicador', 'descripcion', 'tipo_indicador', 'unidad_medida', 'estado',
    ];

    protected function casts(): array
    {
        return ['estado' => 'boolean'];
    }

    /**
     * Patrón del indicador, según el instructivo del SIPeIP: define cómo se
     * programan y validan las metas del indicador.
     */
    public static function tipos(): array
    {
        return [
            'Ascendente' => 'Ascendente',
            'Descendente' => 'Descendente',
            'Discreto' => 'Discreto',
        ];
    }

    public function meta()
    {
        return $this->belongsTo(Meta::class);
    }

    public function seguimientos()
    {
        return $this->hasMany(SeguimientoPlanificacion::class);
    }
}
