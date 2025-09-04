<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Pedido, ProductoVariante};
use Illuminate\Http\Request;

class PedidoController extends Controller
{
    public function index(Request $r)
    {
        $estado = $r->get('estado');
        $q      = trim($r->get('q'));
        $desde  = $r->get('desde');
        $hasta  = $r->get('hasta');

        $items = Pedido::query()
            ->when($estado, fn($qq)=>$qq->where('estado',$estado))
            ->when($q, fn($qq)=>$qq->where(function($w) use ($q){
                $w->where('codigo','like',"%$q%")
                  ->orWhere('email','like',"%$q%")
                  ->orWhere('nombre','like',"%$q%");
            }))
            ->when($desde, fn($qq)=>$qq->whereDate('created_at','>=',$desde))
            ->when($hasta, fn($qq)=>$qq->whereDate('created_at','<=',$hasta))
            ->orderByDesc('id')
            ->paginate(20)
            ->appends($r->query());

        return view('admin.pedidos.index', compact('items','estado','q','desde','hasta'));
    }

    public function show(Pedido $pedido)
    {
        $pedido->load('items');
        return view('admin.pedidos.show', compact('pedido'));
    }

    public function updateEstado(Request $r, Pedido $pedido)
    {
        $data = $r->validate([
            'estado' => 'required|in:pendiente,pagado,enviado,entregado,cancelado'
        ]);

        // Descontar stock al pasar a "pagado" (una sola vez)
        if ($data['estado']==='pagado' && $pedido->estado!=='pagado') {
            foreach ($pedido->items as $it) {
                if ($v = ProductoVariante::find($it->variante_id)) {
                    $v->decrement('stock', $it->qty);
                }
            }
        }

        $pedido->update(['estado'=>$data['estado']]);
        return back()->with('ok','Estado actualizado');
    }
}
