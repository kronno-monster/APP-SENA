<?php

namespace App\Http\Controllers;

use App\Models\Movimiento;
use App\Models\Producto;
use Illuminate\Http\Request;

class MovimientoController extends Controller
{
    public function index(Request $request)
    {
        $movimientos = Movimiento::with('producto', 'user')
                                 ->latest()
                                 ->paginate(20);
        return view('movimientos.index', compact('movimientos'));
    }
}
