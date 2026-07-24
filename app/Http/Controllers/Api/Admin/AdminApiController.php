<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pedido;
use App\Models\DetallePedido;
use App\Models\Pago;
use App\Models\Producto;
use App\Models\Categoria;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminApiController extends Controller
{
    private array $estados = ['pendiente', 'en_cocina', 'listo', 'entregado', 'cancelado'];

    /* ---------- Dashboard ---------- */
    public function dashboard()
    {
        $ventasHoy = (float) Pago::where('estado', 'pagado')->whereDate('created_at', now()->toDateString())->sum('monto');
        $ingresos  = (float) Pago::where('estado', 'pagado')->sum('monto');
        $nPedidos  = Pedido::count();
        $ticket    = (float) (Pedido::avg('total') ?? 0);
        $nClientes = User::where('rol', 'cliente')->count();

        $ingDia = Pago::where('estado', 'pagado')->where('created_at', '>=', now()->subDays(6)->startOfDay())
            ->selectRaw('DATE(created_at) d, SUM(monto) t')->groupBy('d')->pluck('t', 'd');
        $labels = ['Dom', 'Lun', 'Mar', 'Mie', 'Jue', 'Vie', 'Sab'];
        $bars = [];
        for ($i = 6; $i >= 0; $i--) {
            $day = now()->subDays($i);
            $bars[] = ['label' => $labels[$day->dayOfWeek], 'full' => $labels[$day->dayOfWeek] . ' ' . $day->format('d/m'), 'val' => (float) ($ingDia[$day->toDateString()] ?? 0)];
        }
        $maxBar = max(1, ...array_map(fn ($b) => $b['val'], $bars));

        $top = Producto::query()
            ->select('productos.nombre', 'productos.imagen', DB::raw('SUM(detalle_pedido.cantidad) qty'), DB::raw('SUM(detalle_pedido.cantidad*detalle_pedido.precio_unitario) monto'))
            ->join('detalle_pedido', 'detalle_pedido.producto_id', '=', 'productos.id')
            ->groupBy('productos.id', 'productos.nombre', 'productos.imagen')->orderByDesc('qty')->limit(5)->get();

        $porEstado = Pedido::selectRaw('estado, COUNT(*) n')->groupBy('estado')->pluck('n', 'estado');
        $stockBajo = Producto::where('stock', '<', 10)->orderBy('stock')->limit(5)->get(['id', 'nombre', 'stock', 'imagen']);
        $nStockBajo = Producto::where('stock', '<', 10)->count();

        // Actividad reciente: últimos pedidos con su cliente
        $recientes = Pedido::with('usuario:id,name')->orderByDesc('created_at')->limit(6)
            ->get(['id', 'estado', 'user_id', 'created_at'])
            ->map(fn ($r) => ['id' => $r->id, 'estado' => $r->estado, 'cliente' => $r->usuario->name ?? 'Cliente', 'fecha' => $r->created_at->format('d/m H:i')]);

        // Métodos de pago de hoy
        $metHoy = Pago::where('estado', 'pagado')->whereDate('created_at', now()->toDateString())
            ->selectRaw('metodo, SUM(monto) t')->groupBy('metodo')->pluck('t', 'metodo');
        $metodosHoy = [
            'efectivo' => (float) ($metHoy['efectivo'] ?? 0),
            'tarjeta'  => (float) ($metHoy['tarjeta'] ?? 0),
            'yape'     => (float) ($metHoy['yape'] ?? 0),
        ];

        return response()->json(compact('ventasHoy', 'ingresos', 'nPedidos', 'ticket', 'nClientes', 'bars', 'maxBar', 'top', 'porEstado', 'stockBajo', 'nStockBajo', 'recientes', 'metodosHoy'));
    }

    /* ---------- Pedidos ---------- */
    public function pedidos(Request $request)
    {
        $q = Pedido::with(['usuario:id,name', 'pago', 'detalles.producto:id,nombre'])->orderByDesc('created_at');
        if (in_array($request->estado, $this->estados)) $q->where('estado', $request->estado);
        if (in_array($request->tipo, ['dine-in', 'takeaway', 'delivery'])) $q->where('tipo', $request->tipo);
        return response()->json([
            'pedidos' => $q->limit(200)->get(),
            'clientes' => User::where('rol', 'cliente')->where('activo', 1)->orderBy('name')->get(['id', 'name']),
            'productos' => Producto::where('disponible', 1)->orderBy('nombre')->get(['id', 'nombre', 'precio']),
        ]);
    }

    public function cambiarEstado(Request $request, Pedido $pedido)
    {
        $request->validate(['estado' => 'required|in:' . implode(',', $this->estados)]);
        $pedido->update(['estado' => $request->estado]);
        return response()->json(['ok' => true, 'pedido' => $pedido]);
    }

    public function crearPedido(Request $request)
    {
        $data = $request->validate([
            'user_id' => 'required|integer|exists:users,id',
            'tipo' => 'nullable|in:dine-in,takeaway,delivery',
            'metodo' => 'nullable|in:tarjeta,yape,efectivo',
            'mesa' => 'nullable|string|max:10',
            'cobrar_ahora' => 'nullable|boolean',
            'items' => 'required|array|min:1',
        ]);
        $tipo = $data['tipo'] ?? 'takeaway';
        $metodo = $data['metodo'] ?? 'efectivo';
        $estadoPago = ($data['cobrar_ahora'] ?? true) ? 'pagado' : 'pendiente';
        $lineas = [];
        foreach ($data['items'] as $it) {
            $id = (int) ($it['id'] ?? 0); $c = (int) ($it['cantidad'] ?? 0);
            if ($id > 0 && $c > 0) $lineas[$id] = ['cantidad' => ($lineas[$id]['cantidad'] ?? 0) + $c, 'nota' => ($it['nota'] ?? null) ?: ($lineas[$id]['nota'] ?? null)];
        }
        $precios = Producto::whereIn('id', array_keys($lineas))->where('disponible', 1)->pluck('precio', 'id');
        if ($precios->isEmpty()) return response()->json(['message' => 'Sin productos válidos'], 422);

        $pedido = DB::transaction(function () use ($data, $tipo, $metodo, $estadoPago, $lineas, $precios) {
            $pedido = Pedido::create(['user_id' => $data['user_id'], 'tipo' => $tipo, 'mesa' => $tipo === 'dine-in' ? ($data['mesa'] ?? null) : null, 'estado' => 'pendiente', 'total' => 0]);
            $total = 0.0;
            foreach ($lineas as $pid => $ln) {
                if (!isset($precios[$pid])) continue;
                $pu = (float) $precios[$pid]; $total += $pu * $ln['cantidad'];
                DetallePedido::create(['pedido_id' => $pedido->id, 'producto_id' => $pid, 'cantidad' => $ln['cantidad'], 'precio_unitario' => $pu, 'notas' => $ln['nota']]);
            }
            $pedido->update(['total' => round($total, 2)]);
            Pago::create(['pedido_id' => $pedido->id, 'metodo' => $metodo, 'monto' => round($total, 2), 'estado' => $estadoPago, 'referencia' => strtoupper($metodo[0]) . '-' . str_pad((string) $pedido->id, 4, '0', STR_PAD_LEFT) . '-' . random_int(1000, 9999)]);
            return $pedido;
        });
        return response()->json($pedido->load('detalles.producto:id,nombre', 'pago'), 201);
    }

    /* ---------- Cocina ---------- */
    public function cocina()
    {
        // El tiempo transcurrido se calcula en PHP (antes se usaba TIMESTAMPDIFF,
        // exclusivo de MySQL, lo que rompía el módulo en otros motores de BD).
        $pedidos = Pedido::with('detalles.producto:id,nombre')
            ->whereIn('estado', ['pendiente', 'en_cocina', 'listo'])
            ->orderBy('created_at')->get()
            ->each(fn ($p) => $p->transcurrido = max(0, $p->created_at->diffInSeconds(now())));
        return response()->json($pedidos);
    }

    /* ---------- Caja ---------- */
    public function caja(Request $request)
    {
        $hoy = (float) Pago::where('estado', 'pagado')->whereDate('created_at', now()->toDateString())->sum('monto');
        // Acumulados del turno: semana en curso (lunes a hoy) y mes en curso
        $semana = (float) Pago::where('estado', 'pagado')->where('created_at', '>=', now()->startOfWeek())->sum('monto');
        $mes = (float) Pago::where('estado', 'pagado')->where('created_at', '>=', now()->startOfMonth())->sum('monto');
        $nSemana = Pago::where('estado', 'pagado')->where('created_at', '>=', now()->startOfWeek())->count();
        $nMes = Pago::where('estado', 'pagado')->where('created_at', '>=', now()->startOfMonth())->count();

        // Cobrado por día de la semana en curso (para el mini gráfico)
        $porDia = [];
        $labels = ['Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb', 'Dom'];
        for ($i = 0; $i < 7; $i++) {
            $dia = now()->startOfWeek()->addDays($i);
            $porDia[] = [
                'label' => $labels[$i],
                'val' => $dia->isFuture() && !$dia->isToday() ? 0.0
                    : (float) Pago::where('estado', 'pagado')->whereDate('created_at', $dia->toDateString())->sum('monto'),
                'hoy' => $dia->isToday(),
            ];
        }

        $porCobrar = (float) Pago::where('estado', 'pendiente')->sum('monto');
        $porMetodo = Pago::where('estado', 'pagado')->whereDate('created_at', now()->toDateString())
            ->selectRaw('metodo, SUM(monto) t, COUNT(*) n')->groupBy('metodo')->get();
        $filtro = in_array($request->f, ['pendiente', 'pagado', 'anulado']) ? $request->f : 'pendiente';
        $pagos = Pago::with('pedido.usuario:id,name')->where('estado', $filtro)->orderByDesc('created_at')->limit(100)->get();
        return response()->json(compact('hoy', 'semana', 'mes', 'nSemana', 'nMes', 'porDia', 'porCobrar', 'porMetodo', 'filtro', 'pagos'));
    }

    public function accionPago(Pago $pago, string $accion)
    {
        $pago->update(['estado' => $accion === 'cobrar' ? 'pagado' : 'anulado']);
        return response()->json(['ok' => true]);
    }

    /* ---------- Reportes ---------- */
    public function reportes()
    {
        $ingresos = (float) Pago::where('estado', 'pagado')->sum('monto');
        $mas = Producto::query()->select('productos.nombre', DB::raw('COALESCE(SUM(detalle_pedido.cantidad),0) unidades'), DB::raw('COALESCE(SUM(detalle_pedido.cantidad*detalle_pedido.precio_unitario),0) ingreso'))
            ->leftJoin('detalle_pedido', 'detalle_pedido.producto_id', '=', 'productos.id')
            ->groupBy('productos.id', 'productos.nombre')->orderByDesc('unidades')->get();
        $porCat = Categoria::query()->select('categorias.nombre', DB::raw('COALESCE(SUM(detalle_pedido.cantidad*detalle_pedido.precio_unitario),0) monto'))
            ->join('productos', 'productos.categoria_id', '=', 'categorias.id')
            ->join('detalle_pedido', 'detalle_pedido.producto_id', '=', 'productos.id')
            ->groupBy('categorias.id', 'categorias.nombre')->orderByDesc('monto')->limit(6)->get();
        return response()->json([
            'ingresos' => $ingresos,
            'masVendidos' => $mas->take(10)->values(),
            'menosVendidos' => $mas->reverse()->take(10)->values(),
            'porCat' => $porCat,
            'agotados' => Producto::where('stock', 0)->orWhere('disponible', 0)->count(),
        ]);
    }

    /* ---------- Productos ---------- */
    public function productos(Request $request)
    {
        $q = Producto::with('categoria:id,nombre');
        if ($request->filled('q')) $q->where('nombre', 'like', '%' . $request->q . '%');
        if ($request->filled('cat')) $q->where('categoria_id', (int) $request->cat);
        return response()->json([
            'productos' => $q->orderByDesc('id')->limit(200)->get(),
            'categorias' => Categoria::orderBy('nombre')->get(['id', 'nombre']),
            'kpis' => [
                'total' => Producto::count(),
                'disp' => Producto::where('disponible', 1)->count(),
                'bajo' => Producto::where('stock', '<', 10)->where('stock', '>', 0)->count(),
                'agot' => Producto::where('stock', 0)->orWhere('disponible', 0)->count(),
            ],
        ]);
    }

    /** Sube una imagen de producto desde el ordenador y devuelve su URL pública. */
    public function subirImagen(Request $request)
    {
        $request->validate(['imagen' => 'required|image|mimes:jpg,jpeg,png,webp|max:4096']);
        $path = $request->file('imagen')->store('productos', 'public');
        $url = $request->getSchemeAndHttpHost() . '/storage/' . $path;
        return response()->json(['url' => $url]);
    }

    public function guardarProducto(Request $request)
    {
        $data = $request->validate([
            'id' => 'nullable|integer',
            'nombre' => 'required|string|max:120',
            'categoria_id' => 'required|integer|exists:categorias,id',
            'descripcion' => 'nullable|string|max:400',
            'precio' => 'nullable|numeric',
            'imagen' => 'nullable|string|max:255',
            'tag' => 'nullable|string|max:40',
            'stock' => 'nullable|integer',
            'disponible' => 'nullable|boolean',
        ]);
        $payload = [
            'categoria_id' => $data['categoria_id'], 'nombre' => $data['nombre'], 'descripcion' => $data['descripcion'] ?? null,
            'precio' => (float) ($data['precio'] ?? 0),
            'imagen' => ($data['imagen'] ?? '') ?: 'https://loremflickr.com/500/350/food,gourmet?lock=' . random_int(1, 999),
            'tag' => ($data['tag'] ?? '') ?: null, 'stock' => max(0, (int) ($data['stock'] ?? 0)), 'disponible' => (bool) ($data['disponible'] ?? true),
        ];
        $p = !empty($data['id']) ? tap(Producto::findOrFail($data['id']))->update($payload) : Producto::create($payload);
        return response()->json($p->load('categoria:id,nombre'));
    }

    public function accionProducto(Producto $producto, string $accion)
    {
        if ($accion === 'toggle') $producto->update(['disponible' => !$producto->disponible]);
        elseif ($accion === 'inc') $producto->increment('stock');
        elseif ($accion === 'dec') $producto->update(['stock' => max(0, $producto->stock - 1)]);
        elseif ($accion === 'del') { $producto->delete(); return response()->json(['ok' => true]); }
        return response()->json($producto->fresh());
    }

    /* ---------- Usuarios ---------- */
    public function usuarios(Request $request)
    {
        $q = User::withCount('pedidos');
        if ($request->filled('q')) $q->where(fn($w) => $w->where('name', 'like', '%' . $request->q . '%')->orWhere('email', 'like', '%' . $request->q . '%'));
        if (in_array($request->rolf, ['cliente', 'admin', 'cajero', 'cocina', 'mesero'])) $q->where('rol', $request->rolf);
        return response()->json([
            'usuarios' => $q->orderBy('id')->get(['id', 'name', 'email', 'telefono', 'rol', 'activo']),
            'kpis' => [
                'total' => User::count(), 'staff' => User::whereIn('rol', User::STAFF)->count(),
                'clientes' => User::where('rol', 'cliente')->count(), 'inactivos' => User::where('activo', 0)->count(),
            ],
            'perms' => User::rolePerms(),
        ]);
    }

    public function cambiarRol(Request $request, User $user)
    {
        $request->validate(['rol' => 'required|in:cliente,admin,cajero,cocina,mesero']);
        if ($user->id !== $request->user()->id) $user->update(['rol' => $request->rol]);
        return response()->json(['ok' => true]);
    }

    public function accionUsuario(Request $request, User $user, string $accion)
    {
        if ($user->id === $request->user()->id) return response()->json(['message' => 'No permitido'], 422);
        if ($accion === 'activo') $user->update(['activo' => !$user->activo]);
        elseif ($accion === 'del') $user->delete();
        return response()->json(['ok' => true]);
    }

    public function crearUsuario(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email|max:150|unique:users,email',
            'password' => 'required|min:6',
            'rol' => 'required|in:cliente,admin,cajero,cocina,mesero',
            'telefono' => 'nullable|string|max:20',
            'direccion' => 'nullable|string|max:200',
        ]);
        $user = User::create([
            'name' => $data['name'], 'email' => $data['email'], 'password' => Hash::make($data['password']),
            'rol' => $data['rol'], 'telefono' => $data['telefono'] ?? null, 'direccion' => $data['direccion'] ?? null, 'activo' => true,
        ]);
        return response()->json($user, 201);
    }

    /* ---------- Categorías ---------- */
    public function categorias()
    {
        $categorias = Categoria::withCount('productos')->orderBy('nombre')->get();
        return response()->json([
            'categorias' => $categorias,
            'kpis' => ['total' => Categoria::count(), 'activas' => Categoria::where('activo', 1)->count()],
        ]);
    }

    public function guardarCategoria(Request $request)
    {
        $data = $request->validate([
            'id' => 'nullable|integer',
            'nombre' => 'required|string|max:80',
            'descripcion' => 'nullable|string|max:255',
            'activo' => 'nullable|boolean',
        ]);
        $payload = [
            'nombre' => $data['nombre'],
            'descripcion' => $data['descripcion'] ?? null,
            'activo' => (bool) ($data['activo'] ?? true),
        ];
        if (empty($data['id'])) {
            $payload['slug'] = \Illuminate\Support\Str::slug($data['nombre']) . '-' . random_int(100, 999);
            $cat = Categoria::create($payload);
        } else {
            $cat = tap(Categoria::findOrFail($data['id']))->update($payload);
        }
        return response()->json($cat);
    }

    public function accionCategoria(Categoria $categoria, string $accion)
    {
        if ($accion === 'toggle') $categoria->update(['activo' => !$categoria->activo]);
        elseif ($accion === 'del') {
            if ($categoria->productos()->count() > 0) return response()->json(['message' => 'No se puede eliminar: tiene productos asociados.'], 422);
            $categoria->delete();
        }
        return response()->json(['ok' => true]);
    }
}
