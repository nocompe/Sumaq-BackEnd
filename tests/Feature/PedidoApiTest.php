<?php

namespace Tests\Feature;

use App\Models\Categoria;
use App\Models\Pedido;
use App\Models\Producto;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\Sanctum;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * PRUEBAS DE INTEGRACIÓN Y SEGURIDAD — Pedidos y boleta
 */
class PedidoApiTest extends TestCase
{
    use RefreshDatabase;

    private User $cliente;
    private Producto $producto;

    protected function setUp(): void
    {
        parent::setUp();
        $this->cliente = User::create([
            'name' => 'Cliente Demo', 'email' => 'cliente@sumaq.pe',
            'password' => Hash::make('sumaq2026'), 'rol' => 'cliente', 'activo' => true,
        ]);
        $cat = Categoria::create(['nombre' => 'Fondos', 'slug' => 'fondos', 'descripcion' => 'x', 'activo' => true]);
        $this->producto = Producto::create([
            'categoria_id' => $cat->id, 'nombre' => 'Quinoto de Setas', 'descripcion' => 'Rico',
            'precio' => 25.50, 'imagen' => 'http://img', 'tag' => 'Vegano', 'stock' => 20, 'disponible' => true,
        ]);
    }

    #[Test]
    public function un_cliente_puede_crear_un_pedido_y_se_calcula_el_total(): void
    {
        Sanctum::actingAs($this->cliente);

        $res = $this->postJson('/api/pedidos', [
            'items' => [['id' => $this->producto->id, 'cantidad' => 2, 'nota' => 'Sin sal']],
            'tipo' => 'takeaway', 'metodo' => 'efectivo',
        ]);

        $res->assertStatus(201);
        $this->assertEquals(51.00, (float) $res->json('total'));
        $this->assertDatabaseHas('detalle_pedido', ['cantidad' => 2, 'notas' => 'Sin sal']);
        $this->assertDatabaseHas('pagos', ['estado' => 'pagado', 'metodo' => 'efectivo']);
    }

    /**
     * SEGURIDAD: el precio SIEMPRE se toma del servidor. Un cliente no puede
     * manipular el precio enviándolo en el payload.
     */
    #[Test]
    public function el_precio_lo_define_el_servidor_no_el_cliente(): void
    {
        Sanctum::actingAs($this->cliente);

        $res = $this->postJson('/api/pedidos', [
            'items' => [['id' => $this->producto->id, 'cantidad' => 1, 'precio' => 0.01]],
        ]);

        $res->assertStatus(201);
        $this->assertEquals(25.50, (float) $res->json('total'), 'El total debe usar el precio real del producto');
    }

    #[Test]
    public function no_se_puede_crear_un_pedido_sin_items(): void
    {
        Sanctum::actingAs($this->cliente);
        $this->postJson('/api/pedidos', ['items' => []])->assertStatus(422);
    }

    #[Test]
    public function el_cliente_solo_ve_sus_propios_pedidos(): void
    {
        $otro = User::create(['name' => 'Otro', 'email' => 'otro@sumaq.pe', 'password' => Hash::make('x'), 'rol' => 'cliente', 'activo' => true]);
        Pedido::create(['user_id' => $otro->id, 'tipo' => 'takeaway', 'estado' => 'pendiente', 'total' => 10]);

        Sanctum::actingAs($this->cliente);
        $this->getJson('/api/mis-pedidos')->assertOk()->assertJsonCount(0);
    }

    /**
     * SEGURIDAD: la boleta de un pedido ajeno debe devolver 403.
     */
    #[Test]
    public function un_cliente_no_puede_ver_la_boleta_de_otro_cliente(): void
    {
        $otro = User::create(['name' => 'Otro', 'email' => 'otro@sumaq.pe', 'password' => Hash::make('x'), 'rol' => 'cliente', 'activo' => true]);
        $pedidoAjeno = Pedido::create(['user_id' => $otro->id, 'tipo' => 'takeaway', 'estado' => 'pendiente', 'total' => 10]);

        Sanctum::actingAs($this->cliente);
        $this->getJson("/api/pedidos/{$pedidoAjeno->id}/boleta")->assertStatus(403);
    }

    #[Test]
    public function el_staff_si_puede_ver_la_boleta_de_cualquier_pedido(): void
    {
        $admin = User::create(['name' => 'Admin', 'email' => 'admin@sumaq.pe', 'password' => Hash::make('x'), 'rol' => 'admin', 'activo' => true]);
        $pedido = Pedido::create(['user_id' => $this->cliente->id, 'tipo' => 'takeaway', 'estado' => 'pendiente', 'total' => 10]);

        Sanctum::actingAs($admin);
        $this->getJson("/api/pedidos/{$pedido->id}/boleta")->assertOk()->assertJsonPath('id', $pedido->id);
    }
}
