{{-- resources/views/admin/categorias/form.blade.php --}}
@extends('layouts.admin')
@section('title', $c->exists ? 'Editar categoría' : 'Crear categoría')

@section('content')
<h1>{{ $c->exists ? 'Editar' : 'Crear' }} categoría</h1>

<form method="POST"
      action="{{ $c->exists ? route('admin.categorias.update',$c) : route('admin.categorias.store') }}"
      enctype="multipart/form-data">
  @csrf @if($c->exists) @method('PUT') @endif

  <label>Nombre</label><br>
  <input name="nombre" value="{{ old('nombre',$c->nombre) }}" style="width:420px"><br><br>

  <label>Slug</label><br>
  <input name="slug" value="{{ old('slug',$c->slug) }}" style="width:420px">
  <small>Si lo dejas vacío, se genera del nombre.</small><br><br>
  
<label>Padre</label><br>
<select name="parent_id">
  <option value="">(ninguno)</option>
  @foreach($padres as $p)
    <option value="{{ $p->id }}" @selected(old('parent_id', $c->parent_id) == $p->id)>
      {{ $p->ruta }}
    </option>
  @endforeach
</select>


  <label><input type="checkbox" name="activo" value="1" @checked(old('activo',$c->activo))> Activa</label><br><br>

  <label>Imagen de promo (opcional)</label><br>
  @if($c->promo_image)
    <div style="margin:8px 0">
      <img src="{{ asset('storage/'.$c->promo_image) }}" style="max-width:260px;height:auto;border:1px solid #eee">
    </div>
    <label><input type="checkbox" name="eliminar_promo" value="1"> Quitar imagen actual</label><br><br>
  @endif
  <input type="file" name="promo_image" accept="image/*"><br><br>

  <button>Guardar</button>
</form>
@endsection
