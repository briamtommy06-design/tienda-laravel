<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProductoVariante;

class CarritoController extends Controller
{
    // Ver carrito
    public function ver()
    {
        $carrito = session('carrito', []);
        $total = 0;
        foreach ($carrito as $row) {
            $total += $row['qty'] * $row['precio'];
        }
        return view('shop.carrito', compact('carrito','total'));
    }

    // Agregar al carrito
    public function agregar(Request $request)
    {
        $request->validate([
            'variante_id' => 'required|integer|exists:producto_variantes,id',
            'qty'         => 'required|integer|min:1',
        ]);

        $variante = ProductoVariante::with('producto.imagenPrincipal')->findOrFail($request->variante_id);

        $carrito = session('carrito', []);
        $key = (string)$variante->id;

        $qtySolicitada = (int)$request->qty;
        $qtyPermitida  = min($qtySolicitada, (int)$variante->stock);

        if (!isset($carrito[$key])) {
            $carrito[$key] = [
                'producto_id'  => $variante->producto->id,
                'producto_slug'=> $variante->producto->slug,
                'nombre'       => $variante->producto->nombre.' - '.$variante->color.' '.$variante->talla,
                'color'        =>$variante->color,
                'talla'        =>$variante->talla,
                'precio'       => (float)$variante->precio,
                'qty'          => 0,
                'imagen'       => optional($variante->producto->imagenPrincipal)->ruta,
                'stock'        => (int)$variante->stock,
            ];
        }

        $carrito[$key]['qty'] = min($carrito[$key]['qty'] + $qtyPermitida, (int)$variante->stock);

        session(['carrito' => $carrito]);
        return back()->with('ok', 'Producto agregado al carrito');
    }

    // Actualizar cantidad
    public function actualizar(Request $request)
    {
        $request->validate([
            'variante_id' => 'required|integer|exists:producto_variantes,id',
            'qty'         => 'required|integer|min:1',
        ]);

        $variante = ProductoVariante::findOrFail($request->variante_id);

        $carrito = session('carrito', []);
        $key = (string)$variante->id;

        if (!isset($carrito[$key])) {
            return back()->with('error', 'La variante no está en el carrito');
        }

        $carrito[$key]['qty'] = min((int)$request->qty, (int)$variante->stock);

        session(['carrito' => $carrito]);
        return back()->with('ok', 'Carrito actualizado');
    }

    // Eliminar ítem
    public function eliminar(Request $request)
    {
        $request->validate([
            'variante_id' => 'required|integer|exists:producto_variantes,id',
        ]);

        $carrito = session('carrito', []);
        unset($carrito[(string)$request->variante_id]);

        session(['carrito' => $carrito]);
        return back()->with('ok', 'Producto eliminado del carrito');
    }
}
