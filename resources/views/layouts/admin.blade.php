<!doctype html><html lang="es"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title','Admin')</title>
<link rel="stylesheet" href="{{ asset('css/tienda.css') }}">
<style>.nav{display:flex;gap:12px;padding:10px;border-bottom:1px solid #eee}.nav a{text-decoration:none}</style>
</head><body>
<nav class="nav">
  <a href="{{ route('admin.dashboard') }}">Dashboard</a>
  <a href="{{ route('admin.categorias.index') }}">Categorías</a>
  <a href="{{ route('admin.productos.index') }}">Productos</a>
  <a href="{{ route('admin.pedidos.index') }}">Pedidos</a>
  <a href="{{ route('home') }}" target="_blank">Ver tienda →</a>
</nav>
<main style="padding:16px;">
  @if(session('ok'))<div class="flash-ok">{{ session('ok') }}</div>@endif
  @if(session('error'))<div class="flash-error">{{ session('error') }}</div>@endif
  @yield('content')
</main>
</body></html>
