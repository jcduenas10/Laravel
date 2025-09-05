@extends('plantilla')
@section('content')
<h2>Productos</h2>
<a href="{{ route('productos.create') }}">+ Nuevo producto</a>
<table role="grid">
  <thead>
    <tr><th>Código</th><th>Nombre</th><th>Stock</th><th>Precio</th><th></th></tr>
  </thead>
  <tbody>
  @foreach($productos as $p)
    <tr>
      <td>{{ $p->codigo }}</td>
      <td>{{ $p->nombre }}</td>
      <td>{{ $p->cantidad }}</td>
      <td>{{ number_format($p->precio,2) }}</td>
      <td>
        <a href="{{ route('productos.edit',$p) }}">Editar</a>
        <form method="POST" action="{{ route('productos.destroy',$p) }}" style="display:inline">
          @csrf @method('DELETE')
          <button onclick="return confirm('¿Eliminar?')">Eliminar</button>
        </form>
      </td>
    </tr>
  @endforeach
  </tbody>
</table>
{{ $productos->links() }}
<p><a href="{{ route('menu') }}">← Regresar al menú</a></p>
@endsection
