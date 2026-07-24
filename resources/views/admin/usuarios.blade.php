@extends('layouts.admin')

@section('title', 'Usuarios')

@section('content')
<div id="admin-content" class="p-10">
    @php
        $me = auth()->id();
        $rolesValidos = ['cliente', 'admin', 'cajero', 'cocina', 'mesero'];
        $rolBadge = [
            'admin'   => 'bg-secondary-container text-on-secondary-container',
            'cajero'  => 'bg-tertiary-container text-on-tertiary-container',
            'cocina'  => 'bg-primary-container text-on-primary-container',
            'mesero'  => 'bg-surface-variant text-on-surface-variant',
            'cliente' => 'bg-surface-variant text-on-surface-variant',
        ];
        $rolIcon = [
            'admin'   => 'shield-check',
            'cajero'  => 'wallet',
            'cocina'  => 'cooking-pot',
            'mesero'  => 'utensils',
            'cliente' => 'user',
        ];
    @endphp

    <div class="mb-6 pb-6 border-b border-outline-variant/30">
        <h1 class="font-display text-4xl text-on-surface tracking-tight">Usuarios</h1>
        <p class="text-on-surface-variant mt-1.5">{{ $kpis['total'] }} usuarios registrados · gestiona roles, accesos y estado.</p>
    </div>

    {{-- KPIs --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <div class="card bg-surface-container-lowest rounded-2xl border border-outline-variant/30 p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold text-on-surface-variant uppercase tracking-widest">Total</p>
                    <p class="font-display text-3xl text-on-surface mt-1">{{ $kpis['total'] }}</p>
                </div>
                <span class="inline-flex p-3 rounded-xl bg-surface-variant text-on-surface-variant">{!! icono('users','w-5 h-5') !!}</span>
            </div>
        </div>
        <div class="card bg-surface-container-lowest rounded-2xl border border-outline-variant/30 p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold text-on-surface-variant uppercase tracking-widest">Staff</p>
                    <p class="font-display text-3xl text-on-surface mt-1">{{ $kpis['staff'] }}</p>
                </div>
                <span class="inline-flex p-3 rounded-xl bg-secondary-container text-on-secondary-container">{!! icono('shield-check','w-5 h-5') !!}</span>
            </div>
        </div>
        <div class="card bg-surface-container-lowest rounded-2xl border border-outline-variant/30 p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold text-on-surface-variant uppercase tracking-widest">Clientes</p>
                    <p class="font-display text-3xl text-on-surface mt-1">{{ $kpis['clientes'] }}</p>
                </div>
                <span class="inline-flex p-3 rounded-xl bg-primary-container text-on-primary-container">{!! icono('user','w-5 h-5') !!}</span>
            </div>
        </div>
        <div class="card bg-surface-container-lowest rounded-2xl border border-outline-variant/30 p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold text-on-surface-variant uppercase tracking-widest">Inactivos</p>
                    <p class="font-display text-3xl text-on-surface mt-1">{{ $kpis['inactivos'] }}</p>
                </div>
                <span class="inline-flex p-3 rounded-xl bg-error-container text-on-error-container">{!! icono('user-x','w-5 h-5') !!}</span>
            </div>
        </div>
    </div>

    {{-- Matriz de permisos --}}
    <div class="mb-8">
        <div class="flex items-center gap-2 mb-3">
            <span class="text-on-surface-variant">{!! icono('key-round','w-4 h-4') !!}</span>
            <h2 class="font-display text-lg text-on-surface">Roles y permisos</h2>
        </div>
        <div class="grid sm:grid-cols-2 xl:grid-cols-3 gap-3">
            @foreach($perms as $rol => $desc)
                <div class="card bg-surface-container-lowest rounded-2xl border border-outline-variant/30 p-4 shadow-sm flex gap-3">
                    <span class="inline-flex shrink-0 h-9 w-9 items-center justify-center rounded-xl {{ $rolBadge[$rol] ?? 'bg-surface-variant text-on-surface-variant' }}">{!! icono($rolIcon[$rol] ?? 'user','w-4 h-4') !!}</span>
                    <div class="min-w-0">
                        <span class="px-2.5 py-0.5 text-[10px] font-bold rounded-full uppercase {{ $rolBadge[$rol] ?? 'bg-surface-variant text-on-surface-variant' }}">{{ $rol }}</span>
                        <p class="text-sm text-on-surface-variant mt-1.5 leading-snug">{{ $desc }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Filtros --}}
    <form method="get" action="{{ route('admin.usuarios') }}" class="mb-6 flex flex-wrap gap-2 items-center">
        <div class="relative flex-1 min-w-[220px] max-w-md">
            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant">{!! icono('search','w-4 h-4') !!}</span>
            <input name="q" value="{{ $buscar }}" placeholder="Buscar por nombre o correo..." class="w-full border border-outline-variant rounded-full pl-10 pr-4 py-2.5 bg-surface text-on-surface focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all">
        </div>
        <select name="rolf" onchange="this.form.submit()" class="border border-outline-variant rounded-full px-4 py-2.5 bg-surface text-on-surface focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all">
            <option value="">Todos los roles</option>
            @foreach($rolesValidos as $r)
                <option value="{{ $r }}" {{ $rolf === $r ? 'selected' : '' }}>{{ ucfirst($r) }}</option>
            @endforeach
        </select>
        <button class="inline-flex items-center gap-2 bg-primary text-on-primary font-semibold px-5 py-2.5 rounded-full shadow-md hover:shadow-lg transition-all active:scale-95">{!! icono('search','w-4 h-4') !!}Buscar</button>
        @if($buscar !== '' || $rolf !== '')
            <a href="{{ route('admin.usuarios') }}" class="inline-flex items-center gap-2 text-on-surface-variant hover:text-on-surface font-semibold px-4 py-2.5 rounded-full hover:bg-surface-variant transition-all">{!! icono('x','w-4 h-4') !!}Limpiar</a>
        @endif
    </form>

    <div class="bg-surface-container-lowest rounded-2xl border border-outline-variant/30 shadow-xl shadow-primary/5 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead><tr class="bg-surface-container-low/30 border-b border-outline-variant/30">
                    <th class="py-4 px-6 text-xs font-bold text-on-surface-variant uppercase tracking-widest">#</th>
                    <th class="py-4 px-6 text-xs font-bold text-on-surface-variant uppercase tracking-widest">Nombre</th>
                    <th class="py-4 px-6 text-xs font-bold text-on-surface-variant uppercase tracking-widest">Correo</th>
                    <th class="py-4 px-6 text-xs font-bold text-on-surface-variant uppercase tracking-widest">Teléfono</th>
                    <th class="py-4 px-6 text-xs font-bold text-on-surface-variant uppercase tracking-widest">Pedidos</th>
                    <th class="py-4 px-6 text-xs font-bold text-on-surface-variant uppercase tracking-widest">Rol</th>
                    <th class="py-4 px-6 text-xs font-bold text-on-surface-variant uppercase tracking-widest">Estado</th>
                    <th class="py-4 px-6 text-xs font-bold text-on-surface-variant uppercase tracking-widest text-right">Acciones</th>
                </tr></thead>
                <tbody class="divide-y divide-outline-variant/20">
                    @forelse($usuarios as $u)
                        @php($esYo = $u->id == $me)
                        <tr class="hover:bg-surface-container-low/40 transition-colors">
                            <td class="py-4 px-6 text-on-surface-variant">{{ $u->id }}</td>
                            <td class="py-4 px-6 font-semibold text-on-surface">{{ $u->name }}@if($esYo) <span class="text-[10px] text-primary">(tú)</span>@endif</td>
                            <td class="py-4 px-6 text-on-surface-variant">{{ $u->email }}</td>
                            <td class="py-4 px-6 text-on-surface-variant">{{ $u->telefono ?: '—' }}</td>
                            <td class="py-4 px-6 text-on-surface">{{ (int)$u->pedidos_count }}</td>
                            <td class="py-4 px-6">
                                @if($esYo)
                                    <span class="px-3 py-1 text-[10px] font-bold rounded-full uppercase {{ $rolBadge[$u->rol] ?? 'bg-surface-variant text-on-surface-variant' }}">{{ $u->rol }}</span>
                                @else
                                    <div class="flex items-center gap-2">
                                        <span class="px-3 py-1 text-[10px] font-bold rounded-full uppercase {{ $rolBadge[$u->rol] ?? 'bg-surface-variant text-on-surface-variant' }}">{{ $u->rol }}</span>
                                        <form method="post" action="{{ route('admin.usuarios.rol') }}" data-ajax class="inline">
                                            @csrf
                                            <input type="hidden" name="uid" value="{{ $u->id }}">
                                            <select name="set_rol" onchange="this.form.requestSubmit()" title="Cambiar rol" class="text-xs border border-outline-variant rounded-lg px-2 py-1 bg-surface text-on-surface focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all cursor-pointer">
                                                @foreach($rolesValidos as $r)
                                                    <option value="{{ $r }}" {{ $u->rol === $r ? 'selected' : '' }}>{{ ucfirst($r) }}</option>
                                                @endforeach
                                            </select>
                                        </form>
                                    </div>
                                @endif
                            </td>
                            <td class="py-4 px-6">
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 text-[10px] font-bold rounded-full {{ $u->activo ? 'bg-primary/10 text-primary' : 'bg-error-container text-on-error-container' }}">
                                    {!! icono($u->activo ? 'check-circle-2' : 'x-circle', 'w-3 h-3') !!}{{ $u->activo ? 'ACTIVO' : 'INACTIVO' }}
                                </span>
                            </td>
                            <td class="py-4 px-6 text-right whitespace-nowrap">
                                @if(!$esYo)
                                    <a href="{{ route('admin.usuarios.accion', ['accion' => 'activo', 'id' => $u->id]) }}" data-ajax title="Activar/Desactivar" class="inline-flex p-2 rounded-lg hover:bg-surface-variant text-on-surface-variant transition-colors">{!! icono('power','w-4 h-4') !!}</a>
                                    <a href="{{ route('admin.usuarios.accion', ['accion' => 'del', 'id' => $u->id]) }}" data-ajax data-confirm="¿Eliminar usuario?" title="Eliminar" class="inline-flex p-2 rounded-lg hover:bg-error-container text-error transition-colors">{!! icono('trash-2','w-4 h-4') !!}</a>
                                @else
                                    <span class="text-on-surface-variant text-xs">—</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="py-12 text-center text-on-surface-variant">No se encontraron usuarios con esos filtros.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
