<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetallePedido extends Model
{
    protected $table = 'detalle_pedido';
    protected $fillable = ['pedido_id', 'producto_id', 'cantidad', 'precio_unitario', 'notas'];
    protected $casts = ['precio_unitario' => 'decimal:2'];

    public function pedido()
    {
        return $this->belongsTo(Pedido::class);
    }

    public function producto()
    {
        return $this->belongsTo(Producto::class);
    }
}
