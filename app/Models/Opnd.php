<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Opnd extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'opnds';

    protected $fillable = [
        'plan_id', 'user_id', 'eje', 'nombre', 'descripcion', 'estado',
    ];

    protected function casts(): array
    {
        return ['estado' => 'boolean'];
    }

    // Ejes disponibles (catálogo fijo)
    public static function ejes(): array
    {
        return [
            'Social',
            'Desarrollo Económico',
            'Infraestructura, Energía y Medio Ambiente',
            'Institucional',
            'Gestión de Riesgos',
        ];
    }

    // Objetivos por eje (catálogo fijo)
    public static function objetivosPorEje(): array
    {
        return [
            'Social' => [
                'Mejorar las condiciones de vida de la población de forma integral, promoviendo el acceso equitativo a la salud, educación, cultura y el deporte.',
                'Garantizar la seguridad integral y la paz ciudadana como pilares del desarrollo nacional.',
                'Promover la inclusión social y la erradicación de la violencia, con un enfoque prioritario en los grupos de atención prioritaria y vulnerables.',
            ],
            'Desarrollo Económico' => [
                'Garantizar la estabilidad económica a través del fortalecimiento de la dolarización, el impulso a la competitividad y la atracción de inversiones.',
                'Fomentar de manera sustentable la producción mejorando los niveles de productividad.',
                'Incentivar la generación de empleo digno.',
            ],
            'Infraestructura, Energía y Medio Ambiente' => [
                'Precautelar el uso responsable de los recursos naturales con un entorno ambientalmente sostenible.',
                'Impulsar la conectividad como fuente de desarrollo y crecimiento económico y sostenible.',
            ],
            'Institucional' => [
                'Propender la construcción de un Estado eficiente, transparente y orientado al bienestar social.',
            ],
            'Gestión de Riesgos' => [
                'Promover el desarrollo de ciudades y comunidades resilientes para enfrentar los riesgos de origen natural y antrópico.',
            ],
        ];
    }

    public function plan()
    {
        return $this->belongsTo(PlanInstitucional::class, 'plan_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
