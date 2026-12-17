<?php

namespace Tests\Feature\Auth;

use App\Models\Rol;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    // ── Setup: crear roles necesarios para los tests ──────────────────────────
    protected function setUp(): void
    {
        parent::setUp();

        Rol::create(['nombre_rol' => 'super_administrador', 'descripcion' => 'Test']);
        Rol::create(['nombre_rol' => 'administrador',       'descripcion' => 'Test']);
        Rol::create(['nombre_rol' => 'operativo',           'descripcion' => 'Test']);
        Rol::create(['nombre_rol' => 'auditor_interno',     'descripcion' => 'Test']);
    }

    // ── 1. Pantalla de login se renderiza ─────────────────────────────────────
    public function test_login_screen_can_be_rendered(): void
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
    }

    // ── 2. Usuario puede autenticarse con credenciales correctas ──────────────
    public function test_users_can_authenticate(): void
    {
        $rol = Rol::where('nombre_rol', 'operativo')->first();
        $user = User::factory()->create([
            'rol_id' => $rol->id,
            'must_change_password' => false,
        ]);

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticated();
    }

    // ── 3. Credenciales inválidas no autentican ───────────────────────────────
    public function test_users_cannot_authenticate_with_invalid_password(): void
    {
        $rol = Rol::where('nombre_rol', 'operativo')->first();
        $user = User::factory()->create(['rol_id' => $rol->id]);

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
        ]);

        $this->assertGuest();
    }

    // ── 4. Usuario puede cerrar sesión ────────────────────────────────────────
    public function test_users_can_logout(): void
    {
        $rol = Rol::where('nombre_rol', 'operativo')->first();
        /** @var User $user */
        $user = User::factory()->createOne([
            'rol_id' => $rol->id,
            'must_change_password' => false,
        ]);

        $this->actingAs($user)->post('/logout');

        $this->assertGuest();
    }

    // ── 5. Usuario con must_change_password es redirigido al cambio ───────────
    public function test_user_with_must_change_password_is_redirected(): void
    {
        $rol = Rol::where('nombre_rol', 'operativo')->first();
        /** @var User $user */
        $user = User::factory()->createOne([
            'rol_id' => $rol->id,
            'must_change_password' => true,
        ]);

        $response = $this->actingAs($user)->get('/dashboard');
        $response->assertRedirect('/cambiar-contrasena');
    }

    // ── 6. SuperAdmin es redirigido al dashboard tras login ───────────────────
    public function test_superadmin_redirects_to_dashboard_after_login(): void
    {
        $rol = Rol::where('nombre_rol', 'super_administrador')->first();
        $user = User::factory()->create([
            'rol_id' => $rol->id,
            'must_change_password' => false,
        ]);

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response->assertRedirect(route('dashboard'));
    }

    // ── 7. Administrador es redirigido a usuarios tras login ──────────────────
    public function test_administrador_redirects_to_usuarios_after_login(): void
    {
        $rol = Rol::where('nombre_rol', 'administrador')->first();
        $user = User::factory()->create([
            'rol_id' => $rol->id,
            'must_change_password' => false,
        ]);

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response->assertRedirect(route('admin.usuarios.index'));
    }

    // ── 7b. Operativo es redirigido a planificación tras login ────────────────
    public function test_operativo_redirects_to_planificacion_after_login(): void
    {
        $rol = Rol::where('nombre_rol', 'operativo')->first();
        $user = User::factory()->create([
            'rol_id' => $rol->id,
            'must_change_password' => false,
        ]);

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response->assertRedirect(route('planificacion.plan.index'));
    }

    // ── 8. Usuario no autenticado no puede acceder al dashboard ──────────────
    public function test_unauthenticated_user_cannot_access_dashboard(): void
    {
        $response = $this->get('/dashboard');
        $response->assertRedirect('/login');
    }

    // ── 9. Cambio de contraseña funciona correctamente ────────────────────────
    public function test_user_can_change_password(): void
    {
        $rol = Rol::where('nombre_rol', 'operativo')->first();
        /** @var User $user */
        $user = User::factory()->createOne([
            'rol_id' => $rol->id,
            'must_change_password' => true,
        ]);

        $response = $this->actingAs($user)->post('/cambiar-contrasena', [
            'password' => 'NuevaPassword123!',
            'password_confirmation' => 'NuevaPassword123!',
        ]);

        $response->assertRedirect(route('planificacion.plan.index'));
        $this->assertFalse($user->fresh()->must_change_password);
    }

    // ── 10. Rol incorrecto no puede acceder a rutas de SuperAdmin ─────────────
    public function test_non_superadmin_cannot_access_superadmin_routes(): void
    {
        $rol = Rol::where('nombre_rol', 'operativo')->first();
        /** @var User $user */
        $user = User::factory()->createOne([
            'rol_id' => $rol->id,
            'must_change_password' => false,
        ]);

        $response = $this->actingAs($user)->get('/superadmin/entidades');
        $response->assertStatus(403);
    }
}
