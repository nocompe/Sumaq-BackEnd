@extends('layouts.app')
@section('title','Checkout')
@section('content')
@php($items = cart_items())
@php($u = auth()->user())
@php($envio = 8.00)
<div class="pt-28 pb-24 px-8 max-w-7xl mx-auto w-full animate-in">
    <div class="mb-12">
        <a href="{{ route('carrito') }}" class="inline-flex items-center gap-2 text-on-surface-variant hover:text-primary font-bold text-sm mb-6">{!! icono('arrow-left','w-4 h-4') !!} Volver al Resumen</a>
        <h1 class="font-display text-4xl text-on-surface leading-tight">Completar Pedido</h1>
        <p class="text-on-surface-variant mt-1 text-lg">Finaliza tu compra de forma segura.</p>
    </div>

    @if(session('error'))
        <div class="bg-error-container text-on-error-container text-sm rounded-xl px-4 py-3 mb-6">{{ session('error') }}</div>
    @endif

    <form method="post" action="{{ route('checkout.store') }}" class="grid grid-cols-1 lg:grid-cols-12 gap-12">
        @csrf
        <!-- Formularios -->
        <div class="lg:col-span-8 flex flex-col gap-8">
            <section class="bg-surface-container-lowest rounded-[2rem] border border-outline-variant/30 shadow-xl shadow-primary/5 p-10">
                <h2 class="font-display text-2xl text-on-surface flex items-center gap-3 mb-10">{!! icono('user','w-6 h-6 text-primary') !!} Datos de Entrega</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="flex flex-col gap-2">
                        <label class="text-xs font-bold text-on-surface-variant uppercase tracking-widest">Nombre Completo</label>
                        <input value="{{ $u->name }}" readonly class="bg-surface border border-outline-variant rounded-xl px-4 py-3 text-on-surface-variant">
                    </div>
                    <div class="flex flex-col gap-2">
                        <label class="text-xs font-bold text-on-surface-variant uppercase tracking-widest">Tipo de Pedido</label>
                        <select name="tipo" id="tipo" onchange="toggleFields()" class="bg-surface border border-outline-variant rounded-xl px-4 py-3 focus:ring-2 focus:ring-primary/20 outline-none">
                            <option value="takeaway">Para llevar</option>
                            <option value="delivery">Delivery</option>
                            <option value="dine-in">En local</option>
                        </select>
                    </div>
                    <div class="flex flex-col gap-2 md:col-span-2" id="dirWrap">
                        <label class="text-xs font-bold text-on-surface-variant uppercase tracking-widest">Dirección de Entrega</label>
                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-outline">{!! icono('map-pin','w-[18px] h-[18px]') !!}</span>
                            <input name="direccion" value="{{ $u->direccion ?? '' }}" placeholder="Calle, Avenida, Número, Distrito" class="w-full bg-surface border border-outline-variant rounded-xl px-12 py-3 focus:ring-2 focus:ring-primary/20 outline-none">
                        </div>
                    </div>
                    <div class="flex flex-col gap-2" id="mesaWrap" style="display:none">
                        <label class="text-xs font-bold text-on-surface-variant uppercase tracking-widest">N° de Mesa</label>
                        <input name="mesa" placeholder="Ej. 04" class="bg-surface border border-outline-variant rounded-xl px-4 py-3 focus:ring-2 focus:ring-primary/20 outline-none">
                    </div>
                </div>
            </section>

            <section class="bg-surface-container-lowest rounded-[2rem] border border-outline-variant/30 shadow-xl shadow-primary/5 p-10">
                <h2 class="font-display text-2xl text-on-surface flex items-center gap-3 mb-10">{!! icono('credit-card','w-6 h-6 text-primary') !!} Método de Pago</h2>
                <div class="flex flex-col gap-4">
                    <label class="cursor-pointer">
                        <input type="radio" name="metodo" value="tarjeta" class="peer sr-only" checked>
                        <div class="p-6 rounded-2xl border-2 border-outline-variant/30 peer-checked:border-primary peer-checked:bg-primary/5 transition-all">
                            <div class="flex justify-between items-center">
                                <span class="font-bold text-on-surface">Tarjeta de Crédito / Débito</span>
                                {!! icono('credit-card','w-5 h-5 text-primary') !!}
                            </div>
                        </div>
                    </label>
                    <label class="cursor-pointer">
                        <input type="radio" name="metodo" value="yape" class="peer sr-only">
                        <div class="p-6 rounded-2xl border-2 border-outline-variant/30 peer-checked:border-primary peer-checked:bg-primary/5 transition-all flex justify-between items-center">
                            <span class="font-bold text-on-surface">Yape / Plin</span>
                            {!! icono('smartphone','w-5 h-5 text-primary') !!}
                        </div>
                    </label>
                    <label class="cursor-pointer">
                        <input type="radio" name="metodo" value="efectivo" class="peer sr-only">
                        <div class="p-6 rounded-2xl border-2 border-outline-variant/30 peer-checked:border-primary peer-checked:bg-primary/5 transition-all flex justify-between items-center">
                            <span class="font-bold text-on-surface">Efectivo</span>
                            {!! icono('banknote','w-5 h-5 text-primary') !!}
                        </div>
                    </label>
                </div>
            </section>
        </div>

        <!-- Resumen -->
        <div class="lg:col-span-4">
            <div class="bg-surface-container-low rounded-[2rem] border border-outline-variant/30 shadow-xl shadow-primary/5 p-8 sticky top-28">
                <h3 class="font-display text-2xl text-on-surface mb-8">Resumen</h3>
                <div class="space-y-4 mb-8 max-h-64 overflow-y-auto custom-scrollbar">
                    @foreach($items as $it)
                        <div class="flex gap-4">
                            <img src="{{ $it['imagen'] }}" class="w-14 h-14 rounded-xl object-cover border border-outline-variant/20" alt="{{ $it['nombre'] }}">
                            <div class="flex-grow">
                                <div class="flex justify-between font-bold text-sm text-on-surface">
                                    <span>{{ $it['nombre'] }}</span>
                                    <span>{{ soles($it['precio'] * $it['cantidad']) }}</span>
                                </div>
                                <span class="text-xs text-on-surface-variant font-semibold">Cant: {{ $it['cantidad'] }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="space-y-3 mb-8 border-t border-outline-variant/30 pt-6">
                    <div class="flex justify-between text-sm font-semibold text-on-surface-variant"><span>Subtotal</span><span>{{ soles(cart_total()) }}</span></div>
                    <div class="flex justify-between text-sm font-semibold text-on-surface-variant"><span>Envío</span><span>{{ soles($envio) }}</span></div>
                    <div class="flex justify-between items-center pt-2">
                        <span class="font-display text-2xl font-bold text-on-surface">Total</span>
                        <span class="font-display text-2xl font-bold text-primary">{{ soles(cart_total() + $envio) }}</span>
                    </div>
                </div>
                <button class="w-full bg-primary text-on-primary font-bold py-4 rounded-full flex items-center justify-center gap-2 shadow-lg shadow-primary/20 hover:brightness-110 transition-all">
                    {!! icono('lock','w-4 h-4') !!} Confirmar Pago
                </button>
                <div class="mt-6 flex items-center justify-center gap-2 text-[10px] font-bold text-on-surface-variant uppercase tracking-widest">
                    {!! icono('shield-check','w-3.5 h-3.5 text-primary') !!} Pago 100% seguro y encriptado
                </div>
            </div>
        </div>
    </form>
</div>

<script>
function toggleFields(){
    var t=document.getElementById('tipo').value;
    document.getElementById('dirWrap').style.display=(t==='delivery')?'flex':'none';
    document.getElementById('mesaWrap').style.display=(t==='dine-in')?'flex':'none';
}
toggleFields();
</script>
@endsection
