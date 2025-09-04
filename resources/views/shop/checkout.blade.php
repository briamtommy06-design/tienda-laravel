@extends('layouts.tienda')
@section('title','Checkout')

@section('content')
<h1>Checkout</h1>

<div style="display:flex; gap:24px;">
  <div style="flex:1;">
    <form method="POST" action="{{ route('checkout.crear') }}">
      @csrf
      <fieldset style="margin-bottom:12px;">
        <legend>Datos de contacto</legend>
        <label>Email</label>
        <input type="email" name="email" required style="display:block;width:100%;padding:6px;margin-bottom:8px;" value="{{ old('email') }}">
        <label>Nombre</label>
        <input type="text" name="nombre" required style="display:block;width:100%;padding:6px;margin-bottom:8px;" value="{{ old('nombre') }}">
        <label>Teléfono</label>
        <input type="text" name="telefono" style="display:block;width:100%;padding:6px;margin-bottom:8px;" value="{{ old('telefono') }}">
      </fieldset>

      <fieldset style="margin-bottom:12px;">
        <legend>Dirección de envío</legend>
        <label>Dirección</label>
        <input type="text" name="direccion" required style="display:block;width:100%;padding:6px;margin-bottom:8px;" value="{{ old('direccion') }}">
        <label>Ciudad</label>
        <input type="text" name="ciudad" style="display:block;width:100%;padding:6px;margin-bottom:8px;" value="{{ old('ciudad') }}">
        <label>Región</label>
        <input type="text" name="region" style="display:block;width:100%;padding:6px;margin-bottom:8px;" value="{{ old('region') }}">
        <label>Distrito</label>
        <input type="text" name="distrito" style="display:block;width:100%;padding:6px;margin-bottom:8px;" value="{{ old('distrito') }}">
        <label>Referencia</label>
        <input type="text" name="referencia" style="display:block;width:100%;padding:6px;margin-bottom:8px;" value="{{ old('referencia') }}">
      </fieldset>

      <button type="submit" style="padding:10px 16px;background:black;color:#fff;border:none;">
        Confirmar pedido
      </button>
    </form>
  </div>

  <div style="width:320px;">
    <h3>Resumen</h3>
    @foreach($carrito as $row)
      <div style="display:flex;justify-content:space-between;border-bottom:1px solid #eee;padding:6px 0;">
        <div style="max-width:70%;">{{ $row['nombre'] }} × {{ $row['qty'] }}</div>
        <div>S/ {{ number_format($row['qty'] * $row['precio'],2) }}</div>
      </div>
    @endforeach
    <div style="text-align:right;margin-top:8px;font-weight:bold;">
      Total: S/ {{ number_format($total,2) }}
    </div>
  </div>
</div>
@endsection
