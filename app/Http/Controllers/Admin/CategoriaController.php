<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Cache;

class CategoriaController extends Controller
{
    // public function index()
    // {
    //     $cats = Categoria::orderBy('nombre')->paginate(30);
    //     return view('admin.categorias.index', compact('cats')); // <-- ahora envías $cats
    // }
// app/Http/Controllers/Admin/CategoriaController.php

    public function index(Request $r)
    {
        $q    = trim($r->get('q', ''));
        $root = $r->get('root'); // id o slug de la raíz a filtrar (opcional)

        $query = Categoria::query();

        // Búsqueda por nombre o slug
        if ($q !== '') {
            $query->where(function($x) use ($q) {
                $x->where('nombre','like',"%$q%")
                ->orWhere('slug','like',"%$q%");
            });
        }

        // Filtro por raíz (muestra raíz y todos sus descendientes)
        if ($root) {
            $rootCat = is_numeric($root)
                ? Categoria::find($root)
                : Categoria::where('slug',$root)->first();

            if ($rootCat) {
                $ids = $this->descendantIds($rootCat->id);
                $query->whereIn('id', $ids);
            }
        }

        $cats  = $query->orderBy('parent_id')->orderBy('nombre')
                    ->paginate(25)->appends($r->query());

        $roots = Categoria::roots()->orderBy('nombre')->get(['id','nombre','slug']);

        return view('admin.categorias.index', compact('cats','q','roots','root'));
    }

    /** Recolecta IDs de una categoría y todas sus descendientes */
    private function descendantIds(int $id): array
    {
        $ids = [$id];
        $pend = [$id];
        while ($pend) {
            $pid = array_pop($pend);
            $children = Categoria::where('parent_id',$pid)->pluck('id')->all();
            foreach ($children as $cid) {
                if (!in_array($cid, $ids)) { $ids[] = $cid; $pend[] = $cid; }
            }
        }
        return $ids;
    }


    // public function create()
    // {
    //     return view('admin.categorias.form', [
    //         'c'       => new Categoria(),                         // <-- la vista usa $c
    //         'padres'  => Categoria::orderBy('nombre')->get(),     // <-- y también $padres
    //     ]);
    // }

    public function store(Request $r)
    {
        $data = $r->validate([
            'nombre'       => 'required|string|max:160',
            'slug'         => 'nullable|string|max:200',
            'parent_id'    => 'nullable|exists:categorias,id',
            'activo'       => 'nullable|boolean',
            'promo_image'  => 'nullable|image|max:2048',
        ]);

        $data['slug']   = $data['slug'] ?: Str::slug($data['nombre']);
        $data['activo'] = $r->boolean('activo');

        if ($r->hasFile('promo_image')) {
            $data['promo_image'] = $r->file('promo_image')->store('categorias', 'public');
        }

        Categoria::create($data);
        Cache::forget('menu_categorias');

        return redirect()->route('admin.categorias.index')->with('ok','Categoría creada');
    }

    // public function edit(Categoria $categoria)
    // {
    //     return view('admin.categorias.form', [
    //         'c'       => $categoria,                                   // <-- $c
    //         'padres'  => Categoria::where('id','!=',$categoria->id)    // <-- $padres
    //                                ->orderBy('nombre')->get(),
    //     ]);
    // }

    public function update(Request $r, Categoria $categoria)
    {
        $data = $r->validate([
            'nombre'         => 'required|string|max:160',
            'slug'           => "nullable|string|max:200",
            'parent_id'      => 'nullable|exists:categorias,id',
            'activo'         => 'nullable|boolean',
            'promo_image'    => 'nullable|image|max:2048',
            'eliminar_promo' => 'nullable|boolean',
        ]);

        $data['slug']   = $data['slug'] ?: Str::slug($data['nombre']);
        $data['activo'] = $r->boolean('activo');

        if ($r->boolean('eliminar_promo') && $categoria->promo_image) {
            Storage::disk('public')->delete($categoria->promo_image);
            $data['promo_image'] = null;
        }

        if ($r->hasFile('promo_image')) {
            if ($categoria->promo_image) {
                Storage::disk('public')->delete($categoria->promo_image);
            }
            $data['promo_image'] = $r->file('promo_image')->store('categorias', 'public');
        }

        $categoria->update($data);
        Cache::forget('menu_categorias');

        return back()->with('ok','Categoría actualizada');
    }

    public function destroy(Categoria $categoria)
    {
        if ($categoria->promo_image) {
            Storage::disk('public')->delete($categoria->promo_image);
        }
        $categoria->delete();
        Cache::forget('menu_categorias');

        return redirect()->route('admin.categorias.index')->with('ok','Eliminada');
    }

private function parentOptions(?int $excludeId = null): array
{
    // 1) Descendientes a excluir (si estás editando)
    $excluir = [];
    if ($excludeId) {
        $stack = [$excludeId];
        while ($stack) {
            $id = array_pop($stack);
            $excluir[] = $id;
            Categoria::where('parent_id', $id)->pluck('id')->each(function ($cid) use (&$stack) {
                $stack[] = $cid;
            });
        }
    }

    // 2) Armar opciones jerárquicas
    $out = [];
    $roots = Categoria::whereNull('parent_id')->orderBy('nombre')->get();

    $walk = function ($nodes, $depth = 0) use (&$walk, &$out, $excluir) {
        foreach ($nodes as $node) {
            if (in_array($node->id, $excluir)) continue;

            // etiqueta: ruta completa "Padre / Hija / Nieta"
            $label = $node->full_path_name ?? (function ($n) {
                $names = [];
                for ($x = $n; $x; $x = $x->padre) array_unshift($names, $x->nombre);
                return implode(' / ', $names);
            })($node);

            $out[] = ['id' => $node->id, 'label' => str_repeat('— ', $depth) . $label];

            $walk($node->hijas()->orderBy('nombre')->get(), $depth + 1);
        }
    };

    $walk($roots);

    // Opcional: ordenar por etiqueta
    usort($out, fn($a,$b) => strcmp($a['label'], $b['label']));
    return $out;
}

// create
public function create()
{
    return view('admin.categorias.form', [
        'c'      => new Categoria(),
        'padres' => Categoria::treeForSelect(),   // objetos
    ]);
}

// edit
public function edit(Categoria $categoria)
{
    return view('admin.categorias.form', [
        'c'      => $categoria,
        'padres' => Categoria::treeForSelect($categoria->id),
    ]);
}

    
}
