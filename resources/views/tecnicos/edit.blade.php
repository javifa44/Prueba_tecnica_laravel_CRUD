<!DOCTYPE html>
<html>
<head>
    <title>Editar Técnico</title>
     <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<h1>Editar Técnico</h1>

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

<form action="{{ route('tecnicos.update', $tecnico->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Nombre:</label>
    <input type="text" name="nombre" value="{{ $tecnico->nombre }}" required> <br><br>

    <label>Especialidad:</label>
    <input type="text" name="especialidad" value="{{ $tecnico->especialidad }}"> <br><br>

    <label>Teléfono:</label>
    <input type="text" name="telefono" value="{{ $tecnico->telefono }}" required> <br><br>

    <label>Email:</label>
    <input type="email" name="email" value="{{ $tecnico->email }}"> <br><br>

    <button type="submit">Actualizar</button>
</form>

<br>
<a href="{{ route('tecnicos.index') }}">⬅ Volver a la lista</a>
</body>
</html>
