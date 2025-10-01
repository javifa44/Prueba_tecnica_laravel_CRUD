<!DOCTYPE html>
<html>
    <head>
       <title>Detalle de la Marca</title>
        <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    </head>
    <body>
        <h1>Detalle de la Marca</h1>
         <p><strong>ID:</strong> {{ $marca->id }}</p>
    <p><strong>Nombre:</strong> {{ $marca->nombre }}</p>
    <br>
    <a href="{{ route('marcas.index') }}">⬅ Volver a la lista</a>
    <a href="{{ route('marcas.edit', $marca->id) }}">✏ Editar</a>
    </body>
</html>
