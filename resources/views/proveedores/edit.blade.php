@extends('layouts.app')

@section('title', 'Editar Proveedor')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow">
            <div class="card-header bg-warning text-dark">
                <h5 class="mb-0">✏️ Editar Proveedor</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('proveedores.update', $proveedor->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nombre:</label>
                        <input type="text" name="nombre" class="form-control @error('nombre') is-invalid @enderror" value="{{ old('nombre', $proveedor->nombre) }}">
                        @error('nombre')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">NIT:</label>
                        <input type="text" name="nit" class="form-control @error('nit') is-invalid @enderror" value="{{ old('nit', $proveedor->nit) }}">
                        @error('nit')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Teléfono:</label>
                        <input type="text" name="telefono" class="form-control" value="{{ old('telefono', $proveedor->telefono) }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Ciudad:</label>
                        <input type="text" name="ciudad" class="form-control" value="{{ old('ciudad', $proveedor->ciudad) }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Email:</label>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $proveedor->email) }}">
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-warning">🔄 Actualizar</button>
                        <a href="{{ route('proveedores.index') }}" class="btn btn-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection