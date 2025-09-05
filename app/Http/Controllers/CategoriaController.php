<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\{Categoria, Producto, ProductoVariante};

class CategoriaController extends Controller
{
 
    
    // public function mostrarPorRuta(string $path, Request $request)
    // {
    //     $categoria = Categoria::where('slug_full', $path)->where('activo',1)->firstOrFail();

    //     // ---- A PARTIR DE AQUÍ reutilizas tu lógica actual ----
    //     // 1) obtener IDs de categoría + descendientes
    //     $ids = [$categoria->id];
    //     $pend = [$categoria->id];
    //     while ($pend) {
    //         $pid = array_pop($pend);
    //         $children = Categoria::where('parent_id', $pid)->pluck('id')->all();
    //         foreach ($children as $cid) {
    //             if (!in_array($cid, $ids)) { $ids[] = $cid; $pend[] = $cid; }
    //         }
    //     }

    //     // 2) query de productos y filtros (tal como ya lo hacías)
    //     // ...

    //     // 3) devolver la misma vista shop.index con tus variables
    //     // ...
    // }

    public function mostrar(string $slug_full, Request $request)
    {
      
        $categoria = \App\Models\Categoria::where('slug_full', $slug_full)->firstOrFail();       // Breadcrumbs (usando ->ancestors ya existente en tu modelo)
        $breadcrumbs = [];
                foreach ($categoria->ancestors as $anc) {
            $breadcrumbs[] = [
                'label' => $anc->nombre,
                'url'   => route('categoria.mostrar', $anc->slug_full),
            ];
        }
        // actual (último, sin enlace)
        $breadcrumbs[] = ['label' => $categoria->nombre, 'url' => null];


        // ✅ IDs de la categoría y TODAS sus hijas (cualquier nivel)
        $ids = [$categoria->id];
        $pend = [$categoria->id];
        while ($pend) {
            $pid = array_pop($pend);
            $children = Categoria::where('parent_id', $pid)->pluck('id')->all();
            foreach ($children as $cid) {
                if (!in_array($cid, $ids)) { $ids[] = $cid; $pend[] = $cid; }
            }
        }

        // ✅ Productos de la categoría y de sus hijas
        $query = Producto::with([
                'imagenPrincipal',
                'variantes' => fn($q) => $q->orderBy('precio')
            ])
            ->where('activo', true)
            ->whereIn('categoria_id', $ids);

        // Filtros por variantes (color, talla, precio, disponibles)
        $query->whereHas('variantes', function ($v) use ($request) {
            if ($color = $request->get('color'))      $v->where('color', $color);
            if ($talla = $request->get('talla'))      $v->where('talla', $talla);
            if ($min   = $request->get('precio_min')) $v->where('precio', '>=', (float)$min);
            if ($max   = $request->get('precio_max')) $v->where('precio', '<=', (float)$max);
            if ($request->boolean('disponible'))      $v->where('stock', '>', 0);
        });

        // Orden
        $orden = $request->get('orden', 'relevancia');
        switch ($orden) {
            case 'precio_asc':
                $query->withMin('variantes', 'precio')
                    ->orderBy('variantes_min_precio', 'asc'); break;
            case 'precio_desc':
                $query->withMin('variantes', 'precio')
                    ->orderBy('variantes_min_precio', 'desc'); break;
            case 'nuevos':
                $query->orderByDesc('id'); break;
            default:
                $query->orderBy('nombre');
        }

        $productos = $query->paginate(12)->appends($request->query());

        // ✅ Opciones de filtros SOLO dentro de esta categoría (y sus hijas)
        $varBase = ProductoVariante::whereHas('producto', function($q) use ($ids) {
            $q->whereIn('categoria_id', $ids)->where('activo', true);
        });

        $colores   = (clone $varBase)->whereNotNull('color')->distinct()->orderBy('color')->pluck('color');
        $tallas    = (clone $varBase)->whereNotNull('talla')->distinct()->orderBy('talla')->pluck('talla');
        $minPrecio = (float) ((clone $varBase)->min('precio') ?? 0);
        $maxPrecio = (float) ((clone $varBase)->max('precio') ?? 0);

        // Reusamos tu vista de listado
        // return view('shop.index', compact('productos','colores','tallas','minPrecio','maxPrecio'))
           return view('shop.index', compact('productos','colores','tallas','minPrecio','maxPrecio','breadcrumbs','categoria'))
             ->with('categoria', $slug_full)                 // para marcar el select
            ->with('categorias', collect([$categoria])); // opcional: solo mostrar la actual
    }

    
}
