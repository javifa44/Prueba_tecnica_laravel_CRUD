<!DOCTYPE html>
<html>
<head>
   <title>Lista marcas</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<h1>Marcas Registradas</h1>
<a href="{{ url('/') }}">Volver al Home</a>
<br><br>


    @if (session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    <a href="{{ route('marcas.create') }}">+ Nueva Marca</a>

    <table border="1" cellpadding="5" cellspacing="0" style="margin-top: 10px;">
    <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Cantidad de Equipos</th>
        <th>Acciones</th>
    </tr>
    @foreach ($marcas as $marca)
        <tr>
            <td>{{ $marca->id }}</td>
            <td>{{ $marca->nombre }}</td>
            <td>{{ $marca->equipos_count }}</td>
            <td>
                <a href="{{ route('marcas.show', $marca->id) }}">👁 Ver</a>
                <a href="{{ route('marcas.edit', $marca->id) }}">✏ Editar</a>
                <form action="{{ route('marcas.destroy', $marca->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="return confirm('¿Seguro que deseas eliminar esta marca?')">
                        🗑 Eliminar
                    </button>
                </form>
            </td>
        </tr>
    @endforeach
</table>



</body>

</html>
