<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pago;
use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportesController extends Controller
{
    /** Rango [desde, hasta, label, prevDesde, prevHasta] según periodo */
    private function rango(string $periodo): array
    {
        $now = now();
        return match ($periodo) {
            'hoy'  => [$now->copy()->startOfDay(), $now->copy()->endOfDay(), 'Hoy', $now->copy()->subDay()->startOfDay(), $now->copy()->subDay()->endOfDay()],
            'semana' => [$now->copy()->subDays(6)->startOfDay(), $now->copy()->endOfDay(), 'Últimos 7 días', $now->copy()->subDays(13)->startOfDay(), $now->copy()->subDays(7)->endOfDay()],
            'todo' => [null, null, 'Todo el histórico', null, null],
            default => [$now->copy()->startOfMonth(), $now->copy()->endOfMonth(), 'Este mes', $now->copy()->subMonthNoOverflow()->startOfMonth(), $now->copy()->subMonthNoOverflow()->endOfMonth()],
        };
    }

    private function ventasProductos($desde, $hasta)
    {
        $q = Producto::query()
            ->select('productos.id', 'productos.nombre', 'productos.imagen',
                DB::raw('COALESCE(SUM(detalle_pedido.cantidad),0) unidades'),
                DB::raw('COALESCE(SUM(detalle_pedido.cantidad*detalle_pedido.precio_unitario),0) ingreso'))
            ->leftJoin('detalle_pedido', function ($j) use ($desde, $hasta) {
                $j->on('detalle_pedido.producto_id', '=', 'productos.id');
                if ($desde) $j->join('pedidos', 'pedidos.id', '=', 'detalle_pedido.pedido_id');
            });
        // filtrado por fecha vía subconsulta simple
        if ($desde) {
            $q->whereIn('detalle_pedido.pedido_id', function ($sub) use ($desde, $hasta) {
                $sub->select('id')->from('pedidos')->whereBetween('created_at', [$desde, $hasta]);
            });
        }
        return $q->groupBy('productos.id', 'productos.nombre', 'productos.imagen')
            ->orderByDesc('unidades')->get();
    }

    public function index(Request $request)
    {
        $periodo = in_array($request->periodo, ['hoy', 'semana', 'mes', 'todo']) ? $request->periodo : 'mes';
        [$desde, $hasta, $periodoLabel, $pd, $ph] = $this->rango($periodo);

        $ingQ = Pago::where('estado', 'pagado');
        if ($desde) $ingQ->whereBetween('created_at', [$desde, $hasta]);
        $ingresos = (float) $ingQ->sum('monto');

        $prevIngresos = 0.0;
        if ($pd) $prevIngresos = (float) Pago::where('estado', 'pagado')->whereBetween('created_at', [$pd, $ph])->sum('monto');
        $pct = $prevIngresos > 0 ? ($ingresos - $prevIngresos) / $prevIngresos * 100 : ($ingresos > 0 ? 100 : 0);

        $ventas = $this->ventasProductos($desde, $hasta);
        $masVendidos = $ventas->take(10);
        $menosVendidos = $ventas->reverse()->take(10)->values();

        // Rentabilidad por categoría
        $porCat = DB::table('categorias')
            ->select('categorias.nombre', DB::raw('COALESCE(SUM(detalle_pedido.cantidad*detalle_pedido.precio_unitario),0) monto'))
            ->join('productos', 'productos.categoria_id', '=', 'categorias.id')
            ->join('detalle_pedido', 'detalle_pedido.producto_id', '=', 'productos.id')
            ->when($desde, fn($q) => $q->whereIn('detalle_pedido.pedido_id', function ($s) use ($desde, $hasta) {
                $s->select('id')->from('pedidos')->whereBetween('created_at', [$desde, $hasta]);
            }))
            ->groupBy('categorias.id', 'categorias.nombre')->orderByDesc('monto')->limit(6)->get();
        $maxCat = max(1, ...($porCat->pluck('monto')->map(fn($v) => (float) $v)->all() ?: [1]));

        $costoInv = round($ingresos * 0.4, 2);
        $agotados = Producto::where('stock', 0)->orWhere('disponible', 0)->count();

        return view('admin.reportes', compact(
            'periodo', 'periodoLabel', 'ingresos', 'pct', 'masVendidos', 'menosVendidos',
            'porCat', 'maxCat', 'costoInv', 'agotados'
        ));
    }

    public function export(Request $request)
    {
        $periodo = in_array($request->periodo, ['hoy', 'semana', 'mes', 'todo']) ? $request->periodo : 'mes';
        [$desde, $hasta, $periodoLabel] = $this->rango($periodo);
        $ventas = $this->ventasProductos($desde, $hasta);

        $totU = $ventas->sum('unidades');
        $totI = $ventas->sum(fn($v) => (float) $v->ingreso);

        $rows = '';
        $i = 0;
        foreach ($ventas as $v) {
            $alt = (++$i % 2 === 0) ? ' class="alt"' : '';
            $rows .= '<tr' . $alt . '><td>' . e($v->nombre) . '</td><td class="num">' . (int) $v->unidades
                . '</td><td class="money">' . number_format((float) $v->ingreso, 2, '.', '') . '</td></tr>';
        }

        $html = "\xEF\xBB\xBF<html xmlns:o=\"urn:schemas-microsoft-com:office:office\" xmlns:x=\"urn:schemas-microsoft-com:office:excel\"><head><meta charset=\"utf-8\">
            <style>
            body{font-family:Calibri,Arial,sans-serif;} table{border-collapse:collapse;}
            .title{font-size:20px;font-weight:bold;color:#16a34a;} .sub{font-size:11px;color:#64748b;}
            th{background:#16a34a;color:#fff;font-weight:bold;border:1px solid #0f7a37;padding:8px 12px;text-align:left;}
            td{border:1px solid #d9e2d0;padding:6px 12px;font-size:12px;color:#1a1c16;}
            td.num{text-align:right;} td.money{text-align:right;}
            tr.alt td{background:#f2f7ec;} tr.total td{background:#e6f0dc;font-weight:bold;border-top:2px solid #16a34a;}
            </style></head><body>
            <table>
            <tr><td colspan=\"3\" class=\"title\">Sumaq &mdash; Reporte de productos</td></tr>
            <tr><td colspan=\"3\" class=\"sub\">Periodo: " . e($periodoLabel) . " &nbsp;&middot;&nbsp; Generado: " . now()->format('d/m/Y H:i') . "</td></tr>
            <tr><td colspan=\"3\">&nbsp;</td></tr>
            <tr><th>Producto</th><th>Unidades vendidas</th><th>Ingresos</th></tr>
            $rows
            <tr class=\"total\"><td>TOTAL (" . $ventas->count() . " productos)</td><td class=\"num\">$totU</td><td class=\"money\">" . number_format($totI, 2, '.', '') . "</td></tr>
            </table></body></html>";

        return response($html, 200, [
            'Content-Type' => 'application/vnd.ms-excel; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="reporte_qarmi.xls"',
        ]);
    }
}
