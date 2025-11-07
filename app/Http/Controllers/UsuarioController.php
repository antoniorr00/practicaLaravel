<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UsuarioController extends Controller
{
    public function index()
    {
        $usuarios = session('usuarios');
        return view('usuarios.index', compact('usuarios'));
    }

    public function create()
    {
        return view('usuarios.create');
    }

    public function store(Request $request)
    {
        $usuarios = session('usuarios');

        $usuarios[] = [
            'id' => count($usuarios) + 1,
            'nombre' => $request->nombre,
            'email' => $request->email
        ];

        session(['usuarios' => $usuarios]);

        return redirect()->route('usuarios.index');
    }

    public function edit($id)
    {
        $usuarios = session('usuarios');
        $usuario = collect($usuarios)->firstWhere('id', $id);

        return view('usuarios.edit', compact('usuario'));
    }

    public function update(Request $request, $id)
    {
        $usuarios = session('usuarios');

        foreach ($usuarios as &$user) {
            if ($user['id'] == $id) {
                $user['nombre'] = $request->nombre;
                $user['email'] = $request->email;
            }
        }

        session(['usuarios' => $usuarios]);

        return redirect()->route('usuarios.index');
    }

    public function destroy($id)
    {
        $usuarios = session('usuarios');

        $usuarios = array_filter($usuarios, fn($u) => $u['id'] != $id);

        session(['usuarios' => array_values($usuarios)]);

        return redirect()->route('usuarios.index');
    }
}