<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\{Pedido, PedidoItem, ProductoVariante};

class CheckoutController extends Controller
{
    public function form()
    {
        $carrito = session('carrito', []);
        if (empty($carrito)) {
            return redirect()->route('home')->with('error', 'Tu carrito está vacío.');
        }
        $total = 0;
        foreach ($carrito as $row) $total += $row['qty'] * $row['precio'];

        return view('shop.checkout', compact('carrito','total'));
    }

    public function crearPedido(Request $request)
    {
        $carrito = session('carrito', []);
        if (empty($carrito)) return redirect()->route('home')->with('error','Tu carrito está vacío.');

        $data = $request->validate([
            'email'      => 'required|email',
            'nombre'     => 'required|string|max:120',
            'telefono'   => 'nullable|string|max:30',
            'direccion'  => 'required|string|max:200',
            'ciudad'     => 'nullable|string|max:80',
            'region'     => 'nullable|string|max:80',
            'distrito'   => 'nullable|string|max:80',
            'referencia' => 'nullable|string|max:200',
        ]);

        // Recalcular total y validar stock
        $total = 0;
        foreach ($carrito as $varianteId => $row) {
            $variante = ProductoVariante::findOrFail((int)$varianteId);
            if ($row['qty'] > $variante->stock) {
                return back()->with('error', "Stock insuficiente para {$row['nombre']}.");
            }
            $total += $row['qty'] * $row['precio'];
        }

        $codigo = Str::upper(Str::random(8));

        $pedido = Pedido::create([
            'codigo'     => $codigo,
            'email'      => $data['email'],
            'nombre'     => $data['nombre'],
            'telefono'   => $data['telefono'] ?? null,
            'direccion'  => $data['direccion'],
            'ciudad'     => $data['ciudad'] ?? null,
            'region'     => $data['region'] ?? null,
            'distrito'   => $data['distrito'] ?? null,
            'referencia' => $data['referencia'] ?? null,
            'total'      => $total,
            'estado'     => 'pendiente',
        ]);

        foreach ($carrito as $varianteId => $row) {
            PedidoItem::create([
                'pedido_id'       => $pedido->id,
                'producto_id'     => $row['producto_id'],
                'variante_id'     => (int)$varianteId,
                'nombre_producto' => $row['nombre'],
                'color'           => $row['color'],   // opcional: parsear nombre si quieres
                'talla'           => $row['talla'],   // idem
                'precio'          => $row['precio'],
                'qty'             => $row['qty'],
                'subtotal'        => $row['qty'] * $row['precio'],
            ]);
        }

        // Vaciar carrito
        // session()->forget('carrito');

        // return redirect()->route('pedido.ok', $pedido->codigo)->with('ok', 'Pedido creado. Estado: pendiente.');
        
      // Vaciar carrito
        session()->forget('carrito');

        // Cargar items para armar el mensaje de WhatsApp
        $pedido->load('items');

        // Teléfono destino
        $phone = preg_replace('/\D+/', '', env('WHATSAPP_NUMBER', ''));

        // Armar mensaje
        $lineas = [];
        foreach ($pedido->items as $it) {
            $var = trim(($it->color ? " {$it->color}" : '') . ($it->talla ? " {$it->talla}" : ''));
            $lineas[] = "• {$it->nombre_producto}{$var} x{$it->qty} — S/ " . number_format($it->subtotal, 2);
        }
        $msg  = "Hola, quisiera confirmar mi pedido *{$pedido->codigo}*.\n";
        $msg .= "Total: *S/ " . number_format($pedido->total, 2) . "*\n\n";
        $msg .= "Detalle:\n" . implode("\n", $lineas) . "\n\n";
        $msg .= "Datos de envío:\n{$pedido->direccion}";
        if ($pedido->distrito) $msg .= ", {$pedido->distrito}";
        if ($pedido->ciudad)   $msg .= ", {$pedido->ciudad}";
        if ($pedido->region)   $msg .= ", {$pedido->region}";
        if ($pedido->telefono) $msg .= "\nTel: {$pedido->telefono}";
        $msg .= "\n\nEnlace del pedido: " . route('pedido.ok', $pedido->codigo);

        // Armar URL de WhatsApp solo si hay número
        $waUrl = $phone ? ("https://api.whatsapp.com/send?phone={$phone}&text=" . rawurlencode($msg)) : null;

        // Ir a la página de “Gracias” con el botón de WhatsApp
        return redirect()
            ->route('pedido.ok', $pedido->codigo)
            ->with('ok', 'Pedido creado. Estado: pendiente.')
            ->with('wa_url', $waUrl);   // ← aquí pasamos el enlace para el botón

    }

    public function ok(string $codigo)
    {
        $pedido = Pedido::with('items')->where('codigo', $codigo)->firstOrFail();
        return view('shop.pedido_ok', compact('pedido'));
    }
}
