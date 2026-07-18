<?php

namespace App\Models;

use App\Support\Catalogos\MetasOds;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Ods extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'ods_entidad';

    protected $fillable = [
        'user_id', 'numero', 'nombre', 'meta_codigo', 'meta_descripcion', 'descripcion', 'estado',
    ];

    protected function casts(): array
    {
        return ['estado' => 'boolean'];
    }

    public static function catalogo(): array
    {
        return [
            1 => 'Fin de la Pobreza',
            2 => 'Hambre Cero',
            3 => 'Salud y Bienestar',
            4 => 'Educación de Calidad',
            5 => 'Igualdad de Género',
            6 => 'Agua Limpia y Saneamiento',
            7 => 'Energía Asequible y No Contaminante',
            8 => 'Trabajo Decente y Crecimiento Económico',
            9 => 'Industria, Innovación e Infraestructura',
            10 => 'Reducción de las Desigualdades',
            11 => 'Ciudades y Comunidades Sostenibles',
            12 => 'Producción y Consumo Responsables',
            13 => 'Acción por el Clima',
            14 => 'Vida Submarina',
            15 => 'Vida de Ecosistemas Terrestres',
            16 => 'Paz, Justicia e Instituciones Sólidas',
            17 => 'Alianzas para Lograr los Objetivos',
        ];
    }

    public static function metas(int $numero): array
    {
        return MetasOds::de($numero);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /** Las metas oficiales de la Agenda 2030 que este ODS tiene seleccionadas. */
    public function metasSeleccionadas()
    {
        return $this->hasMany(OdsMeta::class, 'ods_id');
    }
}
