<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Log; // Importante: Asegúrate de incluir esta línea

class RegistrarPeticion
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 1. Capturamos el tiempo de inicio
        $inicio = microtime(true);

        // 2. Ejecutamos la petición
        $response = $next($request);

        // 3. Calculamos el tiempo transcurrido en milisegundos
        $tiempo = round((microtime(true) - $inicio) * 1000, 2);

        // 4. Registramos la información en el log
        Log::info('Petición registrada', [
            'metodo' => $request->method(),
            'url'    => $request->fullUrl(),
            'ip'     => $request->ip(),
            'tiempo' => $tiempo . 'ms',
            'status' => $response->getStatusCode(),
        ]);

        // 5. Retornamos la respuesta
        return $response;
    }
}