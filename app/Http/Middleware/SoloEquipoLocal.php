<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * El sistema no tiene inicio de sesión, por lo que solo debe responder a
 * peticiones hechas desde la misma computadora. Aunque alguien iniciara el
 * servidor escuchando en la red, cualquier otro equipo recibirá un 403.
 */
class SoloEquipoLocal
{
    private const IPS_LOCALES = ['127.0.0.1', '::1'];

    public function handle(Request $request, Closure $next): Response
    {
        if (! in_array($request->ip(), self::IPS_LOCALES, true)) {
            abort(403, 'El sistema solo puede utilizarse desde la computadora de la parroquia.');
        }

        return $next($request);
    }
}
