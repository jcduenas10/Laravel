@extends('plantilla')
@section('content')
<div class="row justify-content-center">
  <div class="col-md-6 col-lg-5">
    <h2 class="mb-3">Editar producto</h2>

    <form method="POST" action="{{ route('productos.update',$producto) }}" class="card card-body shadow-sm">
      @csrf @method('PUT')

      <div class="mb-3">
        <label class="form-label">Código</label>
        <input class="form-control" value="{{ $producto->codigo }}" disabled>
        {{-- El código es PK y no debe editarse --}}
      </div>

      <div class="mb-3">
        <label class="form-label">Nombre</label>
        <input name="nombre" class="form-control" 
               value="{{ old('nombre',$producto->nombre) }}" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Descripción</label>
        <textarea name="descripcion" class="form-control" rows="2">{{ old('descripcion',$producto->descripcion) }}</textarea>
      </div>

      <div class="row g-3">
        <div class="col-6">
          <label class="form-label">Cantidad</label>
          <input type="number" min="0" name="cantidad" class="form-control" 
                 value="{{ old('cantidad',$producto->cantidad) }}" required>
        </div>
        <div class="col-6">
          <label class="form-label">Precio</label>
          <input name="precio" class="form-control money-input" 
                 value="{{ old('precio',$producto->precio) }}" required>
        </div>
        <div class="form-check mt-2">
          <input class="form-check-input" type="checkbox" name="activo" value="1"
                @checked(old('activo', isset($producto) ? $producto->activo : true))>
          <label class="form-check-label">Producto activo (habilitado para vender)</label>
        </div>

      </div>

      <div class="d-flex gap-2 mt-3">
        <a href="{{ route('productos.index') }}" class="btn btn-secondary">
          <i class="bi bi-arrow-left-circle me-1"></i> Volver
        </a>
        <button class="btn btn-success ms-auto">
          <i class="bi bi-save2 me-1"></i> Actualizar
        </button>
      </div>
    </form>
  </div>
</div>
@endsection
