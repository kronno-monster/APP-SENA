@extends('layouts.app')

@section('title', 'Ver Salida')

@section('content')
<div class="card shadow">
    <div class="card-header bg-info text-white">
        <h5 class="mb-0">👁️ Detalle de Salida #{{ $salida->id }}</h5>
    </div>
    <div class="card-body">
        <div class="row mb-3">
            <div class="col-md-4">
                <strong>Cliente:</strong> {{ $salida->cliente_nombre }}
            </div>
            <div class="col-md-4">
                <strong>Documento:</strong> {{ $salida->cliente_documento ?? 'N/A' }}
            </div>
            <div class="col-md-4">
                <strong>Fecha:</strong> {{ \Carbon\Carbon::parse($salida->fecha)->format('d/m/Y') }}
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-6">
                <strong>Registrado por:</strong> {{ $salida->user->name }}
            </div>
            @if($salida->observaciones)
            <div class="col-md-6">
                <strong>Observaciones:</strong> {{ $salida->observaciones }}
            </div>
            @endif
        </div>

        <h6 class="fw-bold">📦 Productos incluidos:</h6>
        <table class="table table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>Producto</th>
                    <th>Referencia</th>
                    <th>Cantidad</th>
                    <th>Precio Unitario</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($salida->productos as $producto)
                <tr>
                    <td>{{ $producto->nombre }}</td>
                    <td>{{ $producto->referencia }}</td>
                    <td>{{ $producto->pivot->cantidad }}</td>
                    <td>${{ number_format($producto->pivot->precio_unitario, 2) }}</td>
                    <td>${{ number_format($producto->pivot->cantidad * $producto->pivot->precio_unitario, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr class="table-dark">
                    <td colspan="4" class="text-end fw-bold">Total:</td>
                    <td class="fw-bold">${{ number_format($salida->total, 2) }}</td>
                </tr>
            </tfoot>
        </table>

        <a href="{{ route('salidas.index') }}" class="btn btn-secondary">⬅️ Volver</a>
    </div>
</div>
@endsection