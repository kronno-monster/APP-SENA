@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white shadow">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="mb-0">Categorías</h6>
                    <h2 class="mb-0">{{ \App\Models\Categoria::count() }}</h2>
                </div>
                <span style="font-size:2.5rem">📁</span>
            </div>
            <div class="card-footer bg-transparent border-0">
                <a href="{{ route('categorias.index') }}" class="text-white text-decoration-none small">Ver todas →</a>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white shadow">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="mb-0">Productos</h6>
                    <h2 class="mb-0">{{ \App\Models\Producto::count() }}</h2>
                </div>
                <span style="font-size:2.5rem">📦</span>
            </div>
            <div class="card-footer bg-transparent border-0">
                <a href="{{ route('productos.index') }}" class="text-white text-decoration-none small">Ver todos →</a>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-dark shadow">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="mb-0">Proveedores</h6>
                    <h2 class="mb-0">{{ \App\Models\Proveedor::count() }}</h2>
                </div>
                <span style="font-size:2.5rem">🏭</span>
            </div>
            <div class="card-footer bg-transparent border-0">
                <a href="{{ route('proveedores.index') }}" class="text-dark text-decoration-none small">Ver todos →</a>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-danger text-white shadow">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="mb-0">Stock Crítico</h6>
                    <h2 class="mb-0">{{ \App\Models\Producto::stockCritico()->count() }}</h2>
                </div>
                <span style="font-size:2.5rem">⚠️</span>
            </div>
            <div class="card-footer bg-transparent border-0">
                <a href="{{ route('productos.index') }}" class="text-white text-decoration-none small">Ver productos →</a>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-6">
        <div class="card shadow">
            <div class="card-header bg-dark text-white">
                <h6 class="mb-0">📥 Últimas Entradas</h6>
            </div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Proveedor</th>
                            <th>Fecha</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse(\App\Models\Entrada::with('proveedor')->latest()->take(5)->get() as $entrada)
                        <tr>
                            <td>{{ $entrada->proveedor->nombre }}</td>
                            <td>{{ \Carbon\Carbon::parse($entrada->fecha)->format('d/m/Y') }}</td>
                            <td>${{ number_format($entrada->total, 2) }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="text-center text-muted">Sin entradas</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="card-footer">
                <a href="{{ route('entradas.index') }}" class="small">Ver todas →</a>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card shadow">
            <div class="card-header bg-dark text-white">
                <h6 class="mb-0">📤 Últimas Salidas</h6>
            </div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Cliente</th>
                            <th>Fecha</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse(\App\Models\Salida::with('user')->latest()->take(5)->get() as $salida)
                        <tr>
                            <td>{{ $salida->cliente_nombre }}</td>
                            <td>{{ \Carbon\Carbon::parse($salida->fecha)->format('d/m/Y') }}</td>
                            <td>${{ number_format($salida->total, 2) }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="text-center text-muted">Sin salidas</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="card-footer">
                <a href="{{ route('salidas.index') }}" class="small">Ver todas →</a>
            </div>
        </div>
    </div>
</div>
@endsection