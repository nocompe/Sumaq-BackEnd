@extends('layouts.app')
@section('title','Carrito')
@section('content')
@php($items = cart_items())
<div class="pt-28 pb-16 px-8 max-w-7xl mx-auto w-full">

    <a href="{{ route('menu') }}" class="inline-flex items-center gap-2 text-on-surface-variant hover:text-primary font-bold text-sm mb-6 transition-colors">
        {!! icono('arrow-left','w-4 h-4') !!} Volver al Menú
    </a>

    <div class="mb-10 flex items-center gap-3">
        {!! icono('shopping-cart','w-8 h-8 text-primary') !!}
        <h1 class="font-display text-4xl text-on-surface leading-tight">Tu Pedido</h1>
        @if($items)
            <span class="ml-1 bg-primary/10 text-primary px-3 py-1 rounded-full text-xs font-bold">{{ cart_count() }} items</span>
        @endif
    </div>

    @if(!$items)
        <div class="card rounded-[2rem] p-16 text-center flex flex-col items-center">
            {!! icono('shopping-cart','w-14 h-14 mb-5 text-on-surface-variant/40') !!}
            <p class="font-display text-2xl text-on-surface mb-2">Tu carrito está vacío</p>
            <p class="text-on-surface-variant mb-8">Agrega platos saludables desde nuestro menú.</p>
            <a href="{{ route('menu') }}" class="bg-primary text-on-primary font-bold px-8 py-4 rounded-full flex items-center justify-center gap-2 shadow-md hover:brightness-110 transition-all">
                Ver el menú {!! icono('arrow-right','w-4 h-4') !!}
            </a>
        </div>
    @else
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
        <div class="lg:col-span-2 space-y-4">
            @foreach($items as $it)
                <div class="bg-surface-container-low rounded-2xl border border-outline-variant/30 shadow-xl shadow-primary/5 p-4 flex items-center gap-4">
                    <img src="{{ $it['imagen'] }}" class="w-20 h-20 rounded-xl object-cover shrink-0 border border-outline-variant/20" alt="{{ $it['nombre'] }}">
                    <div class="flex-grow min-w-0">
                        <h3 class="font-semibold text-on-surface truncate">{{ $it['nombre'] }}</h3>
                        <span class="text-sm text-on-surface-variant">{{ soles($it['precio']) }} c/u</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <a href="{{ route('carrito.update',['accion'=>'dec','id'=>$it['id']]) }}" class="w-8 h-8 rounded-full border border-outline flex items-center justify-center text-on-surface-variant hover:bg-surface-variant transition-colors">{!! icono('minus','w-4 h-4') !!}</a>
                        <span class="font-bold text-on-surface w-5 text-center">{{ $it['cantidad'] }}</span>
                        <a href="{{ route('carrito.update',['accion'=>'inc','id'=>$it['id']]) }}" class="w-8 h-8 rounded-full border border-outline flex items-center justify-center text-on-surface-variant hover:bg-surface-variant transition-colors">{!! icono('plus','w-4 h-4') !!}</a>
                    </div>
                    <div class="w-24 text-right font-display font-bold text-primary">{{ soles($it['precio'] * $it['cantidad']) }}</div>
                    <a href="{{ route('carrito.update',['accion'=>'remove','id'=>$it['id']]) }}" class="text-outline hover:text-error p-2 transition-colors" title="Quitar">{!! icono('trash-2','w-4 h-4') !!}</a>
                </div>
            @endforeach
            <a href="{{ route('carrito.clear') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-on-surface-variant hover:text-error mt-2 transition-colors">{!! icono('x','w-4 h-4') !!} Vaciar carrito</a>
        </div>

        <div class="lg:col-span-1">
            <div class="bg-surface-container-low rounded-[2rem] border border-outline-variant/30 shadow-xl shadow-primary/5 overflow-hidden sticky top-28">
                <div class="p-6 border-b border-outline-variant/20 bg-surface-container-highest/40">
                    <h3 class="font-display text-2xl text-on-surface">Resumen</h3>
                </div>
                <div class="p-8">
                    <div class="flex justify-between mb-2 text-sm font-semibold text-on-surface-variant">
                        <span>Subtotal</span>
                        <span>{{ soles(cart_total()) }}</span>
                    </div>
                    <div class="flex justify-between mb-8 items-center">
                        <span class="font-display text-xl text-on-surface">Total</span>
                        <span class="font-display text-2xl text-primary font-bold">{{ soles(cart_total()) }}</span>
                    </div>
                    <a href="{{ route('checkout') }}" class="w-full bg-primary text-on-primary rounded-full py-4 font-bold shadow-md hover:brightness-110 transition-all flex items-center justify-center gap-2">
                        Procesar Pago {!! icono('arrow-right','w-5 h-5') !!}
                    </a>
                </div>
            </div>
        </div>
    </div>
    @endif

</div>
@endsection
