@extends('layouts.app')
@section('title','Menú')
@section('content')
<div class="pt-24 pb-12 px-8 max-w-[1440px] mx-auto w-full grid grid-cols-12 gap-8 min-h-screen">

    <!-- Categorías -->
    <aside class="col-span-12 md:col-span-2">
        <div class="sticky top-28">
            <h2 class="font-display text-2xl text-on-surface mb-8">Categorías</h2>
            <nav class="flex flex-col gap-2 max-h-[70vh] overflow-y-auto pr-1 custom-scrollbar">
                <a href="{{ route('menu') }}"
                   class="text-left w-full px-5 py-3 rounded-xl font-bold text-sm transition-all {{ $catSel===0 ? 'bg-primary text-on-primary shadow-md' : 'text-on-surface-variant hover:bg-surface-variant/50 hover:text-primary' }}">Todos</a>
                @foreach($cats as $c)
                    <a href="{{ route('menu', ['cat' => $c->id]) }}"
                       class="text-left w-full px-5 py-3 rounded-xl font-bold text-sm transition-all {{ $catSel===(int)$c->id ? 'bg-primary text-on-primary shadow-md' : 'text-on-surface-variant hover:bg-surface-variant/50 hover:text-primary' }}">
                        {{ $c->nombre }}
                    </a>
                @endforeach
            </nav>
        </div>
    </aside>

    <!-- Grid de productos -->
    <section class="col-span-12 md:col-span-7">
        <h1 class="font-display text-5xl text-primary mb-12">{{ $catNombre }} Saludables</h1>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($productos as $p)
                <article class="bg-surface-container-low rounded-3xl border border-outline-variant/30 shadow-xl shadow-primary/5 overflow-hidden flex flex-col transition-all hover:-translate-y-1 hover:shadow-2xl">
                    <div class="h-48 bg-surface-variant relative group">
                        <img src="{{ $p->imagen }}" alt="{{ $p->nombre }}" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        @if($p->tag)
                            <div class="absolute top-3 right-3 bg-surface/90 backdrop-blur-md px-3 py-1 rounded-full border border-outline-variant/50 text-[10px] font-bold text-primary uppercase tracking-widest">{{ $p->tag }}</div>
                        @endif
                    </div>
                    <div class="p-6 flex flex-col flex-grow">
                        <h3 class="font-display text-lg text-on-surface mb-2 leading-tight">{{ $p->nombre }}</h3>
                        <p class="text-xs text-on-surface-variant mb-6 line-clamp-2">{{ $p->descripcion }}</p>
                        <div class="flex items-center justify-between mt-auto">
                            <span class="font-display text-xl text-primary font-bold">{{ soles($p->precio) }}</span>
                            <form method="post" action="{{ route('carrito.add') }}">
                                @csrf
                                <input type="hidden" name="id" value="{{ $p->id }}">
                                <button class="bg-secondary-container text-on-secondary-container rounded-full w-10 h-10 flex items-center justify-center hover:bg-secondary hover:text-on-secondary transition-all shadow-sm active:scale-90" title="Agregar">
                                    {!! icono('plus', 'w-5 h-5') !!}
                                </button>
                            </form>
                        </div>
                    </div>
                </article>
            @endforeach
            @if($productos->isEmpty())<p class="text-on-surface-variant col-span-full">No hay productos en esta categoría.</p>@endif
        </div>
    </section>

    <!-- Carrito persistente -->
    <aside class="col-span-12 md:col-span-3">
        <div class="sticky top-28 bg-surface-container-low rounded-[2rem] border border-outline-variant/30 shadow-xl shadow-primary/5 overflow-hidden flex flex-col h-[calc(100vh-140px)]">
            <div class="p-6 border-b border-outline-variant/20 bg-surface-container-highest/30 flex justify-between items-center">
                <h2 class="font-display text-xl text-on-surface">Tu Pedido</h2>
                <span class="bg-primary/10 text-primary px-3 py-1 rounded-full text-xs font-bold">{{ cart_count() }} items</span>
            </div>

            <div class="flex-grow p-6 overflow-y-auto flex flex-col gap-6 custom-scrollbar">
                @foreach(cart_items() as $it)
                    <div class="flex gap-4 items-start">
                        <img src="{{ $it['imagen'] }}" alt="{{ $it['nombre'] }}" class="w-16 h-16 rounded-xl object-cover shrink-0 border border-outline-variant/20">
                        <div class="flex-grow">
                            <h4 class="font-semibold text-on-surface text-sm">{{ $it['nombre'] }}</h4>
                            <span class="text-xs text-on-surface-variant block mb-2">{{ soles($it['precio']) }}</span>
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <a href="{{ route('carrito.update', ['accion'=>'dec','id'=>$it['id']]) }}" class="w-6 h-6 rounded-full border border-outline flex items-center justify-center text-on-surface-variant hover:bg-surface-variant transition-colors">{!! icono('minus','w-3 h-3') !!}</a>
                                    <span class="font-bold text-sm w-4 text-center">{{ $it['cantidad'] }}</span>
                                    <a href="{{ route('carrito.update', ['accion'=>'inc','id'=>$it['id']]) }}" class="w-6 h-6 rounded-full border border-outline flex items-center justify-center text-on-surface-variant hover:bg-surface-variant transition-colors">{!! icono('plus','w-3 h-3') !!}</a>
                                </div>
                                <a href="{{ route('carrito.update', ['accion'=>'remove','id'=>$it['id']]) }}" class="text-outline hover:text-error transition-colors">{!! icono('trash-2','w-3.5 h-3.5') !!}</a>
                            </div>
                        </div>
                    </div>
                @endforeach
                @if(cart_count() === 0)
                    <div class="flex flex-col items-center justify-center h-full text-on-surface-variant/40 gap-4">
                        {!! icono('shopping-cart','w-12 h-12') !!}
                        <p class="font-semibold text-sm">Tu carrito está vacío</p>
                    </div>
                @endif
            </div>

            <div class="p-6 bg-surface-container-highest border-t border-outline-variant/20 mt-auto">
                <div class="flex justify-between mb-2 text-sm font-semibold text-on-surface-variant">
                    <span>Subtotal</span><span>{{ soles(cart_total()) }}</span>
                </div>
                <div class="flex justify-between mb-6">
                    <span class="font-display text-xl text-on-surface">Total</span>
                    <span class="font-display text-xl text-primary font-bold">{{ soles(cart_total()) }}</span>
                </div>
                <a href="{{ route('checkout') }}"
                   class="w-full bg-primary text-on-primary rounded-full py-4 font-bold shadow-md hover:brightness-110 transition-all flex items-center justify-center gap-2 {{ cart_count() === 0 ? 'opacity-50 pointer-events-none grayscale' : '' }}">
                    Procesar Pago {!! icono('arrow-right','w-4 h-4') !!}
                </a>
            </div>
        </div>
    </aside>
</div>
@endsection
