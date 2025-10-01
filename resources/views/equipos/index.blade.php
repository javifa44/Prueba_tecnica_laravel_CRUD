<!DOCTYPE html>
<html>
<head>
    <title>Lista de Equipos</title>
     <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<h1>Equipos Registrados</h1>

<a href="{{ url('/') }}"> Volver al Home</a>
<br><br>

@if (session('success'))
    <p style="color: green;">{{ session('success') }}</p>
@endif

<a href="{{ route('equipos.create') }}">+ Nuevo Equipo</a>

<table border="1" cellpadding="5" cellspacing="0" style="margin-top: 10px;">
    <tr>
        <th>ID</th>
        <th>Cliente</th>
        <th>Marca</th>
        <th>Tipo</th>
        <th>Modelo</th>
        <th>Fecha Ingreso</th>
        <th>Acciones</th>
    </tr>
    @foreach ($equipos as $equipo)
        <tr>
            <td>{{ $equipo->id }}</td>
            <td>{{ $equipo->cliente->nombre }}</td>
            <td>{{ $equipo->marca->nombre }}</td>
            <td>{{ $equipo->tipo }}</td>
            <td>{{ $equipo->modelo }}</td>
            <td>{{ $equipo->fecha_ingreso }}</td>
            <td>
                <a href="{{ route('equipos.show', $equipo->id) }}">👁 Ver</a>
                <a href="{{ route('equipos.edit', $equipo->id) }}">✏ Editar</a>
                <form action="{{ route('equipos.destroy', $equipo->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="return confirm('¿Seguro que deseas eliminar este equipo?')">
                        🗑 Eliminar
                    </button>
                </form>
            </td>
        </tr>
    @endforeach
</table>
</body>
</html>
