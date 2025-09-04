@extends('layouts.admin')
@section('title','Pedidos')

@section('content')
<h1>Pedidos</h1>

<form method="GET" style="display:flex;gap:8px;align-items:end;flex-wrap:wrap;margin:8px 0;">
  <div><label>Buscar</label><br><input name="q" value="{{ $q }}" placeholder="Código / email / nombre"></div>
  <div><label>Estado</label><br>
    <select name="estado">
      <option value="">Todos</option>
      @foreach(['pendiente','pagado','enviado','entregado','cancelado'] as $e)
        <option value="{{ $e }}" @selected($estado===$e)>{{ ucfirst($e) }}</option>
      @endforeach
    </select>
  </div>
  <div><label>Desde</label><br><input type="date" name="desde" value="{{ $desde }}"></div>
  <div><label>Hasta</label><br><input type="date" name="hasta" value="{{ $hasta }}"></div>
  <div><button>Filtrar</button> <a href="{{ route('admin.pedidos.index') }}">Limpiar</a></div>
</form>

<table border="1" cellpadding="6" cellspacing="0">
  <tr><th>ID</th><th>Código</th><th>Fecha</th><th>Cliente</th><th>Total</th><th>Estado</th><th></th></tr>
  @forelse($items as $p)
    <tr>
      <td>{{ $p->id }}</td>
      <td><code>{{ $p->codigo }}</code></td>
      <td>{{ $p->created_at->format('Y-m-d H:i') }}</td>
      <td>{{ $p->nombre }}<br><small>{{ $p->email }}</small></td>
      <td>S/ {{ number_format($p->total,2) }}</td>
      <td>{{ ucfirst($p->estado) }}</td>
      <td><a href="{{ route('admin.pedidos.show',$p) }}">Ver</a></td>
    </tr>
  @empty
    <tr><td colspan="7">No hay pedidos.</td></tr>
  @endforelse
</table>

<div style="margin-top:10px;">{{ $items->links() }}</div>
@endsection
