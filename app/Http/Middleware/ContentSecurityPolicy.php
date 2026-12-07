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

            // JavaScript
            "script-src 'self' "
                . "https://cdnjs.cloudflare.com "
                . "https://cdn.jsdelivr.net "
                . "https://code.jquery.com "
                . "https://www.googletagmanager.com "
                . "https://connect.facebook.net "
                . "https://static.cloudflareinsights.com "
                . "https://ajax.cloudflare.com "
                . "https://unpkg.com",

            // CSS - compatibility with inline styles
            "style-src 'self' 'unsafe-inline' "
                . "https://cdnjs.cloudflare.com "
                . "https://fonts.googleapis.com "
                . "https://unpkg.com "
                . "https://cdn.jsdelivr.net",

            // Fonts
            "font-src 'self' "
                . "https://fonts.gstatic.com "
                . "https://cdnjs.cloudflare.com "
                . "https://cdn.jsdelivr.net "
                . "data:",

            // Images
            "img-src 'self' data: blob: https:",

            // API, AJAX and tracking requests
            "connect-src 'self' "
                . "https://www.google-analytics.com "
                . "https://analytics.google.com "
                . "https://www.googletagmanager.com "
                . "https://cloudflareinsights.com "
                . "https://static.cloudflareinsights.com "
                . "https://cdn.jsdelivr.net "
                . "https://cdnjs.cloudflare.com "
                . "https://www.facebook.com/tr/",

            // Embedded frames
            "frame-src 'self' "
                . "https://www.googletagmanager.com "
                . "https://www.youtube.com "
                . "https://www.facebook.com",

            // Security restrictions
            "object-src 'none'",
            "base-uri 'self'",

            // Allow Facebook Pixel form submission
            "form-action 'self' https://www.facebook.com/tr/",

            "frame-ancestors 'self'",
        ];

        $response->headers->set(
            'Content-Security-Policy',
            implode('; ', $directives) . ';'
        );

        return $response;
    }
}