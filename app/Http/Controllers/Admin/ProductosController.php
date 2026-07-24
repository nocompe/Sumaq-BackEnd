<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Producto;
use App\Models\Categoria;
use Illuminate\Http\Request;

class ProductosController extends Controller
{
    public function index(Request $request)
    {
        $buscar = trim((string) $request->q);
        $catSel = (int) $request->cat;

        $q = Producto::with('categoria');
        if ($buscar !== '') $q->where('nombre', 'like', "%$buscar%");
        if ($catSel > 0) $q->where('categoria_id', $catSel);
        $productos = $q->orderByDesc('id')->paginate(15)->withQueryString();

        $categorias = Categoria::orderBy('nombre')->get(['id', 'nombre']);
        $edit = $request->edit ? Producto::find((int) $request->edit) : null;

        $kpis = [
            'total' => Producto::count(),
            'disp'  => Producto::where('disponible', 1)->count(),
            'bajo'  => Producto::where('stock', '<', 10)->where('stock', '>', 0)->count(),
            'agot'  => Producto::where('stock', 0)->orWhere('disponible', 0)->count(),
        ];

        return view('admin.productos', compact('productos', 'categorias', 'edit', 'buscar', 'catSel', 'kpis'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:120',
            'categoria_id' => 'required|integer|exists:categorias,id',
            'descripcion' => 'nullable|string|max:400',
            'precio' => 'nullable|numeric',
            'imagen' => 'nullable|string|max:255',
            'tag' => 'nullable|string|max:40',
            'stock' => 'nullable|integer',
        ]);
        $payload = [
            'categoria_id' => $data['categoria_id'],
            'nombre' => $data['nombre'],
            'descripcion' => $data['descripcion'] ?? null,
            'precio' => (float) ($data['precio'] ?? 0),
            'imagen' => $data['imagen'] ?: 'https://loremflickr.com/500/350/food,gourmet?lock=' . random_int(1, 999),
            'tag' => $data['tag'] ?: null,
            'disponible' => $request->boolean('disponible') ? 1 : 0,
            'stock' => max(0, (int) ($data['stock'] ?? 0)),
        ];
        if ($request->filled('id_producto')) {
            Producto::where('id', (int) $request->id_producto)->update($payload);
            $msg = 'Producto actualizado.';
        } else {
            Producto::create($payload);
            $msg = 'Producto creado.';
        }
        return redirect()->route('admin.productos')->with('msg', $msg);
    }

    public function accion(string $accion, int $id)
    {
        $p = Producto::findOrFail($id);
        if ($accion === 'toggle') $p->update(['disponible' => $p->disponible ? 0 : 1]);
        elseif ($accion === 'inc') $p->increment('stock');
        elseif ($accion === 'dec') $p->update(['stock' => max(0, $p->stock - 1)]);
        elseif ($accion === 'del') $p->delete();
        return back();
    }
}
