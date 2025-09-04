@extends('layouts.admin')
@section('title','Categorías')

@section('content')
<h1>Categorías</h1>

<form method="GET" style="margin:10px 0; display:flex; gap:8px; align-items:center;">
  <input name="q" value="{{ $q }}" placeholder="Buscar nombre o slug" style="padding:6px; width:260px;">
  <select name="root" style="padding:6px;">
    <option value="">(todas las raíces)</option>
    @foreach($roots as $r)
      <option value="{{ $r->id }}" @selected($root==$r->id)>{{ $r->nombre }}</option>
    @endforeach
  </select>
  <button>Filtrar</button>
  <a href="{{ route('admin.categorias.index') }}" style="margin-left:8px;">Limpiar</a>
  <a href="{{ route('admin.categorias.create') }}" style="margin-left:auto;">+ Nueva</a>
</form>

<table border="1" cellpadding="6" cellspacing="0" style="width:100%; max-width:900px;">
  <tr>
    <th>Nombre</th>
    <th>Slug</th>
    <th>Ruta</th>
    <th>Activa</th>
    <th></th>
  </tr>
  @foreach($cats as $c)
    @php $pad = $c->depth * 18; @endphp
    <tr>
      <td style="padding-left: {{ $pad }}px;">
        {{ $c->nombre }}
      </td>
      <td>{{ $c->slug }}</td>
      <td>{{ $c->ruta }}</td>
      <td>{{ $c->activo ? 'Sí' : 'No' }}</td>
      <td>
        <a href="{{ route('admin.categorias.edit',$c) }}">Editar</a>
        <form method="POST" action="{{ route('admin.categorias.destroy',$c) }}" style="display:inline">
          @csrf @method('DELETE')
          <button onclick="return confirm('¿Eliminar?')">Eliminar</button>
        </form>
      </td>
    </tr>
  @endforeach
</table>

<div style="margin-top:10px;">
  {{ $cats->links() }}
</div>
@endsection
