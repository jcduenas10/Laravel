<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Sistema Ventas</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/@picocss/pico@2/css/pico.min.css">
</head>
<body class="container">
  @if(session('ok')) <article class="success">{{ session('ok') }}</article> @endif
  @yield('content')
</body>
</html>
