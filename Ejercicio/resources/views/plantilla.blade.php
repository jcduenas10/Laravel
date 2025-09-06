<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Sistema Ventas</title>

  {{-- Bootstrap + Icons --}}
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    .card-hover:hover{ transform: translateY(-2px); box-shadow: 0 0.5rem 1rem rgba(0,0,0,.15);}
  </style>
</head>
<body class="bg-light">
  <div class="container py-4">
    @if(session('ok')) <div class="alert alert-success">{{ session('ok') }}</div> @endif
    @if($errors->any())
      <div class="alert alert-danger mb-3">
        <ul class="mb-0">
          @foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach
        </ul>
      </div>
    @endif
    @yield('content')
  </div>

  {{-- Bootstrap --}}
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  {{-- Formato monetario es-CO para inputs con .money-input --}}
  <script>
  // Muestra como 7.900,00; el servidor (mutator) se encarga de convertir
  function attachMoneyInputs(){
    const nf = new Intl.NumberFormat('es-CO', { minimumFractionDigits:2, maximumFractionDigits:2 });
    document.querySelectorAll('input.money-input').forEach(inp=>{
      if(inp.value){
        const val = parseFloat(String(inp.value).replace(',','.'));
        if(!isNaN(val)) inp.value = nf.format(val);
      }
      inp.addEventListener('blur', ()=>{
        const raw = String(inp.value).replace(/\./g,'').replace(',','.');
        const num = parseFloat(raw);
        if(!isNaN(num)) inp.value = nf.format(num); else inp.value = '';
      });
    });
  }
  document.addEventListener('DOMContentLoaded', attachMoneyInputs);
</script>


  @yield('scripts')
</body>
</html>
