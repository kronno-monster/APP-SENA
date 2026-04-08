<?php

namespace App\Http\Controllers;

use App\Models\Salida;
use App\Models\Producto;
use App\Models\Movimiento;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SalidaController extends Controller
{
    public function index()
    {
        $salidas = Salida::with('user')->latest()->get();
        return view('salidas.index', compact('salidas'));
    }

    public function create()
    {
        $productos = Producto::where('estado', true)->where('stock_actual', '>', 0)->get();
        return view('salidas.create', compact('productos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'fecha'           => 'required|date',
            'cliente_nombre'  => 'required|max:150',
            'cliente_documento' => 'nullable|max:20',
            'observaciones'   => 'nullable',
            'productos'       => 'required|array|min:1',
            'productos.*.id'  => 'required|exists:productos,id',
            'productos.*.cantidad' => 'required|integer|min:1',
            'productos.*.precio_unitario' => 'required|numeric|min:0',
        ]);

        DB::transaction(function () use ($request) {
            $total = 0;
            foreach ($request->productos as $item) {
                $total += $item['cantidad'] * $item['precio_unitario'];
            }

            $salida = Salida::create([
                'fecha'              => $request->fecha,
                'cliente_nombre'     => $request->cliente_nombre,
                'cliente_documento'  => $request->cliente_documento,
                'observaciones'      => $request->observaciones,
                'total'              => $total,
                'user_id'            => auth()->id(),
            ]);

            foreach ($request->productos as $item) {
                $salida->productos()->attach($item['id'], [
                    'cantidad'        => $item['cantidad'],
                    'precio_unitario' => $item['precio_unitario'],
                ]);

                $producto = Producto::find($item['id']);
                $stockAntes = $producto->stock_actual;
                $producto->decrement('stock_actual', $item['cantidad']);

                Movimiento::create([
                    'producto_id'     => $producto->id,
                    'tipo'            => 'salida',
                    'cantidad'        => $item['cantidad'],
                    'stock_antes'     => $stockAntes,
                    'stock_despues'   => $stockAntes - $item['cantidad'],
                    'referencia_tipo' => 'salida',
                    'referencia_id'   => $salida->id,
                    'user_id'         => auth()->id(),
                ]);
            }
        });

        return redirect()->route('salidas.index')
                         ->with('success', 'Salida registrada y stock actualizado.');
    }

    public function show(Salida $salida)
    {
        $salida->load('productos', 'user');
        return view('salidas.show', compact('salida'));
    }

    public function edit(Salida $salida) {}
    public function update(Request $request, Salida $salida) {}

    public function destroy(Salida $salida)
    {
        $salida->delete();
        return redirect()->route('salidas.index')
                         ->with('success', 'Salida eliminada.');
    }
}
