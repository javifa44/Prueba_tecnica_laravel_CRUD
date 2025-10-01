<!DOCTYPE html>
<html>
<head>
    <title>Editar Cliente</title>
     <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <h1>Editar Cliente</h1>

    @if ($errors->any())
        <div style="color: red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('clientes.update', $cliente->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Nombre:</label>
        <input type="text" name="nombre" value="{{ $cliente->nombre }}" required> <br><br>

        <label>Teléfono:</label>
        <input type="text" name="telefono" value="{{ $cliente->telefono }}"> <br><br>

        <label>Email:</label>
        <input type="email" name="email" value="{{ $cliente->email }}"> <br><br>

        <button type="submit">Actualizar</button>
    </form>

    <br>
    <a href="{{ route('clientes.index') }}">⬅ Volver a la lista</a>
</body>
</html>
