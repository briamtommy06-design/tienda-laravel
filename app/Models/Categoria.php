<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Categoria extends Model
{
    protected $table = 'categorias';

    // ➕ añadimos slug_full a fillable
    protected $fillable = ['nombre','slug','slug_full','parent_id','activo','promo_image'];

    protected $casts = ['activo' => 'boolean'];

    // ----------------- Relaciones -----------------
    public function padre()  { return $this->belongsTo(self::class, 'parent_id'); }
    public function hijas()  { return $this->hasMany(self::class, 'parent_id'); }
    public function productos() { return $this->hasMany(Producto::class, 'categoria_id'); }

    // ----------------- Scopes -----------------
    public function scopeRoot($q){ return $q->whereNull('parent_id'); }   // alias
    public function scopeRoots($q){ return $q->whereNull('parent_id'); }  // el que ya usabas

    // ----------------- Accesores/Helpers UI -----------------
    public function getFullPathNameAttribute(): string
    {
        $names = [];
        for ($n = $this; $n; $n = $n->padre) {
            array_unshift($names, $n->nombre);
        }
        return implode(' / ', $names);
    }

    // Ancestros para breadcrumb / ruta
    public function getAncestorsAttribute()
    {
        $anc = [];
        $p = $this->padre;
        while ($p) { $anc[] = $p; $p = $p->padre; }
        return array_reverse($anc);
    }

    // "Mujer › Ropa › Casacas"
    public function getRutaAttribute()
    {
        $parts = collect($this->ancestors)->pluck('nombre')->push($this->nombre);
        return $parts->join(' › ');
    }

    // Profundidad: 0 = raíz, 1 = hija, 2 = nieta...
    public function getDepthAttribute()
    {
        $d = 0; $p = $this->padre;
        while ($p) { $d++; $p = $p->padre; }
        return $d;
    }

    // IDs de esta categoría + todas sus descendientes
    public function descendantsAndSelfIds(): array
    {
        $ids  = [$this->id];
        $pend = [$this->id];

        while ($pend) {
            $pid = array_pop($pend);
            $childIds = self::where('parent_id', $pid)->pluck('id')->all();
            foreach ($childIds as $cid) {
                if (!in_array($cid, $ids)) {
                    $ids[] = $cid;
                    $pend[] = $cid;
                }
            }
        }
        return $ids;
    }

    // Arbol para selects (con ruta legible)
    public static function treeForSelect(?int $excludeId = null)
    {
        $all   = static::orderBy('nombre')->get();
        $roots = $all->whereNull('parent_id');

        $out = collect();

        $walk = function ($nodes, string $prefix = '') use (&$walk, &$out, $all, $excludeId) {
            foreach ($nodes as $cat) {
                if ($excludeId && $cat->id == $excludeId) continue;

                $cat->ruta = trim($prefix . $cat->nombre);
                $out->push($cat);

                $children = $all->where('parent_id', $cat->id);
                $walk($children, $cat->ruta . ' › ');
            }
        };

        $walk($roots);
        return $out;
    }

    // ----------------- slug_full (NUEVO) -----------------

    /**
     * Construye el slug_full (cadena "padre1/padre2/este") desde
     * el slug y el parent_id dados, sin depender de relaciones cargadas.
     */
    public static function buildSlugFullRaw(string $slug, ?int $parentId): string
    {
        $parts = [];
        $node = $parentId ? static::find($parentId) : null;
        while ($node) {
            $parts[] = $node->slug;
            $node = $node->parent_id ? static::find($node->parent_id) : null;
        }
        $parts = array_reverse($parts);
        $parts[] = $slug;

        return implode('/', $parts);
    }

    /** Recalcula recursivamente slug_full en todo el subárbol */
    public function refreshDescendantsSlugFull(): void
    {
        foreach ($this->hijas as $h) {
            $h->slug_full = static::buildSlugFullRaw($h->slug, $h->parent_id);
            $h->saveQuietly();
            $h->refreshDescendantsSlugFull();
        }
    }

    // Mantener slug/slug_full consistentes siempre
    protected static function booted()
    {
        // Antes de guardar: generar slug (si falta) y calcular slug_full
        static::saving(function (self $c) {
            $c->slug = $c->slug ?: Str::slug($c->nombre);
            $c->slug_full = static::buildSlugFullRaw($c->slug, $c->parent_id);
        });

        // Después de guardar: si cambió slug o padre, propagar a descendientes
        static::saved(function (self $c) {
            if ($c->wasChanged(['slug', 'parent_id'])) {
                $c->load('hijas');            // evitar N+1 en lo inmediato
                $c->refreshDescendantsSlugFull();
            }
        });
    }

    // ----------------- (RECOMENDACIÓN) -----------------
    // Este método es de controlador; muévelo a tu CategoriaController.
    // public function mostrar(string $slug)
    // {
    //     $cat = \App\Models\Categoria::where('slug',$slug)->firstOrFail();

    //     $ids = [$cat->id];
    //     $pend = [$cat->id];
    //     while ($pend) {
    //         $pid = array_pop($pend);
    //         $children = \App\Models\Categoria::where('parent_id',$pid)->pluck('id')->all();
    //         foreach ($children as $cid) {
    //             if (!in_array($cid,$ids)) { $ids[]=$cid; $pend[]=$cid; }
    //         }
    //     }

    //     $productos = \App\Models\Producto::with(['imagenPrincipal','variantes'])
    //         ->whereIn('categoria_id',$ids)
    //         ->where('activo',1)
    //         ->orderByDesc('id')
    //         ->paginate(24)
    //         ->withQueryString();

    //     return view('shop.categoria', compact('cat','productos'));
    // }
}
