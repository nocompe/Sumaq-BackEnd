@extends('layouts.app')
@section('title','Inicio')
@section('content')

@verbatim
<style>
@media (prefers-reduced-motion: no-preference) {
    [data-reveal]{opacity:0;transform:translateY(28px);transition:opacity .7s cubic-bezier(.22,1,.36,1),transform .7s cubic-bezier(.22,1,.36,1);}
    [data-reveal].is-visible{opacity:1;transform:none;}
    [data-reveal="zoom"]{transform:scale(.92);}
    [data-reveal="left"]{transform:translateX(-40px);}
    [data-reveal="right"]{transform:translateX(40px);}

    .qz-cta{transition:transform .16s cubic-bezier(.22,1,.36,1),box-shadow .3s ease;}
    .qz-cta:hover{transform:scale(1.05);}
    .qz-cta:active{transform:scale(.96);}

    .qz-card{transition:transform .4s cubic-bezier(.22,1,.36,1),box-shadow .4s ease;}
    .qz-card:hover{transform:translateY(-8px);}
    .qz-card:hover .qz-img{transform:scale(1.08);}
    .qz-img{transition:transform .6s cubic-bezier(.22,1,.36,1);}

    .qz-lift-lg:hover{transform:scale(1.02);}
    .qz-lift-sm{transition:transform .35s cubic-bezier(.22,1,.36,1);}
    .qz-lift-sm:hover{transform:translateY(-6px);}

    .qz-arrow{transition:transform .25s cubic-bezier(.25,1,.5,1);}
    .group:hover .qz-arrow{transform:translateX(5px);}
    .qz-icon-pop{transition:transform .4s cubic-bezier(.22,1,.36,1);}
    .group:hover .qz-icon-pop{transform:scale(1.15) rotate(-6deg);}

    .qz-orb{animation:qzFloat 8s ease-in-out infinite;}
    .qz-orb.d2{animation-duration:11s;animation-delay:-3s;}
    .qz-orb.d3{animation-duration:9s;animation-delay:-5s;}
    @keyframes qzFloat{0%,100%{transform:translateY(0) translateX(0);}50%{transform:translateY(-24px) translateX(12px);}}

    .qz-float{animation:qzFloatY 6s ease-in-out infinite;}
    @keyframes qzFloatY{0%,100%{transform:translateY(0);}50%{transform:translateY(-10px);}}

    .qz-bounce{animation:qzBounce 1.8s ease-in-out infinite;}
    @keyframes qzBounce{0%,100%{transform:translateY(0);}50%{transform:translateY(8px);}}

    .qz-marquee{animation:qzScroll 32s linear infinite;}
    @keyframes qzScroll{from{transform:translateX(0);}to{transform:translateX(-50%);}}

    .qz-star{transition:transform .3s cubic-bezier(.22,1,.36,1);}
    .group:hover .qz-star{transform:scale(1.2);}
}
.qz-marquee-mask{-webkit-mask-image:linear-gradient(90deg,transparent,#000 12%,#000 88%,transparent);mask-image:linear-gradient(90deg,transparent,#000 12%,#000 88%,transparent);}
</style>
@endverbatim

<!-- ============ HERO ============ -->
<section class="relative w-full min-h-[92vh] flex items-center justify-center overflow-hidden">
    <div class="absolute inset-0 z-0">
        <img class="w-full h-full object-cover"
             src="https://lh3.googleusercontent.com/aida-public/AB6AXuAq7vKsHOBLwJax7kwvbENJiuys8D31cIyvWNZrBqgo7RrgdF4339iZlbl3STjHpJ0LPlE8a6g_ccOZlsA0RHvvpAwmuD_1jRa48aEYzUYZMTEQ-iH-a2-K_YrxDkLhx_zws7CLH4-gvAIiMNt05cbb8Ej982kUc2fmwtIFuSEkHS-EOvz2bgudenmf0_D_ZwFYgdHvJHU_nmzU8Q5bRm8brFUYo9HI2ja6IxpuqNxMlsWmHEFle5Ex5sfErJ52S0ah7SjVbHcjHHo"
             alt="Sumaq">
        <div class="absolute inset-0 bg-primary/20 backdrop-blur-[2px]"></div>
        <div class="absolute inset-0 bg-gradient-to-b from-transparent via-primary/10 to-surface"></div>
        <!-- Orbes decorativos -->
        <div class="qz-orb absolute top-24 left-[12%] w-40 h-40 rounded-full bg-primary/20 blur-3xl"></div>
        <div class="qz-orb d2 absolute bottom-32 right-[14%] w-56 h-56 rounded-full bg-tertiary/20 blur-3xl"></div>
        <div class="qz-orb d3 absolute top-1/3 right-1/3 w-32 h-32 rounded-full bg-secondary/20 blur-3xl"></div>
    </div>

    <div class="relative z-10 container mx-auto px-8 flex flex-col items-center text-center max-w-4xl">
        <span data-reveal class="inline-flex items-center gap-2 bg-surface/80 backdrop-blur-md text-primary text-xs font-bold uppercase tracking-widest px-4 py-2 rounded-full mb-8 border border-outline-variant/30">
            {!! icono('sparkles','w-4 h-4') !!} Gastronomía andina saludable
        </span>
        <h1 data-reveal style="transition-delay:.08s" class="font-display text-5xl md:text-7xl text-on-primary mb-6 drop-shadow-lg leading-tight">
            Gastronomía que nutre,<br>tradición que sana.
        </h1>
        <p data-reveal style="transition-delay:.18s" class="font-sans text-lg md:text-xl text-on-primary/90 mb-10 max-w-2xl drop-shadow-sm">
            Descubre una experiencia culinaria premium que fusiona los superalimentos andinos con la alta cocina moderna. Diseñado para tu bienestar.
        </p>
        <div data-reveal style="transition-delay:.28s" class="flex flex-col sm:flex-row gap-4 w-full sm:w-auto">
            <a href="{{ route('menu') }}" class="qz-cta bg-primary text-on-primary font-semibold px-10 py-4 rounded-full shadow-lg shadow-primary/20 text-center inline-flex items-center justify-center gap-2 group">Ver menú <span class="qz-arrow inline-flex">{!! icono('arrow-right','w-4 h-4') !!}</span></a>
            <a href="{{ route('menu') }}" class="qz-cta bg-surface text-primary border border-primary font-semibold px-10 py-4 rounded-full text-center">Realizar pedido</a>
        </div>
    </div>

    <a href="#destacados" class="absolute bottom-8 left-1/2 -translate-x-1/2 z-10 text-on-primary/70 hover:text-on-primary">
        <span class="qz-bounce inline-flex">{!! icono('chevron-down','w-8 h-8') !!}</span>
    </a>
</section>

<!-- ============ MARQUEE SUPERALIMENTOS ============ -->
<div class="bg-primary text-on-primary py-4 overflow-hidden qz-marquee-mask">
    <div class="flex w-max qz-marquee">
        @php($foods = ['Quinua','Tarwi','Kiwicha','Maca','Aguaymanto','Camu Camu','Muña','Cañihua','Cacao','Sacha Inchi'])
        @for($r = 0; $r < 2; $r++)
            @foreach($foods as $f)
                <span class="inline-flex items-center gap-3 px-8 font-display text-xl">{!! icono('leaf','w-4 h-4 opacity-70') !!} {{ $f }}</span>
            @endforeach
        @endfor
    </div>
</div>

<!-- ============ ESTADÍSTICAS ============ -->
<section class="py-20 px-8 max-w-6xl mx-auto w-full">
    <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-center">
        @php($tarjetas = [
            ['book-open', (int)$stats['productos'], '+', 'Platos en carta'],
            ['store', 4, '', 'Locales'],
            ['receipt', (int)$stats['pedidos'], '+', 'Pedidos servidos'],
            ['users', (int)$stats['clientes'], '+', 'Clientes felices'],
        ])
        @foreach($tarjetas as $i => [$ic, $num, $suf, $lbl])
            <div data-reveal style="transition-delay:{{ $i * 0.08 }}s" class="qz-lift-sm bg-surface-container-lowest rounded-3xl border border-outline-variant/30 p-8 shadow-xl shadow-primary/5">
                <div class="text-primary flex justify-center mb-3">{!! icono($ic,'w-7 h-7') !!}</div>
                <div class="font-display text-4xl md:text-5xl text-on-surface font-bold">
                    <span class="qz-count" data-count="{{ $num }}">{{ $num }}</span>{{ $suf }}
                </div>
                <p class="text-on-surface-variant text-sm font-semibold mt-2">{{ $lbl }}</p>
            </div>
        @endforeach
    </div>
</section>

<!-- ============ PLATOS DESTACADOS (BD) ============ -->
<section id="destacados" class="py-16 px-8 max-w-7xl mx-auto w-full scroll-mt-24">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-12">
        <div data-reveal="left">
            <span class="text-primary text-xs font-bold uppercase tracking-widest">Los favoritos</span>
            <h2 class="font-display text-4xl md:text-5xl text-on-surface mt-2">Platos Destacados</h2>
        </div>
        <a data-reveal="right" href="{{ route('menu') }}" class="group inline-flex items-center gap-2 text-primary font-semibold hover:underline">Ver todo el menú <span class="qz-arrow inline-flex">{!! icono('arrow-right','w-4 h-4') !!}</span></a>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
        @foreach($destacados as $i => $p)
            <a href="{{ route('menu') }}" data-reveal style="transition-delay:{{ ($i % 3) * 0.1 }}s"
               class="qz-card group bg-surface-container-lowest rounded-3xl border border-outline-variant/30 shadow-xl shadow-primary/5 overflow-hidden flex flex-col">
                <div class="h-52 overflow-hidden relative">
                    <img src="{{ $p->imagen }}" alt="{{ $p->nombre }}" loading="lazy" class="qz-img w-full h-full object-cover">
                    @if($p->tag)<span class="absolute top-3 right-3 bg-surface/90 backdrop-blur-md px-3 py-1 rounded-full text-[10px] font-bold text-primary uppercase tracking-widest">{{ $p->tag }}</span>@endif
                    @if($i === 0)<span class="absolute top-3 left-3 bg-tertiary text-on-tertiary px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-widest flex items-center gap-1">{!! icono('flame','w-3 h-3') !!} Top ventas</span>@endif
                </div>
                <div class="p-6 flex flex-col flex-grow">
                    <span class="text-[10px] font-bold text-on-surface-variant uppercase tracking-widest mb-1">{{ $p->categoria->nombre }}</span>
                    <h3 class="font-display text-xl text-on-surface leading-tight mb-2">{{ $p->nombre }}</h3>
                    <p class="text-xs text-on-surface-variant mb-6 line-clamp-2">{{ $p->descripcion }}</p>
                    <div class="flex items-center justify-between mt-auto">
                        <span class="font-display text-2xl text-primary font-bold">{{ soles($p->precio) }}</span>
                        <span class="bg-primary/10 text-primary rounded-full w-10 h-10 flex items-center justify-center group-hover:bg-primary group-hover:text-on-primary transition-colors">{!! icono('plus','w-5 h-5') !!}</span>
                    </div>
                </div>
            </a>
        @endforeach
    </div>
</section>

<!-- ============ CÓMO FUNCIONA ============ -->
<section class="py-24 px-8 bg-surface-container-low/50">
    <div class="max-w-6xl mx-auto w-full">
        <div class="text-center mb-16">
            <h2 data-reveal class="font-display text-4xl md:text-5xl text-primary mb-4">¿Cómo funciona?</h2>
            <p data-reveal style="transition-delay:.1s" class="text-on-surface-variant max-w-2xl mx-auto">Pedir tu comida saludable nunca fue tan simple.</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 relative">
            @php($pasos = [
                ['utensils-crossed','Explora el menú','Descubre platos andinos con su información nutricional completa.'],
                ['shopping-cart','Haz tu pedido','Arma tu carrito y elige cómo pagar en segundos.'],
                ['bike','Recíbelo','Delivery a tu puerta o recójelo en el local más cercano.'],
            ])
            @foreach($pasos as $i => [$ic,$t,$d])
                <div data-reveal style="transition-delay:{{ $i * 0.12 }}s" class="qz-lift-sm group text-center bg-surface-container-lowest rounded-3xl border border-outline-variant/30 p-10 shadow-xl shadow-primary/5 relative">
                    <div class="absolute -top-5 left-1/2 -translate-x-1/2 w-10 h-10 rounded-full bg-primary text-on-primary font-display font-bold flex items-center justify-center shadow-lg">{{ $i + 1 }}</div>
                    <div class="bg-primary/10 text-primary w-20 h-20 rounded-2xl flex items-center justify-center mx-auto mb-6 mt-3"><span class="qz-icon-pop inline-flex">{!! icono($ic,'w-9 h-9') !!}</span></div>
                    <h3 class="font-display text-xl text-on-surface mb-2">{{ $t }}</h3>
                    <p class="text-on-surface-variant text-sm leading-relaxed">{{ $d }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- ============ FILOSOFÍA (BENTO) ============ -->
<section class="py-24 px-8 max-w-7xl mx-auto w-full">
    <div class="text-center mb-16">
        <h2 data-reveal class="font-display text-4xl md:text-5xl text-primary mb-4">Filosofía Sumaq</h2>
        <p data-reveal style="transition-delay:.1s" class="text-on-surface-variant max-w-2xl mx-auto">Nuestro compromiso con la calidad, la sostenibilidad y tu salud.</p>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 auto-rows-[300px]">
        <div data-reveal="zoom" class="qz-lift-sm qz-lift-lg group md:col-span-2 md:row-span-2 bg-surface-container-low rounded-3xl border border-outline-variant/30 p-10 shadow-xl shadow-primary/5 flex flex-col relative overflow-hidden" style="transition:transform .4s cubic-bezier(.22,1,.36,1),opacity .7s cubic-bezier(.22,1,.36,1);">
            <div class="absolute inset-0 z-0">
                <img class="w-full h-full object-cover opacity-20 group-hover:opacity-30 transition-opacity duration-500"
                     src="https://lh3.googleusercontent.com/aida-public/AB6AXuDt7ynPFVH908UrSHxW8j7dpy9VZJqpoYpldLGR4xzYXbv7Rq5oi_82qsKrzIMDvPzjM49j8Bu8BrBaoEkoE-7sSC5c_BCrUhrt60_QfPgfczFDNdcKB8Gw9VeBnU_I6XRCuz5hO5x_DuvIUTZJ6VDRyN-bHkAlPQE7e_o59Eaa_gItXzANqaZkHNsKAxPGfURqrwxGN03cguHnZRmVTeeUYNx4RQcGcWl5XgoTV46sH1BxX35tKfaqJYG-RQKw78VJ5oMVUVAjHqY" alt="Superfoods">
            </div>
            <div class="relative z-10 flex flex-col h-full justify-end">
                <div class="bg-surface/80 backdrop-blur-md p-4 rounded-2xl border border-outline-variant/20 inline-block self-start mb-auto text-primary"><span class="qz-icon-pop inline-flex">{!! icono('leaf','w-8 h-8') !!}</span></div>
                <h3 class="font-display text-3xl text-primary mt-6 mb-2">Ingredientes de Origen</h3>
                <p class="text-on-surface-variant max-w-md">Seleccionamos rigurosamente cada insumo, priorizando productores locales y prácticas agrícolas sostenibles en los Andes.</p>
            </div>
        </div>
        <div data-reveal style="transition-delay:.1s" class="qz-lift-sm group bg-surface-container-lowest rounded-3xl border border-outline-variant/30 p-8 shadow-xl shadow-primary/5 flex flex-col">
            <div class="bg-secondary/10 p-3 rounded-full w-14 h-14 flex items-center justify-center mb-6 text-secondary"><span class="qz-icon-pop inline-flex">{!! icono('heart-pulse','w-6 h-6') !!}</span></div>
            <h3 class="font-display text-xl text-on-surface mb-2">Nutrición Balanceada</h3>
            <p class="text-on-surface-variant text-sm">Menús diseñados por expertos para optimizar tu bienestar diario.</p>
        </div>
        <div data-reveal style="transition-delay:.2s" class="qz-lift-sm group bg-surface-container-lowest rounded-3xl border border-outline-variant/30 p-8 shadow-xl shadow-primary/5 flex flex-col">
            <div class="bg-tertiary/10 p-3 rounded-full w-14 h-14 flex items-center justify-center mb-6 text-tertiary"><span class="qz-icon-pop inline-flex">{!! icono('truck','w-6 h-6') !!}</span></div>
            <h3 class="font-display text-xl text-on-surface mb-2">Logística Eficiente</h3>
            <p class="text-on-surface-variant text-sm">Entrega rápida y segura conservando la temperatura y calidad.</p>
        </div>
        <div data-reveal style="transition-delay:.3s" class="qz-lift-sm group bg-primary text-on-primary rounded-3xl p-8 shadow-lg flex flex-col justify-center overflow-hidden relative">
            <div class="absolute -right-8 -bottom-8 opacity-20 rotate-12"><span class="qz-float inline-flex">{!! icono('sprout','w-40 h-40') !!}</span></div>
            <div class="relative z-10">
                <div class="mb-4">{!! icono('leaf','w-8 h-8') !!}</div>
                <h3 class="font-display text-2xl mb-2">100% Sostenible</h3>
                <p class="text-on-primary/80 text-sm">Empaques compostables y cero desperdicio en toda nuestra operación.</p>
            </div>
        </div>
    </div>
</section>

<!-- ============ TESTIMONIOS ============ -->
<section class="py-24 px-8 bg-surface-container-low/50">
    <div class="max-w-6xl mx-auto w-full">
        <div class="text-center mb-16">
            <h2 data-reveal class="font-display text-4xl md:text-5xl text-primary mb-4">Lo que dicen de nosotros</h2>
            <p data-reveal style="transition-delay:.1s" class="text-on-surface-variant max-w-2xl mx-auto">Miles de comensales ya viven la experiencia Sumaq.</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @php($reviews = [
                ['Valeria Quispe','Miraflores','Los sabores andinos con presentación de restaurante fino. El ceviche de hongos es una locura.'],
                ['Diego Mamani','Cusco','Pido casi todos los días. Comida saludable, rica y que llega rapidísimo. 100% recomendado.'],
                ['Camila Rojas','San Isidro','Por fin un lugar donde comer sano no es aburrido. La quinua nunca supo tan bien.'],
            ])
            @foreach($reviews as $i => [$nom,$loc,$txt])
                <div data-reveal style="transition-delay:{{ $i * 0.1 }}s" class="group bg-surface-container-lowest rounded-3xl border border-outline-variant/30 p-8 shadow-xl shadow-primary/5 flex flex-col">
                    <div class="flex gap-1 text-tertiary mb-4">
                        @for($s = 0; $s < 5; $s++)<span class="qz-star inline-flex" style="transition-delay:{{ $s * 0.03 }}s">{!! icono('star','w-4 h-4 fill-current') !!}</span>@endfor
                    </div>
                    <p class="text-on-surface leading-relaxed mb-6 flex-grow">"{{ $txt }}"</p>
                    <div class="flex items-center gap-3">
                        <div class="w-11 h-11 rounded-full bg-primary/10 text-primary flex items-center justify-center font-bold">{{ mb_substr($nom,0,1) }}</div>
                        <div>
                            <p class="font-semibold text-on-surface text-sm">{{ $nom }}</p>
                            <p class="text-xs text-on-surface-variant">{{ $loc }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- ============ CTA FINAL ============ -->
<section class="py-24 px-8 max-w-6xl mx-auto w-full">
    <div data-reveal="zoom" class="relative overflow-hidden bg-primary text-on-primary rounded-[3rem] p-12 md:p-20 text-center shadow-2xl">
        <div class="qz-orb absolute -top-10 -left-10 w-48 h-48 rounded-full bg-on-primary/10 blur-3xl"></div>
        <div class="qz-orb d2 absolute -bottom-12 -right-8 w-56 h-56 rounded-full bg-tertiary/20 blur-3xl"></div>
        <div class="relative z-10">
            <h2 class="font-display text-4xl md:text-6xl mb-4 leading-tight">Tu próxima comida<br>saludable te espera</h2>
            <p class="text-on-primary/85 text-lg mb-10 max-w-xl mx-auto">Únete a Sumaq y transforma la forma en que comes, sin renunciar al sabor.</p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('menu') }}" class="qz-cta bg-surface text-primary font-semibold px-10 py-4 rounded-full shadow-lg inline-flex items-center justify-center gap-2 group">Ordenar ahora <span class="qz-arrow inline-flex">{!! icono('arrow-right','w-4 h-4') !!}</span></a>
                <a href="{{ route('historia') }}" class="qz-cta bg-transparent border border-on-primary/40 text-on-primary font-semibold px-10 py-4 rounded-full">Conoce nuestra historia</a>
            </div>
        </div>
    </div>
</section>

@verbatim
<script>
(function () {
    var reduce = window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches;
    var reveals = document.querySelectorAll('[data-reveal]');
    if (!window.IntersectionObserver || reduce) {
        reveals.forEach(function (el){ el.classList.add('is-visible'); });
    } else {
        var io = new IntersectionObserver(function (entries){
            entries.forEach(function (en){ if (en.isIntersecting){ en.target.classList.add('is-visible'); io.unobserve(en.target); } });
        }, { threshold: 0.12, rootMargin: '0px 0px -6% 0px' });
        reveals.forEach(function (el){ io.observe(el); });
    }

    // Contador animado
    var counters = document.querySelectorAll('.qz-count');
    function runCount(el){
        var target = parseInt(el.getAttribute('data-count'), 10) || 0;
        if (reduce){ el.textContent = target; return; }
        var start = null, dur = 1400;
        function step(ts){
            if (!start) start = ts;
            var p = Math.min((ts - start) / dur, 1);
            var eased = 1 - Math.pow(1 - p, 3); // ease-out cubic
            el.textContent = Math.round(target * eased);
            if (p < 1) requestAnimationFrame(step);
        }
        requestAnimationFrame(step);
    }
    if (window.IntersectionObserver){
        var co = new IntersectionObserver(function (entries){
            entries.forEach(function (en){ if (en.isIntersecting){ runCount(en.target); co.unobserve(en.target); } });
        }, { threshold: 0.5 });
        counters.forEach(function (el){ co.observe(el); });
    } else {
        counters.forEach(runCount);
    }
})();
</script>
@endverbatim
@endsection
