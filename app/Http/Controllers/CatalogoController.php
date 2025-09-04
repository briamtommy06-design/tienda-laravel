<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\{Producto, Categoria, ProductoVariante};

class CatalogoController extends Controller
{
    public function index(Request $request)
    {
        $query = Producto::query()
            ->with([
                'imagenPrincipal',
                'variantes' => fn($q) => $q->orderBy('precio')
            ])
            ->where('activo', true);

        // Búsqueda por nombre/marca
        if ($q = trim((string)$request->get('q', ''))) {
            $query->where(function ($qq) use ($q) {
                $qq->where('nombre', 'like', "%{$q}%")
                   ->orWhere('marca', 'like', "%{$q}%");
            });
        }

        // Filtro por categoría (slug)
        if ($cat = $request->get('categoria')) {
            $query->whereHas('categoria', fn($c) => $c->where('slug', $cat));
        }

        // Filtros que viven en variantes
        $query->whereHas('variantes', function ($v) use ($request) {
            if ($color = $request->get('color'))    $v->where('color', $color);
            if ($talla = $request->get('talla'))    $v->where('talla', $talla);
            if ($min   = $request->get('precio_min')) $v->where('precio', '>=', (float)$min);
            if ($max   = $request->get('precio_max')) $v->where('precio', '<=', (float)$max);
            if ($request->boolean('disponible'))    $v->where('stock', '>', 0);
        });

        // Orden
        $orden = $request->get('orden', 'relevancia');
        switch ($orden) {
            case 'precio_asc':
                $query->withMin('variantes', 'precio')->orderBy('variantes_min_precio', 'asc');
                break;
            case 'precio_desc':
                $query->withMin('variantes', 'precio')->orderBy('variantes_min_precio', 'desc');
                break;
            case 'nuevos':
                $query->orderBy('id', 'desc');
                break;
            default:
                // relevancia simple: nombre asc (puedes mejorar con fulltext luego)
                $query->orderBy('nombre');
        }

        $productos = $query->paginate(12)->appends($request->query());

        // Facetas para pintar selects de filtros
        $categorias = Categoria::where('activo', true)->orderBy('nombre')->get();
        $colores    = ProductoVariante::select('color')->whereNotNull('color')->distinct()->orderBy('color')->pluck('color');
        $tallas     = ProductoVariante::select('talla')->whereNotNull('talla')->distinct()->orderBy('talla')->pluck('talla');
        $minPrecio  = (float) ProductoVariante::min('precio') ?: 0;
        $maxPrecio  = (float) ProductoVariante::max('precio') ?: 0;

        return view('shop.index', compact(
            'productos','categorias','colores','tallas','minPrecio','maxPrecio','orden'
        ));
    }
}
