<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>@yield('title','Tienda')</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <link rel="icon" href="{{ asset('favicon.ico') }}">
  <link rel="stylesheet" href="{{ asset('css/tienda.css') }}">
  @stack('styles')
  <style>
    /* Dropdown básico y estable */
    .nav-cats { display:flex; gap:18px; align-items:center; }
    .nav-item  { position:relative; }
    .submenu   {
      display:none; position:absolute; top:100%; left:0;
      background:#fff; border:1px solid #ddd; min-width:220px;
      z-index:1000; padding:6px; box-shadow:0 4px 10px rgba(0,0,0,.06);
    }
    .submenu a { display:block; padding:6px 10px; text-decoration:none; }
    .nav-item:hover > .submenu { display:block; }
  </style>
</head>
<body>
  <header class="site-header">
  <div class="container header-inner">
    {{-- Branding/links básicos --}}
    <div class="brand">
      <a href="{{ route('home') }}">Inicio</a>
    </div>

    {{-- Mega menú --}}
    @if(isset($menuCats) && $menuCats->isNotEmpty())
      <nav class="mega-nav">
        <ul class="mega-list">
          @foreach($menuCats as $root)
            <li class="mega-item">
                {{-- raíz --}}
                <a class="mega-toplink"
                  href="{{ route('categoria.mostrar', $root->slug_full ?? $root->slug) }}">
                  {{ $root->nombre }}
                </a>


              {{-- Panel desplegable --}}
              <div class="mega-panel">
                <div class="mega-grid">
                  @forelse($root->hijas as $col)
                    <div class="mega-col">
                        {{-- columna (hija de root) --}}
                        <a class="mega-col-title"
                          href="{{ route('categoria.mostrar', $col->slug_full ?? $col->slug) }}">
                          {{ $col->nombre }}
                        </a>



                      <ul class="mega-col-links">
                        @forelse($col->hijas as $leaf)

                          {{-- nietas/hojas --}}
                          <li>
                            <a href="{{ route('categoria.mostrar', $leaf->slug_full ?? $leaf->slug) }}">
                              {{ $leaf->nombre }}
                            </a>
                          </li>



                        @empty
                          {{-- Si no hay nietas, mostramos la columna como enlace único --}}
                        {{-- fallback cuando no hay nietas: ver todo de la columna --}}
                          <li>
                            <a href="{{ route('categoria.mostrar', $col->slug_full ?? $col->slug) }}">
                              Ver todo de {{ $col->nombre }}
                            </a>
                          </li>

                        
                        
                          @endforelse
                      </ul>
                    </div>
                  @empty
                    {{-- Si el root no tiene hijas, al menos un enlace al root --}}
                    <div class="mega-col">
                      <a class="mega-col-title" href="{{ route('categoria.mostrar', $root->slug) }}">
                        Ver todo de {{ $root->nombre }}
                      </a>
                    </div>
                  @endforelse
                  {{-- columna de promo --}}
                  <div class="mega-col promo">
                    <a href="{{ route('categoria.mostrar', $root->slug_full ?? $root->slug) }}">
                      <img
                        src="{{ $root->promo_image ? asset('storage/'.$root->promo_image)
                                                    : asset('images/menu/'.$root->slug.'.jpg') }}"
                        alt="{{ $root->nombre }}"
                        onerror="this.style.display='none'">
                    </a>
                  </div>


                </div>
              </div>
            </li>
          @endforeach

          {{-- Ítems estáticos opcionales --}}
          <li class="mega-item"><a class="mega-toplink" href="{{ route('home', ['orden' => 'nuevos']) }}">Lo Nuevo</a></li>
        </ul>
      </nav>
    @endif

    {{-- Carrito a la derecha --}}
    <div class="cart-link">
      @php $qty = array_sum(array_column(session('carrito', []), 'qty')); @endphp
      <a href="{{ route('carrito.ver') }}">🛒 ({{ $qty }})</a>
    </div>
  </div>
</header>

  {{-- Mensajes flash globales --}}
  @if(session('ok'))    <div class="flash-ok">{{ session('ok') }}</div> @endif
  @if(session('error')) <div class="flash-error">{{ session('error') }}</div> @endif

  {{-- Si la vista define su propio breadcrumb, úsalo; si no, deja el del menú --}}
@if (View::hasSection('breadcrumbs'))
  <div style="padding:16px;">
    @yield('breadcrumbs')
  </div>
@else
  {{-- aquí podrías incluir el breadcrumb del menú de categorías si tienes un partial --}}
  {{-- @include('partials.breadcrumb-categorias') --}}
@endif


  <main style="padding:16px;">
    @yield('content')
  </main>

  <footer style="padding:16px; border-top:1px solid #eee; margin-top:24px;">
    <small>© {{ date('Y') }} Mi Tienda</small>
  </footer>

  @stack('scripts')
</body>
</html>
