<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pago extends Model
{
    protected $table = 'pagos';
    protected $fillable = ['pedido_id', 'metodo', 'monto', 'estado', 'referencia'];
    protected $casts = ['monto' => 'decimal:2'];

    public function pedido()
    {
        return $this->belongsTo(Pedido::class);
    }
}
