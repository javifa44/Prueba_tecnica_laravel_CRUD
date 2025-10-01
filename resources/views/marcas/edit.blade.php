<!DOCTYPE html>
<html>
<head>
    <title>Editar Marcas</title>
     <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <h1>Editar Marca</h1>

    {{-- Mostrar errores --}}
    @if ($errors->any())
        <div style="color: red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('marcas.update', $marca->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Nombre:</label>
        <input type="text" name="nombre" value="{{ $marca->nombre }}" required>
        <br><br>

        <button type="submit">Actualizar</button>
    </form>

    <br>
    <a href="{{ route('marcas.index') }}">⬅ Volver a la lista</a>
</body>
</html>
