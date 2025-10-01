<!DOCTYPE html>
<html>
<head>
    <title>Lista de Clientes</title>
     <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <h1>Clientes Registrados</h1>
    <a href="{{ url('/') }}"> Volver al Home</a>
<br><br>


    @if (session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    <a href="{{ route('clientes.create') }}">+ Nuevo Cliente</a>

    <table border="1" cellpadding="5" cellspacing="0" style="margin-top: 10px;">
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Teléfono</th>
            <th>Email</th>
            <th>Acciones</th>
        </tr>
        @foreach ($clientes as $cliente)
            <tr>
                <td>{{ $cliente->id }}</td>
                <td>{{ $cliente->nombre }}</td>
                <td>{{ $cliente->telefono }}</td>
                <td>{{ $cliente->email }}</td>
                <td>
                    <!-- Ver -->
                    <a href="{{ route('clientes.show', $cliente->id) }}">👁 Ver</a>

                    <!-- Editar -->
                    <a href="{{ route('clientes.edit', $cliente->id) }}">✏ Editar</a>

                    <!-- Eliminar -->
                    <form action="{{ route('clientes.destroy', $cliente->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('¿Seguro que deseas eliminar este cliente?')">
                            🗑 Eliminar
                        </button>
                    </form>
                </td>
            </tr>
        @endforeach
    </table>
</body>
</html>
