<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerificarRol
{
    public function handle(Request $request, Closure $next, string $rol): Response
    {
        // Verifica si el usuario está logueado
        if (!auth()->check()) {
            return redirect('/login');
        }

        // Verifica si el usuario tiene el rol requerido
        if (auth()->user()->rol !== $rol) {
            abort(403, 'Acceso denegado: no tienes el rol requerido.');
        }

        return $next($request);
    }
}