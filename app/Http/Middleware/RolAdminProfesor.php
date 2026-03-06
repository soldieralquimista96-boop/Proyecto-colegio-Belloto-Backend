<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RolAdminProfesor
{
    /**
     * Verifica si el usuario autenticado tiene el rol 'admin_profesor'.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Verifica autenticación
        $user = $request->user();

        if (!$user || $user->rol !== 'admin_profesor') {
            return response()->json([
                'message' => 'Acceso denegado: solo los administradores pueden realizar esta acción.'
            ], 403);
        }

        return $next($request);
    }
}
 