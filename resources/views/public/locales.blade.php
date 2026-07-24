@extends('layouts.app')
@section('title','Locales')
@section('content')
@php($locales = [
    ['Sumaq Miraflores', 'Av. La Paz 1045, Miraflores, Lima', '(01) 445-8820', 'Lun a Dom · 8:00 – 22:00', true],
    ['Sumaq San Isidro', 'Calle Los Libertadores 320, San Isidro, Lima', '(01) 421-7799', 'Lun a Sáb · 9:00 – 21:00', false],
    ['Sumaq Barranco', 'Jr. Unión 210, Barranco, Lima', '(01) 247-3311', 'Mar a Dom · 10:00 – 23:00', false],
    ['Sumaq Cusco', 'Calle Plateros 148, Centro Histórico, Cusco', '(084) 246-100', 'Lun a Dom · 7:30 – 22:30', true],
])
<section class="pt-28 pb-14 px-8 max-w-5xl mx-auto w-full text-center">
    <span class="inline-block bg-tertiary/10 text-tertiary text-xs font-bold uppercase tracking-widest px-4 py-1.5 rounded-full mb-6">Nuestros Locales</span>
    <h1 class="font-display text-5xl md:text-6xl text-on-surface mb-6 leading-tight">Te esperamos<br>cerca de ti</h1>
    <p class="text-lg text-on-surface-variant max-w-2xl mx-auto leading-relaxed">
        Cuatro casas Sumaq donde la cocina andina saludable cobra vida. Ven a visitarnos o pide delivery desde nuestro menú.
    </p>
</section>

<section class="pb-24 px-8 max-w-6xl mx-auto w-full">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @foreach($locales as [$nombre, $dir, $tel, $horario, $flagship])
            <div class="bg-surface-container-lowest rounded-3xl border border-outline-variant/30 p-8 shadow-xl shadow-primary/5 flex flex-col">
                <div class="flex items-start justify-between mb-6">
                    <div class="bg-primary/10 text-primary w-12 h-12 rounded-2xl flex items-center justify-center">{!! icono('map-pin','w-6 h-6') !!}</div>
                    @if($flagship)<span class="bg-tertiary/15 text-tertiary text-[10px] font-bold uppercase tracking-widest px-3 py-1 rounded-full">Local Principal</span>@endif
                </div>
                <h3 class="font-display text-2xl text-on-surface mb-4">{{ $nombre }}</h3>
                <ul class="space-y-3 text-sm text-on-surface-variant mb-6">
                    <li class="flex items-center gap-3">{!! icono('map-pin','w-4 h-4 text-primary shrink-0') !!} {{ $dir }}</li>
                    <li class="flex items-center gap-3">{!! icono('phone','w-4 h-4 text-primary shrink-0') !!} {{ $tel }}</li>
                    <li class="flex items-center gap-3">{!! icono('clock','w-4 h-4 text-primary shrink-0') !!} {{ $horario }}</li>
                </ul>
                <div class="mt-auto h-32 rounded-2xl bg-surface-variant/60 border border-outline-variant/30 flex items-center justify-center text-on-surface-variant/50 gap-2">
                    {!! icono('map','w-5 h-5') !!} <span class="text-xs font-semibold">Mapa referencial</span>
                </div>
            </div>
        @endforeach
    </div>
</section>

<section class="pb-24 px-8 max-w-4xl mx-auto w-full">
    <div class="bg-primary text-on-primary rounded-[2.5rem] p-12 text-center shadow-xl">
        <h2 class="font-display text-3xl mb-3">¿Prefieres quedarte en casa?</h2>
        <p class="text-on-primary/80 mb-8 max-w-xl mx-auto">Pide delivery desde cualquiera de nuestros locales y recibe Sumaq en tu puerta.</p>
        <a href="{{ route('menu') }}" class="inline-flex items-center gap-2 bg-surface text-primary font-semibold px-8 py-4 rounded-full hover:scale-105 transition-transform">
            Pedir ahora {!! icono('arrow-right','w-4 h-4') !!}
        </a>
    </div>
</section>
@endsection
