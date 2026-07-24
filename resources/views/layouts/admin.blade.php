<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Panel') · Admin Sumaq</title>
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
        } } }
    </script>
    <style type="text/tailwindcss">
        @layer components {
            .glass-card { @apply bg-surface-container-lowest/80 backdrop-blur-xl border border-outline-variant/20 shadow-xl shadow-primary/5; }
            .card { @apply bg-surface-container-lowest rounded-2xl border border-outline-variant/30 shadow-xl shadow-primary/5 p-6; }
        }
    </style>
    <style>
        body{background:#f8fafc;color:#0f172a}
        ::-webkit-scrollbar{width:8px;height:8px}::-webkit-scrollbar-thumb{background:#cbd5e1;border-radius:4px}
        .custom-scrollbar::-webkit-scrollbar{width:6px}
    </style>
    <script src="https://unpkg.com/lucide@latest" defer></script>
    <script>document.addEventListener('DOMContentLoaded',()=>window.lucide&&lucide.createIcons());</script>
    @stack('head')
</head>
<body class="min-h-screen font-sans bg-background text-on-surface">
@php
    $u = auth()->user();
    $rolLabel = ['admin'=>'Administrador','cajero'=>'Cajero','cocina'=>'Cocina','mesero'=>'Mesero'][$u->rol] ?? 'Staff';
    $nav = [
        ['index','Dashboard','admin.index','layout-dashboard'],
        ['pedidos','Pedidos','admin.pedidos','receipt'],
        ['cocina','Cocina','admin.cocina','cooking-pot'],
        ['caja','Caja','admin.caja','wallet'],
        ['reportes','Reportes','admin.reportes','bar-chart-3'],
        ['productos','Productos','admin.productos','box'],
        ['usuarios','Usuarios','admin.usuarios','users'],
    ];
@endphp
<aside class="fixed left-0 top-0 h-full w-64 z-40 bg-surface-container-low/95 backdrop-blur-2xl border-r border-outline-variant/20 shadow-xl shadow-primary/5 flex flex-col p-4">
    <div class="mb-8 px-2 mt-4">
        <h1 class="font-display text-2xl font-bold text-primary tracking-tight">Sumaq Admin</h1>
        <p class="text-xs font-medium text-on-surface-variant">Gestión Premium</p>
    </div>
    <nav class="flex-1 flex flex-col gap-1 overflow-y-auto pr-1 custom-scrollbar">
        @foreach($nav as [$key,$label,$rname,$ic])
            @continue(!$u->puedeAcceder($key))
            @php($active = request()->routeIs($rname))
            <a href="{{ route($rname) }}" class="group relative flex items-center gap-3.5 pl-5 pr-4 py-3 rounded-xl text-sm font-semibold transition-all duration-200 {{ $active ? 'bg-primary text-on-primary shadow-md' : 'text-on-surface-variant hover:bg-primary/5 hover:text-primary hover:translate-x-0.5' }}">
                <span class="absolute left-1 top-2.5 bottom-2.5 w-1 rounded-full bg-primary transition-transform duration-200 origin-center {{ $active ? 'hidden' : 'scale-y-0 group-hover:scale-y-100' }}"></span>
                {!! icono($ic,'w-5 h-5 shrink-0') !!}<span>{{ $label }}</span>
            </a>
        @endforeach
    </nav>
    <div class="mt-4 pt-4 border-t border-outline-variant/40">
        <div class="bg-surface rounded-2xl border border-outline-variant/30 p-3 shadow-sm">
            <div class="flex items-center gap-3 mb-3">
                <img src="https://ui-avatars.com/api/?name={{ urlencode($u->name) }}&background=16a34a&color=ffffff&bold=true&size=96" class="w-11 h-11 rounded-full border-2 border-primary/30 shrink-0" alt="">
                <div class="min-w-0"><p class="text-sm font-semibold text-on-surface truncate">{{ $u->name }}</p><p class="text-[11px] font-bold text-primary uppercase tracking-wide">{{ $rolLabel }}</p></div>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('menu') }}" class="flex-1 flex items-center justify-center gap-1.5 text-xs font-semibold text-on-surface-variant bg-surface-variant/50 hover:bg-surface-variant rounded-lg py-2">{!! icono('external-link','w-3.5 h-3.5') !!} Sitio</a>
                <form method="post" action="{{ route('logout') }}" class="flex-1">@csrf<button class="w-full flex items-center justify-center gap-1.5 text-xs font-semibold text-on-surface-variant bg-surface-variant/50 hover:bg-error-container hover:text-error rounded-lg py-2">{!! icono('log-out','w-3.5 h-3.5') !!} Salir</button></form>
            </div>
        </div>
    </div>
</aside>
<main class="ml-64 min-h-screen bg-background/50">
    @yield('content')
</main>

<script>
/* AJAX sin recarga: data-ajax en enlaces (GET) y formularios (POST) dentro de #admin-content */
(function () {
    var token = document.querySelector('meta[name="csrf-token"]').content;
    function main(){ return document.getElementById('admin-content'); }
    function reexec(c){ c.querySelectorAll('script').forEach(function(o){var s=document.createElement('script');if(o.src)s.src=o.src;else s.textContent=o.textContent;o.parentNode.replaceChild(s,o);}); }
    function swap(html){ var d=new DOMParser().parseFromString(html,'text/html'); var f=d.getElementById('admin-content'); var m=main(); if(!f||!m){location.reload();return;} m.innerHTML=f.innerHTML; reexec(m); if(window.lucide)lucide.createIcons(); }
    window.qzSwapFrom=function(p){ p.then(function(r){return r.text();}).then(swap).catch(function(){location.reload();}); };
    document.addEventListener('click',function(e){ var a=e.target.closest('a[data-ajax]'); if(!a||!main()||!main().contains(a))return; e.preventDefault(); if(a.dataset.confirm&&!confirm(a.dataset.confirm))return; window.qzSwapFrom(fetch(a.href,{headers:{'X-Requested-With':'fetch'}})); });
    document.addEventListener('submit',function(e){ var f=e.target.closest('form[data-ajax]'); if(!f||!main()||!main().contains(f))return; e.preventDefault(); var fd=new FormData(f); window.qzSwapFrom(fetch(f.getAttribute('action')||location.href,{method:'post',body:fd,headers:{'X-Requested-With':'fetch','X-CSRF-TOKEN':token}})); });
})();
</script>
@stack('scripts')
</body>
</html>
