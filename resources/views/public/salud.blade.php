@extends('layouts.app')
@section('title','Salud')
@section('content')
@php($pilares = [
    ['heart-pulse', 'Nutrición Balanceada', 'Cada menú es diseñado por nutricionistas para equilibrar proteínas, carbohidratos complejos y grasas saludables.'],
    ['flame', 'Energía Real', 'Superalimentos como la maca, la quinua y la kiwicha aportan energía sostenida sin picos de azúcar.'],
    ['shield', 'Sistema Inmune', 'Antioxidantes del aguaymanto, la muña y el camu camu refuerzan tus defensas naturalmente.'],
    ['sprout', 'Digestión Ligera', 'Preparaciones bajas en grasas y ricas en fibra que cuidan tu bienestar diario.'],
])
@php($superfoods = [
    ['Quinua', 'Proteína completa con los 9 aminoácidos esenciales.'],
    ['Tarwi', 'Legumbre andina con más proteína que la soya.'],
    ['Kiwicha', 'Rica en calcio, hierro y magnesio.'],
    ['Maca', 'Adaptógeno que mejora energía y concentración.'],
    ['Aguaymanto', 'Explosión de vitamina C y antioxidantes.'],
    ['Camu Camu', 'La fuente natural más alta de vitamina C.'],
])
<section class="pt-28 pb-16 px-8 max-w-5xl mx-auto w-full text-center">
    <span class="inline-block bg-secondary/10 text-secondary text-xs font-bold uppercase tracking-widest px-4 py-1.5 rounded-full mb-6">Salud & Bienestar</span>
    <h1 class="font-display text-5xl md:text-6xl text-on-surface mb-6 leading-tight">Comer bien es<br>cuidarte de raíz</h1>
    <p class="text-lg text-on-surface-variant max-w-2xl mx-auto leading-relaxed">
        En Sumaq creemos que la mejor medicina está en la tierra. Combinamos la sabiduría nutricional de los Andes con la ciencia moderna para que cada bocado te haga sentir mejor.
    </p>
</section>

<section class="pb-20 px-8 max-w-7xl mx-auto w-full">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        @foreach($pilares as [$ic, $t, $d])
            <div class="bg-surface-container-lowest rounded-3xl border border-outline-variant/30 p-8 shadow-xl shadow-primary/5">
                <div class="bg-primary/10 text-primary w-14 h-14 rounded-2xl flex items-center justify-center mb-6">{!! icono($ic, 'w-7 h-7') !!}</div>
                <h3 class="font-display text-lg text-on-surface mb-2">{{ $t }}</h3>
                <p class="text-on-surface-variant text-sm leading-relaxed">{{ $d }}</p>
            </div>
        @endforeach
    </div>
</section>

<section class="pb-24 px-8 max-w-6xl mx-auto w-full">
    <div class="text-center mb-14">
        <h2 class="font-display text-4xl text-primary mb-3">Nuestros Superalimentos</h2>
        <p class="text-on-surface-variant max-w-2xl mx-auto">Ingredientes ancestrales con un perfil nutricional extraordinario.</p>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
        @foreach($superfoods as $i => [$nombre, $desc])
            <div class="flex items-start gap-4 bg-surface-container-low rounded-2xl border border-outline-variant/30 p-6">
                <div class="shrink-0 w-11 h-11 rounded-full bg-tertiary/15 text-tertiary flex items-center justify-center font-display font-bold">{{ $i + 1 }}</div>
                <div>
                    <h3 class="font-semibold text-on-surface mb-1">{{ $nombre }}</h3>
                    <p class="text-on-surface-variant text-sm leading-relaxed">{{ $desc }}</p>
                </div>
            </div>
        @endforeach
    </div>
</section>

<section class="pb-24 px-8 max-w-4xl mx-auto w-full">
    <div class="bg-secondary/5 border border-secondary/20 rounded-[2.5rem] p-12 text-center">
        <div class="text-secondary flex justify-center mb-4">{!! icono('leaf','w-10 h-10') !!}</div>
        <h2 class="font-display text-3xl text-on-surface mb-3">Menús pensados para tu bienestar</h2>
        <p class="text-on-surface-variant mb-8 max-w-xl mx-auto">Cada plato indica sus calorías y macronutrientes. Come informado, come Sumaq.</p>
        <a href="{{ route('menu') }}" class="inline-flex items-center gap-2 bg-primary text-on-primary font-semibold px-8 py-4 rounded-full hover:scale-105 transition-transform">
            Explorar el menú {!! icono('arrow-right','w-4 h-4') !!}
        </a>
    </div>
</section>
@endsection
