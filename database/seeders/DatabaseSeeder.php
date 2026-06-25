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
            RolSeeder::class,        // 1. roles (users depende de roles)
            PermisoSeeder::class,    // 2. permisos + asignación a roles
            SuperAdminSeeder::class, // 3. usuario superadmin
        ]);
    }
}
