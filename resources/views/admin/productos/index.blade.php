@extends('layouts.admin')
@section('title','Productos')

@section('content')
<h1>Productos</h1>

<p><a href="{{ route('admin.productos.create') }}">+ Nuevo producto</a></p>

<form method="GET" style="margin:8px 0; display:flex; gap:8px; align-items:center;">
  <input name="q" value="{{ $q }}" placeholder="Buscar por nombre, código o marca" style="min-width:260px;">
  <button>Buscar</button>
  @if($q)
    <a href="{{ route('admin.productos.index') }}">Limpiar</a>
  @endif
</form>

<table border="1" cellpadding="6" cellspacing="0" style="width:100%; max-width:100%;">
  <tr>
    <th style="width:60px;">ID</th>
    <th>Nombre</th>
    <th>Código</th>
    <th>Slug</th>
    <th>Categoría</th>
    {{-- Opcionales si aplicas el cambio en el controlador (ver sección B) --}}
    @isset($withAggs) <th style="width:110px;">Variantes</th> @endisset
    @isset($withAggs) <th style="width:120px;">Precio desde</th> @endisset
    @isset($withAggs) <th style="width:120px;">Stock total</th> @endisset
    <th style="width:70px;">Activo</th>
    <th style="width:140px;"></th>
  </tr>

  @forelse($items as $p)
    <tr>
      <td>{{ $p->id }}</td>
      <td>{{ $p->nombre }}</td>
      <td>{{ $p->codigo ?: '—' }}</td>
      <td>{{ $p->slug }}</td>
      <td>{{ optional($p->categoria)->nombre }}</td>

      {{-- Solo se muestran si definiste agregados en el controlador --}}
      @isset($withAggs)
        <td style="text-align:center;">{{ $p->variantes_count }}</td>
        <td>
          @if(!is_null($p->variantes_min_precio))
            S/ {{ number_format($p->variantes_min_precio, 2) }}
          @else
            —
          @endif
        </td>
        <td>
          @if(isset($p->total_stock))
            {{ $p->total_stock }}
          @else
            —
          @endif
        </td>
      @endisset

      <td>{{ $p->activo ? 'Sí' : 'No' }}</td>
      <td>
        <a href="{{ route('admin.productos.edit',$p) }}">Editar</a>
        <form method="POST" action="{{ route('admin.productos.destroy',$p) }}" style="display:inline">
          @csrf @method('DELETE')
          <button onclick="return confirm('¿Eliminar producto?')">Eliminar</button>
        </form>
      </td>
    </tr>
  @empty
    <tr><td colspan="999">No hay productos.</td></tr>
  @endforelse
</table>

<div style="margin-top:10px;">{{ $items->links() }}</div>
@endsection
