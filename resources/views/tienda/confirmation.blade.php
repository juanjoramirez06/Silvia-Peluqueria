<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Estado de tu pago</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-light text-center p-5">
    <div class="container">
        <h1 class="mb-3 text-warning">Pago {{ ucfirst($status) }}</h1>
        <p class="lead">{{ $message }}</p>
        <p><strong>Referencia:</strong> {{ $reference }}</p>
        <a href="{{ route('tienda.index') }}" class="btn btn-warning mt-3">Volver a la tienda</a>
    </div>
</body>
</html>
