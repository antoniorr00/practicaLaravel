<!DOCTYPE html>
<html>
<head>
    <title>Crear Usuario</title>
</head>
<body>
<h1>Crear Usuario</h1>

<form action="{{ route('usuarios.store') }}" method="POST">
    @csrf

    Nombre: <br>
    <input type="text" name="nombre" required> <br><br>

    Email: <br>
    <input type="email" name="email" required> <br><br>

    <button type="submit">Guardar</button>
</form>

<br>
<a href="{{ route('usuarios.index') }}">Volver</a>

</body>
</html>