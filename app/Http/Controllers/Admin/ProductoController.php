<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Producto, Categoria};
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    public function index()
    {
        $q = trim((string) request('q'));

        $items = Producto::with('categoria')
            ->when($q, function ($qq) use ($q) {
                $qq->where(function ($w) use ($q) {
                    $w->where('nombre', 'like', "%{$q}%")
                      ->orWhere('codigo', 'like', "%{$q}%")
                      ->orWhere('marca',  'like', "%{$q}%");
                });
            })
            ->orderByDesc('id')
            ->paginate(20)
            ->appends(request()->query());

        return view('admin.productos.index', compact('items','q'));
    }

    public function create()
    {
        $cats = Categoria::orderBy('nombre')->get();

        return view('admin.productos.form', [
            'p'         => new Producto(),
            'cats'      => $cats,
            'variantes' => collect(),
            'imagenes'  => collect(),
        ]);
    }

    public function store(Request $r)
    {
        $data = $r->validate([
            'nombre'       => 'required|string|max:160',
            // no pedimos slug; el modelo lo autogenera
            'descripcion'  => 'nullable|string',
            'marca'        => 'nullable|string|max:120',
            'codigo'       => 'nullable|string|max:50|unique:productos,codigo',
            'categoria_id' => 'required|exists:categorias,id',
            'activo'       => 'nullable|boolean',
        ]);

        $data['activo'] = $r->boolean('activo');

        $p = Producto::create($data); // slug se genera en el modelo
        return redirect()->route('admin.productos.edit', $p)->with('ok','Producto creado');
    }

    public function edit(Producto $producto)
    {
        $producto->load([
            'variantes' => fn($q)=>$q->orderBy('precio'),
            'imagenes'  => fn($q)=>$q->orderBy('posicion'),
        ]);

        $cats = Categoria::orderBy('nombre')->get();

        return view('admin.productos.form', [
            'p'         => $producto,
            'cats'      => $cats,
            'variantes' => $producto->variantes,
            'imagenes'  => $producto->imagenes,
        ]);
    }

    public function update(Request $r, Producto $producto)
    {
        $data = $r->validate([
            'nombre'       => 'required|string|max:160',
            // no tocamos slug
            'descripcion'  => 'nullable|string',
            'marca'        => 'nullable|string|max:120',
            'codigo'       => 'nullable|string|max:50|unique:productos,codigo,'.$producto->id,
            'categoria_id' => 'required|exists:categorias,id',
            'activo'       => 'nullable|boolean',
        ]);

        $data['activo'] = $r->boolean('activo');

        $producto->update($data); // si el slug estaba vacío, el modelo lo genera
        return back()->with('ok','Guardado');
    }

    public function destroy(Producto $producto)
    {
        $producto->delete();
        return redirect()->route('admin.productos.index')->with('ok','Eliminado');
    }
}
