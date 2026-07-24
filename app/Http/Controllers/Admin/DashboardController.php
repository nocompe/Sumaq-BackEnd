<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pedido;
use App\Models\Pago;
use App\Models\Producto;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $ventasHoy = (float) Pago::where('estado', 'pagado')->whereDate('created_at', now()->toDateString())->sum('monto');
        $nPedidos  = Pedido::count();
        $ticket    = (float) (Pedido::avg('total') ?? 0);

        // Ingresos por día (últimos 7)
        $ingresosDia = Pago::where('estado', 'pagado')
            ->where('created_at', '>=', now()->subDays(6)->startOfDay())
            ->selectRaw('DATE(created_at) d, SUM(monto) t')->groupBy('d')->pluck('t', 'd');
        $labels = ['Dom', 'Lun', 'Mar', 'Mie', 'Jue', 'Vie', 'Sab'];
        $bars = []; $maxBar = 1;
        for ($i = 6; $i >= 0; $i--) {
            $day = now()->subDays($i);
            $val = (float) ($ingresosDia[$day->toDateString()] ?? 0);
            $bars[] = ['label' => $labels[$day->dayOfWeek], 'full' => $day->format('d/m'), 'val' => $val];
            $maxBar = max($maxBar, $val);
        }

        $top = Producto::query()
            ->select('productos.nombre', 'productos.imagen',
                DB::raw('SUM(detalle_pedido.cantidad) qty'),
                DB::raw('SUM(detalle_pedido.cantidad*detalle_pedido.precio_unitario) monto'))
            ->join('detalle_pedido', 'detalle_pedido.producto_id', '=', 'productos.id')
            ->groupBy('productos.id', 'productos.nombre', 'productos.imagen')
            ->orderByDesc('qty')->limit(3)->get();

        $recientes = Pedido::with('usuario')->orderByDesc('created_at')->limit(8)->get();

        $porEstado = Pedido::selectRaw('estado, COUNT(*) n')->groupBy('estado')->pluck('n', 'estado')->all();
        $metodosHoy = Pago::where('estado', 'pagado')->whereDate('created_at', now()->toDateString())
            ->selectRaw('metodo, SUM(monto) t')->groupBy('metodo')->pluck('t', 'metodo')->all();
        $stockBajo = Producto::where('stock', '<', 10)->orderBy('stock')->limit(5)->get();
        $nStockBajo = Producto::where('stock', '<', 10)->count();

        return view('admin.index', compact(
            'ventasHoy', 'nPedidos', 'ticket', 'bars', 'maxBar', 'top', 'recientes',
            'porEstado', 'metodosHoy', 'stockBajo', 'nStockBajo'
        ));
    }
}
