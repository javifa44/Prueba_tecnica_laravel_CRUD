<!DOCTYPE html>
<html>
<head>
    <title>Editar Equipo</title>
     <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<h1>Editar Equipo</h1>

@if ($errors->any())
    <div style="color: red;">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('equipos.update', $equipo->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Cliente:</label>
    <select name="cliente_id" required>
        @foreach ($clientes as $cliente)
            <option value="{{ $cliente->id }}" {{ $equipo->cliente_id == $cliente->id ? 'selected' : '' }}>
                {{ $cliente->nombre }}
            </option>
        @endforeach
    </select>
    <br><br>

    <label>Marca:</label>
    <select name="marca_id" required>
        @foreach ($marcas as $marca)
            <option value="{{ $marca->id }}" {{ $equipo->marca_id == $marca->id ? 'selected' : '' }}>
                {{ $marca->nombre }}
            </option>
        @endforeach
    </select>
    <br><br>

    <label>Tipo:</label>
    <input type="text" name="tipo" value="{{ $equipo->tipo }}" required> <br><br>

    <label>Modelo:</label>
    <input type="text" name="modelo" value="{{ $equipo->modelo }}"> <br><br>

    <label>Fecha Ingreso:</label>
    <input type="date" name="fecha_ingreso" value="{{ $equipo->fecha_ingreso }}" required> <br><br>

    <button type="submit">Actualizar</button>
</form>

<br>
<a href="{{ route('equipos.index') }}">⬅ Volver a la lista</a>
</body>
</html>
