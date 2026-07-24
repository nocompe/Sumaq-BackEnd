@extends('layouts.admin')
@section('title','Dashboard')
@section('content')
@php
    $estadoMeta = [
        'pendiente' => ['clock', 'text-tertiary', 'bg-tertiary/10'],
        'en_cocina' => ['cooking-pot', 'text-secondary', 'bg-secondary/10'],
        'listo'     => ['check', 'text-primary', 'bg-primary/10'],
        'entregado' => ['check-circle', 'text-primary', 'bg-primary/10'],
        'cancelado' => ['x', 'text-error', 'bg-error/10'],
    ];
    $ordenEstados = ['pendiente','en_cocina','listo','entregado','cancelado'];
    $metMeta = [
        'efectivo' => ['banknote','text-primary'],
        'tarjeta'  => ['credit-card','text-secondary'],
        'yape'     => ['smartphone','text-tertiary'],
    ];
    $totMetHoy = array_sum($metodosHoy) ?: 1;
    $imgFallback = "data:image/svg+xml,%3Csvg%20xmlns%3D%27http%3A//www.w3.org/2000/svg%27%20width%3D%2748%27%20height%3D%2748%27%3E%3Crect%20width%3D%2748%27%20height%3D%2748%27%20fill%3D%27%23e2e8f0%27/%3E%3C/svg%3E";
@endphp

@push('head')
<style>
    /* Solo animo opacity/transform, con guarda de movimiento reducido */
    .bar-tt { opacity: 0; transform: translate(-50%, 4px); pointer-events: none; }
    .bar-fill { opacity: .9; }
    .bar-col:hover .bar-tt { opacity: 1; transform: translate(-50%, 0); }
    .bar-col:hover .bar-fill { opacity: 1; }
    @media (prefers-reduced-motion: no-preference) {
        .bar-tt { transition: opacity .15s ease, transform .15s ease; }
        .bar-fill { transition: opacity .2s ease; }
    }
</style>
@endpush

<div id="admin-content" class="p-12">
    <header class="flex justify-between items-end mb-16">
        <div>
            <h2 class="font-display text-4xl text-on-surface mb-1">Vista General</h2>
            <p class="text-on-surface-variant">Resumen de operaciones del día.</p>
        </div>
    </header>

    {{-- Métricas --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
        <div class="glass-card rounded-2xl p-8 flex flex-col h-44">
            <div class="p-3 bg-primary-container/20 rounded-xl text-primary w-fit">{!! icono('circle-dollar-sign','w-6 h-6') !!}</div>
            <div class="mt-auto">
                <p class="text-sm font-semibold text-on-surface-variant mb-1">Ventas Hoy</p>
                <h3 class="font-display text-4xl text-on-surface">{{ soles($ventasHoy) }}</h3>
            </div>
        </div>
        <div class="glass-card rounded-2xl p-8 flex flex-col h-44">
            <div class="p-3 bg-secondary-container/40 rounded-xl text-secondary w-fit">{!! icono('receipt','w-6 h-6') !!}</div>
            <div class="mt-auto">
                <p class="text-sm font-semibold text-on-surface-variant mb-1">Pedidos Totales</p>
                <h3 class="font-display text-4xl text-on-surface">{{ $nPedidos }}</h3>
            </div>
        </div>
        <div class="glass-card rounded-2xl p-8 flex flex-col h-44">
            <div class="p-3 bg-tertiary-container/40 rounded-xl text-tertiary w-fit">{!! icono('circle-dollar-sign','w-6 h-6') !!}</div>
            <div class="mt-auto">
                <p class="text-sm font-semibold text-on-surface-variant mb-1">Ticket Promedio</p>
                <h3 class="font-display text-4xl text-on-surface">{{ soles($ticket) }}</h3>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-12 gap-6">
        {{-- Gráfico ingresos --}}
        <div class="col-span-12 lg:col-span-8 glass-card rounded-2xl p-8 h-[500px] flex flex-col">
            <div class="flex justify-between items-center mb-8">
                <h3 class="font-display text-2xl text-on-surface">Ingresos Semanales</h3>
            </div>
            <div class="flex-1 flex items-stretch justify-between gap-4 pt-6">
                @foreach ($bars as $b)
                    @php
                        $empty = $b['val'] <= 0;
                        $h = $empty ? 4 : max(8, round($b['val'] / $maxBar * 100));
                    @endphp
                    <div class="bar-col relative flex-1 h-full flex flex-col justify-end items-center">
                        <div class="relative w-full flex-1 flex items-end justify-center">
                            {{-- track: días sin datos siguen siendo visibles --}}
                            <div class="absolute inset-y-0 left-1/2 -translate-x-1/2 w-3/5 rounded-lg bg-surface-variant/40"></div>
                            <div class="bar-fill relative w-3/5 rounded-t-lg {{ $empty ? 'bg-outline-variant/60' : 'bg-primary' }}" style="height: {{ $h }}%">
                                {{-- tooltip --}}
                                <div class="bar-tt absolute bottom-full mb-2 left-1/2 z-20 whitespace-nowrap rounded-lg bg-on-surface px-2.5 py-1.5 text-[11px] font-semibold text-surface shadow-lg">
                                    <div>{{ $b['full'] }}</div>
                                    <div class="text-primary-fixed font-bold">{{ soles($b['val']) }}</div>
                                </div>
                            </div>
                        </div>
                        <span class="mt-3 text-xs font-bold text-on-surface-variant">{{ $b['label'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Columna derecha --}}
        <div class="col-span-12 lg:col-span-4 flex flex-col gap-6">
            <div class="glass-card rounded-2xl p-8 flex-1">
                <div class="flex items-baseline justify-between mb-6">
                    <h3 class="font-display text-2xl text-on-surface">Platos Estrella</h3>
                    <span class="text-[11px] font-semibold text-on-surface-variant">Ingresos generados</span>
                </div>
                <div class="space-y-4">
                    @foreach ($top as $idx => $t)
                        @php
                            $rank = $idx + 1;
                            $medal = [
                                1 => 'bg-tertiary/20 text-tertiary ring-tertiary/50',
                                2 => 'bg-surface-variant text-on-surface-variant ring-outline',
                                3 => 'bg-tertiary-container/70 text-on-tertiary-container ring-tertiary/30',
                            ][$rank] ?? 'bg-surface-variant text-on-surface-variant ring-outline';
                        @endphp
                        <div class="flex items-center justify-between p-2 hover:bg-surface-variant/30 rounded-xl transition-colors">
                            <div class="flex items-center gap-4">
                                <div class="relative shrink-0">
                                    <img src="{{ $t->imagen }}" alt="{{ $t->nombre }}"
                                         onerror="this.onerror=null;this.src='{{ $imgFallback }}'"
                                         class="w-12 h-12 rounded-lg object-cover border border-outline-variant bg-surface-variant">
                                    <span class="absolute -top-2 -left-2 w-6 h-6 rounded-full ring-2 flex items-center justify-center text-xs font-bold {{ $medal }}">{{ $rank }}</span>
                                </div>
                                <div>
                                    <p class="font-semibold text-on-surface text-sm">{{ $t->nombre }}</p>
                                    <p class="text-xs text-on-surface-variant">{{ (int) $t->qty }} pedidos</p>
                                </div>
                            </div>
                            <div class="text-right shrink-0">
                                <span class="font-display font-bold text-primary">{{ soles($t->monto) }}</span>
                                <p class="text-[10px] text-on-surface-variant">Ingresos generados</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="glass-card rounded-2xl p-8 flex-1">
                <h3 class="font-display text-2xl text-on-surface mb-6">Actividad Reciente</h3>
                <div class="max-h-64 overflow-y-auto custom-scrollbar -mr-2 pr-2 space-y-1.5">
                    @foreach ($recientes as $r)
                        @php $m = $estadoMeta[$r->estado] ?? ['circle', 'text-on-surface-variant', 'bg-surface-variant']; @endphp
                        <a href="{{ route('admin.pedidos') }}" data-ajax class="group flex items-center gap-3 p-2.5 rounded-xl hover:bg-surface-variant/40 transition-colors">
                            <span class="shrink-0 w-9 h-9 rounded-lg flex items-center justify-center {{ $m[1] }} {{ $m[2] }}">{!! icono($m[0],'w-[18px] h-[18px]') !!}</span>
                            <div class="min-w-0 flex-1">
                                <p class="font-semibold text-on-surface text-sm truncate">Pedido #{{ $r->id }} · {{ $r->usuario->name }}</p>
                                <p class="text-xs text-on-surface-variant">{{ $r->created_at->format('d/m H:i') }} · {{ str_replace('_',' ',$r->estado) }}</p>
                            </div>
                            {!! icono('chevron-right','w-4 h-4 text-outline group-hover:text-on-surface-variant transition-colors') !!}
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    {{-- Widgets adicionales --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mt-6">
        {{-- Pedidos por estado --}}
        <div class="glass-card rounded-2xl p-8">
            <h3 class="font-display text-xl text-on-surface mb-6 flex items-center gap-2">{!! icono('list-checks','w-5 h-5 text-primary') !!} Pedidos por Estado</h3>
            <div class="space-y-3">
                @foreach ($ordenEstados as $es)
                    @php $m = $estadoMeta[$es] ?? ['circle','text-on-surface-variant','bg-surface-variant']; @endphp
                    <div class="flex items-center justify-between">
                        <span class="flex items-center gap-2.5 text-sm font-semibold text-on-surface-variant">
                            <span class="w-7 h-7 rounded-lg flex items-center justify-center {{ $m[1] }} {{ $m[2] }}">{!! icono($m[0],'w-4 h-4') !!}</span>
                            {{ ucfirst(str_replace('_',' ',$es)) }}
                        </span>
                        <span class="font-display text-lg font-bold text-on-surface">{{ (int) ($porEstado[$es] ?? 0) }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Métodos de pago hoy --}}
        <div class="glass-card rounded-2xl p-8">
            <h3 class="font-display text-xl text-on-surface mb-6 flex items-center gap-2">{!! icono('wallet','w-5 h-5 text-primary') !!} Métodos de Pago · Hoy</h3>
            <div class="space-y-5">
                @foreach ($metMeta as $met => $mm)
                    @php $val = (float) ($metodosHoy[$met] ?? 0); $pct = round($val / $totMetHoy * 100); @endphp
                    <div>
                        <div class="flex items-center justify-between text-sm mb-1.5">
                            <span class="flex items-center gap-2 font-semibold text-on-surface-variant capitalize">{!! icono($mm[0], 'w-4 h-4 ' . $mm[1]) !!} {{ $met === 'yape' ? 'Yape / Plin' : $met }}</span>
                            <span class="font-bold text-on-surface">{{ soles($val) }}</span>
                        </div>
                        <div class="h-2 bg-surface-variant/50 rounded-full overflow-hidden">
                            <div class="h-full rounded-full bg-primary" style="width: {{ $pct }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Stock bajo --}}
        <div class="glass-card rounded-2xl p-8">
            <div class="flex items-center justify-between mb-6">
                <h3 class="font-display text-xl text-on-surface flex items-center gap-2">{!! icono('alert-triangle','w-5 h-5 text-tertiary') !!} Stock Bajo</h3>
                <a href="{{ route('admin.productos') }}" data-ajax class="text-xs font-semibold text-primary hover:underline">{{ $nStockBajo }} en total</a>
            </div>
            @if ($stockBajo->isEmpty())
                <p class="text-sm text-on-surface-variant py-6 text-center">Todo con stock suficiente.</p>
            @else
                <div class="space-y-2">
                    @foreach ($stockBajo as $s)
                        <a href="{{ route('admin.productos') }}" data-ajax class="flex items-center gap-3 p-2 rounded-xl hover:bg-surface-variant/40 transition-colors">
                            <img src="{{ $s->imagen }}" alt="" class="w-9 h-9 rounded-lg object-cover border border-outline-variant shrink-0">
                            <span class="flex-1 text-sm font-semibold text-on-surface truncate">{{ $s->nombre }}</span>
                            <span class="text-xs font-bold px-2.5 py-1 rounded-full {{ (int) $s->stock === 0 ? 'bg-error-container text-on-error-container' : 'bg-tertiary-container text-on-tertiary-container' }}">{{ (int) $s->stock }} u.</span>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
