@extends('plantilla')
@section('content')
<h2>Nuevo producto</h2>
<form method="POST" action="{{ route('productos.store') }}">
@csrf
<label>Código <input name="codigo" value="{{ old('codigo') }}" required></label>
<label>Nombre <input name="nombre" value="{{ old('nombre') }}" required></label>
<label>Descripción <textarea name="descripcion">{{ old('descripcion') }}</textarea></label>
<label>Cantidad <input type="number" name="cantidad" min="0" value="{{ old('cantidad',0) }}" required></label>
<label>Precio <input type="number" step="0.01" min="0" name="precio" value="{{ old('precio',0) }}" required></label>
<button>Guardar</button>
</form>
<p><a href="{{ route('productos.index') }}">← Volver</a></p>
@endsection
