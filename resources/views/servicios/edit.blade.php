<!DOCTYPE html>
<html>
<head>
    <title>Editar Servicio</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<h1>Editar Servicio</h1>

@if ($errors->any())
    <div style="color: red;">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('servicios.update', $servicio->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Equipo:</label>
    <select name="equipo_id" required>
        @foreach ($equipos as $equipo)
            <option value="{{ $equipo->id }}" {{ $equipo->id == $servicio->equipo_id ? 'selected' : '' }}>
                {{ $equipo->modelo }}
            </option>
        @endforeach
    </select><br><br>

    <label>Técnico:</label>
    <select name="tecnico_id">
        <option value="">-- Sin asignar --</option>
        @foreach ($tecnicos as $tecnico)
            <option value="{{ $tecnico->id }}" {{ $tecnico->id == $servicio->tecnico_id ? 'selected' : '' }}>
                {{ $tecnico->nombre }}
            </option>
        @endforeach
    </select><br><br>

    <label>Fecha Recepción:</label>
    <input type="date" name="fecha_recepcion" value="{{ $servicio->fecha_recepcion }}" required><br><br>

    <label>Estado:</label>
    <select name="estado" required>
        <option value="recibiendo" {{ $servicio->estado == 'recibiendo' ? 'selected' : '' }}>Recibiendo</option>
        <option value="reparando" {{ $servicio->estado == 'reparando' ? 'selected' : '' }}>Reparando</option>
        <option value="finalizado" {{ $servicio->estado == 'finalizado' ? 'selected' : '' }}>Finalizado</option>
        <option value="entregado" {{ $servicio->estado == 'entregado' ? 'selected' : '' }}>Entregado</option>
    </select><br><br>

    <label>Diagnóstico:</label>
    <textarea name="diagnostico">{{ $servicio->diagnostico }}</textarea><br><br>

    <label>Solución:</label>
    <textarea name="solucion">{{ $servicio->solucion }}</textarea><br><br>

    <button type="submit">Actualizar</button>
</form>

<br>
<a href="{{ route('servicios.index') }}">⬅ Volver a la lista</a>
</body>
</html>
