<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasApiTokens;

    protected $fillable = [
        'name', 'email', 'password', 'telefono', 'direccion', 'rol', 'activo',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'activo' => 'boolean',
        ];
    }

    /* ---------- Relaciones ---------- */
    public function pedidos()
    {
        return $this->hasMany(Pedido::class);
    }

    /* ---------- Roles y permisos ---------- */
    public const STAFF = ['admin', 'cajero', 'cocina', 'mesero'];

    /** Páginas del panel permitidas por rol */
    public static function rolePages(): array
    {
        return [
            'admin'  => ['index', 'pedidos', 'cocina', 'caja', 'reportes', 'productos', 'categorias', 'usuarios'],
            'cajero' => ['index', 'pedidos', 'caja'],
            'cocina' => ['index', 'cocina', 'pedidos'],
            'mesero' => ['index', 'pedidos'],
        ];
    }

    public static function rolePerms(): array
    {
        return [
            'admin'   => 'Acceso total: pedidos, cocina, caja, reportes, productos y usuarios.',
            'cajero'  => 'Dashboard, gestión de pedidos y caja (cobros).',
            'cocina'  => 'Dashboard, estación de cocina y pedidos.',
            'mesero'  => 'Dashboard y toma de pedidos.',
            'cliente' => 'Cliente del sitio público (sin acceso al panel).',
        ];
    }

    public function esAdmin(): bool
    {
        return $this->rol === 'admin';
    }

    public function esStaff(): bool
    {
        return in_array($this->rol, self::STAFF, true);
    }

    public function allowedPages(): array
    {
        return self::rolePages()[$this->rol] ?? [];
    }

    public function puedeAcceder(string $page): bool
    {
        return in_array($page, $this->allowedPages(), true);
    }
}
