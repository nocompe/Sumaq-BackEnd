<?php

namespace Tests\Feature;

use App\Models\Categoria;
use App\Models\Producto;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\Sanctum;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * PRUEBAS DE SEGURIDAD (control de acceso por rol) Y DE REGRESIÓN (contrato del dashboard)
 */
class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    private function usuario(string $rol): User
    {
        return User::create([
            'name' => ucfirst($rol), 'email' => $rol . '@sumaq.pe',
            'password' => Hash::make('sumaq2026'), 'rol' => $rol, 'activo' => true,
        ]);
    }

    #[Test]
    public function un_cliente_no_puede_entrar_al_panel_admin(): void
    {
        Sanctum::actingAs($this->usuario('cliente'));
        $this->getJson('/api/admin/dashboard')->assertStatus(403);
        $this->getJson('/api/admin/usuarios')->assertStatus(403);
    }

    #[Test]
    public function el_cajero_no_puede_gestionar_usuarios_pero_si_caja(): void
    {
        Sanctum::actingAs($this->usuario('cajero'));
        $this->getJson('/api/admin/usuarios')->assertStatus(403);
        $this->getJson('/api/admin/caja')->assertOk();
    }

    #[Test]
    public function cocina_no_puede_acceder_a_reportes(): void
    {
        Sanctum::actingAs($this->usuario('cocina'));
        $this->getJson('/api/admin/reportes')->assertStatus(403);
        $this->getJson('/api/admin/cocina')->assertOk();
    }

    #[Test]
    public function el_admin_accede_a_todos_los_modulos(): void
    {
        Sanctum::actingAs($this->usuario('admin'));
        foreach (['dashboard', 'pedidos', 'cocina', 'caja', 'reportes', 'productos', 'categorias', 'usuarios'] as $modulo) {
            $this->getJson("/api/admin/$modulo")->assertOk();
        }
    }

    /**
     * REGRESIÓN: el dashboard debe seguir devolviendo las claves que consume el
     * frontend (se rompió antes por una columna mal nombrada).
     */
    #[Test]
    public function el_dashboard_devuelve_el_contrato_esperado(): void
    {
        Sanctum::actingAs($this->usuario('admin'));

        $this->getJson('/api/admin/dashboard')
            ->assertOk()
            ->assertJsonStructure([
                'ventasHoy', 'ingresos', 'nPedidos', 'ticket', 'nClientes',
                'bars', 'maxBar', 'top', 'porEstado', 'stockBajo', 'nStockBajo',
                'recientes', 'metodosHoy',
            ]);
    }

    #[Test]
    public function el_admin_puede_crear_un_producto(): void
    {
        Sanctum::actingAs($this->usuario('admin'));
        $cat = Categoria::create(['nombre' => 'Sopas', 'slug' => 'sopas', 'descripcion' => 'x', 'activo' => true]);

        $this->postJson('/api/admin/productos', [
            'nombre' => 'Chupe de Quinua', 'categoria_id' => $cat->id,
            'precio' => 18.90, 'stock' => 10, 'disponible' => true,
        ])->assertOk();

        $this->assertDatabaseHas('productos', ['nombre' => 'Chupe de Quinua']);
    }

    #[Test]
    public function el_endpoint_publico_home_devuelve_stats_y_destacados(): void
    {
        $cat = Categoria::create(['nombre' => 'Fondos', 'slug' => 'fondos', 'descripcion' => 'x', 'activo' => true]);
        Producto::create([
            'categoria_id' => $cat->id, 'nombre' => 'Tamal Verde', 'descripcion' => 'x',
            'precio' => 12.0, 'imagen' => 'http://img', 'stock' => 5, 'disponible' => true,
        ]);

        $this->getJson('/api/home')
            ->assertOk()
            ->assertJsonStructure(['stats' => ['productos', 'pedidos', 'clientes'], 'destacados']);
    }
}
