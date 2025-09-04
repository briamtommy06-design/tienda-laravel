<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\{Categoria,Producto,ProductoVariante,ProductoImagen};

class CatalogoSeeder extends Seeder
{
    public function run(): void
    {
        $cat = Categoria::create([
            'nombre' => 'Zapatillas',
            'slug'   => 'zapatillas',
            'activo' => true,
        ]);

        $p = Producto::create([
            'nombre'       => 'Zapatilla Runner X',
            'slug'         => 'zapatilla-runner-x',
            'descripcion'  => 'Zapatilla ligera para running diario.',
            'marca'        => 'Abit Sport',
            'categoria_id' => $cat->id,
            'activo'       => true,
        ]);

        ProductoVariante::create([
            'producto_id'    => $p->id,
            'sku'            => 'RUNX-NEG-42',
            'color'          => 'Negro',
            'talla'          => '42',
            'precio'         => 199.90,
            'precio_tachado' => null,
            'stock'          => 25,
        ]);

        ProductoImagen::create([
            'producto_id'  => $p->id,
            'ruta'         => 'products/runnerx_1.jpg',
            'es_principal' => true,
            'posicion'     => 1,
        ]);
    }
}
