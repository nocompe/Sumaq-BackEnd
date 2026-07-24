<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use Illuminate\Support\Facades\Auth;

class PedidoClienteController extends Controller
{
    public function index()
    {
        $pedidos = Pedido::with('detalles.producto', 'pago')
            ->where('user_id', Auth::id())
            ->orderByDesc('created_at')->get();

        return view('public.mis_pedidos', compact('pedidos'));
    }
}
