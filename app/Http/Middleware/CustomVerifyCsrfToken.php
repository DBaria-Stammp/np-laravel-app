<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;
use Illuminate\Http\Request;

class CustomVerifyCsrfToken extends Middleware
{
    /**
     * The URIs that should be excluded from CSRF verification.
     *
     * @var array<int, string>
     */
    protected $except = [
        //
    ];

    /**
     * Determine if the request has a valid CSRF token.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return bool
     */
    protected function tokensMatch($request)
    {
        // Skip CSRF verification ONLY for external ngrok domains (not localhost)
        $host = $request->getHost();
        
        // Check if it's actually an external ngrok domain (not localhost with ngrok)
        $isExternalNgrok = (str_contains($host, 'ngrok') || str_contains($host, 'ngrok-free')) 
            && !in_array($host, ['localhost', '127.0.0.1']);
        
        if ($isExternalNgrok) {
            return true;
        }

        // Use default CSRF verification for localhost and all other domains
        return parent::tokensMatch($request);
    }
}
