@extends('plantilla')
@section('content')
<h1>Menú</h1>
<ul>
  <li><a href="{{ route('productos.index') }}">Gestionar Productos</a></li>
  <li><a href="{{ route('ventas.index') }}">Gestionar Ventas</a></li>
</ul>
@endsection
