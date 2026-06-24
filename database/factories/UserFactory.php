<?php

namespace Database\Factories;

use App\Models\Rol;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
class UserFactory extends Factory
{
    protected static ?string $password;

    public function definition(): array
    {
        return [
            'cedula'               => fake()->unique()->numerify('##########'),
            'nombres'              => fake()->firstName(),
            'apellidos'            => fake()->lastName(),
            'username'             => fake()->unique()->userName(),
            'email'                => fake()->unique()->safeEmail(),
            'telefono'             => fake()->phoneNumber(),
            'cargo'                => fake()->jobTitle(),
            'email_verified_at'    => now(),
            'password'             => static::$password ??= Hash::make('password'),
            'estado'               => true,
            'must_change_password' => false,
            'rol_id'               => Rol::factory(),
            'entidad_id'           => null,
            'remember_token'       => Str::random(10),
        ];
    }

    public function unverified(): static
    {
        return $this->state(fn(array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
}