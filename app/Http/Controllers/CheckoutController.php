<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use App\Models\DetallePedido;
use App\Models\Pago;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function index()
    {
        if (!cart_items()) return redirect()->route('carrito');
        return view('public.checkout');
    }

    public function store(Request $request)
    {
        $items = cart_items();
        if (!$items) return redirect()->route('carrito');

        $tipo   = in_array($request->tipo, ['dine-in', 'takeaway', 'delivery']) ? $request->tipo : 'takeaway';
        $metodo = in_array($request->metodo, ['tarjeta', 'yape', 'efectivo']) ? $request->metodo : 'tarjeta';
        $dir    = trim((string) $request->direccion);
        $mesa   = $tipo === 'dine-in' ? trim((string) $request->mesa) : null;

        if ($tipo === 'delivery' && $dir === '') {
            return back()->with('error', 'Ingresa una dirección de entrega para delivery.');
        }

        $user = Auth::user();
        $pedido = DB::transaction(function () use ($items, $tipo, $mesa, $metodo, $dir, $user) {
            $total = 0.0;
            foreach ($items as $it) $total += $it['precio'] * $it['cantidad'];

            $pedido = Pedido::create([
                'user_id' => $user->id, 'tipo' => $tipo, 'mesa' => $mesa ?: null,
                'estado' => 'pendiente', 'total' => round($total, 2),
            ]);
            foreach ($items as $it) {
                DetallePedido::create([
                    'pedido_id' => $pedido->id, 'producto_id' => $it['id'],
                    'cantidad' => $it['cantidad'], 'precio_unitario' => $it['precio'],
                ]);
            }
            Pago::create([
                'pedido_id' => $pedido->id, 'metodo' => $metodo, 'monto' => round($total, 2),
                'estado' => 'pagado',
                'referencia' => strtoupper($metodo[0]) . '-' . str_pad((string) $pedido->id, 4, '0', STR_PAD_LEFT) . '-' . random_int(1000, 9999),
            ]);
            if ($dir !== '') { $user->update(['direccion' => $dir]); }
            return $pedido;
        });

        session()->forget('cart');
        return redirect()->route('confirmacion', $pedido->id);
    }

    public function confirmacion(Pedido $pedido)
    {
        if ($pedido->user_id !== Auth::id() && !Auth::user()->esAdmin()) {
            return redirect()->route('mis.pedidos');
        }
        $pedido->load('detalles.producto', 'pago');
        return view('public.confirmacion', compact('pedido'));
    }
}
