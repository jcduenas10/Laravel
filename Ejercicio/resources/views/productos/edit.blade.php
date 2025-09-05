@extends('plantilla')
@section('content')
<h2>Editar producto</h2>
<form method="POST" action="{{ route('productos.update',$producto) }}">
@csrf @method('PUT')
<label>Código (no editable)<input value="{{ $producto->codigo }}" disabled></label>
<label>Nombre <input name="nombre" value="{{ old('nombre',$producto->nombre) }}" required></label>
<label>Descripción <textarea name="descripcion">{{ old('descripcion',$producto->descripcion) }}</textarea></label>
<label>Cantidad <input type="number" name="cantidad" min="0" value="{{ old('cantidad',$producto->cantidad) }}" required></label>
<label>Precio <input type="number" step="0.01" min="0" name="precio" value="{{ old('precio',$producto->precio) }}" required></label>
<button>Actualizar</button>
</form>
<p><a href="{{ route('productos.index') }}">← Volver</a></p>
@endsection
