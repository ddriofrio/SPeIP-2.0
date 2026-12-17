<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->call([
            RolSeeder::class,             // 1. roles
            PermisoSeeder::class,         // 2. permisos + asignación a roles
            CatalogoOdsSeeder::class,     // 3. agenda oficial, objetivos ODS y metas de referencia
            SuperAdminSeeder::class,      // 4. superadmin

            // 5. Entidades públicas reales de Ecuador, cada una con su
            // Administrador y su Operativo (sin datos [DEMO]).
            EntidadesPublicasSeeder::class,

            // 6. Cadena de planificación (Plan → OPND → OEI → Proyecto →
            // Meta → Indicador + ODS) específica para cada una de esas 4
            // entidades, con contenido real del sector de cada ministerio.
            PlanificacionEntidadesSeeder::class,
            OdsMetasSeeder::class,        // 7. vincula metas oficiales con los ODS institucionales

            // 8. Historial demostrativo para proyecto, meta e indicador.
            SeguimientosPlanificacionSeeder::class,

            // 9. Eventos demostrativos para auditoría, filtrables por entidad.
            BitacoraSeeder::class,
        ]);
    }
}
