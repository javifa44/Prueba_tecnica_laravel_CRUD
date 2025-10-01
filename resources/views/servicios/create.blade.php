<!DOCTYPE html>
<html>
<head>
    <title>Registrar Servicio</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<h1>Nuevo Servicio</h1>

@if ($errors->any())
    <div style="color: red;">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('servicios.store') }}" method="POST">
    @csrf

    <label>Equipo:</label>
    <select name="equipo_id" required>
        @foreach ($equipos as $equipo)
            <option value="{{ $equipo->id }}">{{ $equipo->modelo }}</option>
        @endforeach
    </select><br><br>

    <label>Técnico:</label>
    <select name="tecnico_id">
        <option value="">-- Sin asignar --</option>
        @foreach ($tecnicos as $tecnico)
            <option value="{{ $tecnico->id }}">{{ $tecnico->nombre }}</option>
        @endforeach
    </select><br><br>

    <label>Fecha Recepción:</label>
    <input type="date" name="fecha_recepcion" required><br><br>

    <label>Estado:</label>
    <select name="estado" required>
        <option value="recibiendo">Recibiendo</option>
        <option value="reparando">Reparando</option>
        <option value="finalizado">Finalizado</option>
        <option value="entregado">Entregado</option>
    </select><br><br>

    <label>Diagnóstico:</label>
    <textarea name="diagnostico"></textarea><br><br>

    <label>Solución:</label>
    <textarea name="solucion"></textarea><br><br>

    <button type="submit">Guardar</button>
</form>

<br>
<a href="{{ route('servicios.index') }}">⬅ Volver a la lista</a>
</body>
</html>
