<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use App\Models\Pedido;
use App\Models\Producto;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CatalogApiController extends Controller
{
    public function home()
    {
        $destacados = Producto::query()
            ->select('productos.*', DB::raw('COALESCE(SUM(detalle_pedido.cantidad),0) as vendidos'))
            ->leftJoin('detalle_pedido', 'detalle_pedido.producto_id', '=', 'productos.id')
            ->where('productos.disponible', 1)
            ->groupBy('productos.id')
            ->orderByDesc('vendidos')->orderBy('productos.id')
            ->with('categoria:id,nombre')
            ->limit(6)->get();

        $stats = [
            'productos' => Producto::count(),
            'pedidos'   => Pedido::count(),
            'clientes'  => User::where('rol', 'cliente')->count(),
        ];

        return response()->json(compact('destacados', 'stats'));
    }

    public function categorias()
    {
        $cats = Categoria::query()
            ->select('categorias.id', 'categorias.nombre', DB::raw('COUNT(productos.id) as n'))
            ->join('productos', function ($j) {
                $j->on('productos.categoria_id', '=', 'categorias.id')->where('productos.disponible', 1);
            })
            ->groupBy('categorias.id', 'categorias.nombre')
            ->having('n', '>', 0)->orderBy('categorias.nombre')->get();
        return response()->json($cats);
    }

    public function productos(Request $request)
    {
        $q = Producto::with('categoria:id,nombre')->where('disponible', 1);
        if ($request->filled('cat')) $q->where('categoria_id', (int) $request->cat);
        if ($request->filled('q'))   $q->where('nombre', 'like', '%' . $request->q . '%');
        return response()->json($q->orderBy('nombre')->limit(100)->get());
    }

    public function producto(Producto $producto)
    {
        return response()->json($producto->load('categoria:id,nombre'));
    }
}
