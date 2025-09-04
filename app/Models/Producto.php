<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;   // <-- ESTA LÍNEA ES CLAVE


class Producto extends Model
{
    protected $table = 'productos';

    protected $fillable = ['nombre','slug','descripcion','marca','codigo','categoria_id','activo'];

    protected $casts = [
        'activo' => 'boolean',
    ];
    
    public function categoria()       { return $this->belongsTo(Categoria::class, 'categoria_id'); }
    public function variantes()       { return $this->hasMany(ProductoVariante::class, 'producto_id'); }
    public function imagenes()        { return $this->hasMany(ProductoImagen::class, 'producto_id')->orderBy('posicion'); }
    public function imagenPrincipal() { return $this->hasOne(ProductoImagen::class, 'producto_id')->where('es_principal', true); }

        // ---------- Hooks ----------
    protected static function booted()
    {
        static::saving(function ($p) {
            // Normaliza código (opcional)
            if (filled($p->codigo)) {
                $p->codigo = strtoupper(trim($p->codigo));
            }

            // Genera slug si está vacío (no lo sobreescribe si ya existe)
            if (blank($p->slug) && filled($p->nombre)) {
                $p->slug = static::uniqueSlugFrom($p->nombre, $p->id);
            }
        });
    }

    // Slug único a partir del nombre
    public static function uniqueSlugFrom(string $nombre, ?int $ignoreId = null): string
    {
        $base = Str::slug($nombre) ?: 'producto';
        $slug = $base; $i = 2;

        while (static::where('slug', $slug)
            ->when($ignoreId, fn($q)=>$q->where('id', '!=', $ignoreId))
            ->exists()) {
            $slug = $base.'-'.$i;
            $i++;
        }
        return $slug;
    }

    // ---------- Scopes útiles (opcional) ----------
    public function scopeActivo($q) { return $q->where('activo', 1); }

    // Buscar por nombre, código o marca
    public function scopeBuscar($q, ?string $term)
    {
        $term = trim((string)$term);
        if ($term === '') return $q;

        return $q->where(function ($qq) use ($term) {
            $qq->where('nombre', 'like', "%{$term}%")
               ->orWhere('codigo', 'like', "%{$term}%")
               ->orWhere('marca',  'like', "%{$term}%");
        });
    }

    // Si algún día quieres route model binding por slug:
    // public function getRouteKeyName() { return 'slug'; }
}
