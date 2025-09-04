<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class ProductoVariante extends Model
{
    protected $table = 'producto_variantes';
    protected $fillable = ['producto_id','sku','color','talla','precio','precio_tachado','stock'];

    public function producto() { return $this->belongsTo(Producto::class, 'producto_id'); }

    protected static function booted()
    {
        static::saving(function ($v) {
            // Normaliza color y talla (si vienen vacíos, usamos defaults)
            $v->color = $v->color ? trim($v->color) : 'STD';
            $v->talla = $v->talla ? trim((string)$v->talla) : 'UNI';

            // SIEMPRE regeneramos SKU desde código+color+talla
            $v->sku = static::makeSkuFrom($v);
        });
    }

    public static function makeSkuFrom(self $v): string
    {
        $producto = $v->relationLoaded('producto') ? $v->producto : Producto::find($v->producto_id);

        // codigo del producto es obligatorio
        $codigo = Str::upper(trim($producto?->codigo ?? 'PROD'.$v->producto_id));

        $color = Str::upper(Str::slug($v->color, '')); // "Rojo vino" => "ROJOVINO"
        $talla = Str::upper(Str::slug((string)$v->talla, ''));

        $base = substr(preg_replace('/[^A-Z0-9-]/', '', "{$codigo}-{$color}-{$talla}"), 0, 60);

        // Garantiza unicidad por si se repite
        $sku = $base; $i = 2;
        while (static::where('sku', $sku)
            ->when($v->exists, fn($q) => $q->where('id', '!=', $v->id))
            ->exists()) {
            $sku = $base.'-'.$i;
            $i++;
        }
        return $sku;
    }

}
