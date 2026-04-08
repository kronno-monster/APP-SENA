@extends('layouts.app')

@section('title', 'Entradas')

@section('content')
<div class="card shadow">
    <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">📥 Entradas de Mercancía</h5>
        <a href="{{ route('entradas.create') }}" class="btn btn-success btn-sm">➕ Nueva Entrada</a>
    </div>
    <div class="card-body">
        <table class="table table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Proveedor</th>
                    <th>Fecha</th>
                    <th>Total</th>
                    <th>Registrado por</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($entradas as $entrada)
                <tr>
                    <td>{{ $entrada->id }}</td>
                    <td>{{ $entrada->proveedor->nombre }}</td>
                    <td>{{ \Carbon\Carbon::parse($entrada->fecha)->format('d/m/Y') }}</td>
                    <td>${{ number_format($entrada->total, 2) }}</td>
                    <td>{{ $entrada->user->name }}</td>
                    <td>
                        <a href="{{ route('entradas.show', $entrada->id) }}" class="btn btn-info btn-sm">👁️ Ver</a>
                        <form action="{{ route('entradas.destroy', $entrada->id) }}" method="POST" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar?')">🗑️</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted">No hay entradas registradas.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection