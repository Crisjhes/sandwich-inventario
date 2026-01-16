<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
    /**
     * Permite el acceso si el rol del usuario coincide con los roles permitidos.
     *
     * Ejemplo:
     * Route::middleware('role:administrador')->group(...)
     * Route::middleware('role:encargado,vendedor')->group(...)
     */
    public function handle(Request $request, Closure $next, ...$roles)
    {
        $user = $request->user();

        if (!$user) {
            abort(401, 'No autenticado');
        }

        if (!in_array($user->rol, $roles, true)) {
            abort(403, 'No autorizado');
        }

        return $next($request);
    }
}
