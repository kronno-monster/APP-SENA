@extends('layouts.app')

@section('title', 'Nueva Salida')

@section('content')
<div class="card shadow">
    <div class="card-header bg-success text-white">
        <h5 class="mb-0">➕ Registrar Salida de Mercancía</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('salidas.store') }}" method="POST">
            @csrf
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label fw-bold">Nombre del Cliente:</label>
                    <input type="text" name="cliente_nombre" class="form-control @error('cliente_nombre') is-invalid @enderror" value="{{ old('cliente_nombre') }}">
                    @error('cliente_nombre')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold">Documento del Cliente:</label>
                    <input type="text" name="cliente_documento" class="form-control" value="{{ old('cliente_documento') }}">
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label fw-bold">Fecha:</label>
                    <input type="date" name="fecha" class="form-control @error('fecha') is-invalid @enderror" value="{{ old('fecha', date('Y-m-d')) }}">
                    @error('fecha')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold">Observaciones:</label>
                    <textarea name="observaciones" class="form-control" rows="1">{{ old('observaciones') }}</textarea>
                </div>
            </div>

            <hr>
            <h6 class="fw-bold mb-3">📦 Productos</h6>

            <div id="productos-container">
                <div class="row producto-fila mb-2 align-items-end">
                    <div class="col-md-5">
                        <label class="form-label">Producto:</label>
                        <select name="productos[0][id]" class="form-select">
                            <option value="">-- Selecciona --</option>
                            @foreach($productos as $producto)
                                <option value="{{ $producto->id }}">
                                    {{ $producto->nombre }} (Stock: {{ $producto->stock_actual }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Cantidad:</label>
                        <input type="number" name="productos[0][cantidad]" class="form-control" min="1" value="1">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Precio Unitario:</label>
                        <input type="number" step="0.01" name="productos[0][precio_unitario]" class="form-control" min="0" value="0">
                    </div>
                    <div class="col-md-1">
                        <button type="button" class="btn btn-danger btn-sm w-100 eliminar-fila">🗑️</button>
                    </div>
                </div>
            </div>

            <button type="button" id="agregar-producto" class="btn btn-outline-success btn-sm mb-3">
                ➕ Agregar producto
            </button>

            <div class="d-flex gap-2 mt-3">
                <button type="submit" class="btn btn-success">💾 Registrar Salida</button>
                <a href="{{ route('salidas.index') }}" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    let index = 1;
    const productosHtml = `@foreach($productos as $producto)<option value="{{ $producto->id }}">{{ $producto->nombre }} (Stock: {{ $producto->stock_actual }})</option>@endforeach`;

    document.getElementById('agregar-producto').addEventListener('click', function () {
        const container = document.getElementById('productos-container');
        const fila = document.createElement('div');
        fila.className = 'row producto-fila mb-2 align-items-end';
        fila.innerHTML = `
            <div class="col-md-5">
                <select name="productos[${index}][id]" class="form-select">
                    <option value="">-- Selecciona --</option>
                    ${productosHtml}
                </select>
            </div>
            <div class="col-md-3">
                <input type="number" name="productos[${index}][cantidad]" class="form-control" min="1" value="1">
            </div>
            <div class="col-md-3">
                <input type="number" step="0.01" name="productos[${index}][precio_unitario]" class="form-control" min="0" value="0">
            </div>
            <div class="col-md-1">
                <button type="button" class="btn btn-danger btn-sm w-100 eliminar-fila">🗑️</button>
            </div>`;
        container.appendChild(fila);
        index++;
    });

    document.addEventListener('click', function (e) {
        if (e.target.classList.contains('eliminar-fila')) {
            const filas = document.querySelectorAll('.producto-fila');
            if (filas.length > 1) {
                e.target.closest('.producto-fila').remove();
            }
        }
    });
</script>
@endsection