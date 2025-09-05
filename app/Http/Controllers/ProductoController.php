<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Categoria;

class ProductoController extends Controller
{
    public function mostrar(string $slug)
    {
        $producto = Producto::with(['imagenes','variantes'])
                    ->where('slug', $slug)
                    ->where('activo', true)
                    ->firstOrFail();

        $precioMinimo = optional($producto->variantes->sortBy('precio')->first())->precio;

        // ------ Breadcrumbs ------
        $breadcrumbs = [];
        $breadcrumbs[] = ['label' => 'Inicio', 'url' => url('/')];

        if ($producto->categoria_id) {
            $cat = Categoria::find($producto->categoria_id);
            if ($cat) {
                // ancestros
                foreach ($cat->ancestors as $anc) {
                    $breadcrumbs[] = [
                        'label' => $anc->nombre,
                        'url'   => route('categoria.mostrar', $anc->slug_full),
                    ];
                }
                // categoría actual
                $breadcrumbs[] = [
                    'label' => $cat->nombre,
                    'url'   => route('categoria.mostrar', $cat->slug_full),
                ];
            }
        }

        // último: el producto, sin enlace
        $breadcrumbs[] = ['label' => $producto->nombre, 'url' => null];

        return view('shop.producto', compact('producto','precioMinimo','breadcrumbs'));
    }
}
