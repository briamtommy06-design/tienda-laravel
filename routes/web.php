<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\CatalogoController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\CarritoController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\CheckoutController;
// arriba con tus otros use:
use App\Http\Middleware\AdminBasicAuth;



// ⬇️ IMPORTS ADMIN AL INICIO
use App\Http\Controllers\Admin\{
    DashboardController,
    CategoriaController as AdminCategoriaController,
    ProductoController as AdminProductoController,
    ProductoVarianteController,
    ProductoImagenController,
    PedidoController as AdminPedidoController
};
// routes/web.php

// /c/… acepta paths con barras (hombre/calzados/zapatillas)
// routes/web.php



// ----- Rutas públicas -----
Route::get('/checkout', [CheckoutController::class, 'form'])->name('checkout.form');
Route::post('/checkout', [CheckoutController::class, 'crearPedido'])->name('checkout.crear');
Route::get('/pedido/{codigo}', [CheckoutController::class, 'ok'])->name('pedido.ok');
// Route::get('/categoria/{slug}', [CategoriaController::class, 'mostrar'])->name('categoria.mostrar');
Route::get('/categoria/{slug_full}', [CategoriaController::class, 'mostrar'])
    ->where('slug_full', '.*')
    ->name('categoria.mostrar');

Route::get('/', [CatalogoController::class, 'index'])->name('home');
Route::get('/producto/{slug}', [ProductoController::class, 'mostrar'])->name('producto.mostrar');

Route::get('/carrito', [CarritoController::class, 'ver'])->name('carrito.ver');
Route::post('/carrito/agregar', [CarritoController::class, 'agregar'])->name('carrito.agregar');
Route::post('/carrito/actualizar', [CarritoController::class, 'actualizar'])->name('carrito.actualizar');
Route::post('/carrito/eliminar', [CarritoController::class, 'eliminar'])->name('carrito.eliminar');



// ----- Rutas Admin (usando la clase del middleware directamente) -----
Route::prefix('admin')
    ->middleware(AdminBasicAuth::class)   // << antes era 'admin.basic'
    ->name('admin.')
    ->group(function () {

    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('categorias', AdminCategoriaController::class)->except(['show']);
    Route::resource('productos',  AdminProductoController::class)->except(['show']);

    Route::post('productos/{producto}/variantes', [ProductoVarianteController::class, 'store'])->name('productos.variantes.store');
    Route::patch('productos/variantes/{variante}', [ProductoVarianteController::class, 'update'])->name('productos.variantes.update');
    Route::delete('productos/variantes/{variante}', [ProductoVarianteController::class, 'destroy'])->name('productos.variantes.destroy');

    Route::post('productos/{producto}/imagenes', [ProductoImagenController::class, 'store'])->name('productos.imagenes.store');
    Route::patch('productos/imagenes/{imagen}/principal', [ProductoImagenController::class, 'principal'])->name('productos.imagenes.principal');
    Route::delete('productos/imagenes/{imagen}', [ProductoImagenController::class, 'destroy'])->name('productos.imagenes.destroy');

    Route::get('pedidos', [AdminPedidoController::class, 'index'])->name('pedidos.index');
    Route::get('pedidos/{pedido}', [AdminPedidoController::class, 'show'])->name('pedidos.show');
    Route::patch('pedidos/{pedido}', [AdminPedidoController::class, 'updateEstado'])->name('pedidos.updateEstado');
});

