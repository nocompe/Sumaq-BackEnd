<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pedido;
use App\Models\DetallePedido;
use App\Models\Pago;
use App\Models\Producto;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PedidosController extends Controller
{
    private array $estados = ['pendiente', 'en_cocina', 'listo', 'entregado', 'cancelado'];

    public function index(Request $request)
    {
        $filtro = in_array($request->f, $this->estados) ? $request->f : '';
        $tipoF  = in_array($request->tipo, ['dine-in', 'takeaway', 'delivery']) ? $request->tipo : '';
        $desde  = $this->isDate($request->desde) ? $request->desde : '';
        $hasta  = $this->isDate($request->hasta) ? $request->hasta : '';
        $vista  = $request->vista === 'kanban' ? 'kanban' : 'tabla';

        $q = Pedido::with(['usuario', 'pago', 'detalles.producto'])->orderByDesc('created_at');
        if ($filtro) $q->where('estado', $filtro);
        if ($tipoF)  $q->where('tipo', $tipoF);
        if ($desde)  $q->whereDate('created_at', '>=', $desde);
        if ($hasta)  $q->whereDate('created_at', '<=', $hasta);
        $pedidos = $q->get();

        $clientes = User::where('rol', 'cliente')->where('activo', 1)->orderBy('name')->get(['id', 'name']);
        $prodOpts = Producto::where('disponible', 1)->orderBy('nombre')->get(['id', 'nombre', 'precio']);

        return view('admin.pedidos', compact('pedidos', 'filtro', 'tipoF', 'desde', 'hasta', 'vista', 'clientes', 'prodOpts'));
    }

    public function estado(Request $request)
    {
        if (in_array($request->estado, $this->estados)) {
            Pedido::where('id', (int) $request->id_pedido)->update(['estado' => $request->estado]);
        }
        return back();
    }

    public function nuevo(Request $request)
    {
        $idUser = (int) $request->id_usuario;
        $tipo   = in_array($request->tipo, ['dine-in', 'takeaway', 'delivery']) ? $request->tipo : 'takeaway';
        $mesa   = trim((string) $request->mesa);
        $metodo = in_array($request->metodo, ['tarjeta', 'yape', 'efectivo']) ? $request->metodo : 'efectivo';
        $estadoPago = $request->boolean('cobrar_ahora') ? 'pagado' : 'pendiente';
        $prods = (array) $request->producto;
        $cants = (array) $request->cantidad;

        $lineas = [];
        foreach ($prods as $i => $pid) {
            $pid = (int) $pid; $c = (int) ($cants[$i] ?? 0);
            if ($pid > 0 && $c > 0) $lineas[$pid] = ($lineas[$pid] ?? 0) + $c;
        }
        if ($idUser <= 0 || !$lineas) return redirect()->route('admin.pedidos', ['err' => 1]);

        $precios = Producto::whereIn('id', array_keys($lineas))->where('disponible', 1)->pluck('precio', 'id');
        if ($precios->isEmpty()) return redirect()->route('admin.pedidos', ['err' => 1]);

        $pedido = DB::transaction(function () use ($idUser, $tipo, $mesa, $metodo, $estadoPago, $lineas, $precios) {
            $pedido = Pedido::create([
                'user_id' => $idUser, 'tipo' => $tipo, 'mesa' => $tipo === 'dine-in' ? ($mesa ?: null) : null,
                'estado' => 'pendiente', 'total' => 0,
            ]);
            $total = 0.0;
            foreach ($lineas as $pid => $c) {
                if (!isset($precios[$pid])) continue;
                $pu = (float) $precios[$pid]; $total += $pu * $c;
                DetallePedido::create(['pedido_id' => $pedido->id, 'producto_id' => $pid, 'cantidad' => $c, 'precio_unitario' => $pu]);
            }
            $pedido->update(['total' => round($total, 2)]);
            Pago::create([
                'pedido_id' => $pedido->id, 'metodo' => $metodo, 'monto' => round($total, 2), 'estado' => $estadoPago,
                'referencia' => strtoupper($metodo[0]) . '-' . str_pad((string) $pedido->id, 4, '0', STR_PAD_LEFT) . '-' . random_int(1000, 9999),
            ]);
            return $pedido;
        });

        return redirect()->route('admin.pedidos', ['creado' => $pedido->id]);
    }

    private function isDate($d): bool
    {
        return is_string($d) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $d) === 1;
    }
}
