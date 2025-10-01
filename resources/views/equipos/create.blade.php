<!DOCTYPE html>
<html>
<head>
    <title>Registrar Equipo</title>
     <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<h1>Nuevo Equipo</h1>

@if ($errors->any())
    <div style="color: red;">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('equipos.store') }}" method="POST">
    @csrf

    <label>Cliente:</label>
    <select name="cliente_id" required>
        @foreach ($clientes as $cliente)
            <option value="{{ $cliente->id }}">{{ $cliente->nombre }}</option>
        @endforeach
    </select>
    <br><br>

    <label>Marca:</label>
    <select name="marca_id" required>
        @foreach ($marcas as $marca)
            <option value="{{ $marca->id }}">{{ $marca->nombre }}</option>
        @endforeach
    </select>
    <br><br>

    <label>Tipo:</label>
    <input type="text" name="tipo" required> <br><br>

    <label>Modelo:</label>
    <input type="text" name="modelo"> <br><br>

    <label>Fecha Ingreso:</label>
    <input type="date" name="fecha_ingreso" required> <br><br>

    <button type="submit">Guardar</button>
</form>

<br>
<a href="{{ route('equipos.index') }}">⬅ Volver a la lista</a>
</body>
</html>
