<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;

class VerifyCsrfToken extends Middleware
{
    /**
     * The URIs that should be excluded from CSRF verification.
     *
     * @var array<int, string>
     */
    protected $except = [ // hace que las rutas listadas no requieran verificación CSRF
        // El CSRF token es una medida de seguridad para prevenir ataques CSRF (Cross-Site Request Forgery) es decir, ataques que intentan realizar acciones no autorizadas en nombre del usuario autenticado.
        'logout',
        'login',
        'register',
        'realtro/listings/*'
    ];
}
