@extends('layouts.admin')
@section('title','Dashboard')

@section('content')
<h1>Dashboard</h1>
<ul>
  <li>Productos: <strong>{{ $productos }}</strong></li>
  <li>Categorías: <strong>{{ $categorias }}</strong></li>
  <li>Pedidos: <strong>{{ $pedidos }}</strong></li>
  <li>Pendientes: <strong>{{ $pendientes }}</strong></li>
</ul>

<p style="margin-top:10px;">
  <a href="{{ route('admin.categorias.index') }}">Gestionar categorías</a> ·
  <a href="{{ route('admin.productos.index') }}">Gestionar productos</a> ·
  <a href="{{ route('admin.pedidos.index') }}">Ver pedidos</a>
</p>
@endsection
