@extends('layouts.app')

@section('title', 'Productos')

@section('content')
<div class="card shadow">
    <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">📦 Productos</h5>
        <a href="{{ route('productos.create') }}" class="btn btn-success btn-sm">➕ Nuevo Producto</a>
    </div>
    <div class="card-body">
        <table class="table table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Referencia</th>
                    <th>Subcategoría</th>
                    <th>Stock</th>
                    <th>Stock Mín.</th>
                    <th>Precio Compra</th>
                    <th>Precio Venta</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($productos as $producto)
                <tr>
                    <td>{{ $producto->id }}</td>
                    <td>{{ $producto->nombre }}</td>
                    <td>{{ $producto->referencia }}</td>
                    <td>{{ $producto->subcategoria->nombre }}</td>
                    <td>
                        @if($producto->stock_actual < $producto->stock_minimo)
                            <span class="badge bg-danger">{{ $producto->stock_actual }}</span>
                        @else
                            <span class="badge bg-success">{{ $producto->stock_actual }}</span>
                        @endif
                    </td>
                    <td>{{ $producto->stock_minimo }}</td>
                    <td>${{ number_format($producto->precio_compra, 2) }}</td>
                    <td>${{ number_format($producto->precio_venta, 2) }}</td>
                    <td>
                        @if($producto->estado)
                            <span class="badge bg-success">Activo</span>
                        @else
                            <span class="badge bg-secondary">Inactivo</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('productos.show', $producto->id) }}" class="btn btn-info btn-sm">👁️ Ver</a>
                        <a href="{{ route('productos.edit', $producto->id) }}" class="btn btn-warning btn-sm">✏️ Editar</a>
                        <form action="{{ route('productos.destroy', $producto->id) }}" method="POST" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar?')">🗑️</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="10" class="text-center text-muted">No hay productos registrados.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection