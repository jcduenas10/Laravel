@extends('plantilla')
@section('content')
<h2>Registrar venta</h2>

<form method="POST" action="{{ route('ventas.store') }}" id="frmVenta">
@csrf
<label>Producto
  <select name="producto_id" id="selProducto" required>
    <option value="">-- Seleccione --</option>
    @foreach($productos as $p)
      <option value="{{ $p->codigo }}"
        data-stock="{{ $p->cantidad }}"
        data-precio="{{ $p->precio }}">
        {{ $p->codigo }} — {{ $p->nombre }}
      </option>
    @endforeach
  </select>
</label>

<div id="info" style="margin:.5rem 0; font-size:.9rem;"></div>

<label>Cantidad a vender
  <input type="number" min="1" name="cantidad_vendida" id="txtCantidad" required>
</label>

<p>Total: <strong id="lblTotal">0.00</strong></p>

<button>Registrar</button>
</form>

<p><a href="{{ route('ventas.index') }}">← Volver</a></p>

<script>
const sel=document.getElementById('selProducto');
const qty=document.getElementById('txtCantidad');
const info=document.getElementById('info');
const lbl=document.getElementById('lblTotal');

function updateInfo(){
  const opt=sel.selectedOptions[0];
  if(!opt){ info.textContent=''; lbl.textContent='0.00'; return; }
  const stock=+opt.dataset.stock||0;
  const precio=+opt.dataset.precio||0;
  info.textContent=`Stock disponible: ${stock} | Precio unitario: ${precio.toFixed(2)}`;
  const q=+qty.value||0;
  lbl.textContent=(q*precio).toFixed(2);
}
sel.addEventListener('change',updateInfo);
qty.addEventListener('input',updateInfo);
</script>
@endsection
