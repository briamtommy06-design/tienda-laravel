<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Producto, ProductoVariante};
use Illuminate\Http\Request;

class ProductoVarianteController extends Controller
{
    public function store(Request $r, Producto $producto)
    {
        // Ya no pedimos SKU: lo genera el modelo a partir de codigo+color+talla
        $data = $r->validate([
            'color'          => 'nullable|string|max:60',  // pon "required" si quieres forzarlo
            'talla'          => 'nullable|string|max:60',  // idem
            'precio'         => 'required|numeric|min:0',
            'precio_tachado' => 'nullable|numeric|min:0',
            'stock'          => 'required|integer|min:0',
        ]);
        
        // (Opcional pero útil) Evitar duplicar la misma combinación color+talla
        $existe = ProductoVariante::where('producto_id', $producto->id)
            ->where('color', $data['color'] ?? null)
            ->where('talla', $data['talla'] ?? null)
            ->exists();

        if ($existe) {
            return back()
                ->withErrors(['color' => 'Ya existe una variante con ese color y talla para este producto.'])
                ->withInput();
        }

        $producto->variantes()->create($data);
        return back()->with('ok','Variante agregada');
    }

    public function update(Request $r, ProductoVariante $variante)
    {
        // Igual: no recibimos SKU; el modelo lo recalcula si cambian color/talla
        $data = $r->validate([
            'color'          => 'nullable|string|max:60',
            'talla'          => 'nullable|string|max:60',
            'precio'         => 'required|numeric|min:0',
            'precio_tachado' => 'nullable|numeric|min:0',
            'stock'          => 'required|integer|min:0',
        ]);
        // Evitar duplicado de combinación en otro registro
        $existeOtro = ProductoVariante::where('producto_id', $variante->producto_id)
            ->where('color', $data['color'] ?? null)
            ->where('talla', $data['talla'] ?? null)
            ->where('id', '!=', $variante->id)
            ->exists();

        if ($existeOtro) {
            return back()
                ->withErrors(['color' => 'Otra variante del mismo producto ya tiene ese color y talla.'])
                ->withInput();
        }

        $variante->update($data);
        return back()->with('ok','Variante actualizada');
    }

    public function destroy(ProductoVariante $variante)
    {
        $variante->delete();
        return back()->with('ok','Variante eliminada');
    }
}
