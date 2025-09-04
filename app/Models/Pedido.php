<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pedido extends Model
{
    protected $table = 'pedidos';
    protected $fillable = [
        'codigo','email','nombre','telefono',
        'direccion','ciudad','region','distrito','referencia',
        'total','estado'
    ];

    public function items(){ return $this->hasMany(PedidoItem::class, 'pedido_id'); }
}
