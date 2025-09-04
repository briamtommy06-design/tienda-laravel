@extends('layouts.admin')
@section('title', $p->exists ? 'Editar producto' : 'Crear producto')

@section('content')
<h1>{{ $p->exists ? 'Editar' : 'Crear' }} producto</h1>

@if ($errors->any())
  <div style="background:#ffecec;border:1px solid #f5a9a9;padding:8px;margin-bottom:12px;">
    <ul style="margin:0;padding-left:18px;">
      @foreach ($errors->all() as $e) <li>{{ $e }}</li> @endforeach
    </ul>
  </div>
@endif

<form method="POST" action="{{ $p->exists ? route('admin.productos.update',$p) : route('admin.productos.store') }}">
  @csrf @if($p->exists) @method('PUT') @endif

  <label>Nombre</label><br>
  <input id="nombre" name="nombre" required value="{{ old('nombre',$p->nombre) }}" style="width:480px"><br><br>

  <label>Código (proveedor)</label><br>
  <input name="codigo" value="{{ old('codigo',$p->codigo) }}" placeholder="CZK-2025-A12"><br><br>

  {{-- Opcional: mostrar el slug (solo lectura) cuando ya existe --}}
  @if($p->exists && $p->slug)
    <label>Slug (URL)</label><br>
    <input value="{{ $p->slug }}" style="width:480px" readonly><br><br>
  @endif

  <label>Marca</label><br>
  <input name="marca" value="{{ old('marca',$p->marca) }}"><br><br>

  <label>Categoría</label><br>

  @php($cats = \App\Models\Categoria::treeForSelect())
<select name="categoria_id">
  <option value="">(sin categoría)</option>

  @foreach($cats as $c)
    <option
      value="{{ $c->id }}"
      @selected(old('categoria_id', $p->categoria_id) == $c->id)
      {{ $c->hijas_count > 0 ? 'disabled' : '' }}
    >
      {{-- Indentación visual por profundidad --}}
      {{ str_repeat('— ', $c->depth) }}{{ $c->nombre }}
      {{-- o, si prefieres, muestra la ruta:  {{ $c->ruta }} --}}
    </option>
  @endforeach
</select>

 <br><br>

  <label>Descripción</label><br>
  <textarea name="descripcion" rows="4" style="width:600px">{{ old('descripcion',$p->descripcion) }}</textarea><br><br>

  <label><input type="checkbox" name="activo" value="1" @checked(old('activo',$p->activo))> Activo</label><br><br>

  <button>Guardar</button>
</form>

@if($p->exists)
<hr>
<h3>Variantes</h3>
<table border="1" cellpadding="6" cellspacing="0">
  <tr><th>SKU</th><th>Color</th><th>Talla</th><th>Precio</th><th>Stock</th><th></th></tr>
  @foreach($variantes as $v)
  <tr>
    <form method="POST" action="{{ route('admin.productos.variantes.update',$v) }}">
      @csrf @method('PATCH')
      <td><input name="sku" value="{{ $v->sku }}"></td>
      <td><input name="color" value="{{ $v->color }}"></td>
      <td><input name="talla" value="{{ $v->talla }}"></td>
      <td><input name="precio" type="number" step="0.01" value="{{ $v->precio }}"></td>
      <td><input name="stock" type="number" value="{{ $v->stock }}"></td>
      <td>
        <button>Actualizar</button>
        </form>
        <form method="POST" action="{{ route('admin.productos.variantes.destroy',$v) }}" style="display:inline">
          @csrf @method('DELETE')
          <button onclick="return confirm('¿Eliminar variante?')">Eliminar</button>
        </form>
      </td>
  </tr>
  @endforeach
</table>

<form method="POST" action="{{ route('admin.productos.variantes.store',$p) }}" style="margin-top:8px;">
  @csrf
  <strong>Agregar variante:</strong>
  SKU <input name="sku">
  Color <input name="color">
  Talla <input name="talla">
  Precio <input name="precio" type="number" step="0.01">
  Stock <input name="stock" type="number" value="0">
  <button>Agregar</button>
</form>

<hr>
<h3>Imágenes</h3>
<div style="display:flex;gap:12px;flex-wrap:wrap;">
  @foreach($imagenes as $img)
    <div style="border:1px solid #ddd;padding:6px;">
      <img src="{{ asset('storage/'.$img->ruta) }}" style="width:160px;height:auto;display:block">
      <div style="margin-top:6px;">
        @if(!$img->es_principal)
          <form method="POST" action="{{ route('admin.productos.imagenes.principal',$img) }}" style="display:inline">
            @csrf @method('PATCH') <button>Marcar principal</button>
          </form>
        @else
          <em>Principal</em>
        @endif
        <form method="POST" action="{{ route('admin.productos.imagenes.destroy',$img) }}" style="display:inline">
          @csrf @method('DELETE') <button onclick="return confirm('¿Eliminar imagen?')">Eliminar</button>
        </form>
      </div>
    </div>
  @endforeach
</div>

<form method="POST" action="{{ route('admin.productos.imagenes.store',$p) }}" enctype="multipart/form-data" style="margin-top:8px;">
  @csrf
  <input type="file" name="imagen" required>
  <button>Subir imagen</button>
</form>
@endif
@endsection
