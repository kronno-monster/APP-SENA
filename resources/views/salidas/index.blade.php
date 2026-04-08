@extends('layouts.app')

@section('title', 'Salidas')

@section('content')
<div class="card shadow">
    <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">📤 Salidas de Mercancía</h5>
        <a href="{{ route('salidas.create') }}" class="btn btn-success btn-sm">➕ Nueva Salida</a>
    </div>
    <div class="card-body">
        <table class="table table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Cliente</th>
                    <th>Documento</th>
                    <th>Fecha</th>
                    <th>Total</th>
                    <th>Registrado por</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($salidas as $salida)
                <tr>
                    <td>{{ $salida->id }}</td>
                    <td>{{ $salida->cliente_nombre }}</td>
                    <td>{{ $salida->cliente_documento ?? 'N/A' }}</td>
                    <td>{{ \Carbon\Carbon::parse($salida->fecha)->format('d/m/Y') }}</td>
                    <td>${{ number_format($salida->total, 2) }}</td>
                    <td>{{ $salida->user->name }}</td>
                    <td>
                        <a href="{{ route('salidas.show', $salida->id) }}" class="btn btn-info btn-sm">👁️ Ver</a>
                        <form action="{{ route('salidas.destroy', $salida->id) }}" method="POST" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar?')">🗑️</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted">No hay salidas registradas.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection