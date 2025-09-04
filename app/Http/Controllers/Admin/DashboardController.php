<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Producto, Categoria, Pedido};

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'productos'  => Producto::count(),
            'categorias' => Categoria::count(),
            'pedidos'    => Pedido::count(),
            'pendientes' => Pedido::where('estado','pendiente')->count(),
        ]);
    }
}
