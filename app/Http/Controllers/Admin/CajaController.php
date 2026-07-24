<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pago;
use Illuminate\Http\Request;

class CajaController extends Controller
{
    public function index(Request $request)
    {
        $hoy       = (float) Pago::where('estado', 'pagado')->whereDate('created_at', now()->toDateString())->sum('monto');
        $porCobrar = (float) Pago::where('estado', 'pendiente')->sum('monto');
        $nPend     = Pago::where('estado', 'pendiente')->count();

        $porMetodo = Pago::where('estado', 'pagado')->whereDate('created_at', now()->toDateString())
            ->selectRaw('metodo, SUM(monto) t, COUNT(*) n')->groupBy('metodo')->get()->keyBy('metodo');
        $efectivoHoy = (float) ($porMetodo['efectivo']->t ?? 0);

        $filtro = in_array($request->f, ['pendiente', 'pagado', 'anulado']) ? $request->f : 'pendiente';
        $pagos = Pago::with('pedido.usuario')->where('estado', $filtro)->orderByDesc('created_at')->limit(100)->get();

        return view('admin.caja', compact('hoy', 'porCobrar', 'nPend', 'porMetodo', 'efectivoHoy', 'filtro', 'pagos'));
    }

    public function cobrar(Pago $pago)
    {
        $pago->update(['estado' => 'pagado']);
        return back();
    }

    public function anular(Pago $pago)
    {
        $pago->update(['estado' => 'anulado']);
        return back();
    }
}
