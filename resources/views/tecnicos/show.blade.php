<!DOCTYPE html>
<html>
<head>
    <title>Detalle del Técnico</title>
     <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<h1>Detalle del Técnico</h1>


<br><br>

<p><strong>ID:</strong> {{ $tecnico->id }}</p>
<p><strong>Nombre:</strong> {{ $tecnico->nombre }}</p>
<p><strong>Especialidad:</strong> {{ $tecnico->especialidad }}</p>
<p><strong>Teléfono:</strong> {{ $tecnico->telefono }}</p>
<p><strong>Email:</strong> {{ $tecnico->email }}</p>

<br>
<a href="{{ route('tecnicos.index') }}">⬅ Volver a la lista</a> |
<a href="{{ route('tecnicos.edit', $tecnico->id) }}">✏ Editar</a>
</body>
</html>
