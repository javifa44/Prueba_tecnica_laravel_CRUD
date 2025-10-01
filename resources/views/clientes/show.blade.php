<!DOCTYPE html>
<html>
<head>
    <title>Detalle del Cliente</title>
     <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <h1>Detalle del Cliente</h1>

    <p><strong>ID:</strong> {{ $cliente->id }}</p>
    <p><strong>Nombre:</strong> {{ $cliente->nombre }}</p>
    <p><strong>Teléfono:</strong> {{ $cliente->telefono }}</p>
    <p><strong>Email:</strong> {{ $cliente->email }}</p>

    <br>
    <a href="{{ route('clientes.index') }}">⬅ Volver a la lista</a>
    <a href="{{ route('clientes.edit', $cliente->id) }}">✏ Editar</a>
</body>
</html>
