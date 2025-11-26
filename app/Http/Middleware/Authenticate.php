<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     */
    protected function redirectTo(Request $request): ?string
    {
        if (! $request->expectsJson()) {
            // Si la ruta usa el guard 'cliente', redirigir al login del cliente
            if ($request->routeIs('agendar.*') || $request->is('cliente/*')) {
                return route('cliente.login');
            }

            // Por defecto, redirigir al login de usuarios (admin)
            return route('login');
        }

        return null;
    }
}