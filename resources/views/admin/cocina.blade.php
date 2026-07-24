@extends('layouts.admin')
@section('title','Cocina')
@section('content')
@php
    $DEMORA = 1200; // 20 minutos

    $fmtElapsed = function (int $s): string {
        if ($s < 0) $s = 0;
        $h = intdiv($s, 3600);
        $m = intdiv($s % 3600, 60);
        $sec = $s % 60;
        return $h > 0 ? sprintf('%d:%02d:%02d', $h, $m, $sec) : sprintf('%02d:%02d', $m, $sec);
    };

    $origen = function ($p): string {
        if ($p->tipo === 'dine-in') {
            $txt = 'Mesa ' . e($p->mesa);
            if (!empty($p->mozo)) $txt .= ' &middot; Mozo: ' . e($p->mozo);
            return $txt;
        }
        if ($p->tipo === 'delivery') return 'Delivery &middot; App';
        return 'Para Llevar &middot; App';
    };

    $totalActivos = count($cols['pendiente']) + count($cols['en_cocina']);
@endphp

@push('head')
<style>
@media (prefers-reduced-motion: no-preference) {
    .qz-nuevo { animation: qzNuevoPulse 2s ease-in-out infinite; }
    @keyframes qzNuevoPulse {
        0%,100% { box-shadow: 0 0 0 0 rgba(22,163,74,.45); }
        50%     { box-shadow: 0 0 0 7px rgba(22,163,74,0); }
    }
    .qz-badge-nuevo { animation: qzBadge 1.6s ease-in-out infinite; }
    @keyframes qzBadge { 0%,100% { transform: scale(1); } 50% { transform: scale(1.08); } }
    .qz-over .qz-demorado { animation: qzBadge 1.2s ease-in-out infinite; }
}
/* Alerta de demora: borde/anillo rojo, timer rojo y badge visible. */
.qz-demorado { display: none; }
.qz-over { border-color: #dc2626 !important; box-shadow: 0 0 0 2px #dc2626 !important; }
.qz-over .qz-demorado { display: inline-flex !important; }
.qz-over .qz-timer,
.qz-over .qz-timerchip { color: #dc2626 !important; }
</style>
@endpush

<div id="admin-content" class="p-10">
    {{-- Encabezado --}}
    <header class="flex flex-wrap justify-between items-center gap-6 pb-8 mb-8 border-b border-outline-variant/30">
        <div>
            <h2 class="font-display text-4xl text-primary">Estación Principal</h2>
            <p class="text-on-surface-variant mt-1 font-sans">
                Monitor de pedidos en vivo &middot; <span id="tickets-count">{{ $totalActivos }}</span> tickets activos
            </p>
        </div>
        <div class="flex items-center gap-4">
            <div class="flex items-center gap-3 bg-surface-container-high px-6 py-2 rounded-full border border-outline-variant/50">
                {!! icono('clock', 'w-5 h-5 text-tertiary') !!}
                <span class="font-semibold text-on-surface text-sm">Cocina en tiempo real</span>
            </div>
            <a href="{{ route('admin.pedidos', ['nuevo' => 1]) }}" data-ajax class="inline-flex items-center gap-2 bg-primary text-on-primary font-semibold px-6 py-2.5 rounded-full shadow-md hover:shadow-lg transition-all active:scale-95">
                {!! icono('plus', 'w-5 h-5') !!} Nuevo Pedido
            </a>
        </div>
    </header>

    {{-- Kanban --}}
    <div id="kanban-board" class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">

        {{-- Columna 1: Pendientes --}}
        <section class="flex flex-col bg-surface-container-low/60 rounded-[2rem] border border-outline-variant/30 shadow-sm overflow-hidden">
            <div class="p-6 border-b border-outline-variant/20 flex justify-between items-center bg-surface-container-low">
                <h3 class="font-display text-lg text-on-surface flex items-center gap-2">
                    <span class="w-3 h-3 rounded-full bg-secondary block"></span>
                    Pendientes
                </h3>
                <span class="bg-surface-variant text-on-surface-variant text-xs font-bold px-3 py-1 rounded-full">{{ count($cols['pendiente']) }}</span>
            </div>
            <div class="p-4 flex flex-col gap-4 max-h-[calc(100vh-16rem)] overflow-y-auto custom-scrollbar">
                @forelse ($cols['pendiente'] as $p)
                    @php $nuevo = !empty($p->es_nuevo); $over = (int) $p->transcurrido >= $DEMORA; $elapsed = max(0, (int) $p->transcurrido); @endphp
                    <article class="qz-ticket bg-surface rounded-3xl p-5 shadow-md border-l-4 border-l-secondary border border-outline-variant/20 flex flex-col gap-4 hover:-translate-y-0.5 transition-transform {{ $nuevo ? 'qz-nuevo ring-2 ring-primary' : '' }} {{ $over ? 'qz-over' : '' }}" data-threshold="{{ $DEMORA }}">
                        <div class="flex justify-between items-start gap-3">
                            <div>
                                <span class="font-bold text-on-surface text-lg flex items-center flex-wrap gap-2">
                                    Orden #{{ $p->id }}
                                    @if ($nuevo)<span class="qz-badge-nuevo bg-primary text-on-primary text-[10px] font-bold px-2 py-0.5 rounded-full uppercase tracking-wide">Nuevo</span>@endif
                                    <span class="qz-demorado items-center gap-1 bg-error-container text-on-error-container text-[11px] font-bold px-2 py-0.5 rounded-full uppercase tracking-wide">{!! icono('alert-triangle', 'w-3.5 h-3.5') !!}Demorado</span>
                                </span>
                                <p class="text-xs text-on-surface-variant">{!! $origen($p) !!}</p>
                            </div>
                            <div class="qz-timerchip flex items-center gap-1.5 text-secondary bg-secondary-container/20 px-3 py-1 rounded-lg">
                                {!! icono('timer', 'w-4 h-4 shrink-0') !!}
                                <span class="qz-timer text-sm font-bold tabular-nums" data-elapsed="{{ $elapsed }}" data-threshold="{{ $DEMORA }}">{{ $fmtElapsed($elapsed) }}</span>
                            </div>
                        </div>
                        <ul class="flex flex-col gap-3 border-y border-outline-variant/10 py-4">
                            @foreach ($p->detalles as $d)
                                <li>
                                    <span class="font-semibold text-on-surface text-sm">{{ (int) $d->cantidad }}x {{ $d->producto->nombre }}</span>
                                    @if (!empty($d->notas))
                                        <div class="bg-error-container/20 p-2 rounded-lg flex items-start gap-2 mt-2">
                                            {!! icono('alert-circle', 'w-3.5 h-3.5 text-error shrink-0') !!}
                                            <p class="text-xs text-error font-medium">{{ $d->notas }}</p>
                                        </div>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                        <form method="post" action="{{ route('admin.cocina.estado') }}" data-ajax>
                            @csrf
                            <input type="hidden" name="id_pedido" value="{{ $p->id }}">
                            <input type="hidden" name="estado" value="en_cocina">
                            <button type="submit" class="w-full bg-primary text-on-primary font-bold py-3 rounded-full hover:opacity-90 transition-opacity flex items-center justify-center gap-2">
                                {!! icono('cooking-pot', 'w-4 h-4') !!}
                                Iniciar Preparación
                            </button>
                        </form>
                    </article>
                @empty
                    <p class="text-center text-sm text-on-surface-variant py-10">Sin pedidos pendientes.</p>
                @endforelse
            </div>
        </section>

        {{-- Columna 2: En Preparación --}}
        <section class="flex flex-col bg-surface-container-low/60 rounded-[2rem] border border-outline-variant/30 shadow-sm overflow-hidden">
            <div class="p-6 border-b border-outline-variant/20 flex justify-between items-center bg-surface-container-low">
                <h3 class="font-display text-lg text-on-surface flex items-center gap-2">
                    <span class="w-3 h-3 rounded-full bg-tertiary block animate-pulse"></span>
                    En Preparación
                </h3>
                <span class="bg-surface-variant text-on-surface-variant text-xs font-bold px-3 py-1 rounded-full">{{ count($cols['en_cocina']) }}</span>
            </div>
            <div class="p-4 flex flex-col gap-4 max-h-[calc(100vh-16rem)] overflow-y-auto custom-scrollbar">
                @forelse ($cols['en_cocina'] as $p)
                    @php $over = (int) $p->transcurrido >= $DEMORA; $elapsed = max(0, (int) $p->transcurrido); @endphp
                    <article class="qz-ticket bg-surface rounded-3xl p-5 shadow-md border-l-4 border-l-tertiary border border-outline-variant/20 flex flex-col gap-4 {{ $over ? 'qz-over' : '' }}" data-threshold="{{ $DEMORA }}">
                        <div class="flex justify-between items-start gap-3">
                            <div>
                                <span class="font-bold text-on-surface text-lg flex items-center flex-wrap gap-2">
                                    Orden #{{ $p->id }}
                                    <span class="qz-demorado items-center gap-1 bg-error-container text-on-error-container text-[11px] font-bold px-2 py-0.5 rounded-full uppercase tracking-wide">{!! icono('alert-triangle', 'w-3.5 h-3.5') !!}Demorado</span>
                                </span>
                                <p class="text-xs text-on-surface-variant">{!! $origen($p) !!}</p>
                            </div>
                            <div class="qz-timerchip flex items-center gap-1.5 text-tertiary bg-tertiary-container/20 px-3 py-1 rounded-lg">
                                {!! icono('rotate-cw', 'w-4 h-4 shrink-0') !!}
                                <span class="qz-timer text-sm font-bold tabular-nums" data-elapsed="{{ $elapsed }}" data-threshold="{{ $DEMORA }}">{{ $fmtElapsed($elapsed) }}</span>
                            </div>
                        </div>
                        <ul class="flex flex-col gap-3 border-y border-outline-variant/10 py-4">
                            @foreach ($p->detalles as $d)
                                <li>
                                    <span class="flex items-center gap-2 font-semibold text-on-surface text-sm">
                                        {!! icono('circle', 'w-4 h-4 text-outline shrink-0') !!}
                                        <span>{{ (int) $d->cantidad }}x {{ $d->producto->nombre }}</span>
                                    </span>
                                    @if (!empty($d->notas))
                                        <div class="bg-error-container/20 p-2 rounded-lg flex items-start gap-2 mt-2 ml-6">
                                            {!! icono('alert-circle', 'w-3.5 h-3.5 text-error shrink-0') !!}
                                            <p class="text-xs text-error font-medium">{{ $d->notas }}</p>
                                        </div>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                        <form method="post" action="{{ route('admin.cocina.estado') }}" data-ajax>
                            @csrf
                            <input type="hidden" name="id_pedido" value="{{ $p->id }}">
                            <input type="hidden" name="estado" value="listo">
                            <button type="submit" class="w-full bg-transparent border-2 border-tertiary text-tertiary font-bold py-3 rounded-full hover:bg-tertiary/10 transition-colors flex items-center justify-center gap-2">
                                {!! icono('check-circle-2', 'w-4 h-4') !!}
                                Marcar Listo
                            </button>
                        </form>
                    </article>
                @empty
                    <p class="text-center text-sm text-on-surface-variant py-10">Sin pedidos en preparación.</p>
                @endforelse
            </div>
        </section>

        {{-- Columna 3: Listos para Servir --}}
        <section class="flex flex-col bg-surface-container-low/60 rounded-[2rem] border border-outline-variant/30 shadow-sm overflow-hidden opacity-95">
            <div class="p-6 border-b border-outline-variant/20 flex justify-between items-center bg-surface-container-low">
                <h3 class="font-display text-lg text-on-surface flex items-center gap-2">
                    <span class="w-3 h-3 rounded-full bg-primary block"></span>
                    Listos para Servir
                </h3>
                <span class="bg-surface-variant text-on-surface-variant text-xs font-bold px-3 py-1 rounded-full">{{ count($cols['listo']) }}</span>
            </div>
            <div class="p-4 flex flex-col gap-4 max-h-[calc(100vh-16rem)] overflow-y-auto custom-scrollbar">
                @forelse ($cols['listo'] as $p)
                    <article class="bg-surface/80 backdrop-blur-sm rounded-3xl p-6 border border-primary/30 flex flex-col gap-4">
                        <div class="flex justify-between items-start">
                            <div>
                                <span class="font-bold text-on-surface text-lg">Orden #{{ $p->id }}</span>
                                <p class="text-xs text-on-surface-variant">{!! $origen($p) !!}</p>
                            </div>
                            {!! icono('check-circle-2', 'w-6 h-6 text-primary') !!}
                        </div>
                        <ul class="flex flex-col gap-2 border-t border-outline-variant/10 pt-4 opacity-80">
                            @foreach ($p->detalles as $d)
                                <li class="text-xs font-semibold text-on-surface-variant italic">{{ (int) $d->cantidad }}x {{ $d->producto->nombre }}</li>
                            @endforeach
                        </ul>
                        <form method="post" action="{{ route('admin.cocina.estado') }}" data-ajax>
                            @csrf
                            <input type="hidden" name="id_pedido" value="{{ $p->id }}">
                            <input type="hidden" name="estado" value="entregado">
                            <button type="submit" class="w-full bg-surface-variant text-on-surface-variant font-bold py-3 rounded-full flex items-center justify-center gap-2 hover:bg-outline-variant/50 transition-colors">
                                {!! icono('soup', 'w-4 h-4') !!}
                                Despachar
                            </button>
                        </form>
                    </article>
                @empty
                    <p class="text-center text-sm text-on-surface-variant py-10">Sin pedidos listos.</p>
                @endforelse
            </div>
        </section>

    </div>

    {{-- Timer JS: dentro de #admin-content para re-ejecutarse tras swaps AJAX --}}
    <script>
    (function () {
        var DEFAULT_THRESHOLD = 1200;

        function fmt(s) {
            if (s < 0) { s = 0; }
            var h = Math.floor(s / 3600);
            var m = Math.floor((s % 3600) / 60);
            var sec = s % 60;
            var pad = function (n) { return n < 10 ? '0' + n : '' + n; };
            return h > 0 ? h + ':' + pad(m) + ':' + pad(sec) : pad(m) + ':' + pad(sec);
        }

        function tick(advance) {
            var timers = document.querySelectorAll('#admin-content .qz-timer');
            for (var i = 0; i < timers.length; i++) {
                var el = timers[i];
                var s = parseInt(el.getAttribute('data-elapsed'), 10) || 0;
                if (advance) {
                    s += 1;
                    el.setAttribute('data-elapsed', s);
                }
                el.textContent = fmt(s);

                var scope = el.closest('.qz-ticket');
                if (scope) {
                    var th = parseInt(scope.getAttribute('data-threshold'), 10) || DEFAULT_THRESHOLD;
                    scope.classList.toggle('qz-over', s >= th);
                }
            }
        }

        // Evita intervalos duplicados tras cada swap AJAX.
        if (window.qzCocinaTimer) { clearInterval(window.qzCocinaTimer); }
        tick(false);
        window.qzCocinaTimer = setInterval(function () { tick(true); }, 1000);
    })();
    </script>
</div>
@endsection
