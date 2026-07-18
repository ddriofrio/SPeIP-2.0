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
        'plan_id', 'user_id', 'eje', 'numero', 'nombre', 'descripcion', 'estado',
    ];

    protected function casts(): array
    {
        return ['estado' => 'boolean'];
    }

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

    public static function objetivosPorEje(): array
    {
        return [
            'Social' => [
                ['numero' => 1, 'nombre' => 'Mejorar las condiciones de vida de la población de forma integral, promoviendo el acceso equitativo a la salud, educación, cultura y el deporte.'],
                ['numero' => 2, 'nombre' => 'Garantizar la seguridad integral y la paz ciudadana como pilares del desarrollo nacional.'],
                ['numero' => 3, 'nombre' => 'Promover la inclusión social y la erradicación de la violencia, con un enfoque prioritario en los grupos de atención prioritaria y vulnerables.'],
            ],
            'Desarrollo Económico' => [
                ['numero' => 4, 'nombre' => 'Garantizar la estabilidad económica a través del fortalecimiento de la dolarización, el impulso a la competitividad y la atracción de inversiones.'],
                ['numero' => 5, 'nombre' => 'Fomentar de manera sustentable la producción mejorando los niveles de productividad.'],
                ['numero' => 6, 'nombre' => 'Incentivar la generación de empleo digno.'],
            ],
            'Infraestructura, Energía y Medio Ambiente' => [
                ['numero' => 7, 'nombre' => 'Precautelar el uso responsable de los recursos naturales con un entorno ambientalmente sostenible.'],
                ['numero' => 8, 'nombre' => 'Impulsar la conectividad como fuente de desarrollo y crecimiento económico y sostenible.'],
            ],
            'Institucional' => [
                ['numero' => 9, 'nombre' => 'Propender la construcción de un Estado eficiente, transparente y orientado al bienestar social.'],
            ],
            'Gestión de Riesgos' => [
                ['numero' => 10, 'nombre' => 'Promover el desarrollo de ciudades y comunidades resilientes para enfrentar los riesgos de origen natural y antrópico.'],
            ],
        ];
    }

    /**
     * Matriz oficial de alineación PND 2024-2025 ↔ Agenda 2030: para cada
     * Objetivo Nacional del PND (1–10), los números de los ODS con los que
     * se alinea según la Secretaría Nacional de Planificación.
     */
    public static function odsRelacionados(): array
    {
        return [
            1 => [1, 2, 3, 11],
            2 => [4, 8, 9],
            3 => [5, 10, 11, 16],
            4 => [8, 9, 12, 17],
            5 => [2, 6, 8, 9, 17],
            6 => [8],
            7 => [6, 7, 11, 12, 13, 15, 17],
            8 => [3, 9],
            9 => [10, 11, 14],
            10 => [11],
        ];
    }

    /** Los ODS (número + nombre del catálogo) relacionados con este OPND. */
    public function odsDelCatalogo(): array
    {
        $numeros = static::odsRelacionados()[$this->numero] ?? [];
        $catalogo = Ods::catalogo();

        return collect($numeros)
            ->map(fn ($numero) => ['numero' => $numero, 'nombre' => $catalogo[$numero] ?? "ODS {$numero}"])
            ->all();
    }

    public function plan()
    {
        return $this->belongsTo(PlanInstitucional::class, 'plan_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function oeis()
    {
        return $this->hasMany(Oei::class, 'opnd_id');
    }
}
