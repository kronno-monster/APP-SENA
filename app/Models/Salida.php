<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Salida extends Model
{
    use HasFactory;

    protected $fillable = [
        'fecha', 'cliente_nombre', 'cliente_documento',
        'observaciones', 'total', 'user_id'
    ];
    protected $table = 'salidas';

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function productos()
    {
        return $this->belongsToMany(Producto::class, 'salida_producto')
                    ->withPivot('cantidad', 'precio_unitario');
    }
}