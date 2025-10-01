<!DOCTYPE html>
<html>
<head>
    <title>Lista de Técnicos</title>
     <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<h1>Técnicos Registrados</h1>

<a href="{{ url('/') }}"> Volver al Home</a>
<br><br>

@if (session('success'))
    <p style="color: green;">{{ session('success') }}</p>
@endif

<a href="{{ route('tecnicos.create') }}">+ Nuevo Técnico</a>

<table border="1" cellpadding="5" cellspacing="0" style="margin-top: 10px;">
    <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Especialidad</th>
        <th>Teléfono</th>
        <th>Email</th>
        <th>Acciones</th>
    </tr>
    @foreach ($tecnicos as $tecnico)
        <tr>
            <td>{{ $tecnico->id }}</td>
            <td>{{ $tecnico->nombre }}</td>
            <td>{{ $tecnico->especialidad }}</td>
            <td>{{ $tecnico->telefono }}</td>
            <td>{{ $tecnico->email }}</td>
            <td>
                <a href="{{ route('tecnicos.show', $tecnico->id) }}">👁 Ver</a>
                <a href="{{ route('tecnicos.edit', $tecnico->id) }}">✏ Editar</a>
                <form action="{{ route('tecnicos.destroy', $tecnico->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="return confirm('¿Seguro que deseas eliminar este técnico?')">
                        🗑 Eliminar
                    </button>
                </form>
            </td>
        </tr>
    @endforeach
</table>
</body>
</html>
