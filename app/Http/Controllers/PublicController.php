<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Producto;
use App\Models\Pedido;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PublicController extends Controller
{
    public function home()
    {
        $destacados = Producto::query()
            ->select('productos.*', DB::raw('COALESCE(SUM(detalle_pedido.cantidad),0) as vendidos'))
            ->leftJoin('detalle_pedido', 'detalle_pedido.producto_id', '=', 'productos.id')
            ->where('productos.disponible', 1)
            ->groupBy('productos.id')
            ->orderByDesc('vendidos')->orderBy('productos.id')
            ->with('categoria')
            ->limit(6)->get();

        $stats = [
            'productos' => Producto::count(),
            'pedidos'   => Pedido::count(),
            'clientes'  => User::where('rol', 'cliente')->count(),
        ];

        return view('public.home', compact('destacados', 'stats'));
    }

    public function menu(Request $request)
    {
        $cats = Categoria::query()
            ->select('categorias.id', 'categorias.nombre', DB::raw('COUNT(productos.id) as n'))
            ->join('productos', function ($j) {
                $j->on('productos.categoria_id', '=', 'categorias.id')->where('productos.disponible', 1);
            })
            ->groupBy('categorias.id', 'categorias.nombre')
            ->having('n', '>', 0)->orderBy('categorias.nombre')->get();

        $catSel = (int) $request->query('cat', 0);
        $q = Producto::with('categoria')->where('disponible', 1);
        if ($catSel > 0) $q->where('categoria_id', $catSel);
        $productos = $q->orderBy('nombre')->limit(60)->get();

        $catNombre = 'Nuestro';
        foreach ($cats as $c) if ((int) $c->id === $catSel) $catNombre = $c->nombre;

        return view('public.menu', compact('cats', 'productos', 'catSel', 'catNombre'));
    }

    public function historia() { return view('public.historia'); }
    public function salud()    { return view('public.salud'); }
    public function locales()  { return view('public.locales'); }
}
