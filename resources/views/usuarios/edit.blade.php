<!DOCTYPE html>
<html>
<head>
    <title>Editar Usuario</title>
</head>
<body>
<h1>Editar Usuario</h1>

<form action="{{ route('usuarios.update', $usuario) }}" method="POST">
    @csrf
    @method('PUT')

    Nombre: <br>
    <input type="text" name="nombre" value="{{ $usuario->nombre }}" required> <br><br>

    Email: <br>
    <input type="email" name="email" value="{{ $usuario->email }}" required> <br><br>

    <button type="submit">Actualizar</button>
</form>

<br>
<a href="{{ route('usuarios.index') }}">Volver</a>

</body>
</html>