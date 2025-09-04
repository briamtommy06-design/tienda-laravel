<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
 use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Cache;
use App\Models\Categoria;


class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */

    public function boot(): void
    {
        //    View::composer('layouts.tienda', function ($view) {
        //     $menuCats = Categoria::with(['hijas' => function($q){
        //             $q->orderBy('nombre');             // SIN filtro activo para depurar
        //         }])
        //         ->whereNull('parent_id')               // categorías raíz
        //         ->orderBy('nombre')
        //         ->get();

        //     $view->with('menuCats', $menuCats);
        // });
        View::composer('layouts.tienda', function ($view) {
            $menuCats = Cache::remember('menu_categorias', 600, function () {
                return Categoria::roots()
                    ->where('activo', 1)
                    ->select('id','nombre','slug','slug_full','promo_image') // columnas necesarias
                    ->with([
                        'hijas' => fn($q) => $q->where('activo', 1)
                            ->orderBy('nombre')
                            ->select('id','nombre','slug','slug_full','promo_image','parent_id'),
                        'hijas.hijas' => fn($q) => $q->where('activo', 1)
                            ->orderBy('nombre')
                            ->select('id','nombre','slug','slug_full','promo_image','parent_id'),
                    ])
                    ->orderBy('nombre')
                    ->get();
            });

            $view->with('menuCats', $menuCats);
        });

    }
}
