<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Inicio') · Sumaq</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Geist:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = { theme: { extend: {
            fontFamily: { display: ['Geist','system-ui','sans-serif'], sans: ['Inter','system-ui','sans-serif'] },
            colors: {
                primary:'#16a34a','on-primary':'#ffffff','primary-container':'#86efac','on-primary-container':'#1b4d2a','primary-fixed':'#86efac','primary-fixed-dim':'#5ac74b',
                secondary:'#0ea5e9','on-secondary':'#ffffff','secondary-container':'#e0f2fe','on-secondary-container':'#0c4a6e',
                tertiary:'#f59e0b','on-tertiary':'#ffffff','tertiary-container':'#fef3c7','on-tertiary-container':'#78350f',
                surface:'#f8fafc','on-surface':'#0f172a','on-surface-variant':'#475569','surface-variant':'#e2e8f0',
                'surface-container':'#f1f5f9','surface-container-low':'#ffffff','surface-container-lowest':'#f8fafc','surface-container-high':'#f1f5f9','surface-container-highest':'#e2e8f0',
                outline:'#cbd5e1','outline-variant':'#e2e8f0',background:'#f8fafc','on-background':'#0f172a',
                error:'#dc2626','on-error':'#ffffff','error-container':'#fee2e2','on-error-container':'#7f1d1d',success:'#22c55e',warning:'#eab308',info:'#06b6d4',
            },
            animation:{ 'in':'fadeIn .5s ease-in' }, keyframes:{ fadeIn:{ '0%':{opacity:'0'}, '100%':{opacity:'1'} } },
        } } }
    </script>
    <style type="text/tailwindcss">
        @layer components {
            .glass-card { @apply bg-surface-container-lowest/80 backdrop-blur-xl border border-outline-variant/20 shadow-xl shadow-primary/5; }
            .card { @apply bg-surface-container-lowest rounded-2xl border border-outline-variant/30 shadow-xl shadow-primary/5 p-6; }
        }
    </style>
    <style>
        html{scroll-behavior:smooth;background:#f8fafc}body{background:#f8fafc;color:#0f172a}
        ::-webkit-scrollbar{width:8px;height:8px}::-webkit-scrollbar-thumb{background:#cbd5e1;border-radius:4px}
        .custom-scrollbar::-webkit-scrollbar{width:6px}
    </style>
    <script src="https://unpkg.com/lucide@latest" defer></script>
    <script>document.addEventListener('DOMContentLoaded',()=>window.lucide&&lucide.createIcons());</script>
    @stack('head')
</head>
<body class="min-h-screen font-sans bg-surface text-on-surface">
@php($u = auth()->user())
<header class="fixed top-0 w-full z-50 bg-surface/80 backdrop-blur-lg border-b border-outline-variant/30 shadow-sm">
    <div class="flex justify-between items-center px-6 py-3 max-w-7xl mx-auto">
        <div class="flex items-center gap-8">
            <a href="{{ route('home') }}" class="font-display text-2xl font-bold text-primary">Sumaq <span class="text-secondary">Salud</span></a>
            <nav class="hidden md:flex gap-6">
                <a href="{{ route('menu') }}" class="text-sm font-semibold text-on-surface-variant hover:text-primary px-2 py-1">Menú</a>
                <a href="{{ route('salud') }}" class="text-sm font-semibold text-on-surface-variant hover:text-primary px-2 py-1">Salud</a>
                <a href="{{ route('historia') }}" class="text-sm font-semibold text-on-surface-variant hover:text-primary px-2 py-1">Historia</a>
                <a href="{{ route('locales') }}" class="text-sm font-semibold text-on-surface-variant hover:text-primary px-2 py-1">Locales</a>
                @auth<a href="{{ route('mis.pedidos') }}" class="text-sm font-semibold text-on-surface-variant hover:text-primary px-2 py-1">Mis Pedidos</a>@endauth
                @if($u && $u->esStaff())<a href="{{ route('admin.index') }}" class="text-sm font-semibold text-on-surface-variant hover:text-primary px-2 py-1">Panel</a>@endif
            </nav>
        </div>
        <div class="flex items-center gap-4">
            <a href="{{ route('menu') }}" class="hidden md:flex bg-primary text-on-primary text-sm font-semibold px-6 py-2 rounded-full hover:scale-95 transition-transform">Pedir Ahora</a>
            <a href="{{ route('carrito') }}" class="relative p-2 text-on-surface-variant hover:text-primary rounded-lg">
                {!! icono('shopping-cart','w-5 h-5') !!}
                @if(cart_count() > 0)<span class="absolute -top-0.5 -right-0.5 bg-secondary text-white text-[10px] font-bold rounded-full w-4 h-4 flex items-center justify-center">{{ cart_count() }}</span>@endif
            </a>
            @auth
                <div class="relative" id="profileWrap">
                    <button type="button" id="profileBtn" class="flex items-center gap-2 pl-1 pr-2 py-1 rounded-full hover:bg-surface-variant/50">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode($u->name) }}&background=16a34a&color=ffffff&bold=true&size=80" class="w-9 h-9 rounded-full border-2 border-primary/30" alt="">
                        <span class="hidden sm:inline text-sm font-semibold text-on-surface-variant">{{ explode(' ', $u->name)[0] }}</span>
                        {!! icono('chevron-down','w-4 h-4 text-on-surface-variant') !!}
                    </button>
                    <div id="profileMenu" class="hidden absolute right-0 mt-2 w-56 bg-surface-container-lowest rounded-2xl border border-outline-variant/30 shadow-2xl p-2 z-50">
                        <div class="px-3 py-2 border-b border-outline-variant/30 mb-1">
                            <p class="text-sm font-semibold text-on-surface truncate">{{ $u->name }}</p>
                            <p class="text-xs text-on-surface-variant truncate">{{ $u->email }}</p>
                        </div>
                        <a href="{{ route('mis.pedidos') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold text-on-surface-variant hover:bg-surface-variant/50 hover:text-primary">{!! icono('receipt','w-4 h-4') !!} Mis pedidos</a>
                        @if($u->esStaff())<a href="{{ route('admin.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold text-on-surface-variant hover:bg-surface-variant/50 hover:text-primary">{!! icono('layout-dashboard','w-4 h-4') !!} Panel</a>@endif
                        <form method="post" action="{{ route('logout') }}">@csrf<button class="w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold text-secondary hover:bg-secondary/5">{!! icono('log-out','w-4 h-4') !!} Cerrar sesión</button></form>
                    </div>
                </div>
            @else
                <button type="button" data-open-login class="flex items-center gap-2 bg-primary/10 text-primary text-sm font-semibold pl-3 pr-4 py-2 rounded-full hover:bg-primary hover:text-on-primary transition-colors">{!! icono('user','w-4 h-4') !!} <span class="hidden sm:inline">Ingresar</span></button>
            @endauth
        </div>
    </div>
</header>

@guest
    @include('partials.login-modal')
@else
    <script>
    (function(){var b=document.getElementById('profileBtn'),m=document.getElementById('profileMenu'),w=document.getElementById('profileWrap');if(!b||!m)return;
    b.addEventListener('click',function(e){e.stopPropagation();m.classList.toggle('hidden');});
    document.addEventListener('click',function(e){if(!w.contains(e.target))m.classList.add('hidden');});})();
    </script>
@endguest

<main class="w-full min-h-screen">
    @yield('content')
</main>

<footer class="bg-surface-container-highest w-full py-12 border-t border-outline-variant/50">
    <div class="flex flex-col md:flex-row justify-between items-center px-8 max-w-7xl mx-auto gap-8">
        <div class="font-display text-2xl font-bold text-primary">Sumaq</div>
        <p class="text-on-surface-variant text-sm">© {{ date('Y') }} Sumaq. Nutriendo el espíritu, honrando la tierra.</p>
        <nav class="flex gap-6 text-sm font-semibold">
            <a href="#" class="text-on-surface-variant hover:text-secondary">Sostenibilidad</a>
            <a href="#" class="text-on-surface-variant hover:text-secondary">Términos</a>
            <a href="#" class="text-on-surface-variant hover:text-secondary">Contacto</a>
        </nav>
    </div>
</footer>
@stack('scripts')
</body>
</html>
