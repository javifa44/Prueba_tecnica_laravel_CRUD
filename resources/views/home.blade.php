<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <title>Home | Taller de Reparación</title>
 <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
  <div class="container">
    <h1>Menú Principal</h1>
    <p class="help">Sistema CRUD - Taller de Reparación</p>

    <div class="grid">
      <section class="card">
        <h2>1) Clientes</h2>
        <p>Gestión de clientes registrados en el taller.</p>
        <a class="btn" href="{{ route('clientes.index') }}">Abrir</a>
      </section>

      <section class="card">
        <h2>2) Marcas</h2>
        <p>Registro de marcas de equipos.</p>
        <a class="btn" href="{{ route('marcas.index') }}">Abrir</a>
      </section>

      <section class="card">
        <h2>3) Equipos</h2>
        <p>Administración de equipos por cliente y marca.</p>
        <a class="btn" href="{{ route('equipos.index') }}">Abrir</a>
      </section>

      <section class="card">
        <h2>4) Técnicos</h2>
        <p>Gestión de técnicos y sus especialidades.</p>
        <a class="btn" href="{{ route('tecnicos.index') }}">Abrir</a>
      </section>

      <section class="card">
        <h2>5) Servicios</h2>
        <p>Seguimiento de reparaciones y diagnósticos.</p>
        <a class="btn" href="{{ route('servicios.index') }}">Abrir</a>
      </section>
    </div>
  </div>
</body>
</html>
