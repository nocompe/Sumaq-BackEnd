<?php

namespace Tests\Unit;

use App\Models\User;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * PRUEBAS UNITARIAS
 * Validan la lógica de roles del modelo User de forma aislada (sin BD ni HTTP).
 */
class RolesTest extends TestCase
{
    private function user(string $rol): User
    {
        $u = new User();
        $u->rol = $rol;
        return $u;
    }

    #[Test]
    public function el_admin_tiene_acceso_a_todas_las_paginas(): void
    {
        $admin = $this->user('admin');
        foreach (['index', 'pedidos', 'cocina', 'caja', 'reportes', 'productos', 'categorias', 'usuarios'] as $pagina) {
            $this->assertTrue($admin->puedeAcceder($pagina), "El admin deberia acceder a '$pagina'");
        }
    }

    #[Test]
    public function el_cajero_solo_accede_a_sus_paginas(): void
    {
        $cajero = $this->user('cajero');
        $this->assertTrue($cajero->puedeAcceder('caja'));
        $this->assertTrue($cajero->puedeAcceder('pedidos'));
        $this->assertFalse($cajero->puedeAcceder('usuarios'));
        $this->assertFalse($cajero->puedeAcceder('reportes'));
    }

    #[Test]
    public function cocina_y_mesero_tienen_alcance_limitado(): void
    {
        $cocina = $this->user('cocina');
        $this->assertTrue($cocina->puedeAcceder('cocina'));
        $this->assertFalse($cocina->puedeAcceder('caja'));

        $mesero = $this->user('mesero');
        $this->assertTrue($mesero->puedeAcceder('pedidos'));
        $this->assertFalse($mesero->puedeAcceder('productos'));
    }

    #[Test]
    public function el_cliente_no_es_staff_ni_accede_al_panel(): void
    {
        $cliente = $this->user('cliente');
        $this->assertFalse($cliente->esStaff());
        $this->assertFalse($cliente->esAdmin());
        $this->assertSame([], $cliente->allowedPages());
        $this->assertFalse($cliente->puedeAcceder('index'));
    }

    #[Test]
    public function solo_el_rol_admin_es_admin(): void
    {
        $this->assertTrue($this->user('admin')->esAdmin());
        $this->assertTrue($this->user('admin')->esStaff());
        $this->assertFalse($this->user('cajero')->esAdmin());
        $this->assertTrue($this->user('cajero')->esStaff());
    }
}
