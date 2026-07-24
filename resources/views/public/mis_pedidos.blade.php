@extends('layouts.app')
@section('title','Mis Pedidos')
@section('content')
@php($estadoBadge = [
    'pendiente' => ['Pendiente', 'bg-tertiary-container text-on-tertiary-container', 'clock'],
    'en_cocina' => ['En cocina', 'bg-secondary-container text-on-secondary-container', 'cooking-pot'],
    'listo'     => ['Listo', 'bg-primary-container text-on-primary-container', 'shopping-bag'],
    'entregado' => ['Entregado', 'bg-primary text-on-primary', 'check-circle'],
    'cancelado' => ['Cancelado', 'bg-error-container text-on-error-container', 'x'],
])
<div class="pt-28 pb-16 px-8 max-w-7xl mx-auto w-full">

    @if(request('ok'))
        <div class="bg-primary/10 border border-primary/20 text-primary rounded-2xl px-6 py-4 mb-8 flex items-center gap-3">
            {!! icono('check-circle','w-6 h-6 shrink-0') !!}
            <div><b>¡Pedido #{{ request('ok') }} confirmado!</b> Lo estamos preparando con los ingredientes más frescos.</div>
        </div>
    @endif

    <div class="mb-10 flex items-center gap-3">
        {!! icono('receipt','w-8 h-8 text-primary') !!}
        <h1 class="font-display text-4xl text-on-surface leading-tight">Mis Pedidos</h1>
    </div>

    @if($pedidos->isEmpty())
        <div class="card rounded-[2rem] p-16 text-center flex flex-col items-center">
            {!! icono('receipt','w-14 h-14 mb-5 text-on-surface-variant/40') !!}
            <p class="font-display text-2xl text-on-surface mb-2">Aún no tienes pedidos</p>
            <p class="text-on-surface-variant mb-8">Cuando hagas tu primer pedido aparecerá aquí.</p>
            <a href="{{ route('menu') }}" class="bg-primary text-on-primary font-bold px-8 py-4 rounded-full flex items-center justify-center gap-2 shadow-md hover:brightness-110 transition-all">
                Explorar el menú {!! icono('arrow-right','w-4 h-4') !!}
            </a>
        </div>
    @else
    <div class="space-y-5">
        @foreach($pedidos as $p)
            @php([$lbl,$cls,$ico] = $estadoBadge[$p->estado] ?? ['—','bg-surface-variant text-on-surface-variant','clock'])
            <div class="card rounded-[2rem]">
                <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
                    <div class="flex items-baseline gap-3">
                        <span class="font-display text-xl text-on-surface">Pedido #{{ $p->id }}</span>
                        <span class="text-sm text-on-surface-variant flex items-center gap-1.5">{!! icono('clock','w-3.5 h-3.5') !!} {{ $p->created_at->format('d/m/Y H:i') }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="px-3 py-1 rounded-full text-xs font-bold inline-flex items-center gap-1.5 {{ $cls }}">{!! icono($ico,'w-3.5 h-3.5') !!} {{ $lbl }}</span>
                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-surface-variant text-on-surface-variant capitalize">{{ $p->tipo }}</span>
                    </div>
                </div>
                <ul class="text-sm text-on-surface-variant space-y-2 mb-5 border-y border-outline-variant/40 py-4">
                    @foreach($p->detalles as $d)
                        <li class="flex justify-between">
                            <span><span class="font-semibold text-on-surface">{{ $d->cantidad }}×</span> {{ $d->producto->nombre }}</span>
                            <span class="font-medium">{{ soles($d->precio_unitario * $d->cantidad) }}</span>
                        </li>
                    @endforeach
                </ul>
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <span class="text-xs text-on-surface-variant flex items-center gap-2">
                        {!! icono('credit-card','w-4 h-4') !!} {{ ucfirst($p->pago->metodo ?? '—') }} ·
                        Pago: <b class="{{ ($p->pago->estado ?? '')==='pagado'?'text-primary':'text-tertiary' }}">{{ ucfirst($p->pago->estado ?? 'pendiente') }}</b>
                        @if($p->pago && $p->pago->referencia)· {{ $p->pago->referencia }}@endif
                    </span>
                    <span class="font-display text-xl font-bold text-primary">Total: {{ soles($p->total) }}</span>
                </div>
            </div>
        @endforeach
    </div>
    @endif

</div>
@endsection
