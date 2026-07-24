<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pedido;
use App\Models\DetallePedido;
use App\Models\Pago;
use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PedidoApiController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'items' => 'required|array|min:1',
            'items.*.id' => 'required|integer',
            'items.*.cantidad' => 'required|integer|min:1',
            'items.*.nota' => 'nullable|string|max:200',
            'tipo' => 'nullable|in:dine-in,takeaway,delivery',
            'metodo' => 'nullable|in:tarjeta,yape,efectivo',
            'direccion' => 'nullable|string|max:200',
            'mesa' => 'nullable|string|max:10',
        ]);
        $user = $request->user();
        $tipo = $data['tipo'] ?? 'takeaway';
        $metodo = $data['metodo'] ?? 'tarjeta';

        // Consolidar y validar precios en el servidor
        $lineas = [];
        foreach ($data['items'] as $it) {
            $id = (int) $it['id']; $c = (int) $it['cantidad'];
            if ($id > 0 && $c > 0) $lineas[$id] = ['cantidad' => ($lineas[$id]['cantidad'] ?? 0) + $c, 'nota' => ($it['nota'] ?? null) ?: ($lineas[$id]['nota'] ?? null)];
        }
        $precios = Producto::whereIn('id', array_keys($lineas))->where('disponible', 1)->pluck('precio', 'id');
        if ($precios->isEmpty()) return response()->json(['message' => 'No hay productos válidos.'], 422);

        $pedido = DB::transaction(function () use ($user, $tipo, $metodo, $lineas, $precios, $data) {
            $total = 0.0;
            $pedido = Pedido::create([
                'user_id' => $user->id, 'tipo' => $tipo,
                'mesa' => $tipo === 'dine-in' ? ($data['mesa'] ?? null) : null,
                'estado' => 'pendiente', 'total' => 0,
            ]);
            foreach ($lineas as $pid => $ln) {
                if (!isset($precios[$pid])) continue;
                $pu = (float) $precios[$pid]; $total += $pu * $ln['cantidad'];
                DetallePedido::create(['pedido_id' => $pedido->id, 'producto_id' => $pid, 'cantidad' => $ln['cantidad'], 'precio_unitario' => $pu, 'notas' => $ln['nota']]);
            }
            $pedido->update(['total' => round($total, 2)]);
            Pago::create([
                'pedido_id' => $pedido->id, 'metodo' => $metodo, 'monto' => round($total, 2), 'estado' => 'pagado',
                'referencia' => strtoupper($metodo[0]) . '-' . str_pad((string) $pedido->id, 4, '0', STR_PAD_LEFT) . '-' . random_int(1000, 9999),
            ]);
            if (!empty($data['direccion'])) $user->update(['direccion' => $data['direccion']]);
            return $pedido;
        });

        return response()->json($pedido->load('detalles.producto:id,nombre', 'pago'), 201);
    }

    public function mine(Request $request)
    {
        $pedidos = Pedido::with('detalles.producto:id,nombre,imagen,precio', 'pago')
            ->where('user_id', $request->user()->id)
            ->orderByDesc('created_at')->get();
        return response()->json($pedidos);
    }

    /** Datos completos para la boleta de venta (dueño del pedido o staff). */
    public function boleta(Request $request, Pedido $pedido)
    {
        $user = $request->user();
        if (!$user->esStaff() && $pedido->user_id !== $user->id) {
            return response()->json(['message' => 'No autorizado.'], 403);
        }
        $pedido->load('usuario:id,name,email,telefono,direccion', 'detalles.producto:id,nombre', 'pago');
        return response()->json($pedido);
    }
}
