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
            SuperAdminSeeder::class,      // 3. superadmin

            // 4. Entidades públicas reales de Ecuador, cada una con su
            // Administrador y su Operativo (sin datos [DEMO]).
            EntidadesPublicasSeeder::class,

            // 5. Cadena de planificación (Plan → OPND → OEI → Proyecto →
            // Meta → Indicador + ODS) específica para cada una de esas 4
            // entidades, con contenido real del sector de cada ministerio.
            PlanificacionEntidadesSeeder::class,

            // 6. Historial demostrativo para proyecto, meta e indicador.
            SeguimientosPlanificacionSeeder::class,

            // 7. Eventos demostrativos para auditoría, filtrables por entidad.
            BitacoraSeeder::class,
        ]);
    }
}
