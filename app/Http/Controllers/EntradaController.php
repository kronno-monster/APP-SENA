<?php

namespace App\Http\Controllers;

use App\Models\Entrada;
use App\Models\Producto;
use App\Models\Proveedor;
use App\Models\Movimiento;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EntradaController extends Controller
{
    public function index()
    {
        $entradas = Entrada::with('proveedor', 'user')->latest()->get();
        return view('entradas.index', compact('entradas'));
    }

    public function create()
    {
        $proveedores = Proveedor::all();
        $productos   = Producto::where('estado', true)->get();
        return view('entradas.create', compact('proveedores', 'productos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'proveedor_id'    => 'required|exists:proveedores,id',
            'fecha'           => 'required|date',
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

            $entrada = Entrada::create([
                'proveedor_id'  => $request->proveedor_id,
                'fecha'         => $request->fecha,
                'observaciones' => $request->observaciones,
                'total'         => $total,
                'user_id'       => auth()->id(),
            ]);

            foreach ($request->productos as $item) {
                $entrada->productos()->attach($item['id'], [
                    'cantidad'        => $item['cantidad'],
                    'precio_unitario' => $item['precio_unitario'],
                ]);

                $producto = Producto::find($item['id']);
                $stockAntes = $producto->stock_actual;
                $producto->increment('stock_actual', $item['cantidad']);

                Movimiento::create([
                    'producto_id'     => $producto->id,
                    'tipo'            => 'entrada',
                    'cantidad'        => $item['cantidad'],
                    'stock_antes'     => $stockAntes,
                    'stock_despues'   => $stockAntes + $item['cantidad'],
                    'referencia_tipo' => 'entrada',
                    'referencia_id'   => $entrada->id,
                    'user_id'         => auth()->id(),
                ]);
            }
        });

        return redirect()->route('entradas.index')
                         ->with('success', 'Entrada registrada y stock actualizado.');
    }

    public function show(Entrada $entrada)
    {
        $entrada->load('proveedor', 'productos', 'user');
        return view('entradas.show', compact('entrada'));
    }

    public function edit(Entrada $entrada) {}
    public function update(Request $request, Entrada $entrada) {}

    public function destroy(Entrada $entrada)
    {
        $entrada->delete();
        return redirect()->route('entradas.index')
                         ->with('success', 'Entrada eliminada.');
    }
}
