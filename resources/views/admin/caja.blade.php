@extends('layouts.admin')
@section('title', 'Caja')

@section('content')
@php
    $nHoy = (int) $porMetodo->sum('n');

    $metMeta = [
        'efectivo' => ['label' => 'Efectivo',    'icon' => 'banknote',    'text' => 'text-primary',   'bg' => 'bg-primary',   'soft' => 'bg-primary/10'],
        'tarjeta'  => ['label' => 'Tarjeta',     'icon' => 'credit-card', 'text' => 'text-secondary', 'bg' => 'bg-secondary', 'soft' => 'bg-secondary/10'],
        'yape'     => ['label' => 'Yape / Plin', 'icon' => 'smartphone',  'text' => 'text-tertiary',  'bg' => 'bg-tertiary',  'soft' => 'bg-tertiary/10'],
    ];
    $pct = fn($m) => $hoy > 0 ? round((float) $m / $hoy * 100, 1) : 0.0;

    $validos = ['pendiente', 'pagado', 'anulado'];
    $chips   = ['Todos' => 'todos', 'Pendiente' => 'pendiente', 'Pagado' => 'pagado', 'Anulado' => 'anulado'];
    $metIcon = ['tarjeta' => 'credit-card', 'yape' => 'smartphone', 'efectivo' => 'banknote'];

    $iniciales = function (string $nombre): string {
        $partes = preg_split('/\s+/', trim($nombre));
        $ini = '';
        foreach (array_slice($partes, 0, 2) as $p) {
            if ($p !== '') $ini .= mb_strtoupper(mb_substr($p, 0, 1));
        }
        return $ini !== '' ? $ini : '?';
    };
@endphp

<div id="admin-content" class="p-10">

    <style>
        @keyframes arqueoIn { from { opacity: 0; transform: translateY(14px); } to { opacity: 1; transform: none; } }
        @keyframes barGrow  { from { transform: scaleX(0); } to { transform: scaleX(1); } }
        .arqueo-enter { animation: arqueoIn .5s ease-out both; }
        .bar-grow     { transform-origin: left center; animation: barGrow .7s .12s ease-out both; }
        @media (prefers-reduced-motion: reduce) {
            .arqueo-enter, .bar-grow { animation: none !important; }
        }
    </style>

    {{-- Header --}}
    <header class="flex flex-col md:flex-row md:items-center justify-between gap-6 mb-12">
        <div>
            <h2 class="font-display text-4xl text-on-surface leading-tight">Caja y Entregas</h2>
            <p class="text-on-surface-variant mt-1">Gestiona pagos pendientes y confirma entregas de pedidos.</p>
        </div>
        <div class="flex items-center gap-4 flex-wrap">
            <button type="button" class="bg-surface-container-high text-on-surface font-semibold py-2 px-4 rounded-xl border border-outline-variant/50 hover:bg-surface-container-highest transition-colors flex items-center gap-2">
                {!! icono('filter', 'w-[18px] h-[18px]') !!} Filtrar
            </button>
            <div class="bg-surface-container text-on-surface flex rounded-xl p-1 border border-outline-variant/30">
                @foreach ($chips as $label => $val)
                    @php $activo = $filtro === $val || ($val === 'todos' && !in_array($filtro, $validos, true)); @endphp
                    <a href="{{ route('admin.caja', ['f' => $val]) }}" data-ajax
                       class="py-2 px-4 rounded-lg font-bold transition-colors {{ $activo ? 'bg-surface text-primary shadow-sm' : 'text-on-surface-variant hover:text-on-surface' }}">{{ $label }}</a>
                @endforeach
            </div>
        </div>
    </header>

    {{-- Arqueo de Caja / Resumen del turno (hoy) --}}
    <section class="arqueo-enter mb-8 bg-surface-container-low rounded-[2rem] border border-outline-variant/30 p-8 shadow-xl shadow-primary/5">
        <div class="flex items-center gap-3 mb-8">
            <span class="w-12 h-12 rounded-2xl bg-primary/10 text-primary flex items-center justify-center shrink-0">{!! icono('calculator', 'w-6 h-6') !!}</span>
            <div>
                <h3 class="font-display text-2xl text-on-surface tracking-tight leading-tight">Arqueo de Caja</h3>
                <p class="text-xs font-medium text-on-surface-variant">Resumen del turno · hoy</p>
            </div>
        </div>

        {{-- Totales principales del turno --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
            <div class="bg-surface rounded-2xl p-6 border border-outline-variant/20">
                <div class="flex items-center gap-2 mb-3 text-primary">
                    <span class="w-9 h-9 rounded-xl bg-primary/10 flex items-center justify-center shrink-0">{!! icono('banknote', 'w-5 h-5') !!}</span>
                    <span class="text-[10px] font-bold text-on-surface-variant uppercase tracking-widest">Total Cobrado Hoy</span>
                </div>
                <p class="font-display text-3xl text-primary leading-none">{{ soles($hoy) }}</p>
                <p class="text-xs text-on-surface-variant mt-2">{{ $nHoy }} pedido{{ $nHoy === 1 ? '' : 's' }} pagado{{ $nHoy === 1 ? '' : 's' }}</p>
            </div>
            <div class="bg-surface rounded-2xl p-6 border border-outline-variant/20">
                <div class="flex items-center gap-2 mb-3 text-secondary">
                    <span class="w-9 h-9 rounded-xl bg-secondary/10 flex items-center justify-center shrink-0">{!! icono('wallet', 'w-5 h-5') !!}</span>
                    <span class="text-[10px] font-bold text-on-surface-variant uppercase tracking-widest">Por Cobrar</span>
                </div>
                <p class="font-display text-3xl text-secondary leading-none">{{ soles($porCobrar) }}</p>
                <p class="text-xs text-on-surface-variant mt-2">{{ $nPend }} pago{{ $nPend === 1 ? '' : 's' }} pendiente{{ $nPend === 1 ? '' : 's' }}</p>
            </div>
            <div class="bg-primary-container/40 rounded-2xl p-6 border border-primary/20">
                <div class="flex items-center gap-2 mb-3 text-on-primary-container">
                    <span class="w-9 h-9 rounded-xl bg-primary/15 flex items-center justify-center shrink-0">{!! icono('coins', 'w-5 h-5') !!}</span>
                    <span class="text-[10px] font-bold uppercase tracking-widest">Efectivo Esperado en Caja</span>
                </div>
                <p class="font-display text-3xl text-on-primary-container leading-none">{{ soles($efectivoHoy) }}</p>
                <p class="text-xs text-on-primary-container/70 mt-2">Cuadre: efectivo físico que debe haber hoy</p>
            </div>
        </div>

        {{-- Desglose por método de pago (hoy) --}}
        <div>
            <div class="flex items-center justify-between mb-4">
                <h4 class="text-xs font-bold text-on-surface-variant uppercase tracking-widest">Cobros por método · hoy</h4>
                <span class="text-xs font-medium text-on-surface-variant">{{ soles($hoy) }} total</span>
            </div>

            {{-- Barra de proporción --}}
            <div class="h-3 w-full rounded-full bg-surface-variant overflow-hidden flex mb-6 bar-grow" role="img"
                 aria-label="Proporción de cobros por método de pago hoy">
                @foreach ($metMeta as $k => $m)
                    @php $p = $pct($porMetodo[$k]->t ?? 0); @endphp
                    @if ($p > 0)
                        <div class="{{ $m['bg'] }} h-full" style="width: {{ $p }}%" title="{{ $m['label'] }} — {{ $p }}%"></div>
                    @endif
                @endforeach
            </div>

            {{-- Tiles por método --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                @foreach ($metMeta as $k => $m)
                    @php
                        $monto = (float) ($porMetodo[$k]->t ?? 0);
                        $n     = (int) ($porMetodo[$k]->n ?? 0);
                        $p     = $pct($monto);
                    @endphp
                    <div class="bg-surface rounded-2xl p-5 border border-outline-variant/20 flex flex-col gap-3">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <span class="w-9 h-9 rounded-xl {{ $m['soft'] }} {{ $m['text'] }} flex items-center justify-center shrink-0">{!! icono($m['icon'], 'w-5 h-5') !!}</span>
                                <span class="text-sm font-bold text-on-surface">{{ $m['label'] }}</span>
                            </div>
                            <span class="text-[10px] font-bold {{ $m['text'] }} bg-surface-variant/60 rounded-full px-2 py-0.5">{{ $p }}%</span>
                        </div>
                        <div class="flex items-end justify-between">
                            <p class="font-display text-2xl {{ $m['text'] }} leading-none">{{ soles($monto) }}</p>
                            <p class="text-xs font-medium text-on-surface-variant">{{ $n }} cobro{{ $n === 1 ? '' : 's' }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <div>
        {{-- Pedidos Activos --}}
        <div class="bg-surface-container-lowest rounded-[2rem] border border-outline-variant/30 shadow-xl shadow-primary/5 overflow-hidden flex flex-col">
            <div class="p-6 border-b border-outline-variant/30 flex flex-col sm:flex-row gap-4 justify-between sm:items-center bg-surface-container-low/50">
                <h3 class="font-display text-2xl text-on-surface tracking-tight">Pedidos Activos</h3>
                <div class="relative">
                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant">{!! icono('search', 'w-[18px] h-[18px]') !!}</span>
                    <input type="text" placeholder="Buscar ID o Cliente..."
                           class="pl-10 pr-4 py-2 bg-surface border border-outline-variant rounded-xl font-sans text-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-primary w-full sm:w-64" />
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-surface-container-low/30 border-b border-outline-variant/30">
                            <th class="py-4 px-6 text-xs font-bold text-on-surface-variant uppercase tracking-widest">Referencia</th>
                            <th class="py-4 px-6 text-xs font-bold text-on-surface-variant uppercase tracking-widest">Pedido</th>
                            <th class="py-4 px-6 text-xs font-bold text-on-surface-variant uppercase tracking-widest">Cliente</th>
                            <th class="py-4 px-6 text-xs font-bold text-on-surface-variant uppercase tracking-widest">Método</th>
                            <th class="py-4 px-6 text-xs font-bold text-on-surface-variant uppercase tracking-widest">Monto</th>
                            <th class="py-4 px-6 text-xs font-bold text-on-surface-variant uppercase tracking-widest">Estado</th>
                            <th class="py-4 px-6 text-xs font-bold text-on-surface-variant uppercase tracking-widest text-right">Acción</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm divide-y divide-outline-variant/20 font-sans">
                        @forelse ($pagos as $pg)
                            @php
                                $estadoBadge = [
                                    'pagado'    => ['icon' => 'check-circle-2', 'cls' => 'bg-primary/10 text-primary'],
                                    'pendiente' => ['icon' => 'alert-circle',   'cls' => 'bg-error-container text-on-error-container'],
                                    'anulado'   => ['icon' => 'alert-circle',   'cls' => 'bg-surface-variant text-on-surface-variant'],
                                ][$pg->estado] ?? ['icon' => 'alert-circle', 'cls' => 'bg-surface-variant text-on-surface-variant'];
                            @endphp
                            <tr class="hover:bg-surface-container-low/50 transition-colors">
                                <td class="py-6 px-6 font-mono text-xs text-on-surface-variant">{{ $pg->referencia }}</td>
                                <td class="py-6 px-6 font-bold text-on-surface">#{{ $pg->pedido->id }}</td>
                                <td class="py-6 px-6">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-full bg-secondary-container text-on-primary flex items-center justify-center font-bold text-xs shrink-0">{{ $iniciales($pg->pedido->usuario->name) }}</div>
                                        <span class="font-semibold text-on-surface">{{ $pg->pedido->usuario->name }}</span>
                                    </div>
                                </td>
                                <td class="py-6 px-6">
                                    <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full bg-surface-variant text-on-surface-variant text-[10px] font-bold uppercase w-max">
                                        {!! icono($metIcon[$pg->metodo] ?? 'wallet', 'w-3 h-3') !!} {{ $pg->metodo }}
                                    </span>
                                </td>
                                <td class="py-6 px-6 font-bold text-on-surface">{{ soles($pg->monto) }}</td>
                                <td class="py-6 px-6">
                                    <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full {{ $estadoBadge['cls'] }} text-[10px] font-bold uppercase w-max">
                                        {!! icono($estadoBadge['icon'], 'w-3 h-3') !!} {{ $pg->estado }}
                                    </span>
                                </td>
                                <td class="py-6 px-6 text-right whitespace-nowrap">
                                    @if ($pg->estado === 'pendiente')
                                        <a href="{{ route('admin.caja.cobrar', $pg->id) }}" data-ajax
                                           class="bg-primary text-on-primary text-xs font-bold py-2 px-6 rounded-full shadow-sm hover:-translate-y-px transition-all inline-block">Cobrar</a>
                                        <a href="{{ route('admin.caja.anular', $pg->id) }}" data-ajax data-confirm="¿Anular este pago?"
                                           class="text-secondary text-xs font-bold py-2 px-3 inline-block">Anular</a>
                                    @else
                                        <span class="text-on-surface-variant text-xs">—</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="py-12 px-6 text-center text-on-surface-variant">No hay pagos para este filtro.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="p-6 border-t border-outline-variant/30 flex items-center justify-between mt-auto">
                <p class="text-xs font-medium text-on-surface-variant">Mostrando {{ $pagos->count() }} pedido{{ $pagos->count() === 1 ? '' : 's' }}</p>
                <div class="flex gap-2">
                    <button type="button" class="p-2 rounded-lg border border-outline-variant/50 text-on-surface-variant hover:bg-surface-variant transition-colors">{!! icono('chevron-left', 'w-4 h-4') !!}</button>
                    <button type="button" class="p-2 rounded-lg border border-outline-variant/50 text-on-surface-variant hover:bg-surface-variant transition-colors">{!! icono('chevron-right', 'w-4 h-4') !!}</button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
