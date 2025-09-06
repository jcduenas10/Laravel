@extends('plantilla')
@section('content')
<div class="row justify-content-center">
  <div class="col-md-6 col-lg-5">
    <h2 class="mb-3">Registrar venta</h2>

    <form method="POST" action="{{ route('ventas.store') }}" class="card card-body shadow-sm" id="frmVenta">
      @csrf
      <div class="mb-3">
        <label class="form-label">Producto</label>
        <select name="producto_id" id="selProducto" class="form-select" required>
          <option value="">-- Seleccione --</option>
          @foreach($productos as $p)
            <option value="{{ $p->codigo }}" data-stock="{{ $p->cantidad }}" data-precio="{{ $p->precio }}">
              {{ $p->codigo }} — {{ $p->nombre }}
            </option>
          @endforeach
        </select>
        <div id="info" class="form-text"></div>
      </div>

      <div class="mb-3">
        <label class="form-label">Cantidad a vender</label>
        <input type="number" min="1" name="cantidad_vendida" id="txtCantidad" class="form-control" required>
      </div>

      <div class="mb-2">
        <span class="text-muted">Total:</span>
        <strong id="lblTotal">0,00</strong>
      </div>

      <div class="d-flex gap-2 mt-2">
        <a href="{{ route('ventas.index') }}" class="btn btn-secondary">
          <i class="bi bi-arrow-left-circle me-1"></i> Volver
        </a>
        <button class="btn btn-success ms-auto">
          <i class="bi bi-bag-check me-1"></i> Registrar
        </button>
      </div>
    </form>
  </div>
</div>
@endsection

@section('scripts')
<script>
  const sel=document.getElementById('selProducto');
  const qty=document.getElementById('txtCantidad');
  const info=document.getElementById('info');
  const lbl=document.getElementById('lblTotal');
  const nf  = new Intl.NumberFormat('es-CO', {minimumFractionDigits:2, maximumFractionDigits:2});

  function updateInfo(){
    const opt=sel.selectedOptions[0];
    if(!opt){ info.textContent=''; lbl.textContent='0,00'; return; }
    const stock=+opt.dataset.stock||0;
    const precio=parseFloat(opt.dataset.precio)||0;
    info.textContent=`Stock disponible: ${stock} | Precio unitario: ${nf.format(precio)}`;
    const q=+qty.value||0;
    lbl.textContent = nf.format(q*precio);
  }
  sel.addEventListener('change',updateInfo);
  qty.addEventListener('input',updateInfo);
</script>
@endsection
