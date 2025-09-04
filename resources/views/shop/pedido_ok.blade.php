@extends('layouts.tienda')
@section('title','Pedido recibido')

@section('content')
  <h1>¡Gracias por tu pedido!</h1>

  {{-- Mensajes flash --}}
  @if(session('ok'))    <div class="flash-ok">{{ session('ok') }}</div> @endif
  @if(session('error')) <div class="flash-error">{{ session('error') }}</div> @endif

  {{-- Botón para confirmar por WhatsApp (solo si el controlador pasó la URL) --}}
  @if(session('wa_url'))
    <p style="margin:12px 0 20px;">
      <a href="{{ session('wa_url') }}" target="_blank"
         style="background:#25D366;color:#fff;padding:10px 14px;text-decoration:none;border-radius:6px;display:inline-block;">
        Confirmar por WhatsApp
      </a>
    </p>
  @endif

  <p>Código: <strong>{{ $pedido->codigo }}</strong></p>
  <p>Estado: <strong>{{ ucfirst($pedido->estado) }}</strong></p>

  <h3>Resumen</h3>
  @foreach($pedido->items as $it)
    <div style="display:flex;justify-content:space-between;border-bottom:1px solid #eee;padding:6px 0;">
      <div>
        {{ $it->nombre_producto }}
        @php $var = trim(($it->color ? " {$it->color}" : '') . ($it->talla ? " {$it->talla}" : '')); @endphp
        @if($var) <small>({{ $var }})</small> @endif
        × {{ $it->qty }}
      </div>
      <div>S/ {{ number_format($it->subtotal,2) }}</div>
    </div>
  @endforeach

  <div style="text-align:right;margin-top:8px;font-weight:bold;">
    Total: S/ {{ number_format($pedido->total,2) }}
  </div>

  <p style="margin-top:12px;"><a href="{{ route('home') }}">← Seguir comprando</a></p>
@endsection
