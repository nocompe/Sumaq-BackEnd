@extends('layouts.admin')
@section('title', 'Pedidos')

@section('content')
@php
    $estados     = ['pendiente', 'en_cocina', 'listo', 'entregado', 'cancelado'];
    $tipoLabels  = ['dine-in' => 'En local', 'takeaway' => 'Para llevar', 'delivery' => 'Delivery'];
    $badge = [
        'pendiente' => 'bg-tertiary-container text-on-tertiary-container',
        'en_cocina' => 'bg-secondary-container text-on-secondary-container',
        'listo'     => 'bg-primary-container text-on-primary-container',
        'entregado' => 'bg-primary/10 text-primary',
        'cancelado' => 'bg-error-container text-on-error-container',
    ];

    $state = ['f' => $filtro, 'tipo' => $tipoF, 'desde' => $desde, 'hasta' => $hasta, 'vista' => $vista];
    $link  = fn($over = []) => route('admin.pedidos', array_filter(array_merge($state, $over), fn($v) => $v !== '' && $v !== null));

    $hayFiltros = $filtro !== '' || $tipoF !== '' || $desde !== '' || $hasta !== '';
    $openNuevo  = request()->has('nuevo') || request()->has('err');
@endphp

<style>
    .kanban-card { transition: opacity .15s ease, transform .15s ease; cursor: grab; }
    .kanban-card:active { cursor: grabbing; }
    .kanban-card.dragging { opacity: .4; transform: scale(.98); }
    .kanban-col.drop-hover { outline: 2px dashed #16a34a; outline-offset: -4px; background: rgba(22,163,74,.06); }
    @media (prefers-reduced-motion: reduce) {
        .kanban-card { transition: none; }
        .kanban-card.dragging { transform: none; }
    }
</style>

<div id="admin-content" class="p-10">
    <div class="mb-6 pb-6 border-b border-outline-variant/30 flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="font-display text-4xl text-on-surface tracking-tight">Pedidos</h1>
            <p class="text-on-surface-variant mt-1.5">{{ $pedidos->count() }} pedidos{{ $hayFiltros ? ' · filtros activos' : '' }}.</p>
        </div>
        <div class="flex items-center gap-3">
            <div class="inline-flex rounded-full border border-outline-variant bg-surface-container-lowest p-1">
                <a href="{{ $link(['vista' => 'tabla']) }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full text-sm font-semibold transition-colors {{ $vista === 'tabla' ? 'bg-primary text-on-primary shadow-md' : 'text-on-surface-variant hover:text-primary' }}">
                    {!! icono('table', 'w-4 h-4') !!} Tabla
                </a>
                <a href="{{ $link(['vista' => 'kanban']) }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full text-sm font-semibold transition-colors {{ $vista === 'kanban' ? 'bg-primary text-on-primary shadow-md' : 'text-on-surface-variant hover:text-primary' }}">
                    {!! icono('columns-3', 'w-4 h-4') !!} Kanban
                </a>
            </div>
            <button type="button" data-open-nuevo class="inline-flex items-center gap-2 bg-primary text-on-primary font-semibold px-6 py-3 rounded-full shadow-md hover:shadow-lg transition-all active:scale-95">
                {!! icono('plus', 'w-5 h-5') !!} Nuevo Pedido
            </button>
        </div>
    </div>

    @if (request('creado'))
        <div class="flex items-center gap-2 bg-primary/10 text-primary rounded-xl px-4 py-3 mb-6 text-sm font-semibold">{!! icono('check-circle', 'w-4 h-4') !!} Pedido #{{ request('creado') }} creado correctamente.</div>
    @endif
    @if (request()->has('err'))
        <div class="flex items-center gap-2 bg-error-container text-on-error-container rounded-xl px-4 py-3 mb-6 text-sm font-semibold">{!! icono('alert-circle', 'w-4 h-4') !!} Revisa el cliente y agrega al menos un producto.</div>
    @endif

    {{-- Filtro por estado --}}
    <div class="flex flex-wrap gap-2 mb-4">
        <a href="{{ $link(['f' => '']) }}" class="px-4 py-2 rounded-full text-sm font-semibold transition-colors {{ $filtro === '' ? 'bg-primary text-on-primary shadow-md' : 'bg-surface-container-lowest border border-outline-variant text-on-surface-variant hover:bg-surface-variant' }}">Todos</a>
        @foreach ($estados as $es)
            <a href="{{ $link(['f' => $es]) }}" class="px-4 py-2 rounded-full text-sm font-semibold capitalize transition-colors {{ $filtro === $es ? 'bg-primary text-on-primary shadow-md' : 'bg-surface-container-lowest border border-outline-variant text-on-surface-variant hover:bg-surface-variant' }}">{{ str_replace('_', ' ', $es) }}</a>
        @endforeach
    </div>

    {{-- Filtros por tipo y rango de fechas --}}
    <form method="get" action="{{ route('admin.pedidos') }}" class="flex flex-wrap items-end gap-3 mb-4 bg-surface-container-lowest border border-outline-variant/30 rounded-2xl px-4 py-3">
        <input type="hidden" name="f" value="{{ $filtro }}">
        <input type="hidden" name="vista" value="{{ $vista }}">
        <div>
            <label class="block text-[11px] font-bold uppercase tracking-widest text-on-surface-variant mb-1">Tipo</label>
            <select name="tipo" class="bg-surface border border-outline-variant rounded-xl px-3 py-2 text-sm focus:ring-2 focus:ring-primary/20 outline-none">
                <option value="">Todos</option>
                @foreach ($tipoLabels as $tv => $tl)
                    <option value="{{ $tv }}" {{ $tipoF === $tv ? 'selected' : '' }}>{{ $tl }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-[11px] font-bold uppercase tracking-widest text-on-surface-variant mb-1">Desde</label>
            <input type="date" name="desde" value="{{ $desde }}" class="bg-surface border border-outline-variant rounded-xl px-3 py-2 text-sm focus:ring-2 focus:ring-primary/20 outline-none">
        </div>
        <div>
            <label class="block text-[11px] font-bold uppercase tracking-widest text-on-surface-variant mb-1">Hasta</label>
            <input type="date" name="hasta" value="{{ $hasta }}" class="bg-surface border border-outline-variant rounded-xl px-3 py-2 text-sm focus:ring-2 focus:ring-primary/20 outline-none">
        </div>
        <button type="submit" class="inline-flex items-center gap-2 bg-secondary text-on-secondary font-semibold px-5 py-2 rounded-xl shadow-sm hover:shadow-md transition-all active:scale-95 text-sm">
            {!! icono('filter', 'w-4 h-4') !!} Aplicar
        </button>
        @if ($hayFiltros)
            <a href="{{ $link(['f' => '', 'tipo' => '', 'desde' => '', 'hasta' => '']) }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-sm font-semibold text-on-surface-variant border border-outline-variant hover:bg-surface-variant transition-colors">
                {!! icono('x', 'w-4 h-4') !!} Limpiar
            </a>
        @endif
    </form>

    @if ($hayFiltros)
        <div class="flex flex-wrap items-center gap-2 mb-6 text-xs">
            <span class="font-bold uppercase tracking-widest text-on-surface-variant">Activos:</span>
            @if ($filtro)<span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-primary-container text-on-primary-container font-semibold capitalize">Estado: {{ str_replace('_', ' ', $filtro) }}</span>@endif
            @if ($tipoF)<span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-secondary-container text-on-secondary-container font-semibold">{{ $tipoLabels[$tipoF] }}</span>@endif
            @if ($desde)<span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-tertiary-container text-on-tertiary-container font-semibold">Desde {{ $desde }}</span>@endif
            @if ($hasta)<span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-tertiary-container text-on-tertiary-container font-semibold">Hasta {{ $hasta }}</span>@endif
        </div>
    @endif

    @if ($vista === 'tabla')
    {{-- ===== Vista Tabla ===== --}}
    <div class="bg-surface-container-lowest rounded-2xl border border-outline-variant/30 shadow-xl shadow-primary/5 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead><tr class="bg-surface-container-low/30 border-b border-outline-variant/30">
                    <th class="py-4 px-6 text-xs font-bold text-on-surface-variant uppercase tracking-widest">Pedido</th><th class="py-4 px-6 text-xs font-bold text-on-surface-variant uppercase tracking-widest">Cliente</th><th class="py-4 px-6 text-xs font-bold text-on-surface-variant uppercase tracking-widest">Items</th>
                    <th class="py-4 px-6 text-xs font-bold text-on-surface-variant uppercase tracking-widest">Tipo</th><th class="py-4 px-6 text-xs font-bold text-on-surface-variant uppercase tracking-widest">Total</th><th class="py-4 px-6 text-xs font-bold text-on-surface-variant uppercase tracking-widest">Pago</th><th class="py-4 px-6 text-xs font-bold text-on-surface-variant uppercase tracking-widest">Estado</th>
                </tr></thead>
                <tbody class="divide-y divide-outline-variant/20">
                    @forelse ($pedidos as $p)
                        <tr class="hover:bg-surface-container-low/40 transition-colors align-top">
                            <td class="py-4 px-6">
                                <span class="font-bold text-on-surface">#{{ $p->id }}</span><br>
                                <span class="text-xs text-on-surface-variant">{{ $p->created_at?->format('d/m H:i') }}</span>
                                @if ($p->mesa)<br><span class="text-xs text-on-surface-variant">Mesa {{ $p->mesa }}</span>@endif
                            </td>
                            <td class="py-4 px-6 font-semibold text-on-surface">{{ $p->usuario->name }}</td>
                            <td class="py-4 px-6 text-xs text-on-surface-variant max-w-[220px]">
                                @foreach ($p->detalles as $d){{ $d->cantidad }}× {{ $d->producto->nombre }}<br>@endforeach
                            </td>
                            <td class="py-4 px-6 text-on-surface-variant">{{ $tipoLabels[$p->tipo] ?? $p->tipo }}</td>
                            <td class="py-4 px-6 font-bold text-primary">{{ soles($p->total) }}</td>
                            <td class="py-4 px-6"><span class="text-xs font-bold {{ ($p->pago?->estado) === 'pagado' ? 'text-primary' : 'text-secondary' }}">{{ $p->pago ? ucfirst($p->pago->estado) : '—' }}</span></td>
                            <td class="py-4 px-6">
                                <form method="post" action="{{ route('admin.pedidos.estado') }}" class="flex items-center gap-2" data-ajax>
                                    @csrf
                                    <input type="hidden" name="id_pedido" value="{{ $p->id }}">
                                    <select name="estado" onchange="this.form.requestSubmit()" class="border border-outline-variant/50 rounded-full px-3 py-1.5 text-xs font-bold capitalize cursor-pointer outline-none focus:ring-2 focus:ring-primary/20 {{ $badge[$p->estado] ?? '' }}">
                                        @foreach ($estados as $es)<option value="{{ $es }}" {{ $p->estado === $es ? 'selected' : '' }}>{{ str_replace('_', ' ', $es) }}</option>@endforeach
                                    </select>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="py-12 text-center text-on-surface-variant">No hay pedidos que coincidan con los filtros.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @else
    {{-- ===== Vista Kanban ===== --}}
    @php
        $cols    = ['pendiente' => 'Pendiente', 'en_cocina' => 'En cocina', 'listo' => 'Listo', 'entregado' => 'Entregado'];
        $grouped = collect(array_keys($cols))->mapWithKeys(fn($k) => [$k => collect()])->all();
        foreach ($pedidos as $p) {
            if (isset($grouped[$p->estado])) $grouped[$p->estado]->push($p);
        }
    @endphp
    <p class="text-xs text-on-surface-variant mb-3 flex items-center gap-1.5">{!! icono('move', 'w-3.5 h-3.5') !!} Arrastra una tarjeta a otra columna para cambiar su estado.</p>
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-4">
        @foreach ($cols as $ck => $clabel)
            <div class="kanban-col rounded-2xl bg-surface-container-low/40 border border-outline-variant/30 p-3" data-estado="{{ $ck }}">
                <div class="flex items-center justify-between px-2 py-2 mb-2">
                    <span class="text-xs font-bold uppercase tracking-widest text-on-surface-variant">{{ $clabel }}</span>
                    <span class="text-xs font-bold px-2 py-0.5 rounded-full {{ $badge[$ck] }}">{{ $grouped[$ck]->count() }}</span>
                </div>
                <div class="kanban-list space-y-3 min-h-[80px]">
                    @forelse ($grouped[$ck] as $p)
                        @php $sumStr = $p->detalles->map(fn($d) => $d->cantidad . '× ' . $d->producto->nombre)->implode(', ') ?: '—'; @endphp
                        <article draggable="true" data-id="{{ $p->id }}" data-estado="{{ $ck }}"
                                 class="kanban-card bg-surface-container-lowest rounded-xl border border-outline-variant/40 shadow-sm p-4">
                            <div class="flex items-center justify-between mb-1.5">
                                <span class="font-bold text-on-surface">#{{ $p->id }}</span>
                                <span class="font-bold text-primary text-sm">{{ soles($p->total) }}</span>
                            </div>
                            <p class="text-sm font-semibold text-on-surface truncate">{{ $p->usuario->name }}</p>
                            <p class="text-xs text-on-surface-variant mt-1 line-clamp-2">{{ $sumStr }}</p>
                            <div class="flex items-center gap-2 mt-2.5 flex-wrap">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-secondary-container text-on-secondary-container">{{ $tipoLabels[$p->tipo] ?? $p->tipo }}</span>
                                @if ($p->mesa)<span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-surface-variant text-on-surface-variant">Mesa {{ $p->mesa }}</span>@endif
                                <span class="text-[11px] text-on-surface-variant/80 ml-auto">{{ $p->created_at?->format('d/m H:i') }}</span>
                            </div>
                            {{-- Fallback sin drag / accesible: cambia el estado con un select --}}
                            <form method="post" action="{{ route('admin.pedidos.estado') }}" class="no-drag mt-3" onmousedown="event.stopPropagation()" data-ajax>
                                @csrf
                                <input type="hidden" name="id_pedido" value="{{ $p->id }}">
                                <select name="estado" onchange="this.form.requestSubmit()" class="w-full border border-outline-variant/50 rounded-lg px-2 py-1.5 text-xs font-bold capitalize cursor-pointer outline-none focus:ring-2 focus:ring-primary/20 {{ $badge[$p->estado] ?? '' }}">
                                    @foreach ($estados as $es)<option value="{{ $es }}" {{ $p->estado === $es ? 'selected' : '' }}>{{ str_replace('_', ' ', $es) }}</option>@endforeach
                                </select>
                            </form>
                        </article>
                    @empty
                        <p class="text-xs text-on-surface-variant/60 text-center py-8">Sin pedidos</p>
                    @endforelse
                </div>
            </div>
        @endforeach
    </div>
    @endif
</div>

{{-- ===== Modal Nuevo Pedido ===== --}}
<div id="nuevoModal" class="fixed inset-0 z-[70] {{ $openNuevo ? 'flex' : 'hidden' }} items-center justify-center p-4">
    <div class="absolute inset-0 bg-on-surface/40 backdrop-blur-sm" data-close-nuevo></div>
    <div class="relative bg-surface-container-lowest w-full max-w-2xl rounded-[2rem] border border-outline-variant/30 shadow-2xl p-8 max-h-[92vh] overflow-y-auto custom-scrollbar">
        <button type="button" data-close-nuevo class="absolute top-5 right-5 text-on-surface-variant hover:text-primary p-1 rounded-lg">{!! icono('x', 'w-5 h-5') !!}</button>
        <h2 class="font-display text-2xl text-on-surface mb-6 flex items-center gap-2">{!! icono('plus', 'w-6 h-6 text-primary') !!} Nuevo Pedido</h2>
        <form method="post" action="{{ route('admin.pedidos.nuevo') }}" class="space-y-5">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-widest text-on-surface-variant mb-2">Cliente</label>
                    <select name="id_usuario" required class="w-full bg-surface border border-outline-variant rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-primary/20 outline-none">
                        <option value="">— Selecciona —</option>
                        @foreach ($clientes as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-widest text-on-surface-variant mb-2">Tipo</label>
                    <select name="tipo" id="nuevoTipo" class="w-full bg-surface border border-outline-variant rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-primary/20 outline-none">
                        <option value="takeaway">Para llevar</option>
                        <option value="dine-in">En local</option>
                        <option value="delivery">Delivery</option>
                    </select>
                </div>
                <div id="nuevoMesaWrap" style="display:none">
                    <label class="block text-xs font-bold uppercase tracking-widest text-on-surface-variant mb-2">Mesa</label>
                    <input name="mesa" placeholder="Ej. 04" class="w-full bg-surface border border-outline-variant rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-primary/20 outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-widest text-on-surface-variant mb-2">Método de pago</label>
                    <select name="metodo" class="w-full bg-surface border border-outline-variant rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-primary/20 outline-none">
                        <option value="efectivo">Efectivo</option>
                        <option value="tarjeta">Tarjeta</option>
                        <option value="yape">Yape / Plin</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-widest text-on-surface-variant mb-2">Productos</label>
                <div id="lineasWrap" class="space-y-2"></div>
                <button type="button" id="addLinea" class="mt-3 inline-flex items-center gap-2 text-primary font-semibold text-sm hover:underline">{!! icono('plus', 'w-4 h-4') !!} Agregar producto</button>
            </div>

            <label class="flex items-center gap-3 bg-surface-container-low/60 rounded-xl px-4 py-3 cursor-pointer">
                <input type="checkbox" name="cobrar_ahora" value="1" checked class="w-4 h-4 accent-primary">
                <span class="text-sm font-semibold text-on-surface">Cobrar ahora <span class="text-on-surface-variant font-normal">(marca el pago como pagado y suma a Ventas Hoy)</span></span>
            </label>

            <div class="flex justify-end gap-3 pt-2 border-t border-outline-variant/30">
                <button type="button" data-close-nuevo class="px-5 py-3 rounded-full border border-outline-variant text-on-surface-variant font-semibold">Cancelar</button>
                <button type="submit" class="bg-primary text-on-primary font-bold px-8 py-3 rounded-full shadow-md hover:brightness-110 transition">Crear pedido</button>
            </div>
        </form>
    </div>
</div>

<template id="lineaTpl">
    <div class="linea flex gap-2 items-center">
        <select name="producto[]" class="flex-1 bg-surface border border-outline-variant rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary/20 outline-none">
            <option value="">— Producto —</option>
            @foreach ($prodOpts as $po)<option value="{{ $po->id }}">{{ $po->nombre }} — {{ soles($po->precio) }}</option>@endforeach
        </select>
        <input name="cantidad[]" type="number" min="1" value="1" class="w-20 bg-surface border border-outline-variant rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary/20 outline-none">
        <button type="button" class="removeLinea p-2.5 rounded-xl text-on-surface-variant hover:bg-error-container hover:text-error transition-colors">{!! icono('trash-2', 'w-4 h-4') !!}</button>
    </div>
</template>

<script>
(function () {
    var modal = document.getElementById('nuevoModal');
    if (!modal) return;
    var tipo = document.getElementById('nuevoTipo'), mesaWrap = document.getElementById('nuevoMesaWrap');
    var wrap = document.getElementById('lineasWrap'), tpl = document.getElementById('lineaTpl');
    function open(){ modal.classList.remove('hidden'); modal.classList.add('flex'); if (!wrap.children.length) addLinea(); }
    function close(){ modal.classList.add('hidden'); modal.classList.remove('flex'); }
    function addLinea(){ wrap.appendChild(tpl.content.cloneNode(true)); if (window.lucide) lucide.createIcons(); }
    function toggleMesa(){ mesaWrap.style.display = (tipo.value === 'dine-in') ? 'block' : 'none'; }
    document.querySelectorAll('[data-open-nuevo]').forEach(function(b){ b.addEventListener('click', open); });
    document.querySelectorAll('[data-close-nuevo]').forEach(function(b){ b.addEventListener('click', close); });
    document.getElementById('addLinea').addEventListener('click', addLinea);
    wrap.addEventListener('click', function(e){ var b = e.target.closest('.removeLinea'); if (b){ var l = b.closest('.linea'); if (wrap.children.length > 1) l.remove(); } });
    tipo.addEventListener('change', toggleMesa);
    document.addEventListener('keydown', function(e){ if (e.key === 'Escape') close(); });
    toggleMesa();
    @if ($openNuevo) open(); @endif
})();
</script>

<script>
// ===== Kanban drag & drop con delegación (sobrevive al refresco AJAX) =====
(function () {
    var dragId = null, dragFrom = null;
    var estadoUrl = @json(route('admin.pedidos.estado'));
    var token = document.querySelector('meta[name="csrf-token"]').content;

    document.addEventListener('dragstart', function (e) {
        var card = e.target.closest('.kanban-card');
        if (!card) return;
        if (e.target.closest('.no-drag')) { e.preventDefault(); return; }
        dragId = card.getAttribute('data-id');
        dragFrom = card.getAttribute('data-estado');
        card.classList.add('dragging');
        if (e.dataTransfer) {
            try { e.dataTransfer.setData('text/plain', dragId); e.dataTransfer.effectAllowed = 'move'; } catch (_) {}
        }
    });
    document.addEventListener('dragend', function (e) {
        var card = e.target.closest('.kanban-card');
        if (card) card.classList.remove('dragging');
        dragId = null; dragFrom = null;
        document.querySelectorAll('.drop-hover').forEach(function (c) { c.classList.remove('drop-hover'); });
    });
    document.addEventListener('dragover', function (e) {
        var col = e.target.closest('.kanban-col');
        if (!col || dragId === null) return;
        e.preventDefault();
        if (e.dataTransfer) e.dataTransfer.dropEffect = 'move';
        col.classList.add('drop-hover');
    });
    document.addEventListener('dragleave', function (e) {
        var col = e.target.closest('.kanban-col');
        if (col && !col.contains(e.relatedTarget)) col.classList.remove('drop-hover');
    });
    document.addEventListener('drop', function (e) {
        var col = e.target.closest('.kanban-col');
        if (!col || dragId === null) return;
        e.preventDefault();
        col.classList.remove('drop-hover');
        var target = col.getAttribute('data-estado');
        if (target === dragFrom) { dragId = null; return; }
        var body = new FormData();
        body.append('id_pedido', dragId);
        body.append('estado', target);
        body.append('_token', token);
        dragId = null; dragFrom = null;
        if (window.qzSwapFrom) {
            window.qzSwapFrom(fetch(estadoUrl, { method: 'post', body: body, headers: { 'X-Requested-With': 'fetch', 'X-CSRF-TOKEN': token } }));
        } else {
            location.reload();
        }
    });
})();
</script>
@endsection
