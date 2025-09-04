
@extends('layouts.tienda')
@section('title','Carrito')

@section('content')


@if(session('ok'))
  <div style="background:#e6ffed;border:1px solid #b3f0c0;padding:8px;margin-bottom:10px;">
    {{ session('ok') }}
  </div>
@endif
@if(session('error'))
  <div style="background:#ffe6e6;border:1px solid #ffb3b3;padding:8px;margin-bottom:10px;">
    {{ session('error') }}
  </div>
@endif


<h1 style="font-weight:bold;font-size:20px;">{{ $producto->nombre }}</h1>

<div style="display:flex;gap:24px;">
  <div style="width:50%;">
    @foreach($producto->imagenes as $img)
      <img src="{{ asset('storage/'.$img->ruta) }}" alt="{{ $producto->nombre }}" style="width:100%;height:auto;margin-bottom:8px;">
    @endforeach
  </div>

  <div style="width:50%;">
    @if($precioMinimo)
      <div style="font-size:18px;margin-bottom:8px;">Desde <strong>S/ {{ number_format($precioMinimo,2) }}</strong></div>
    @endif

    <p style="margin:10px 0 16px;">{{ $producto->descripcion }}</p>

    <form method="POST" action="{{ route('carrito.agregar') }}">
      @csrf

      <label>Variante (Color/Talla)</label>
      <select name="variante_id" required style="display:block;margin:6px 0 12px;padding:6px;">
        @foreach($producto->variantes as $v)
          <option value="{{ $v->id }}">
            {{ $v->color }} {{ $v->talla }} — S/ {{ number_format($v->precio,2) }} (Stock: {{ $v->stock }})
          </option>
        @endforeach
      </select>

      <label>Cantidad</label>
      <input type="number" name="qty" min="1" value="1" style="display:block;margin:6px 0 12px;padding:6px;width:120px;">

      <button type="submit" style="background:black;color:white;padding:10px 16px;border:none;">
        Agregar al carrito
      </button>
    </form>
  </div>
</div>

@if(session('ok'))
  <div style="background:#e6ffed;border:1px solid #b3f0c0;padding:8px;margin-bottom:10px;">
    {{ session('ok') }} — <a href="{{ route('carrito.ver') }}">Ver carrito</a>
  </div>
@endif
@endsection

