<!DOCTYPE html>
<html>
<head>
    <title>Registrar Marcas</title>
     <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <h1>Nueva Marca</h1>

    {{-- Mostrar errores de validación --}}
    @if ($errors->any())
        <div style="color: red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('marcas.store') }}" method="POST">
        @csrf   {{-- Token de seguridad obligatorio --}}

        <label>Nombre:</label>
        <input type="text" name="nombre" required>
        <br><br>

        <button type="submit">Guardar</button>
    </form>
</body>
</html>
