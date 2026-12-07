<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ContentSecurityPolicy
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $directives = [
            "default-src 'self'",

            "script-src 'self' "
                . "https://cdnjs.cloudflare.com "
                . "https://cdn.jsdelivr.net "
                . "https://code.jquery.com "
                . "https://www.googletagmanager.com "
                . "https://connect.facebook.net "
                . "https://static.cloudflareinsights.com "
                . "https://ajax.cloudflare.com "
                . "https://unpkg.com",

            "style-src 'self' "
                . "https://cdnjs.cloudflare.com "
                . "https://fonts.googleapis.com "
                . "https://unpkg.com "
                . "https://cdn.jsdelivr.net "
                . "'sha256-XHJhfbSQDWYxvVdI3xdaIFDSM5oSM14AIeMaU/GSndA='",

            "style-src-attr 'unsafe-inline'",

            "font-src 'self' "
                . "https://fonts.gstatic.com "
                . "https://cdnjs.cloudflare.com "
                . "https://cdn.jsdelivr.net "
                . "data:",

            "img-src 'self' data: blob: https:",

            "connect-src 'self' "
                . "https://www.google-analytics.com "
                . "https://analytics.google.com "
                . "https://www.googletagmanager.com "
                . "https://cloudflareinsights.com "
                . "https://static.cloudflareinsights.com "
                . "https://cdn.jsdelivr.net "
                . "https://cdnjs.cloudflare.com",

            "frame-src 'self' "
                . "https://www.googletagmanager.com "
                . "https://www.youtube.com "
                . "https://www.facebook.com",

            "object-src 'none'",
            "base-uri 'self'",
            "form-action 'self'",
            "frame-ancestors 'self'",
        ];

        $response->headers->set(
            'Content-Security-Policy',
            implode('; ', $directives) . ';'
        );

        return $response;
    }
}