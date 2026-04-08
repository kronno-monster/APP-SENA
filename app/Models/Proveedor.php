<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Proveedor extends Model
{
    use HasFactory;

    protected $fillable = ['nombre', 'nit', 'telefono', 'ciudad', 'email'];
    protected $table = 'proveedores';

    public function entradas()
    {
        return $this->hasMany(Entrada::class);
    }
}