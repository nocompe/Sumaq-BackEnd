@extends('layouts.app')
@section('title','Pedido Confirmado')
@section('content')
@php($orden = ['pendiente'=>1,'en_cocina'=>2,'listo'=>3,'entregado'=>4])
@php($nivel = $orden[$pedido->estado] ?? 1)
@php($codigo = 'Q-' . str_pad((string)$pedido->id, 3, '0', STR_PAD_LEFT))
<div class="pt-28 pb-24 px-8 max-w-6xl mx-auto w-full min-h-[90vh] flex flex-col">
    <div class="grid grid-cols-1 md:grid-cols-12 gap-12 items-stretch">
        <!-- Canvas principal -->
        <div class="md:col-span-8 bg-surface-container-low rounded-[2.5rem] border border-outline-variant/50 p-10 md:p-16 shadow-2xl shadow-primary/5 flex flex-col items-center text-center relative overflow-hidden animate-in">
            <div class="absolute top-[-100px] right-[-100px] w-64 h-64 bg-primary/5 rounded-full blur-[100px] pointer-events-none"></div>
            <div class="absolute bottom-[-100px] left-[-100px] w-64 h-64 bg-tertiary/5 rounded-full blur-[100px] pointer-events-none"></div>

            <div class="w-24 h-24 rounded-full bg-primary/10 flex items-center justify-center mb-8 ring-8 ring-primary/5 text-primary">
                {!! icono('check-circle-2','w-14 h-14') !!}
            </div>
            <h1 class="font-display text-5xl text-on-surface mb-6 leading-tight">¡Pedido Confirmado!</h1>
            <p class="text-lg text-on-surface-variant mb-12 max-w-lg leading-relaxed">
                Tu pedido en Sumaq está siendo preparado con los ingredientes más frescos. Te avisaremos cuando esté listo.
            </p>
            <div class="bg-surface rounded-3xl border border-outline-variant/40 p-10 w-full max-w-md shadow-lg mb-12">
                <p class="text-[10px] font-bold text-on-surface-variant uppercase tracking-widest mb-2">Código de Recojo</p>
                <p class="font-display text-7xl text-primary font-bold tracking-tight">{{ $codigo }}</p>
            </div>
            <div class="flex items-center gap-4 bg-tertiary/5 px-8 py-5 rounded-full border border-tertiary/20">
                <span class="text-tertiary">{!! icono('clock','w-6 h-6') !!}</span>
                <div class="text-left">
                    <p class="text-[10px] font-bold text-on-surface-variant uppercase tracking-widest leading-none">Tiempo estimado</p>
                    <p class="font-bold text-on-surface leading-tight">15 - 20 minutos</p>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="md:col-span-4 flex flex-col gap-6">
            <div class="bg-surface-container-lowest rounded-[2rem] border border-outline-variant/30 p-8 shadow-xl shadow-primary/5 flex-1">
                <h2 class="font-display text-2xl text-on-surface mb-10">Estado del Pedido</h2>
                <div class="relative pl-2 space-y-10">
                    <div class="flex gap-6 relative">
                        <div class="w-8 h-8 rounded-full {{ $nivel>=1?'bg-primary text-on-primary':'bg-surface-container-high text-outline' }} flex items-center justify-center z-10 shadow">{!! icono('check-circle-2','w-4 h-4') !!}</div>
                        <div><p class="font-bold text-sm text-on-surface">Pagado</p><p class="text-xs text-on-surface-variant">{{ ucfirst($pedido->pago->estado ?? 'pagado') }}</p></div>
                    </div>
                    <div class="flex gap-6 relative">
                        <div class="w-8 h-8 rounded-full {{ $nivel>=2?'bg-primary text-on-primary':'bg-primary-container text-on-primary-container' }} flex items-center justify-center z-10">{!! icono('cooking-pot','w-4 h-4') !!}</div>
                        <div><p class="font-bold text-sm {{ $nivel>=2?'text-on-surface':'text-primary' }}">En cocina</p><p class="text-xs text-on-surface-variant">Preparando ahora</p></div>
                    </div>
                    <div class="flex gap-6 relative">
                        <div class="w-8 h-8 rounded-full {{ $nivel>=3?'bg-primary text-on-primary':'bg-surface-container-high text-outline' }} flex items-center justify-center z-10">{!! icono('shopping-bag','w-4 h-4') !!}</div>
                        <div><p class="font-bold text-sm {{ $nivel>=3?'text-on-surface':'text-on-surface-variant opacity-60' }}">Listo para recoger</p></div>
                    </div>
                </div>
            </div>

            <div class="bg-surface-container-lowest rounded-[2rem] border border-outline-variant/30 p-8 shadow-xl shadow-primary/5">
                <h3 class="text-[10px] font-bold text-on-surface-variant uppercase tracking-widest mb-6">Resumen</h3>
                <div class="space-y-4 mb-8">
                    @foreach($pedido->detalles as $it)
                        <div class="flex justify-between text-sm font-semibold text-on-surface">
                            <span>{{ $it->producto->nombre }}</span><span>x{{ $it->cantidad }}</span>
                        </div>
                    @endforeach
                </div>
                <div class="pt-6 border-t border-outline-variant/20 flex justify-between items-center">
                    <span class="text-sm font-bold text-on-surface-variant">Total</span>
                    <span class="font-display text-2xl font-bold text-primary">{{ soles($pedido->total) }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-12 text-center flex justify-center gap-6">
        <a href="{{ route('menu') }}" class="text-primary font-bold hover:underline inline-flex items-center gap-2">{!! icono('arrow-left','w-4 h-4') !!} Seguir pidiendo</a>
        <a href="{{ route('mis.pedidos') }}" class="text-on-surface-variant font-bold hover:text-primary inline-flex items-center gap-2">{!! icono('receipt','w-4 h-4') !!} Ver mis pedidos</a>
    </div>
</div>
@endsection
