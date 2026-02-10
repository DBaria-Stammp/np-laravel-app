<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class HandleCsrfForNgrok
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if the request is from ngrok
        $host = $request->getHost();
        
        if (str_contains($host, 'ngrok') || str_contains($host, 'ngrok-free')) {
            // Configure session for cross-domain requests
            config([
                'session.same_site' => 'lax',
                'session.secure' => false,
            ]);
        }
        
        return $next($request);
    }
}
