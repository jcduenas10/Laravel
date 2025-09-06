@extends('plantilla')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h2 class="mb-0">Productos</h2>
  <div class="d-flex gap-2">
    <a href="{{ route('menu') }}" class="btn btn-secondary">
      <i class="bi bi-arrow-left-circle me-1"></i> Menú
    </a>
    <a href="{{ route('productos.create') }}" class="btn btn-success">
      <i class="bi bi-plus-circle me-1"></i> Nuevo producto
    </a>
  </div>
</div>

<div class="card">
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead class="table-light">
        <tr>
          <th>Código</th><th>Nombre</th><th>Stock</th><th>Precio</th><th>Estado</th><th style="width: 160px">Acciones</th>
        </tr>
      </thead>
      <tbody>
        @foreach($productos as $p)
          <tr>
            <td>{{ $p->codigo }}</td>
            <td>{{ $p->nombre }}</td>
            <td>{{ $p->cantidad }}</td>
            <td>{{ number_format($p->precio, 2, ',', '.') }}</td>
            <td>
              @if($p->activo)
                <span class="badge text-bg-success">Activo</span>
              @else
                <span class="badge text-bg-secondary">Inactivo</span>
              @endif
            </td>
            <td>
              <div class="d-flex gap-2">
                <a class="btn btn-sm btn-primary" href="{{ route('productos.edit',$p) }}">
                  <i class="bi bi-pencil-square me-1"></i> Editar
                </a>
                <form method="POST" action="{{ route('productos.destroy',$p) }}"
                      onsubmit="return confirm('Deshabilitar este producto?')">
                  @csrf @method('DELETE')
                  <button class="btn btn-sm btn-warning">
                    <i class="bi bi-slash-circle me-1"></i> Deshabilitar
                  </button>
                </form>
              </div>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>

<div class="mt-3">
  {{ $productos->links() }}
</div>
@endsection
