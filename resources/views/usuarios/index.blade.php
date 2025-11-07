<!DOCTYPE html>
<html>
<head>
    <title>Listado de Usuarios</title>
</head>
<body>
<h1>Usuarios</h1>

<a href="{{ route('usuarios.create') }}">Crear Usuario</a>

@if(session('success'))
    <p style="color: green">{{ session('success') }}</p>
@endif

<table>
    <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Email</th>
        <th>Acciones</th>
    </tr>

    @foreach($usuarios as $usuario)
        <tr>
            <td>{{ $usuario['id'] }}</td>
            <td>{{ $usuario['nombre'] }}</td>
            <td>{{ $usuario['email'] }}</td>
            <td>
                <a href="{{ route('usuarios.edit', $usuario['id']) }}">Editar</a>
                
                <form action="{{ route('usuarios.destroy', $usuario['id']) }}" method="POST" style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Eliminar</button>
                </form>
            </td>
        </tr>
    @endforeach
</table>

</body>
</html>