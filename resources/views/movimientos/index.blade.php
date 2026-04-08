@extends('layouts.app')

@section('title', 'Movimientos')

@section('content')
<div class="card shadow">
    <div class="card-header bg-dark text-white">
        <h5 class="mb-0">📊 Auditoría de Movimientos</h5>
    </div>
    <div class="card-body">
        <table class="table table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Producto</th>
                    <th>Tipo</th>
                    <th>Cantidad</th>
                    <th>Stock Antes</th>
                    <th>Stock Después</th>
                    <th>Referencia</th>
                    <th>Usuario</th>
                    <th>Fecha</th>
                </tr>
            </thead>
            <tbody>
                @forelse($movimientos as $mov)
                <tr>
                    <td>{{ $mov->id }}</td>
                    <td>{{ $mov->producto->nombre }}</td>
                    <td>
                        @if($mov->tipo === 'entrada')
                            <span class="badge bg-success">📥 Entrada</span>
                        @else
                            <span class="badge bg-danger">📤 Salida</span>
                        @endif
                    </td>
                    <td>{{ $mov->cantidad }}</td>
                    <td>{{ $mov->stock_antes }}</td>
                    <td>{{ $mov->stock_despues }}</td>
                    <td>
                        <span class="badge bg-secondary">
                            {{ ucfirst($mov->referencia_tipo) }} #{{ $mov->referencia_id }}
                        </span>
                    </td>
                    <td>{{ $mov->user->name }}</td>
                    <td>{{ $mov->created_at->format('d/m/Y H:i') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="text-center text-muted">No hay movimientos registrados.</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <div class="d-flex justify-content-center mt-3">
            {{ $movimientos->links() }}
        </div>
    </div>
</div>
@endsection