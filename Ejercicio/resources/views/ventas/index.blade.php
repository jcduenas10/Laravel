@extends('plantilla')
@section('content')
<h2>Ventas (recientes)</h2>
<p><a href="{{ route('ventas.create') }}">+ Registrar venta</a></p>
<table role="grid">
  <thead>
    <tr>
      <th>Fecha</th><th>Código</th><th>Producto</th>
      <th>Cant.</th><th>Precio</th><th>Total</th>
    </tr>
  </thead>
  <tbody>
  @foreach($ventas as $v)
    <tr>
      <td>{{ $v->fecha }}</td>
      <td>{{ $v->producto->codigo }}</td>
      <td>{{ $v->producto->nombre }}</td>
      <td>{{ $v->cantidad_vendida }}</td>
      <td>{{ number_format($v->precio_unitario,2) }}</td>
      <td><strong>{{ number_format($v->total,2) }}</strong></td>
    </tr>
  @endforeach
  </tbody>
</table>
{{ $ventas->links() }}
<p><a href="{{ route('menu') }}">← Regresar al menú</a></p>
@endsection
