<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;

class JsonAuthenticate extends Middleware
{
    protected function redirectTo($request): ?string
    {
        return null; // nunca redirigir a 'login'
    }
}
 