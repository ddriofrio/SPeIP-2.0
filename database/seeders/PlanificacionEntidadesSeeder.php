<?php

namespace Database\Seeders;

use App\Models\Catalogo\AgendaOds;
use App\Models\Catalogo\OdsCatalogo;
use App\Models\Entidad;
use App\Models\Indicador;
use App\Models\Meta;
use App\Models\Ods;
use App\Models\Oei;
use App\Models\Opnd;
use App\Models\PlanInstitucional;
use App\Models\Proyecto;
use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

/**
 * Cadena de planificación (Plan → OPND → OEI → Proyecto → Meta →
 * Indicador, más ODS relacionados) para cada una de las 4 entidades
 * públicas reales creadas por EntidadesPublicasSeeder. El contenido está
 * pensado específicamente para el sector de cada ministerio (salud,
 * educación, trabajo, finanzas) — no lleva prefijo "[DEMO]". Requiere que
 * EntidadesPublicasSeeder ya haya corrido. Usa updateOrCreate, así que es
 * seguro volver a correrlo.
 */
class PlanificacionEntidadesSeeder extends Seeder
{
    private const DATOS = [
        // ── MINISTERIO DE ECONOMÍA Y FINANZAS ───────────────────────────────
        'mef' => [
            'ruc' => '1760000900001',
            'siglas' => 'MEF',
            'opnd_numero' => 4,
            'ods' => [8, 17],
            'plan' => [
                'nombre' => 'Plan de Fortalecimiento de la Sostenibilidad Fiscal y la Dolarización',
                'descripcion' => 'Instrumento de planificación institucional orientado a preservar la sostenibilidad de las finanzas públicas, fortalecer el esquema de dolarización y dinamizar la inversión productiva del país.',
                'mision' => 'Administrar de manera eficiente, transparente y sostenible los recursos públicos del Estado ecuatoriano, garantizando la estabilidad macroeconómica y la dolarización.',
                'vision' => 'Ser una institución referente en la gestión fiscal responsable, que impulse el desarrollo económico sostenible del Ecuador.',
                'anio_inicio' => 2024,
                'anio_fin' => 2028,
            ],
            'oeis' => [
                [
                    'nombre' => 'Fortalecer la sostenibilidad de las finanzas públicas mediante la gestión eficiente de la deuda y el gasto público.',
                    'descripcion' => 'Busca consolidar la disciplina fiscal y reducir la vulnerabilidad de las finanzas públicas frente a choques externos.',
                    'proyectos' => [
                        [
                            'nombre' => 'Modernización del Sistema de Gestión Financiera Pública (eSIGEF)',
                            'descripcion' => 'Actualización tecnológica de la plataforma que administra la ejecución presupuestaria de todas las entidades del sector público no financiero.',
                            'tipo_proyecto' => 'PMI',
                            'monto_total' => 4500000,
                            'meta' => ['nombre_meta' => 'Entidades públicas operando en la versión modernizada de eSIGEF', 'linea_base' => 0, 'valor_actual' => 35, 'valor_esperado' => 100],
                            'indicador' => ['nombre_indicador' => 'Porcentaje de entidades públicas migradas al nuevo eSIGEF', 'tipo_indicador' => 'Ascendente', 'unidad_medida' => 'Porcentaje'],
                        ],
                        [
                            'nombre' => 'Fortalecimiento de la Recaudación Tributaria No Petrolera',
                            'descripcion' => 'Programa orientado a ampliar la base de contribuyentes y mejorar el control tributario para reducir la dependencia de ingresos petroleros.',
                            'tipo_proyecto' => 'PMI',
                            'monto_total' => 3200000,
                            'meta' => ['nombre_meta' => 'Incremento de la presión tributaria no petrolera', 'linea_base' => 13.2, 'valor_actual' => 13.8, 'valor_esperado' => 15.5],
                            'indicador' => ['nombre_indicador' => 'Presión tributaria no petrolera (% del PIB)', 'tipo_indicador' => 'Ascendente', 'unidad_medida' => 'Porcentaje'],
                        ],
                    ],
                ],
                [
                    'nombre' => 'Impulsar la competitividad y la atracción de inversión extranjera directa.',
                    'descripcion' => 'Busca mejorar el clima de negocios del país y posicionar al Ecuador como un destino atractivo para la inversión productiva.',
                    'proyectos' => [
                        [
                            'nombre' => 'Programa de Simplificación de Trámites para la Inversión Privada',
                            'descripcion' => 'Reducción de tiempos y requisitos para la constitución de empresas y la obtención de permisos de inversión.',
                            'tipo_proyecto' => 'PMI',
                            'monto_total' => 1800000,
                            'meta' => ['nombre_meta' => 'Reducción del tiempo promedio para iniciar un negocio', 'linea_base' => 36, 'valor_actual' => 28, 'valor_esperado' => 15],
                            'indicador' => ['nombre_indicador' => 'Días promedio para el registro de una nueva empresa', 'tipo_indicador' => 'Descendente', 'unidad_medida' => 'Días'],
                        ],
                    ],
                ],
            ],
        ],

        // ── MINISTERIO DE SALUD PÚBLICA ──────────────────────────────────────
        'msp' => [
            'ruc' => '1760001120001',
            'siglas' => 'MSP',
            'opnd_numero' => 1,
            'ods' => [3, 2],
            'plan' => [
                'nombre' => 'Plan Nacional de Fortalecimiento del Sistema Nacional de Salud',
                'descripcion' => 'Instrumento de planificación institucional para ampliar la cobertura, calidad y acceso equitativo a los servicios de salud pública en todo el territorio nacional.',
                'mision' => 'Ejercer la rectoría del Sistema Nacional de Salud para garantizar el derecho a la salud de la población ecuatoriana, con calidad y calidez.',
                'vision' => 'Ser un modelo de gestión pública de salud reconocido por la cobertura universal y la calidad de sus servicios.',
                'anio_inicio' => 2024,
                'anio_fin' => 2028,
            ],
            'oeis' => [
                [
                    'nombre' => 'Garantizar el acceso universal a servicios de salud de calidad en el primer nivel de atención.',
                    'descripcion' => 'Orientado a fortalecer la red pública de salud y reducir las barreras de acceso geográfico y económico.',
                    'proyectos' => [
                        [
                            'nombre' => 'Ampliación de la Red de Centros de Salud Tipo A y B a Nivel Nacional',
                            'descripcion' => 'Construcción y equipamiento de nuevas unidades de salud del primer nivel de atención en zonas rurales y periurbanas.',
                            'tipo_proyecto' => 'PIP',
                            'monto_total' => 12500000,
                            'meta' => ['nombre_meta' => 'Nuevos centros de salud construidos y operativos', 'linea_base' => 0, 'valor_actual' => 6, 'valor_esperado' => 25],
                            'indicador' => ['nombre_indicador' => 'Número de centros de salud tipo A/B construidos', 'tipo_indicador' => 'Ascendente', 'unidad_medida' => 'Número'],
                        ],
                        [
                            'nombre' => 'Fortalecimiento de la Atención Materno-Infantil',
                            'descripcion' => 'Programa para reducir la mortalidad materna y neonatal mediante el fortalecimiento de la atención obstétrica y neonatal esencial.',
                            'tipo_proyecto' => 'PDS',
                            'monto_total' => 5800000,
                            'meta' => ['nombre_meta' => 'Reducción de la razón de mortalidad materna', 'linea_base' => 49.8, 'valor_actual' => 45, 'valor_esperado' => 35],
                            'indicador' => ['nombre_indicador' => 'Razón de mortalidad materna (por 100.000 nacidos vivos)', 'tipo_indicador' => 'Descendente', 'unidad_medida' => 'Número'],
                        ],
                    ],
                ],
                [
                    'nombre' => 'Reducir la desnutrición crónica infantil mediante programas integrales de nutrición.',
                    'descripcion' => 'Busca disminuir la prevalencia de desnutrición crónica en niñas y niños menores de 2 años.',
                    'proyectos' => [
                        [
                            'nombre' => 'Programa de Prevención de la Desnutrición Crónica Infantil',
                            'descripcion' => 'Intervención intersectorial de suplementación nutricional, control prenatal y consejería a familias con niños menores de 2 años.',
                            'tipo_proyecto' => 'PDS',
                            'monto_total' => 7200000,
                            'meta' => ['nombre_meta' => 'Reducción de la prevalencia de desnutrición crónica en menores de 2 años', 'linea_base' => 27.2, 'valor_actual' => 24, 'valor_esperado' => 18],
                            'indicador' => ['nombre_indicador' => 'Prevalencia de desnutrición crónica infantil (%)', 'tipo_indicador' => 'Descendente', 'unidad_medida' => 'Porcentaje'],
                        ],
                    ],
                ],
            ],
        ],

        // ── MINISTERIO DE EDUCACIÓN ───────────────────────────────────────────
        'mineduc' => [
            'ruc' => '1760001040001',
            'siglas' => 'MED',
            'opnd_numero' => 1,
            'ods' => [4, 5],
            'plan' => [
                'nombre' => 'Plan de Mejoramiento de la Calidad y Cobertura Educativa',
                'descripcion' => 'Instrumento de planificación institucional orientado a garantizar el acceso equitativo a una educación inclusiva y de calidad en todos los niveles.',
                'mision' => 'Garantizar el acceso a una educación de calidad, en todos los niveles del sistema educativo, bajo los principios de equidad y calidez.',
                'vision' => 'Ser el eje fundamental del desarrollo educativo del Ecuador, formando ciudadanos íntegros y competentes.',
                'anio_inicio' => 2024,
                'anio_fin' => 2028,
            ],
            'oeis' => [
                [
                    'nombre' => 'Ampliar el acceso a una educación inicial y básica de calidad en zonas rurales y de atención prioritaria.',
                    'descripcion' => 'Busca cerrar las brechas de acceso y permanencia escolar entre zonas urbanas y rurales.',
                    'proyectos' => [
                        [
                            'nombre' => 'Construcción y Repotenciación de Unidades Educativas del Milenio',
                            'descripcion' => 'Construcción, ampliación y equipamiento de infraestructura educativa en sectores rurales y de atención prioritaria.',
                            'tipo_proyecto' => 'PIP',
                            'monto_total' => 18000000,
                            'meta' => ['nombre_meta' => 'Unidades educativas nuevas o repotenciadas', 'linea_base' => 0, 'valor_actual' => 4, 'valor_esperado' => 20],
                            'indicador' => ['nombre_indicador' => 'Número de unidades educativas construidas o repotenciadas', 'tipo_indicador' => 'Ascendente', 'unidad_medida' => 'Número'],
                        ],
                        [
                            'nombre' => 'Programa de Alimentación Escolar',
                            'descripcion' => 'Provisión de alimentación escolar a estudiantes de instituciones educativas fiscales para mejorar la permanencia y el rendimiento escolar.',
                            'tipo_proyecto' => 'PDS',
                            'monto_total' => 9500000,
                            'meta' => ['nombre_meta' => 'Estudiantes beneficiarios del programa de alimentación escolar', 'linea_base' => 1800000, 'valor_actual' => 1950000, 'valor_esperado' => 2200000],
                            'indicador' => ['nombre_indicador' => 'Número de estudiantes beneficiarios de alimentación escolar', 'tipo_indicador' => 'Ascendente', 'unidad_medida' => 'Beneficiarios'],
                        ],
                    ],
                ],
                [
                    'nombre' => 'Fortalecer la formación continua del personal docente para mejorar la calidad educativa.',
                    'descripcion' => 'Programa de capacitación y actualización pedagógica dirigido a docentes del sistema de educación pública.',
                    'proyectos' => [
                        [
                            'nombre' => 'Programa Nacional de Formación Continua Docente',
                            'descripcion' => 'Cursos de actualización metodológica y disciplinar para docentes fiscales, con énfasis en competencias digitales.',
                            'tipo_proyecto' => 'PDS',
                            'monto_total' => 3100000,
                            'meta' => ['nombre_meta' => 'Docentes capacitados en el programa de formación continua', 'linea_base' => 0, 'valor_actual' => 8500, 'valor_esperado' => 40000],
                            'indicador' => ['nombre_indicador' => 'Número de docentes capacitados', 'tipo_indicador' => 'Ascendente', 'unidad_medida' => 'Número'],
                        ],
                        [
                            'nombre' => 'Acompañamiento pedagógico y nivelación de aprendizajes',
                            'descripcion' => 'Proyecto demostrativo de tutorías y acompañamiento para fortalecer aprendizajes en estudiantes de instituciones fiscales.',
                            'tipo_proyecto' => 'PDS',
                            'monto_total' => 2750000,
                            'meta' => ['nombre_meta' => 'Estudiantes que reciben acompañamiento pedagógico', 'linea_base' => 0, 'valor_actual' => 3500, 'valor_esperado' => 14000],
                            'indicador' => ['nombre_indicador' => 'Número de estudiantes atendidos con tutorías', 'tipo_indicador' => 'Ascendente', 'unidad_medida' => 'Estudiantes'],
                        ],
                        [
                            'nombre' => 'Plataforma digital para la formación y certificación docente',
                            'descripcion' => 'Proyecto demostrativo para centralizar la oferta formativa, el seguimiento de cursos y la certificación de docentes.',
                            'tipo_proyecto' => 'PMI',
                            'monto_total' => 2150000,
                            'meta' => ['nombre_meta' => 'Docentes que completan formación mediante la plataforma digital', 'linea_base' => 0, 'valor_actual' => 5000, 'valor_esperado' => 25000],
                            'indicador' => ['nombre_indicador' => 'Porcentaje de docentes certificados en la plataforma', 'tipo_indicador' => 'Ascendente', 'unidad_medida' => 'Porcentaje'],
                        ],
                    ],
                ],
            ],
        ],

        // ── MINISTERIO DEL TRABAJO ────────────────────────────────────────────
        'mdt' => [
            'ruc' => '1768150940001',
            'siglas' => 'MDT',
            'opnd_numero' => 6,
            'ods' => [8],
            'plan' => [
                'nombre' => 'Plan Nacional de Empleo Digno y Formalización Laboral',
                'descripcion' => 'Instrumento de planificación institucional orientado a incrementar el empleo adecuado y reducir la informalidad laboral en el país.',
                'mision' => 'Rectorar, formular, ejecutar y evaluar la política del trabajo, mediante la regulación, el control y el fomento del respeto a los derechos fundamentales del trabajador.',
                'vision' => 'Ser una institución que garantice el ejercicio pleno de los derechos laborales y promueva la generación de empleo digno.',
                'anio_inicio' => 2024,
                'anio_fin' => 2028,
            ],
            'oeis' => [
                [
                    'nombre' => 'Incrementar la tasa de empleo adecuado mediante políticas activas de empleo.',
                    'descripcion' => 'Busca conectar la oferta y demanda laboral y fortalecer las competencias de la población económicamente activa.',
                    'proyectos' => [
                        [
                            'nombre' => 'Fortalecimiento de la Red Socio Empleo',
                            'descripcion' => 'Modernización de la plataforma pública de intermediación laboral para mejorar la vinculación entre oferentes y buscadores de empleo.',
                            'tipo_proyecto' => 'PMI',
                            'monto_total' => 2200000,
                            'meta' => ['nombre_meta' => 'Personas vinculadas laboralmente a través de la Red Socio Empleo', 'linea_base' => 15000, 'valor_actual' => 22000, 'valor_esperado' => 60000],
                            'indicador' => ['nombre_indicador' => 'Número de personas colocadas mediante la Red Socio Empleo', 'tipo_indicador' => 'Ascendente', 'unidad_medida' => 'Beneficiarios'],
                        ],
                        [
                            'nombre' => 'Programa Nacional de Formación y Capacitación para el Empleo',
                            'descripcion' => 'Capacitación técnica y en competencias laborales dirigida a jóvenes y personas desempleadas, en alianza con el sector productivo.',
                            'tipo_proyecto' => 'PDS',
                            'monto_total' => 4100000,
                            'meta' => ['nombre_meta' => 'Personas capacitadas en el programa de formación para el empleo', 'linea_base' => 0, 'valor_actual' => 9000, 'valor_esperado' => 50000],
                            'indicador' => ['nombre_indicador' => 'Número de personas capacitadas', 'tipo_indicador' => 'Ascendente', 'unidad_medida' => 'Número'],
                        ],
                    ],
                ],
                [
                    'nombre' => 'Reducir la informalidad laboral mediante incentivos a la formalización.',
                    'descripcion' => 'Programa orientado a facilitar la transición de trabajadores y microempresas del sector informal hacia la formalidad.',
                    'proyectos' => [
                        [
                            'nombre' => 'Programa de Formalización de Microempresas y Trabajo Autónomo',
                            'descripcion' => 'Asistencia técnica y beneficios tributarios temporales para microempresarios y trabajadores autónomos que se formalicen.',
                            'tipo_proyecto' => 'PDS',
                            'monto_total' => 2800000,
                            'meta' => ['nombre_meta' => 'Reducción de la tasa de empleo informal', 'linea_base' => 52.3, 'valor_actual' => 49.8, 'valor_esperado' => 42],
                            'indicador' => ['nombre_indicador' => 'Tasa de empleo informal (%)', 'tipo_indicador' => 'Descendente', 'unidad_medida' => 'Porcentaje'],
                        ],
                        [
                            'nombre' => 'Capacitación para el empleo joven y la inserción laboral',
                            'descripcion' => 'Proyecto demostrativo de formación práctica y orientación laboral para facilitar el acceso de jóvenes al empleo formal.',
                            'tipo_proyecto' => 'PDS',
                            'monto_total' => 1900000,
                            'meta' => ['nombre_meta' => 'Jóvenes que completan procesos de capacitación laboral', 'linea_base' => 0, 'valor_actual' => 1800, 'valor_esperado' => 8500],
                            'indicador' => ['nombre_indicador' => 'Número de jóvenes capacitados para el empleo', 'tipo_indicador' => 'Ascendente', 'unidad_medida' => 'Personas'],
                        ],
                    ],
                ],
            ],
        ],
    ];

    public function run(): void
    {
        $agenda = AgendaOds::query()
            ->where('estado', true)
            ->orderByDesc('anio_inicio')
            ->firstOrFail();
        $catalogoOds = $agenda->objetivos()
            ->where('estado', true)
            ->get()
            ->keyBy('numero');

        foreach (self::DATOS as $slug => $d) {
            $entidad = Entidad::where('ruc', $d['ruc'])->first();

            if (! $entidad) {
                $this->command?->warn("Entidad con RUC {$d['ruc']} no encontrada. Corre EntidadesPublicasSeeder primero.");

                continue;
            }

            $user = User::where('entidad_id', $entidad->id)
                ->whereHas('rol', fn ($q) => $q->where('nombre_rol', 'operativo'))
                ->first();

            if (! $user) {
                $this->command?->warn("La entidad \"{$entidad->razon_social}\" no tiene usuario Operativo. Corre EntidadesPublicasSeeder primero.");

                continue;
            }

            $plan = PlanInstitucional::updateOrCreate(
                ['user_id' => $user->id, 'nombre' => $d['plan']['nombre']],
                [
                    ...$d['plan'],
                    'entidad_id' => $entidad->id,
                    'user_id' => $user->id,
                    'estado' => true,
                ]
            );

            // ── ODS a los que contribuye el plan ──
            $odsIds = collect($d['ods'])->map(function (int $numero) use ($user, $catalogoOds) {
                /** @var OdsCatalogo $objetivoCatalogo */
                $objetivoCatalogo = $catalogoOds->get($numero)
                    ?? throw new RuntimeException("El ODS {$numero} no existe en la agenda activa.");

                $attributes = ['user_id' => $user->id, 'ods_catalogo_id' => $objetivoCatalogo->id];
                $values = [
                    'numero' => $objetivoCatalogo->numero,
                    'nombre' => $objetivoCatalogo->nombre,
                    'descripcion' => "Objetivo de Desarrollo Sostenible #{$objetivoCatalogo->numero}: {$objetivoCatalogo->nombre}.",
                    'estado' => true,
                ];

                $od = Ods::where($attributes)->first();
                if (! $od) {
                    $od = new Ods(array_merge($attributes, $values));
                    $od->save();
                } else {
                    $od->fill($values);
                    $od->save();
                }

                return $od->id;
            })->all();
            $plan->ods()->sync($odsIds);

            // ── OPND (objetivo oficial del PND) ──
            $objetivo = $this->objetivoPorNumero($d['opnd_numero']);
            $opnd = Opnd::updateOrCreate(
                ['plan_id' => $plan->id, 'numero' => $d['opnd_numero']],
                [
                    'user_id' => $user->id,
                    'eje' => $objetivo['eje'],
                    'nombre' => $objetivo['nombre'],
                    'descripcion' => "Objetivo del Plan Nacional de Desarrollo, eje {$objetivo['eje']}.",
                    'estado' => true,
                ]
            );

            $seq = 0;

            // ── OEI, Proyectos, Metas e Indicadores ──
            foreach ($d['oeis'] as $oeiData) {
                $oei = Oei::updateOrCreate(
                    ['opnd_id' => $opnd->id, 'nombre' => $oeiData['nombre']],
                    [
                        'user_id' => $user->id,
                        'descripcion' => $oeiData['descripcion'],
                        'estado' => true,
                    ]
                );

                foreach ($oeiData['proyectos'] as $pData) {
                    $seq++;
                    $cup = sprintf('CUP-%d-%s-%03d', $d['plan']['anio_inicio'], $d['siglas'], $seq);

                    $proyecto = Proyecto::updateOrCreate(
                        ['cup' => $cup],
                        [
                            'oei_id' => $oei->id,
                            'user_id' => $user->id,
                            'nombre' => $pData['nombre'],
                            'descripcion' => $pData['descripcion'],
                            'tipo_proyecto' => $pData['tipo_proyecto'],
                            'fecha_inicio' => "{$d['plan']['anio_inicio']}-01-01",
                            'fecha_fin' => ($d['plan']['anio_inicio'] + 2).'-12-31',
                            'monto_total' => $pData['monto_total'],
                            'estado' => true,
                        ]
                    );

                    $meta = Meta::updateOrCreate(
                        ['proyecto_id' => $proyecto->id, 'nombre_meta' => $pData['meta']['nombre_meta']],
                        [
                            'oei_id' => $oei->id,
                            'descripcion' => 'Meta de seguimiento asociada al avance físico del proyecto.',
                            'linea_base' => $pData['meta']['linea_base'],
                            'valor_actual' => $pData['meta']['valor_actual'],
                            'valor_esperado' => $pData['meta']['valor_esperado'],
                        ]
                    );

                    Indicador::updateOrCreate(
                        ['meta_id' => $meta->id],
                        [
                            'nombre_indicador' => $pData['indicador']['nombre_indicador'],
                            'descripcion' => 'Mide el avance de la meta asociada.',
                            'tipo_indicador' => $pData['indicador']['tipo_indicador'],
                            'unidad_medida' => $pData['indicador']['unidad_medida'],
                            'estado' => true,
                        ]
                    );
                }
            }

            $this->command?->info("Planificación lista para \"{$entidad->razon_social}\": 1 plan, ".count($d['oeis'])." OEI, {$seq} proyectos.");
        }
    }

    /** Busca un objetivo del catálogo oficial del PND por su número (1–10). */
    private function objetivoPorNumero(int $numero): array
    {
        foreach (Opnd::objetivosPorEje() as $eje => $lista) {
            foreach ($lista as $obj) {
                if ($obj['numero'] === $numero) {
                    return ['eje' => $eje, 'nombre' => $obj['nombre']];
                }
            }
        }

        throw new RuntimeException("Objetivo PND #{$numero} no encontrado en Opnd::objetivosPorEje().");
    }
}
