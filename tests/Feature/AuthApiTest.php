<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * PRUEBAS FUNCIONALES Y DE SEGURIDAD — Autenticación
 */
class AuthApiTest extends TestCase
{
    use RefreshDatabase;

    private function crearUsuario(string $rol = 'cliente', string $pass = 'sumaq2026'): User
    {
        return User::create([
            'name' => 'Usuario Prueba',
            'email' => $rol . '@sumaq.pe',
            'password' => Hash::make($pass),
            'rol' => $rol,
            'activo' => true,
        ]);
    }

    #[Test]
    public function un_usuario_puede_iniciar_sesion_con_credenciales_validas(): void
    {
        $this->crearUsuario('cliente');

        $res = $this->postJson('/api/login', ['email' => 'cliente@sumaq.pe', 'password' => 'sumaq2026']);

        $res->assertOk()->assertJsonStructure(['token', 'user' => ['id', 'name', 'email', 'rol', 'es_staff', 'paginas']]);
        $this->assertNotEmpty($res->json('token'));
    }

    #[Test]
    public function el_login_falla_con_password_incorrecta(): void
    {
        $this->crearUsuario('cliente');

        $this->postJson('/api/login', ['email' => 'cliente@sumaq.pe', 'password' => 'incorrecta'])
            ->assertStatus(422);
    }

    #[Test]
    public function el_login_falla_con_usuario_inexistente(): void
    {
        $this->postJson('/api/login', ['email' => 'nadie@sumaq.pe', 'password' => 'x'])
            ->assertStatus(422);
    }

    /**
     * PRUEBA DE REGRESIÓN: una contraseña guardada en texto plano (editada
     * directamente en la BD) NO debe permitir el acceso. Esto documenta el
     * defecto real encontrado y evita que vuelva a pasar inadvertido.
     */
    #[Test]
    public function una_password_en_texto_plano_no_permite_iniciar_sesion(): void
    {
        // Se inserta con el Query Builder para SALTAR el cast 'hashed' del modelo
        // y reproducir el caso real: alguien edita la password directo en la BD.
        \Illuminate\Support\Facades\DB::table('users')->insert([
            'name' => 'Admin Roto', 'email' => 'roto@sumaq.pe',
            'password' => 'admin', // texto plano
            'rol' => 'admin', 'activo' => true,
            'created_at' => now(), 'updated_at' => now(),
        ]);

        $this->postJson('/api/login', ['email' => 'roto@sumaq.pe', 'password' => 'admin'])
            ->assertStatus(422);
    }

    /**
     * Documenta la solución al defecto: al guardar por el modelo, el cast 'hashed'
     * protege la contraseña automáticamente.
     */
    #[Test]
    public function el_modelo_hashea_la_password_automaticamente(): void
    {
        $u = User::create([
            'name' => 'Seguro', 'email' => 'seguro@sumaq.pe',
            'password' => 'admin', 'rol' => 'admin', 'activo' => true,
        ]);

        $this->assertNotSame('admin', $u->password);
        $this->assertTrue(Hash::check('admin', $u->password));
        $this->postJson('/api/login', ['email' => 'seguro@sumaq.pe', 'password' => 'admin'])->assertOk();
    }

    #[Test]
    public function el_registro_crea_un_cliente_y_guarda_la_password_hasheada(): void
    {
        $res = $this->postJson('/api/register', [
            'name' => 'Nuevo Cliente',
            'email' => 'nuevo@sumaq.pe',
            'password' => 'secreto123',
        ]);

        $res->assertStatus(201)->assertJsonPath('user.rol', 'cliente');

        $u = User::where('email', 'nuevo@sumaq.pe')->first();
        $this->assertNotSame('secreto123', $u->password, 'La password NO debe guardarse en texto plano');
        $this->assertTrue(Hash::check('secreto123', $u->password));
    }

    #[Test]
    public function no_se_permite_registrar_un_email_duplicado(): void
    {
        $this->crearUsuario('cliente');
        $this->postJson('/api/register', ['name' => 'Otro', 'email' => 'cliente@sumaq.pe', 'password' => 'secreto123'])
            ->assertStatus(422);
    }

    #[Test]
    public function las_rutas_protegidas_rechazan_peticiones_sin_token(): void
    {
        $this->getJson('/api/me')->assertStatus(401);
        $this->getJson('/api/mis-pedidos')->assertStatus(401);
        $this->getJson('/api/admin/dashboard')->assertStatus(401);
    }
}
