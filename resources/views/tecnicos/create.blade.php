<!DOCTYPE html>
<html>
<head>
    <title>Registrar Técnico</title>
     <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<h1>Nuevo Técnico</h1>

<br><br>

@if ($errors->any())
    <div style="color: red;">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('tecnicos.store') }}" method="POST">
    @csrf

    <label>Nombre:</label>
    <input type="text" name="nombre" required> <br><br>

    <label>Especialidad:</label>
    <input type="text" name="especialidad"> <br><br>

    <label>Teléfono:</label>
    <input type="text" name="telefono" required> <br><br>

    <label>Email:</label>
    <input type="email" name="email"> <br><br>

    <button type="submit">Guardar</button>
</form>

<br>
<a href="{{ route('tecnicos.index') }}">⬅ Volver a la lista</a>
</body>
</html>
