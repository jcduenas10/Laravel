@extends('plantilla')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h2 class="mb-0">Ventas</h2>
  <div class="d-flex gap-2">
    <a href="{{ route('menu') }}" class="btn btn-secondary">
      <i class="bi bi-arrow-left-circle me-1"></i> Menú
    </a>
    <a href="{{ route('ventas.create') }}" class="btn btn-success">
      <i class="bi bi-plus-circle me-1"></i> Registrar venta
    </a>
  </div>
</div>

<div class="card">
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead class="table-light">
        <tr>
          <th>Fecha</th><th>Código</th><th>Producto</th>
          <th>Cant.</th><th>Precio</th><th>Total</th>
        </tr>
      </thead>
      <tbody>
        @foreach($ventas as $v)
          <tr>
            <td>{{ $v->fecha->timezone('America/Bogota')->format('d/m/Y H:i') }}</td>
            <td>{{ $v->producto->codigo }}</td>
            <td>{{ $v->producto->nombre }}</td>
            <td>{{ $v->cantidad_vendida }}</td>
            <td>{{ number_format($v->precio_unitario,2,',','.') }}</td>
            <td><strong>{{ number_format($v->total,2,',','.') }}</strong></td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>

<div class="mt-3">{{ $ventas->links() }}</div>
@endsection
