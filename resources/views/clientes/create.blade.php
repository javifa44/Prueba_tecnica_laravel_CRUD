<!DOCTYPE html>
<html>
<head>
    <title>Registrar Cliente</title>
     <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <h1>Nuevo Cliente</h1>

    @if ($errors->any())
        <div style="color: red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('clientes.store') }}" method="POST">
        @csrf
        <label>Nombre:</label>
        <input type="text" name="nombre" required> <br><br>

        <label>Teléfono:</label>
        <input type="text" name="telefono"> <br><br>

        <label>Email:</label>
        <input type="email" name="email"> <br><br>

        <button type="submit">Guardar</button>
    </form>
</body>
</html>
