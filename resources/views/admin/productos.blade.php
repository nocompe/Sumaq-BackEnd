@extends('layouts.admin')

@section('title', 'Productos')

@section('content')
<div id="admin-content" class="p-10">
    <div class="mb-8 pb-6 border-b border-outline-variant/30">
        <h1 class="font-display text-4xl text-on-surface tracking-tight">Productos</h1>
        <p class="text-on-surface-variant mt-1.5">{{ $productos->total() }} platillos en el catálogo.</p>
    </div>

    @if(session('msg'))
        <div class="flex items-center gap-2 bg-primary/10 text-primary rounded-xl px-4 py-3 mb-6 text-sm font-semibold">{!! icono('check-circle','w-4 h-4') !!}{{ session('msg') }}</div>
    @endif

    {{-- KPI strip --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <div class="card flex items-center gap-4 !p-5">
            <div class="p-3 bg-secondary/10 text-secondary rounded-xl shrink-0">{!! icono('box','w-6 h-6') !!}</div>
            <div>
                <p class="font-display text-3xl text-on-surface leading-none">{{ $kpis['total'] }}</p>
                <p class="text-xs font-semibold text-on-surface-variant mt-1.5 uppercase tracking-wide">Productos</p>
            </div>
        </div>
        <div class="card flex items-center gap-4 !p-5">
            <div class="p-3 bg-primary/10 text-primary rounded-xl shrink-0">{!! icono('check-circle','w-6 h-6') !!}</div>
            <div>
                <p class="font-display text-3xl text-on-surface leading-none">{{ $kpis['disp'] }}</p>
                <p class="text-xs font-semibold text-on-surface-variant mt-1.5 uppercase tracking-wide">Disponibles</p>
            </div>
        </div>
        <div class="card flex items-center gap-4 !p-5">
            <div class="p-3 bg-tertiary/10 text-tertiary rounded-xl shrink-0">{!! icono('trending-down','w-6 h-6') !!}</div>
            <div>
                <p class="font-display text-3xl text-on-surface leading-none">{{ $kpis['bajo'] }}</p>
                <p class="text-xs font-semibold text-on-surface-variant mt-1.5 uppercase tracking-wide">Stock bajo</p>
            </div>
        </div>
        <div class="card flex items-center gap-4 !p-5">
            <div class="p-3 bg-error-container text-on-error-container rounded-xl shrink-0">{!! icono('alert-triangle','w-6 h-6') !!}</div>
            <div>
                <p class="font-display text-3xl text-on-surface leading-none">{{ $kpis['agot'] }}</p>
                <p class="text-xs font-semibold text-on-surface-variant mt-1.5 uppercase tracking-wide">Agotados</p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
        {{-- Formulario crear/editar --}}
        <div class="xl:col-span-1">
            <form method="post" action="{{ route('admin.productos.store') }}" class="card sticky top-8 space-y-4">
                @csrf
                <div class="flex items-center gap-3 mb-1">
                    <div class="p-2 bg-primary/10 rounded-xl text-primary">{!! icono($edit ? 'pencil' : 'plus','w-5 h-5') !!}</div>
                    <h3 class="font-display text-xl text-on-surface">{{ $edit ? 'Editar producto' : 'Nuevo producto' }}</h3>
                </div>
                <input type="hidden" name="id_producto" value="{{ $edit?->id }}">
                <input name="nombre" placeholder="Nombre" value="{{ $edit?->nombre }}" class="w-full border border-outline-variant rounded-xl px-4 py-2.5 bg-surface text-on-surface focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all">
                <select name="categoria_id" class="w-full border border-outline-variant rounded-xl px-4 py-2.5 bg-surface text-on-surface focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all">
                    <option value="">— Categoría —</option>
                    @foreach($categorias as $c)
                        <option value="{{ $c->id }}" {{ $edit && $edit->categoria_id == $c->id ? 'selected' : '' }}>{{ $c->nombre }}</option>
                    @endforeach
                </select>
                <textarea name="descripcion" placeholder="Descripción" rows="2" class="w-full border border-outline-variant rounded-xl px-4 py-2.5 bg-surface text-on-surface focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all">{{ $edit?->descripcion }}</textarea>
                <div class="grid grid-cols-2 gap-3">
                    <input name="precio" type="number" step="0.01" placeholder="Precio" value="{{ $edit?->precio }}" class="w-full border border-outline-variant rounded-xl px-4 py-2.5 bg-surface text-on-surface focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all">
                    <input name="tag" placeholder="Tag (ej. Vegano)" value="{{ $edit?->tag }}" class="w-full border border-outline-variant rounded-xl px-4 py-2.5 bg-surface text-on-surface focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all">
                </div>
                <input name="imagen" placeholder="URL de imagen (opcional)" value="{{ $edit?->imagen }}" class="w-full border border-outline-variant rounded-xl px-4 py-2.5 bg-surface text-on-surface text-xs focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all">
                <div>
                    <label class="flex items-center gap-1.5 text-xs font-semibold text-on-surface-variant mb-1.5 uppercase tracking-wide">{!! icono('layers','w-3.5 h-3.5') !!} Stock</label>
                    <input name="stock" type="number" min="0" step="1" placeholder="0" value="{{ $edit?->stock ?? 0 }}" class="w-full border border-outline-variant rounded-xl px-4 py-2.5 bg-surface text-on-surface focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all">
                </div>
                <label class="flex items-center gap-2 text-sm text-on-surface-variant"><input type="checkbox" name="disponible" class="accent-primary w-4 h-4" {{ (!$edit || $edit->disponible) ? 'checked' : '' }}> Disponible</label>
                <div class="flex gap-2 pt-1">
                    <button class="flex-1 inline-flex items-center justify-center gap-2 bg-primary text-on-primary font-semibold py-2.5 rounded-full shadow-md hover:shadow-lg transition-all active:scale-95">{!! icono($edit ? 'save' : 'plus','w-4 h-4') !!}{{ $edit ? 'Guardar' : 'Crear' }}</button>
                    @if($edit)
                        <a href="{{ route('admin.productos') }}" class="px-4 py-2.5 border border-outline-variant rounded-full text-sm font-semibold text-on-surface-variant hover:bg-surface-variant transition-colors">Cancelar</a>
                    @endif
                </div>
            </form>
        </div>

        {{-- Tabla --}}
        <div class="xl:col-span-2">
            <form method="get" action="{{ route('admin.productos') }}" class="mb-4 flex flex-wrap gap-2">
                <div class="relative flex-1 min-w-[180px]">
                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant">{!! icono('search','w-4 h-4') !!}</span>
                    <input name="q" value="{{ $buscar }}" placeholder="Buscar..." class="w-full border border-outline-variant rounded-full pl-10 pr-4 py-2.5 bg-surface text-on-surface focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all">
                </div>
                <select name="cat" class="border border-outline-variant rounded-full px-4 py-2.5 bg-surface text-on-surface focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all">
                    <option value="0">Todas las categorías</option>
                    @foreach($categorias as $c)
                        <option value="{{ $c->id }}" {{ $catSel == $c->id ? 'selected' : '' }}>{{ $c->nombre }}</option>
                    @endforeach
                </select>
                <button class="inline-flex items-center gap-2 bg-primary text-on-primary font-semibold px-5 rounded-full shadow-md hover:shadow-lg transition-all active:scale-95">{!! icono('search','w-4 h-4') !!}Filtrar</button>
                @if($buscar !== '' || $catSel > 0)
                    <a href="{{ route('admin.productos') }}" class="inline-flex items-center gap-1.5 px-4 py-2.5 border border-outline-variant rounded-full text-sm font-semibold text-on-surface-variant hover:bg-surface-variant transition-colors">{!! icono('x','w-4 h-4') !!}Limpiar</a>
                @endif
            </form>
            <div class="bg-surface-container-lowest rounded-2xl border border-outline-variant/30 shadow-xl shadow-primary/5 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead><tr class="bg-surface-container-low/30 border-b border-outline-variant/30">
                            <th class="py-4 px-6 text-xs font-bold text-on-surface-variant uppercase tracking-widest">Producto</th>
                            <th class="py-4 px-6 text-xs font-bold text-on-surface-variant uppercase tracking-widest">Categoría</th>
                            <th class="py-4 px-6 text-xs font-bold text-on-surface-variant uppercase tracking-widest">Precio</th>
                            <th class="py-4 px-6 text-xs font-bold text-on-surface-variant uppercase tracking-widest">Inventario</th>
                            <th class="py-4 px-6 text-xs font-bold text-on-surface-variant uppercase tracking-widest">Estado</th>
                            <th class="py-4 px-6 text-xs font-bold text-on-surface-variant uppercase tracking-widest text-right">Acciones</th>
                        </tr></thead>
                        <tbody class="divide-y divide-outline-variant/20">
                            @forelse($productos as $p)
                                @php
                                    $stk = (int)$p->stock;
                                    $rowTint = $stk === 0 ? 'bg-error-container/25' : ($stk < 10 ? 'bg-tertiary/10' : '');
                                @endphp
                                <tr class="{{ $rowTint }} hover:bg-surface-container-low/40 transition-colors">
                                    <td class="py-4 px-6">
                                        <div class="flex items-center gap-3">
                                            <img src="{{ $p->imagen }}" class="w-10 h-10 rounded-lg object-cover border border-outline-variant/30" alt="">
                                            <span class="font-semibold text-on-surface">{{ $p->nombre }}</span>
                                        </div>
                                    </td>
                                    <td class="py-4 px-6 text-on-surface-variant">{{ $p->categoria?->nombre }}</td>
                                    <td class="py-4 px-6 font-bold text-on-surface">{{ soles($p->precio) }}</td>
                                    <td class="py-4 px-6">
                                        <div class="flex items-center gap-2">
                                            <a href="{{ route('admin.productos.accion', ['accion' => 'dec', 'id' => $p->id]) }}" data-ajax title="Restar 1" class="inline-flex items-center justify-center w-7 h-7 rounded-lg border border-outline-variant text-on-surface-variant hover:bg-surface-variant transition-colors active:scale-90">{!! icono('minus','w-3.5 h-3.5') !!}</a>
                                            <span class="font-bold text-on-surface w-7 text-center tabular-nums">{{ $stk }}</span>
                                            <a href="{{ route('admin.productos.accion', ['accion' => 'inc', 'id' => $p->id]) }}" data-ajax title="Sumar 1" class="inline-flex items-center justify-center w-7 h-7 rounded-lg border border-outline-variant text-on-surface-variant hover:bg-surface-variant transition-colors active:scale-90">{!! icono('plus','w-3.5 h-3.5') !!}</a>
                                            @if($stk === 0)
                                                <span class="ml-1 px-2.5 py-1 bg-error-container text-on-error-container text-[10px] font-bold rounded-full">AGOTADO</span>
                                            @elseif($stk < 10)
                                                <span class="ml-1 px-2.5 py-1 bg-tertiary-container text-on-tertiary-container text-[10px] font-bold rounded-full">STOCK BAJO</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="py-4 px-6">
                                        @if($p->disponible)
                                            <span class="px-3 py-1 bg-primary/10 text-primary text-[10px] font-bold rounded-full">DISPONIBLE</span>
                                        @else
                                            <span class="px-3 py-1 bg-error-container text-on-error-container text-[10px] font-bold rounded-full">AGOTADO</span>
                                        @endif
                                    </td>
                                    <td class="py-4 px-6 text-right whitespace-nowrap">
                                        <a href="{{ route('admin.productos.accion', ['accion' => 'toggle', 'id' => $p->id]) }}" data-ajax title="Disponibilidad" class="inline-flex p-2 rounded-lg hover:bg-surface-variant text-on-surface-variant transition-colors">{!! icono('power','w-4 h-4') !!}</a>
                                        <a href="{{ route('admin.productos', ['edit' => $p->id]) }}" title="Editar" class="inline-flex p-2 rounded-lg hover:bg-surface-variant text-on-surface-variant transition-colors">{!! icono('pencil','w-4 h-4') !!}</a>
                                        <a href="{{ route('admin.productos.accion', ['accion' => 'del', 'id' => $p->id]) }}" data-ajax data-confirm="¿Eliminar este producto?" title="Eliminar" class="inline-flex p-2 rounded-lg hover:bg-error-container text-error transition-colors">{!! icono('trash-2','w-4 h-4') !!}</a>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="py-12 text-center text-on-surface-variant">No se encontraron productos con esos filtros.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="mt-4">
                {{ $productos->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
