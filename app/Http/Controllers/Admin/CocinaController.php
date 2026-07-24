<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pedido;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CocinaController extends Controller
{
    private array $estados = ['pendiente', 'en_cocina', 'listo', 'entregado', 'cancelado'];

    public function index()
    {
        $pedidos = Pedido::with('detalles.producto')
            ->whereIn('estado', ['pendiente', 'en_cocina', 'listo'])
            ->select('*', DB::raw('TIMESTAMPDIFF(SECOND, created_at, NOW()) AS transcurrido'),
                DB::raw('(TIMESTAMPDIFF(SECOND, created_at, NOW()) <= 900) AS es_nuevo'))
            ->orderBy('created_at')->get();

        $cols = ['pendiente' => [], 'en_cocina' => [], 'listo' => []];
        foreach ($pedidos as $p) $cols[$p->estado][] = $p;

        return view('admin.cocina', compact('cols'));
    }

    public function estado(Request $request)
    {
        if (in_array($request->estado, $this->estados)) {
            Pedido::where('id', (int) $request->id_pedido)->update(['estado' => $request->estado]);
        }
        return back();
    }
}
