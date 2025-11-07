<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class VerificarUsuarios
{
    /**
     * Maneja una petición entrante.
     */
    public function handle(Request $request, Closure $next)
    {
        //Si no existe la clave 'usuarios' en sesión, la inicializamos
        if (!session()->has('usuarios')) {
            session([
                'usuarios' => [
                    ['id' => 1, 'nombre' => 'Juan', 'email' => 'juan@example.com'],
                    ['id' => 2, 'nombre' => 'Ana', 'email' => 'ana@example.com'],
                    ['id' => 3, 'nombre' => 'Carlos', 'email' => 'carlos@example.com'],
                ]
            ]);
        }

        //Continuar con la solicitud
        return $next($request);
    }
}