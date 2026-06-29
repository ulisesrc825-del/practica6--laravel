<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SoloCelular
{
    public function handle(Request $request, Closure $next): Response
    {
        // Detecta si el dispositivo es móvil basándose en el User-Agent
        $isMobile = preg_match('/(android|iphone|ipad|tablet|mobile)/i', $request->userAgent());

        // Si es móvil y NO estamos en la ruta de inicio, redirige a /movil
        if ($isMobile && !$request->is('movil')) {
            return redirect('/movil');
        }

        return $next($request);
    }
}