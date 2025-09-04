<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Producto, ProductoImagen};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductoImagenController extends Controller
{
    public function store(Request $r, Producto $producto)
    {
        $r->validate(['imagen'=>'required|image|max:3072']); // 3 MB

        $path = $r->file('imagen')->store('products', 'public'); // storage/app/public/products

        $pos = ($producto->imagenes()->max('posicion') ?? 0) + 1;

        $producto->imagenes()->create([
            'ruta' => $path,
            'posicion' => $pos,
            'es_principal' => $producto->imagenes()->count() === 0, // la 1ª como principal
        ]);

        return back()->with('ok','Imagen subida');
    }

    public function principal(ProductoImagen $imagen)
    {
        $producto = $imagen->producto;
        $producto->imagenes()->update(['es_principal'=>false]);
        $imagen->update(['es_principal'=>true]);
        return back()->with('ok','Marcada como principal');
    }

    public function destroy(ProductoImagen $imagen)
    {
        Storage::disk('public')->delete($imagen->ruta);
        $imagen->delete();
        return back()->with('ok','Imagen eliminada');
    }
}
