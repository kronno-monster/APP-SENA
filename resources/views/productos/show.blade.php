@extends('layouts.app')

@section('title', 'Ver Producto')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card shadow">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0">👁️ Detalle del Producto</h5>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <tr><th class="bg-light">Nombre</th><td>{{ $producto->nombre }}</td></tr>
                    <tr><th class="bg-light">Referencia</th><td>{{ $producto->referencia }}</td></tr>
                    <tr><th class="bg-light">Subcategoría</th><td>{{ $producto->subcategoria->nombre }}</td></tr>
                    <tr><th class="bg-light">Categoría</th><td>{{ $producto->subcategoria->categoria->nombre }}</td></tr>
                    <tr><th class="bg-light">Stock Actual</th><td>{{ $producto->stock_actual }}</td></tr>
                    <tr><th class="bg-light">Stock Mínimo</th><td>{{ $producto->stock_minimo }}</td></tr>
                    <tr><th class="bg-light">Precio Compra</th><td>${{ number_format($producto->precio_compra, 2) }}</td></tr>
                    <tr><th class="bg-light">Precio Venta</th><td>${{ number_format($producto->precio_venta, 2) }}</td></tr>
                    <tr><th class="bg-light">Estado</th><td>{{ $producto->estado ? 'Activo' : 'Inactivo' }}</td></tr>
                </table>
                <div class="d-flex gap-2">
                    <a href="{{ route('productos.edit', $producto->id) }}" class="btn btn-warning">✏️ Editar</a>
                    <a href="{{ route('productos.index') }}" class="btn btn-secondary">⬅️ Volver</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection