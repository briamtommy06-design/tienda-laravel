@extends('layouts.tienda')
@section('title','Productos')

@section('content')
  {{-- Breadcrumbs --}}
  <style>
.breadcrumb{
  padding:0; margin:0 0 1rem; list-style:none;
  display:flex; flex-wrap:wrap; gap:.5rem; align-items:center;
}
.breadcrumb li{ display:flex; align-items:center; }
.breadcrumb li + li::before{
  content:"›"; padding:0 .5rem; color:#6c757d;
}
.breadcrumb a{ text-decoration:none; }
</style>

  @if(!empty($breadcrumbs))
    <nav aria-label="breadcrumb" class="mb-3">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('home') }}">Inicio</a></li>
        @foreach($breadcrumbs as $b)
          @if(!empty($b['url']))
            <li class="breadcrumb-item"><a href="{{ $b['url'] }}">{{ $b['label'] }}</a></li>
          @else
            <li class="breadcrumb-item active" aria-current="page">{{ $b['label'] }}</li>
          @endif
        @endforeach
      </ol>
    </nav>
  @endif


@php
  // Parámetros de filtros (uno solo)
  $q           = request('q');
  $categoria   = request('categoria');
  $colorSel    = request('color');
  $tallaSel    = request('talla');
  $precioMin   = request('precio_min', $minPrecio);
  $precioMax   = request('precio_max', $maxPrecio);
  $disponible  = request()->boolean('disponible');
  $ordenSel    = request('orden', 'relevancia');

  // Para "pills" (usamos los mismos valores)
  $color   = $colorSel;
  $talla   = $tallaSel;
  $pmin    = request('precio_min');
  $pmax    = request('precio_max');
  $disp    = request()->has('disponible');
  $orden   = $ordenSel;
  $hasFilters = count(request()->except('page')) > 0;
@endphp

{{-- Pills de filtros activos --}}
@if($hasFilters)
  <div style="display:flex;flex-wrap:wrap;gap:8px;margin:8px 0 16px;">
    @if($q)
      <a class="pill" href="{{ route('home', request()->except('q','page')) }}">Buscar: "{{ e($q) }}" ×</a>
    @endif
    @if($categoria)
      <a class="pill" href="{{ route('home', request()->except('categoria','page')) }}">Categoría: {{ $categoria }} ×</a>
    @endif
    @if($color)
      <a class="pill" href="{{ route('home', request()->except('color','page')) }}">Color: {{ $color }} ×</a>
    @endif
    @if($talla)
      <a class="pill" href="{{ route('home', request()->except('talla','page')) }}">Talla: {{ $talla }} ×</a>
    @endif
    @if($pmin || $pmax)
      <a class="pill" href="{{ route('home', request()->except(['precio_min','precio_max','page'])) }}">
        Precio: {{ $pmin ?: 'min' }} – {{ $pmax ?: 'max' }} ×
      </a>
    @endif
    @if($disp)
      <a class="pill" href="{{ route('home', request()->except('disponible','page')) }}">Solo disponibles ×</a>
    @endif
    @if($orden && $orden !== 'relevancia')
      <a class="pill" href="{{ route('home', request()->except('orden','page')) }}">Orden: {{ $orden }} ×</a>
    @endif
    <a class="pill pill-clear" href="{{ route('home') }}">Limpiar todo</a>
  </div>
@endif

<h1 style="margin-bottom:10px;">Productos</h1>

<form method="GET" action="{{ route('home') }}" style="display:grid;grid-template-columns:repeat(6,1fr);gap:8px;align-items:end;margin-bottom:16px;">
  <div>
    <label>Buscar</label>
    <input type="text" name="q" value="{{ $q }}" placeholder="Nombre o marca" style="width:100%;padding:6px;">
  </div>

  <div>
    <label>Categoría</label>
    <select name="categoria" style="width:100%;padding:6px;">
      <option value="">Todas</option>
      @foreach($categorias as $c)
        <option value="{{ $c->slug }}" @selected($categoria===$c->slug)>{{ $c->nombre }}</option>
      @endforeach
    </select>
  </div>

  <div>
    <label>Color</label>
    <select name="color" style="width:100%;padding:6px;">
      <option value="">Todos</option>
      @foreach($colores as $c)
        <option value="{{ $c }}" @selected($colorSel===$c)>{{ $c }}</option>
      @endforeach
    </select>
  </div>

  <div>
    <label>Talla</label>
    <select name="talla" style="width:100%;padding:6px;">
      <option value="">Todas</option>
      @foreach($tallas as $t)
        <option value="{{ $t }}" @selected($tallaSel===$t)>{{ $t }}</option>
      @endforeach
    </select>
  </div>

  <div>
    <label>Precio</label>
    <div style="display:flex;gap:6px;">
      <input type="number" step="0.01" name="precio_min" value="{{ $precioMin }}" style="width:50%;padding:6px;">
      <input type="number" step="0.01" name="precio_max" value="{{ $precioMax }}" style="width:50%;padding:6px;">
    </div>
  </div>

  <div>
    <label>&nbsp;</label>
    <div style="display:flex;gap:8px;align-items:center;">
      <label style="display:flex;gap:6px;align-items:center;">
        <input type="checkbox" name="disponible" value="1" @checked($disponible)>
        Solo disponibles
      </label>
    </div>
  </div>

  <div>
    <label>Ordenar</label>
    <select name="orden" style="width:100%;padding:6px;">
      <option value="relevancia" @selected($ordenSel==='relevancia')>Relevancia</option>
      <option value="precio_asc" @selected($ordenSel==='precio_asc')>Precio: menor a mayor</option>
      <option value="precio_desc" @selected($ordenSel==='precio_desc')>Precio: mayor a menor</option>
      <option value="nuevos" @selected($ordenSel==='nuevos')>Novedades</option>
    </select>
  </div>

  <div style="grid-column: span 2 / span 2; display:flex; gap:8px;">
    <button type="submit" style="padding:8px 12px;">Filtrar</button>
    <a href="{{ route('home') }}" style="padding:8px 12px;border:1px solid #bbb;text-decoration:none;">Limpiar</a>
  </div>
</form>

<div style="display:grid;grid-template-columns:repeat(4,1fr);gap:16px;">
@forelse($productos as $p)
  <a href="{{ route('producto.mostrar',$p->slug) }}" style="border:1px solid #ddd;padding:8px;display:block;">
    @if($p->imagenPrincipal)
      <img src="{{ asset('storage/'.$p->imagenPrincipal->ruta) }}" alt="{{ $p->nombre }}" style="width:100%;height:auto;">
    @endif
    <div style="margin-top:8px;">
      <div>{{ $p->nombre }}</div>
      @php $min = optional($p->variantes->first())->precio; @endphp
      @if($min) <strong>S/ {{ number_format($min,2) }}</strong> @endif
    </div>
  </a>
@empty
  <p>No se encontraron productos con esos filtros.</p>
@endforelse
</div>

<div style="margin-top:12px;">
  {{ $productos->links() }}
</div>
@endsection
