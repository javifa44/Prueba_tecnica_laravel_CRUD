<!DOCTYPE html>
<html>
<head>
    <title>Detalle del Equipo</title>
     <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<h1>Detalle del Equipo</h1>

<p><strong>ID:</strong> {{ $equipo->id }}</p>
<p><strong>Cliente:</strong> {{ $equipo->cliente->nombre }}</p>
<p><strong>Marca:</strong> {{ $equipo->marca->nombre }}</p>
<p><strong>Tipo:</strong> {{ $equipo->tipo }}</p>
<p><strong>Modelo:</strong> {{ $equipo->modelo }}</p>
<p><strong>Fecha Ingreso:</strong> {{ $equipo->fecha_ingreso }}</p>

<br>
<a href="{{ route('equipos.index') }}">⬅ Volver a la lista</a>
<a href="{{ route('equipos.edit', $equipo->id) }}">✏ Editar</a>
</body>
</html>
