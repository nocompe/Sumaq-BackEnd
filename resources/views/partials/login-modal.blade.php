@php
    $openLogin = in_array(request('login'), ['1', 'error'], true);
    $openReg   = in_array(request('reg'), ['1', 'error'], true);
    $openModal = $openLogin || $openReg;
    $showReg   = $openReg;
    $loginError = request('login') === 'error';
    $regMsg = request('reg') === 'error' ? (request('reg_msg') ?: 'No se pudo completar el registro.') : '';
    $redir = request('redirect', request()->fullUrl());
@endphp
<div id="loginModal" class="fixed inset-0 z-[60] {{ $openModal ? 'flex' : 'hidden' }} items-center justify-center p-4">
    <div class="absolute inset-0 bg-on-surface/40 backdrop-blur-sm" data-close-login></div>
    <div class="relative bg-surface-container-lowest w-full max-w-md rounded-[2rem] border border-outline-variant/30 shadow-2xl p-8 sm:p-10 animate-in max-h-[92vh] overflow-y-auto custom-scrollbar">
        <button type="button" data-close-login class="absolute top-5 right-5 text-on-surface-variant hover:text-primary p-1 rounded-lg">{!! icono('x','w-5 h-5') !!}</button>
        <div class="text-center mb-6"><div class="font-display text-3xl font-bold text-primary">Sumaq <span class="text-secondary">Salud</span></div></div>

        <div id="view-login" class="{{ $showReg ? 'hidden' : '' }}">
            <h2 class="font-display text-2xl text-on-surface text-center mb-6">Inicia sesión para pedir</h2>
            @if($loginError)<div class="bg-error-container text-on-error-container text-sm rounded-xl px-4 py-3 mb-5">Credenciales incorrectas. Inténtalo de nuevo.</div>@endif
            <form method="post" action="{{ route('login.post') }}" class="space-y-4">
                @csrf
                <input type="hidden" name="redirect" value="{{ $redir }}">
                <div><label class="block text-xs font-bold uppercase tracking-widest text-on-surface-variant mb-2">Correo</label>
                    <input name="email" type="email" required placeholder="tucorreo@correo.pe" class="w-full bg-surface border border-outline-variant rounded-xl px-4 py-3 focus:ring-2 focus:ring-primary/20 outline-none"></div>
                <div><label class="block text-xs font-bold uppercase tracking-widest text-on-surface-variant mb-2">Contraseña</label>
                    <input name="password" type="password" required placeholder="••••••••" class="w-full bg-surface border border-outline-variant rounded-xl px-4 py-3 focus:ring-2 focus:ring-primary/20 outline-none"></div>
                <button class="w-full bg-primary text-on-primary font-bold py-3 rounded-full hover:brightness-110">Ingresar</button>
            </form>
            <p class="text-sm text-center text-on-surface-variant mt-6">¿No tienes cuenta? <button type="button" data-show-register class="text-primary font-bold hover:underline">Regístrate</button></p>
            <div class="bg-surface-variant/40 rounded-2xl p-3 mt-5 text-xs text-on-surface-variant text-center">Demo — admin@sumaq.pe · cliente@sumaq.pe · <b>sumaq2026</b></div>
        </div>

        <div id="view-register" class="{{ $showReg ? '' : 'hidden' }}">
            <h2 class="font-display text-2xl text-on-surface text-center mb-6">Crea tu cuenta</h2>
            @if($regMsg)<div class="bg-error-container text-on-error-container text-sm rounded-xl px-4 py-3 mb-5">{{ $regMsg }}</div>@endif
            <form method="post" action="{{ route('registro.post') }}" class="space-y-3">
                @csrf
                <input type="hidden" name="redirect" value="{{ $redir }}">
                <input name="nombre" required placeholder="Nombre completo" class="w-full bg-surface border border-outline-variant rounded-xl px-4 py-3 focus:ring-2 focus:ring-primary/20 outline-none">
                <input name="email" type="email" required placeholder="Correo" class="w-full bg-surface border border-outline-variant rounded-xl px-4 py-3 focus:ring-2 focus:ring-primary/20 outline-none">
                <div class="grid grid-cols-2 gap-3">
                    <input name="telefono" placeholder="Teléfono" class="w-full bg-surface border border-outline-variant rounded-xl px-4 py-3 focus:ring-2 focus:ring-primary/20 outline-none">
                    <input name="direccion" placeholder="Dirección" class="w-full bg-surface border border-outline-variant rounded-xl px-4 py-3 focus:ring-2 focus:ring-primary/20 outline-none">
                </div>
                <input name="password" type="password" required placeholder="Contraseña (mín. 6)" class="w-full bg-surface border border-outline-variant rounded-xl px-4 py-3 focus:ring-2 focus:ring-primary/20 outline-none">
                <input name="password2" type="password" required placeholder="Repetir contraseña" class="w-full bg-surface border border-outline-variant rounded-xl px-4 py-3 focus:ring-2 focus:ring-primary/20 outline-none">
                <button class="w-full bg-primary text-on-primary font-bold py-3 rounded-full hover:brightness-110">Registrarme</button>
            </form>
            <p class="text-sm text-center text-on-surface-variant mt-6">¿Ya tienes cuenta? <button type="button" data-show-login class="text-primary font-bold hover:underline">Inicia sesión</button></p>
        </div>
    </div>
</div>
<script>
(function(){var m=document.getElementById('loginModal');if(!m)return;
var vl=document.getElementById('view-login'),vr=document.getElementById('view-register');
function op(){m.classList.remove('hidden');m.classList.add('flex');}function cl(){m.classList.add('hidden');m.classList.remove('flex');}
function sr(){vl.classList.add('hidden');vr.classList.remove('hidden');}function sl(){vr.classList.add('hidden');vl.classList.remove('hidden');}
document.querySelectorAll('[data-open-login]').forEach(b=>b.addEventListener('click',op));
document.querySelectorAll('[data-close-login]').forEach(b=>b.addEventListener('click',cl));
document.querySelectorAll('[data-show-register]').forEach(b=>b.addEventListener('click',sr));
document.querySelectorAll('[data-show-login]').forEach(b=>b.addEventListener('click',sl));
document.addEventListener('keydown',e=>{if(e.key==='Escape')cl();});})();
</script>
