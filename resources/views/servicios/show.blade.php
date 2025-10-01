<!DOCTYPE html>
<html>
<head>
    <title>Detalle del Servicio</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<h1>Detalle del Servicio</h1>

<p><strong>ID:</strong> {{ $servicio->id }}</p>
<p><strong>Equipo:</strong> {{ $servicio->equipo->modelo ?? 'Equipo eliminado' }}</p>
<p><strong>Técnico:</strong> {{ $servicio->tecnico->nombre ?? 'Sin asignar' }}</p>
<p><strong>Fecha Recepción:</strong> {{ $servicio->fecha_recepcion }}</p>
<p><strong>Estado:</strong> {{ ucfirst($servicio->estado) }}</p>
<p><strong>Diagnóstico:</strong> {{ $servicio->diagnostico }}</p>
<p><strong>Solución:</strong> {{ $servicio->solucion }}</p>

<br>
<a href="{{ route('servicios.index') }}">⬅ Volver a la lista</a>
<a href="{{ route('servicios.edit', $servicio->id) }}">✏ Editar</a>
</body>
</html>
