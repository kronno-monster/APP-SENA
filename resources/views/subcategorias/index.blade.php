@extends('layouts.app')

@section('title', 'Subcategorías')

@section('content')
<div class="card shadow">
    <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">📂 Subcategorías</h5>
        <a href="{{ route('subcategorias.create') }}" class="btn btn-success btn-sm">➕ Nueva Subcategoría</a>
    </div>
    <div class="card-body">
        <table class="table table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Categoría</th>
                    <th>Descripción</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($subcategorias as $sub)
                <tr>
                    <td>{{ $sub->id }}</td>
                    <td>{{ $sub->nombre }}</td>
                    <td>{{ $sub->categoria->nombre }}</td>
                    <td>{{ $sub->descripcion ?? 'N/A' }}</td>
                    <td>
                        <a href="{{ route('subcategorias.edit', $sub->id) }}" class="btn btn-warning btn-sm">✏️ Editar</a>
                        <form action="{{ route('subcategorias.destroy', $sub->id) }}" method="POST" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar?')">🗑️ Eliminar</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted">No hay subcategorías registradas.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection