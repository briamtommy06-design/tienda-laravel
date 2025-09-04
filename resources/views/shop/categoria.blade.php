@extends('layouts.tienda')
@section('title', $cat->nombre)

@section('content')
  <h1>{{ $cat->nombre }}</h1>

  @if($productos->count())
    <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:16px;">
      @foreach($productos as $p)
        <a href="{{ route('producto.mostrar',$p->slug) }}" style="border:1px solid #ddd;padding:8px;display:block;">
          @if($p->imagenPrincipal)
            <img src="{{ asset('storage/'.$p->imagenPrincipal->ruta) }}"
                 alt="{{ $p->nombre }}" style="width:100%;height:auto;">
          @endif
          <div style="margin-top:8px;">{{ $p->nombre }}</div>
        </a>
      @endforeach
    </div>
    <div style="margin-top:10px;">{{ $productos->links() }}</div>
  @else
    <p>No hay productos en esta categoría.</p>
  @endif
@endsection
