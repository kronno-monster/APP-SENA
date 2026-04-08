<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Subcategoria;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    public function index()
    {
        $productos = Producto::with('subcategoria')->get();
        return view('productos.index', compact('productos'));
    }

    public function create()
    {
        $subcategorias = Subcategoria::with('categoria')->get();
        return view('productos.create', compact('subcategorias'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre'        => 'required|max:150',
            'referencia'    => 'required|max:50|unique:productos',
            'subcategoria_id' => 'required|exists:subcategorias,id',
            'stock_minimo'  => 'required|integer|min:0',
            'precio_compra' => 'required|numeric|min:0',
            'precio_venta'  => 'required|numeric|min:0',
        ]);

        Producto::create($request->all());
        return redirect()->route('productos.index')
                         ->with('success', 'Producto creado exitosamente.');
    }

    public function show(Producto $producto)
    {
        return view('productos.show', compact('producto'));
    }

    public function edit(Producto $producto)
    {
        $subcategorias = Subcategoria::with('categoria')->get();
        return view('productos.edit', compact('producto', 'subcategorias'));
    }

    public function update(Request $request, Producto $producto)
    {
        $request->validate([
            'nombre'        => 'required|max:150',
            'referencia'    => 'required|max:50|unique:productos,referencia,' . $producto->id,
            'subcategoria_id' => 'required|exists:subcategorias,id',
            'stock_minimo'  => 'required|integer|min:0',
            'precio_compra' => 'required|numeric|min:0',
            'precio_venta'  => 'required|numeric|min:0',
        ]);

        $producto->update($request->all());
        return redirect()->route('productos.index')
                         ->with('success', 'Producto actualizado exitosamente.');
    }

    public function destroy(Producto $producto)
    {
        $producto->delete();
        return redirect()->route('productos.index')
                         ->with('success', 'Producto eliminado exitosamente.');
    }
}