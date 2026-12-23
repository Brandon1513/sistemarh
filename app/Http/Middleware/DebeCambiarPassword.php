<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Quien entró con una contraseña temporal no puede hacer nada más hasta cambiarla.
 * En la web lo manda a la pantalla de cambio; en la API responde 403 con un código que la app reconoce.
 */
class DebeCambiarPassword
{
    private const RUTAS_PERMITIDAS = ['password.cambiar', 'password.cambiar.guardar', 'logout'];

    private const API_PERMITIDA = ['api/v1/me', 'api/v1/logout', 'api/v1/password', 'api/v1/dispositivos'];

    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user || ! $user->debe_cambiar_password
            || $request->routeIs(...self::RUTAS_PERMITIDAS)
            || $request->is(...self::API_PERMITIDA)) {
            return $next($request);
        }

        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json([
                'message' => 'Antes de continuar, cambia tu contraseña temporal.',
                'codigo'  => 'debe_cambiar_password',
            ], 403);
        }

        return redirect()->route('password.cambiar');
    }
}
