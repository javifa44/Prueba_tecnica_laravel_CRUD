<!DOCTYPE html>
<html>
<head>
    <title>Servicios Registrados</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<h1>Servicios Registrados</h1>

@if (session('success'))
    <p style="color: green;">{{ session('success') }}</p>
@endif

<a href="{{ route('servicios.create') }}">+ Nuevo Servicio</a> |
<a href="{{ url('/') }}">⬅ Volver al Home</a>

<table border="1" cellpadding="5" cellspacing="0" style="margin-top: 10px;">
    <tr>
        <th>ID</th>
        <th>Equipo</th>
        <th>Técnico</th>
        <th>Fecha Recepción</th>
        <th>Estado</th>
        <th>Acciones</th>
    </tr>
    @foreach ($servicios as $servicio)
        <tr>
            <td>{{ $servicio->id }}</td>
            <td>{{ $servicio->equipo->modelo ?? 'Equipo eliminado' }}</td>
            <td>{{ $servicio->tecnico->nombre ?? 'Sin asignar' }}</td>
            <td>{{ $servicio->fecha_recepcion }}</td>
            <td>{{ ucfirst($servicio->estado) }}</td>
            <td>
                <a href="{{ route('servicios.show', $servicio->id) }}">👁 Ver</a>
                <a href="{{ route('servicios.edit', $servicio->id) }}">✏ Editar</a>
                <form action="{{ route('servicios.destroy', $servicio->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="return confirm('¿Seguro que deseas eliminar este servicio?')">
                        🗑 Eliminar
                    </button>
                </form>
            </td>
        </tr>
    @endforeach
</table>

</body>
</html>
