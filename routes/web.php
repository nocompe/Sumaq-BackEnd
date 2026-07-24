<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\PedidoClienteController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PedidosController;
use App\Http\Controllers\Admin\CocinaController;
use App\Http\Controllers\Admin\CajaController;
use App\Http\Controllers\Admin\ReportesController;
use App\Http\Controllers\Admin\ProductosController;
use App\Http\Controllers\Admin\UsuariosController;

/* ---------- Público ---------- */
Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/menu', [PublicController::class, 'menu'])->name('menu');
Route::get('/historia', [PublicController::class, 'historia'])->name('historia');
Route::get('/salud', [PublicController::class, 'salud'])->name('salud');
Route::get('/locales', [PublicController::class, 'locales'])->name('locales');

/* ---------- Auth ---------- */
Route::get('/login', fn() => redirect()->route('home', ['login' => 1]))->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/registro', [AuthController::class, 'registro'])->name('registro.post');
Route::match(['get', 'post'], '/logout', [AuthController::class, 'logout'])->name('logout');

/* ---------- Carrito ---------- */
Route::post('/carrito/agregar', [CartController::class, 'add'])->name('carrito.add');
Route::get('/carrito', [CartController::class, 'index'])->name('carrito');
Route::get('/carrito/{accion}/{id}', [CartController::class, 'update'])
    ->whereIn('accion', ['inc', 'dec', 'remove'])->name('carrito.update');
Route::get('/carrito-vaciar', [CartController::class, 'clear'])->name('carrito.clear');

/* ---------- Checkout / Cliente (requieren sesión) ---------- */
Route::middleware('auth')->group(function () {
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
    Route::get('/confirmacion/{pedido}', [CheckoutController::class, 'confirmacion'])->name('confirmacion');
    Route::get('/mis-pedidos', [PedidoClienteController::class, 'index'])->name('mis.pedidos');
});

/* ---------- Panel Admin (protegido por rol) ---------- */
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->middleware('admin:index')->name('index');

    Route::middleware('admin:pedidos')->group(function () {
        Route::get('/pedidos', [PedidosController::class, 'index'])->name('pedidos');
        Route::post('/pedidos/estado', [PedidosController::class, 'estado'])->name('pedidos.estado');
        Route::post('/pedidos/nuevo', [PedidosController::class, 'nuevo'])->name('pedidos.nuevo');
    });

    Route::middleware('admin:cocina')->group(function () {
        Route::get('/cocina', [CocinaController::class, 'index'])->name('cocina');
        Route::post('/cocina/estado', [CocinaController::class, 'estado'])->name('cocina.estado');
    });

    Route::middleware('admin:caja')->group(function () {
        Route::get('/caja', [CajaController::class, 'index'])->name('caja');
        Route::get('/caja/cobrar/{pago}', [CajaController::class, 'cobrar'])->name('caja.cobrar');
        Route::get('/caja/anular/{pago}', [CajaController::class, 'anular'])->name('caja.anular');
    });

    Route::middleware('admin:reportes')->group(function () {
        Route::get('/reportes', [ReportesController::class, 'index'])->name('reportes');
        Route::get('/reportes/export', [ReportesController::class, 'export'])->name('reportes.export');
    });

    Route::middleware('admin:productos')->group(function () {
        Route::get('/productos', [ProductosController::class, 'index'])->name('productos');
        Route::post('/productos', [ProductosController::class, 'store'])->name('productos.store');
        Route::get('/productos/{accion}/{id}', [ProductosController::class, 'accion'])
            ->whereIn('accion', ['toggle', 'inc', 'dec', 'del'])->name('productos.accion');
    });

    Route::middleware('admin:usuarios')->group(function () {
        Route::get('/usuarios', [UsuariosController::class, 'index'])->name('usuarios');
        Route::post('/usuarios/rol', [UsuariosController::class, 'setRol'])->name('usuarios.rol');
        Route::get('/usuarios/{accion}/{id}', [UsuariosController::class, 'accion'])
            ->whereIn('accion', ['activo', 'del'])->name('usuarios.accion');
    });
});
