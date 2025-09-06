@extends('plantilla')
@section('content')
<h1 class="mb-4">Menú</h1>
<div class="row g-4">
  <div class="col-md-6">
    <div class="card card-hover h-100">
      <div class="card-body d-flex flex-column">
        <div class="d-flex align-items-center mb-3">
          <i class="bi bi-box-seam fs-1 me-3 text-primary"></i>
          <div>
            <h5 class="card-title mb-0">Productos</h5>
            <small class="text-muted">Gestión de inventario</small>
          </div>
        </div>
        <p class="flex-grow-1">Crea, edita y elimina productos.</p>
        <a class="btn btn-primary mt-auto" href="{{ route('productos.index') }}">
          <i class="bi bi-card-checklist me-1"></i> Ir a Productos
        </a>
      </div>
    </div>
  </div>

  <div class="col-md-6">
    <div class="card card-hover h-100">
      <div class="card-body d-flex flex-column">
        <div class="d-flex align-items-center mb-3">
          <i class="bi bi-receipt fs-1 me-3 text-success"></i>
          <div>
            <h5 class="card-title mb-0">Ventas</h5>
            <small class="text-muted">Registro y listado</small>
          </div>
        </div>
        <p class="flex-grow-1">Registra ventas y consulta las más recientes.</p>
        <a class="btn btn-success mt-auto" href="{{ route('ventas.index') }}">
          <i class="bi bi-bag-check me-1"></i> Ir a Ventas
        </a>
      </div>
    </div>
  </div>
</div>
@endsection
