@extends('layouts.admin')
@section('title','Pedido '.$pedido->codigo)

@section('content')
<h1>Pedido {{ $pedido->codigo }}</h1>

<p><strong>Fecha:</strong> {{ $pedido->created_at->format('d/m/Y H:i') }}</p>
<p><strong>Cliente:</strong> {{ $pedido->nombre }} — {{ $pedido->email }} — {{ $pedido->telefono }}</p>
<p><strong>Envío:</strong> {{ $pedido->direccion }}, {{ $pedido->distrito }} {{ $pedido->ciudad }} {{ $pedido->region }}
@if($pedido->referencia)<br><small>Ref: {{ $pedido->referencia }}</small>@endif
</p>

<table border="1" cellpadding="6" cellspacing="0">
  <tr><th>Producto</th><th>Variante</th><th>Cant</th><th>P. Unit</th><th>Subtotal</th></tr>
  @foreach($pedido->items as $it)
    <tr>
      <td>{{ $it->nombre_producto }}</td>
      <td>
        @if($it->color) Color: {{ $it->color }} @endif
        @if($it->talla) Talla: {{ $it->talla }} @endif
      </td>
      <td>{{ $it->qty }}</td>
      <td>S/ {{ number_format($it->precio,2) }}</td>
      <td>S/ {{ number_format($it->subtotal,2) }}</td>
    </tr>
  @endforeach
</table>

<p style="text-align:right;margin-top:8px;font-weight:bold;">
  Total: S/ {{ number_format($pedido->total,2) }}
</p>

<form method="POST" action="{{ route('admin.pedidos.updateEstado',$pedido) }}" style="margin-top:10px;">
  @csrf @method('PATCH')
  <label>Estado</label>
  <select name="estado">
    @foreach(['pendiente','pagado','enviado','entregado','cancelado'] as $e)
      <option value="{{ $e }}" @selected($pedido->estado===$e)>{{ ucfirst($e) }}</option>
    @endforeach
  </select>
  <button>Actualizar</button>
</form>

<p style="margin-top:12px;">
  <a href="{{ route('admin.pedidos.index') }}">← Volver a pedidos</a>
</p>
@endsection
