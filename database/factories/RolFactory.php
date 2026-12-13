<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class RolFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nombre_rol' => fake()->unique()->randomElement([
                'super_administrador',
                'administrador',
                'operativo',
                'revisor_institucional',
                'auditor_interno',
            ]),
            'descripcion' => fake()->sentence(),
        ];
    }
}
