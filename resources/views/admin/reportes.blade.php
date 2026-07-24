@extends('layouts.admin')

@section('title', 'Reportes')

@section('content')
<style>
    @keyframes qUp { from { opacity: 0; transform: translateY(16px); } to { opacity: 1; transform: none; } }
    .q-anim { animation: qUp .55s cubic-bezier(.16,1,.3,1) both; }
    @media (prefers-reduced-motion: reduce) {
        .q-anim { animation: none !important; }
    }
    @media print {
        aside { display: none !important; }
        main { margin-left: 0 !important; }
        .no-print { display: none !important; }
        .q-anim { animation: none !important; }
        .print-break { break-inside: avoid; }
    }
</style>
<div id="admin-content" class="p-10">
    @php
        $periodos = ['hoy' => 'Hoy', 'semana' => 'Semana', 'mes' => 'Mes', 'todo' => 'Todo'];
        $isUp = $pct >= 0;
        $barColors = [
            ['bar' => 'bg-primary',            'text' => 'text-primary'],
            ['bar' => 'bg-secondary',          'text' => 'text-secondary'],
            ['bar' => 'bg-tertiary',           'text' => 'text-tertiary'],
            ['bar' => 'bg-error',              'text' => 'text-error'],
            ['bar' => 'bg-on-surface-variant', 'text' => 'text-on-surface-variant'],
            ['bar' => 'bg-outline',            'text' => 'text-on-surface-variant'],
        ];
    @endphp

    {{-- Cabecera --}}
    <header class="flex flex-wrap gap-6 justify-between items-end mb-10 pb-6 border-b border-outline-variant/30 q-anim">
        <div>
            <h1 class="font-display text-4xl text-primary tracking-tight">Reportes e Inventario</h1>
            <p class="text-on-surface-variant mt-1.5">Análisis de ventas y rentabilidad · <span class="font-semibold text-on-surface">{{ $periodoLabel }}</span></p>
        </div>
        <div class="flex items-center gap-3 no-print">
            <a href="{{ route('admin.reportes.export', ['periodo' => $periodo]) }}"
               class="flex items-center gap-2 bg-surface border border-outline-variant text-on-surface font-semibold px-5 py-2.5 rounded-full shadow-sm hover:bg-surface-variant transition-colors">
                {!! icono('file-spreadsheet', 'w-[18px] h-[18px] text-primary') !!} Exportar Excel
            </a>
            <button type="button" onclick="window.print()"
                    class="flex items-center gap-2 bg-surface border border-outline-variant text-on-surface font-semibold px-5 py-2.5 rounded-full shadow-sm hover:bg-surface-variant transition-colors">
                {!! icono('printer', 'w-[18px] h-[18px] text-secondary') !!} Exportar PDF / Imprimir
            </button>
        </div>
    </header>

    {{-- Selector de período (chips) --}}
    <div class="flex flex-wrap items-center gap-2 mb-8 no-print q-anim" style="animation-delay:.05s">
        <span class="text-xs font-bold text-on-surface-variant uppercase tracking-widest mr-2 flex items-center gap-2">
            {!! icono('calendar', 'w-4 h-4') !!} Período
        </span>
        @foreach($periodos as $key => $label)
            @php($active = $key === $periodo)
            <a href="{{ route('admin.reportes', ['periodo' => $key]) }}"
               class="px-5 py-2 rounded-full text-sm font-bold transition-all {{ $active
                    ? 'bg-primary text-on-primary shadow-md shadow-primary/20'
                    : 'bg-surface border border-outline-variant text-on-surface-variant hover:text-on-surface hover:bg-surface-variant' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    <div class="grid grid-cols-12 gap-6">
        {{-- Columna izquierda: métricas --}}
        <div class="col-span-12 lg:col-span-4 flex flex-col gap-6">
            {{-- Ingresos + comparación --}}
            <div class="bg-surface-container-lowest rounded-[2rem] border border-outline-variant/30 p-8 shadow-xl shadow-primary/5 q-anim print-break" style="animation-delay:.1s">
                <div class="flex justify-between items-start mb-2">
                    <h3 class="text-xs font-bold text-on-surface-variant uppercase tracking-widest">Ingresos Totales · {{ $periodoLabel }}</h3>
                    {!! icono('trending-up', 'w-5 h-5 text-tertiary') !!}
                </div>
                <div class="flex items-baseline gap-3 flex-wrap">
                    <p class="font-display text-4xl text-primary leading-tight">{{ soles($ingresos) }}</p>
                    <span class="text-xs font-bold text-primary bg-primary/10 px-2 py-0.5 rounded-md">Pagado</span>
                </div>
                <div class="mt-4 flex items-center gap-2 text-sm">
                    <span class="inline-flex items-center gap-1 font-bold px-2 py-1 rounded-lg {{ $isUp ? 'text-primary bg-primary/10' : 'text-error bg-error/10' }}">
                        {!! icono($isUp ? 'arrow-up-right' : 'arrow-down-right', 'w-4 h-4') !!}{{ ($isUp ? '+' : '') . number_format($pct, 1) }}%
                    </span>
                    <span class="text-on-surface-variant">vs período anterior</span>
                </div>
            </div>

            {{-- Costo de inventario --}}
            <div class="bg-surface-container-lowest rounded-[2rem] border border-outline-variant/30 p-8 shadow-xl shadow-primary/5 q-anim print-break" style="animation-delay:.15s">
                <div class="flex justify-between items-start mb-2">
                    <h3 class="text-xs font-bold text-on-surface-variant uppercase tracking-widest">Costo de Inventario</h3>
                    {!! icono('package', 'w-5 h-5 text-error') !!}
                </div>
                <div class="flex items-baseline gap-3">
                    <p class="font-display text-4xl text-on-surface leading-tight">{{ soles($costoInv) }}</p>
                    <span class="text-xs font-bold text-error bg-error/10 px-2 py-0.5 rounded-md">Estimado ~40%</span>
                </div>
            </div>

            {{-- Alerta de stock --}}
            <div class="rounded-[2rem] p-8 border border-primary/20 bg-primary/5 backdrop-blur-md relative overflow-hidden flex flex-col justify-end min-h-48 q-anim print-break" style="animation-delay:.2s">
                <div class="absolute -right-6 -top-6 w-32 h-32 bg-primary/10 rounded-full blur-2xl"></div>
                {!! icono('alert-triangle', 'w-8 h-8 text-primary mb-4') !!}
                <h4 class="font-display text-2xl text-primary mb-1">Alerta de Stock</h4>
                <p class="text-sm text-on-surface-variant mb-4">
                    @if($agotados > 0)
                        <span class="font-bold">{{ $agotados }}</span> {{ $agotados === 1 ? 'platillo agotado' : 'platillos agotados' }} y no se muestran en el menú.
                    @else
                        Todos los platillos están disponibles actualmente.
                    @endif
                </p>
                <a href="{{ route('admin.productos') }}" class="text-sm font-bold text-primary underline text-left no-print">Revisar inventario</a>
            </div>
        </div>

        {{-- Columna derecha: gráfico de barras CSS --}}
        <div class="col-span-12 lg:col-span-8 bg-surface-container-lowest rounded-[2rem] border border-outline-variant/30 p-8 shadow-xl shadow-primary/5 flex flex-col min-h-96 q-anim print-break" style="animation-delay:.15s">
            <div class="flex justify-between items-center mb-10">
                <h3 class="font-display text-2xl text-on-surface">Rentabilidad por Categoría</h3>
                <span class="text-xs font-bold text-on-surface-variant bg-surface-container px-3 py-1.5 rounded-lg">{{ $periodoLabel }}</span>
            </div>

            <div class="flex-1 w-full mt-auto relative pt-4">
                <div class="relative flex items-end justify-around gap-4 h-72 border-t border-dashed border-outline-variant/40 pt-4">
                    @forelse($porCat as $i => $c)
                        @php($h = max(4, round((float)$c->monto / max(1, (float)$maxCat) * 100)))
                        @php($col = $barColors[$i % count($barColors)])
                        <div class="flex-1 h-full flex flex-col items-center justify-end group">
                            <span class="text-[11px] font-bold {{ $col['text'] }} mb-2 opacity-0 group-hover:opacity-100 transition-opacity">{{ soles($c->monto) }}</span>
                            <div class="w-full max-w-[52px] mx-auto rounded-t-md {{ $col['bar'] }} transition-all" style="height: {{ $h }}%"></div>
                            <span class="mt-3 text-[10px] font-bold text-on-surface-variant uppercase tracking-widest text-center truncate w-full">{{ $c->nombre }}</span>
                        </div>
                    @empty
                        <div class="flex-1 flex items-center justify-center text-on-surface-variant text-sm">No hay ventas registradas en este período.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    {{-- Más / menos vendidos --}}
    <div class="mt-8 grid grid-cols-12 gap-6">
        {{-- Más vendidos --}}
        <div class="col-span-12 xl:col-span-6 bg-surface-container-lowest rounded-[2rem] border border-outline-variant/30 shadow-xl shadow-primary/5 overflow-hidden q-anim print-break" style="animation-delay:.2s">
            <div class="p-7 border-b border-outline-variant/30 flex items-center gap-3 bg-surface-container-low/30">
                <span class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-primary/10 text-primary">{!! icono('trophy', 'w-5 h-5') !!}</span>
                <div>
                    <h3 class="font-display text-2xl text-on-surface">Más Vendidos</h3>
                    <p class="text-xs text-on-surface-variant font-semibold uppercase tracking-widest">Top 10 · {{ $periodoLabel }}</p>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-surface-container-low/20 border-b border-outline-variant/30">
                            <th class="py-4 px-6 text-xs font-bold text-on-surface-variant uppercase tracking-widest">Platillo</th>
                            <th class="py-4 px-6 text-xs font-bold text-on-surface-variant uppercase tracking-widest text-center">Unidades</th>
                            <th class="py-4 px-6 text-xs font-bold text-on-surface-variant uppercase tracking-widest text-right">Ingresos</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant/20">
                        @forelse($masVendidos as $i => $v)
                            <tr class="hover:bg-surface-container-low/10 transition-colors">
                                <td class="py-4 px-6">
                                    <div class="flex items-center gap-3">
                                        <span class="w-6 text-xs font-black text-on-surface-variant/70">{{ $i + 1 }}</span>
                                        <div class="w-9 h-9 rounded-lg bg-surface-variant overflow-hidden border border-outline-variant/30 shrink-0">
                                            <img src="{{ $v->imagen }}" class="w-full h-full object-cover" alt="">
                                        </div>
                                        <p class="font-bold text-on-surface truncate max-w-[200px]">{{ $v->nombre }}</p>
                                    </div>
                                </td>
                                <td class="py-4 px-6 text-center">
                                    <span class="inline-block px-3 py-1 bg-primary/10 text-primary text-xs font-bold rounded-full">{{ (int)$v->unidades }}</span>
                                </td>
                                <td class="py-4 px-6 text-right font-bold text-on-surface">{{ soles($v->ingreso) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="py-10 px-6 text-center text-on-surface-variant text-sm">No hay ventas en este período.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Menos vendidos --}}
        <div class="col-span-12 xl:col-span-6 bg-surface-container-lowest rounded-[2rem] border border-outline-variant/30 shadow-xl shadow-primary/5 overflow-hidden q-anim print-break" style="animation-delay:.25s">
            <div class="p-7 border-b border-outline-variant/30 flex items-center gap-3 bg-surface-container-low/30">
                <span class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-error/10 text-error">{!! icono('trending-down', 'w-5 h-5') !!}</span>
                <div>
                    <h3 class="font-display text-2xl text-on-surface">Menos Vendidos</h3>
                    <p class="text-xs text-on-surface-variant font-semibold uppercase tracking-widest">Bottom 10 · {{ $periodoLabel }}</p>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-surface-container-low/20 border-b border-outline-variant/30">
                            <th class="py-4 px-6 text-xs font-bold text-on-surface-variant uppercase tracking-widest">Platillo</th>
                            <th class="py-4 px-6 text-xs font-bold text-on-surface-variant uppercase tracking-widest text-center">Unidades</th>
                            <th class="py-4 px-6 text-xs font-bold text-on-surface-variant uppercase tracking-widest text-right">Ingresos</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant/20">
                        @forelse($menosVendidos as $v)
                            @php($sin = (int)$v->unidades === 0)
                            <tr class="hover:bg-surface-container-low/10 transition-colors">
                                <td class="py-4 px-6">
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-lg bg-surface-variant overflow-hidden border border-outline-variant/30 shrink-0">
                                            <img src="{{ $v->imagen }}" class="w-full h-full object-cover" alt="">
                                        </div>
                                        <p class="font-bold text-on-surface truncate max-w-[200px]">{{ $v->nombre }}</p>
                                    </div>
                                </td>
                                <td class="py-4 px-6 text-center">
                                    <span class="inline-block px-3 py-1 {{ $sin ? 'bg-error/10 text-error' : 'bg-surface-variant text-on-surface-variant' }} text-xs font-bold rounded-full">{{ (int)$v->unidades }}</span>
                                </td>
                                <td class="py-4 px-6 text-right font-bold text-on-surface-variant">{{ soles($v->ingreso) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="py-10 px-6 text-center text-on-surface-variant text-sm">No hay productos registrados.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
