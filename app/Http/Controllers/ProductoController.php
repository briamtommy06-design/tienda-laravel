<?php

namespace App\Http\Controllers;

use App\Models\Producto;

class ProductoController extends Controller
{
    public function mostrar(string $slug)
    {
        $producto = Producto::with(['imagenes','variantes'])
                    ->where('slug', $slug)
                    ->where('activo', true)
                    ->firstOrFail();

        $precioMinimo = optional($producto->variantes->sortBy('precio')->first())->precio;

        return view('shop.producto', compact('producto','precioMinimo'));
    }
}
