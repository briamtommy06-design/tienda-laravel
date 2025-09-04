@extends('layouts.tienda')
@section('title','Carrito')

@section('content')
<h1 style="font-weight:bold;font-size:20px;">Carrito</h1>

@if(session('ok'))
  <div style="background:#e6ffed;border:1px solid #b3f0c0;padding:8px;margin:10px 0;">
    {{ session('ok') }}
  </div>
@endif
@if(session('error'))
  <div style="background:#ffe6e6;border:1px solid #ffb3b3;padding:8px;margin:10px 0;">
    {{ session('error') }}
  </div>
@endif

@php $hay = count($carrito) > 0; @endphp

@if(!$hay)
  <p>Tu carrito está vacío.</p>
@else
  @foreach($carrito as $varianteId => $item)
    @php $linea = $item['qty'] * $item['precio']; @endphp
    <div style="display:flex;align-items:center;justify-content:space-between;border-bottom:1px solid #eee;padding:10px 0;">
      <div style="display:flex;gap:12px;align-items:center;">
        @if(!empty($item['imagen']))
          <img src="{{ asset('storage/'.$item['imagen']) }}" alt="" style="width:70px;height:auto;">
        @endif
        <div>
          <a href="{{ route('producto.mostrar', $item['producto_slug']) }}" style="font-weight:bold;">
            {{ $item['nombre'] }}
          </a>
          <div>S/ {{ number_format($item['precio'],2) }}</div>
        </div>
      </div>

      <form method="POST" action="{{ route('carrito.actualizar') }}" style="display:flex;gap:8px;align-items:center;">
        @csrf
        <input type="hidden" name="variante_id" value="{{ $varianteId }}">
        <input type="number" name="qty" min="1" value="{{ $item['qty'] }}" style="width:70px;padding:6px;">
        <button>Actualizar</button>
      </form>

      <div style="min-width:120px;text-align:right;">
        <strong>S/ {{ number_format($linea,2) }}</strong>
      </div>

      <form method="POST" action="{{ route('carrito.eliminar') }}">
        @csrf
        <input type="hidden" name="variante_id" value="{{ $varianteId }}">
        <button>Eliminar</button>
      </form>
    </div>
  @endforeach

  <div style="text-align:right;margin-top:12px;font-size:18px;">
    Total: <strong>S/ {{ number_format($total,2) }}</strong>
  </div>

  <div style="text-align:right;margin-top:12px;">
    <a href="{{ route('checkout.form') }}" style="padding:10px 16px;background:black;color:#fff;text-decoration:none;">
      Ir al checkout
    </a>
  </div>
@endif
@endsection
