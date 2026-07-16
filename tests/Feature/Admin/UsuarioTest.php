<?php

namespace Tests\Feature\Admin;

use App\Models\Entidad;
use App\Models\Rol;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UsuarioTest extends TestCase
{
    use RefreshDatabase;

    private User $administrador;

    private Entidad $entidad;

    protected function setUp(): void
    {
        parent::setUp();
        Rol::create(['nombre_rol' => 'super_administrador', 'descripcion' => 'Test']);
        Rol::create(['nombre_rol' => 'administrador', 'descripcion' => 'Test']);
        Rol::create(['nombre_rol' => 'operativo', 'descripcion' => 'Test']);
        Rol::create(['nombre_rol' => 'auditor', 'descripcion' => 'Test']);

        $this->entidad = Entidad::create([
            'ruc' => '1760003770001',
            'razon_social' => 'Entidad Test',
            'tipo_entidad' => 'GAD',
            'correo_institucional' => 'info@test.gob.ec',
            'estado' => true,
        ]);

        $this->administrador = User::factory()->create([
            'rol_id' => Rol::where('nombre_rol', 'administrador')->first()->id,
            'entidad_id' => $this->entidad->id,
            'must_change_password' => false,
        ]);
    }

    public function test_administrador_puede_ver_lista_usuarios(): void
    {
        $this->actingAs($this->administrador)
            ->get(route('admin.usuarios.index'))
            ->assertStatus(200);
    }

    public function test_administrador_puede_crear_usuario_operativo(): void
    {
        $rolOperativo = Rol::where('nombre_rol', 'operativo')->first();

        $this->actingAs($this->administrador)
            ->post(route('admin.usuarios.store'), [
                'cedula' => '1712345678',
                'nombres' => 'Juan',
                'apellidos' => 'Pérez',
                'email' => 'juan.perez@test.gob.ec',
                'cargo' => 'Técnico de Planificación',
                'rol_id' => $rolOperativo->id,
            ])
            ->assertRedirect(route('admin.usuarios.index'));

        $this->assertDatabaseHas('users', [
            'cedula' => '1712345678',
            'email' => 'juan.perez@test.gob.ec',
            'entidad_id' => $this->entidad->id,
        ]);
    }

    public function test_administrador_puede_ver_detalle_usuario(): void
    {
        $usuario = $this->crearOperativo();

        $this->actingAs($this->administrador)
            ->get(route('admin.usuarios.show', $usuario))
            ->assertStatus(200);
    }

    public function test_administrador_puede_editar_usuario(): void
    {
        $usuario = $this->crearOperativo();

        $this->actingAs($this->administrador)
            ->put(route('admin.usuarios.update', $usuario), [
                'cedula' => $usuario->cedula,
                'nombres' => 'Juan Actualizado',
                'apellidos' => $usuario->apellidos,
                'email' => $usuario->email,
                'cargo' => 'Coordinador de Planificación',
                'rol_id' => $usuario->rol_id,
            ])
            ->assertRedirect(route('admin.usuarios.index'));

        $this->assertDatabaseHas('users', ['id' => $usuario->id, 'nombres' => 'Juan Actualizado']);
    }

    public function test_administrador_puede_inhabilitar_usuario(): void
    {
        $usuario = $this->crearOperativo();

        $this->actingAs($this->administrador)
            ->post(route('admin.usuarios.inhabilitar', $usuario), [
                'motivo_baja' => 'El colaborador dejó de laborar en la entidad.',
            ])
            ->assertRedirect(route('admin.usuarios.index'));

        $this->assertSoftDeleted('users', ['id' => $usuario->id]);
    }

    private function crearOperativo(): User
    {
        $rolOperativo = Rol::where('nombre_rol', 'operativo')->first();

        $usuario = User::factory()->create([
            'rol_id' => $rolOperativo->id,
            'entidad_id' => $this->entidad->id,
            'cedula' => '1798765432',
            'email' => 'ana.lopez@test.gob.ec',
            'must_change_password' => true,
        ]);

        $this->entidad->usuarios()->attach($usuario->id, ['estado' => true]);

        return $usuario;
    }
}
