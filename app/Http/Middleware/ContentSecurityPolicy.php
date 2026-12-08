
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

            // CSS
            "style-src 'self' 'unsafe-inline' "
                . "https://cdnjs.cloudflare.com "
                . "https://fonts.googleapis.com "
                . "https://unpkg.com "
                . "https://cdn.jsdelivr.net",

            // Fonts
            "font-src 'self' data: "
                . "https://fonts.gstatic.com "
                . "https://cdnjs.cloudflare.com "
                . "https://cdn.jsdelivr.net",

            // Images - restricted to trusted sources
            "img-src 'self' data: blob: "
                . "https://www.facebook.com "
                . "https://www.google-analytics.com "
                . "https://static.cloudflareinsights.com",

            // AJAX / API / Analytics
            "connect-src 'self' "
                . "https://www.google-analytics.com "
                . "https://analytics.google.com "
                . "https://www.googletagmanager.com "
                . "https://cloudflareinsights.com "
                . "https://static.cloudflareinsights.com "
                . "https://cdn.jsdelivr.net "
                . "https://cdnjs.cloudflare.com "
                . "https://www.facebook.com",

            // Frames
            "frame-src 'self' "
                . "https://www.googletagmanager.com "
                . "https://www.youtube.com "
                . "https://www.facebook.com",

            // Security
            "object-src 'none'",
            "base-uri 'self'",
            "form-action 'self' https://www.facebook.com",
            "frame-ancestors 'self'",
        ];

        $response->headers->set(
            'Content-Security-Policy',
            implode('; ', $directives) . ';'
        );

        return $response;
    }
}
