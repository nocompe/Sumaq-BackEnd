<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthApiController;
use App\Http\Controllers\Api\CatalogApiController;
use App\Http\Controllers\Api\PedidoApiController;
use App\Http\Controllers\Api\Admin\AdminApiController;

/* ---------- Público ---------- */
Route::post('/login', [AuthApiController::class, 'login']);
Route::post('/register', [AuthApiController::class, 'register']);
Route::get('/home', [CatalogApiController::class, 'home']);
Route::get('/categorias', [CatalogApiController::class, 'categorias']);
Route::get('/productos', [CatalogApiController::class, 'productos']);
Route::get('/productos/{producto}', [CatalogApiController::class, 'producto']);

/* ---------- Autenticado (token Sanctum) ---------- */
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [AuthApiController::class, 'me']);
    Route::post('/logout', [AuthApiController::class, 'logout']);
    Route::post('/perfil', [AuthApiController::class, 'updateProfile']);

    Route::post('/pedidos', [PedidoApiController::class, 'store']);        // checkout
    Route::get('/mis-pedidos', [PedidoApiController::class, 'mine']);
    Route::get('/pedidos/{pedido}/boleta', [PedidoApiController::class, 'boleta']);

    /* ---------- Admin (protegido por rol) ---------- */
    Route::prefix('admin')->group(function () {
        Route::get('/dashboard', [AdminApiController::class, 'dashboard'])->middleware('apirole:index');

        Route::middleware('apirole:pedidos')->group(function () {
            Route::get('/pedidos', [AdminApiController::class, 'pedidos']);
            Route::post('/pedidos/{pedido}/estado', [AdminApiController::class, 'cambiarEstado']);
            Route::post('/pedidos', [AdminApiController::class, 'crearPedido']);
        });
        Route::get('/cocina', [AdminApiController::class, 'cocina'])->middleware('apirole:cocina');
        Route::middleware('apirole:caja')->group(function () {
            Route::get('/caja', [AdminApiController::class, 'caja']);
            Route::post('/pagos/{pago}/{accion}', [AdminApiController::class, 'accionPago'])->whereIn('accion', ['cobrar', 'anular']);
        });
        Route::get('/reportes', [AdminApiController::class, 'reportes'])->middleware('apirole:reportes');
        Route::middleware('apirole:productos')->group(function () {
            Route::get('/productos', [AdminApiController::class, 'productos']);
            Route::post('/productos/imagen', [AdminApiController::class, 'subirImagen']);
            Route::post('/productos', [AdminApiController::class, 'guardarProducto']);
            Route::post('/productos/{producto}/{accion}', [AdminApiController::class, 'accionProducto'])->whereIn('accion', ['toggle', 'inc', 'dec', 'del']);
        });
        Route::middleware('apirole:usuarios')->group(function () {
            Route::get('/usuarios', [AdminApiController::class, 'usuarios']);
            Route::post('/usuarios', [AdminApiController::class, 'crearUsuario']);
            Route::post('/usuarios/{user}/rol', [AdminApiController::class, 'cambiarRol']);
            Route::post('/usuarios/{user}/{accion}', [AdminApiController::class, 'accionUsuario'])->whereIn('accion', ['activo', 'del']);
        });

        Route::middleware('apirole:categorias')->group(function () {
            Route::get('/categorias', [AdminApiController::class, 'categorias']);
            Route::post('/categorias', [AdminApiController::class, 'guardarCategoria']);
            Route::post('/categorias/{categoria}/{accion}', [AdminApiController::class, 'accionCategoria'])->whereIn('accion', ['toggle', 'del']);
        });
    });
});
