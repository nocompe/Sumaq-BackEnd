<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    protected $table = 'productos';
    protected $fillable = [
        'categoria_id', 'nombre', 'descripcion', 'precio', 'imagen',
        'calorias', 'proteina', 'carbos', 'grasas', 'tag', 'disponible', 'stock',
    ];
    protected $casts = [
        'precio' => 'decimal:2',
        'disponible' => 'boolean',
    ];

    public function categoria()
    {
        return $this->belongsTo(Categoria::class);
    }

    public function detalles()
    {
        return $this->hasMany(DetallePedido::class);
    }
}
