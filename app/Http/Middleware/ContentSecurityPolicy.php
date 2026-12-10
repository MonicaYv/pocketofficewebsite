<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ContentSecurityPolicy
{
    /**
     * VAPT-004: URL => preverified integrity hash.
     * These are examples for specific versions, not an inventory of your site.
     * Add every actual, fixed-version external JS/CSS URL used by your app.
     * Never generate these hashes from live CDN responses at request time.
     */
    private const SRI_ASSETS = [
        'https://code.jquery.com/jquery-3.7.1.min.js' =>
            'sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=',

        'https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css' =>
            'sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB',

        'https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js' =>
            'sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // VAPT-004: inject SRI into complete, uncompressed HTML responses.
        $this->injectSri($request, $response);

        // VAPT-005: retain existing resource permissions and correct URL syntax.
        $directives = [
            "default-src 'self'",

            "script-src 'self' "
                . 'https://cdnjs.cloudflare.com '
                . 'https://cdn.jsdelivr.net '
                . 'https://code.jquery.com '
                . 'https://www.googletagmanager.com '
                . 'https://connect.facebook.net '
                . 'https://static.cloudflareinsights.com '
                . 'https://ajax.cloudflare.com '
                . 'https://unpkg.com',

            "style-src 'self' 'unsafe-inline' "
                . 'https://cdnjs.cloudflare.com '
                . 'https://fonts.googleapis.com '
                . 'https://unpkg.com '
                . 'https://cdn.jsdelivr.net',

            "font-src 'self' "
                . 'https://fonts.gstatic.com '
                . 'https://cdnjs.cloudflare.com '
                . 'https://cdn.jsdelivr.net '
                . 'data:',

            "img-src 'self' data: blob: https:",

            "connect-src 'self' "
                . 'https://www.google-analytics.com '
                . 'https://analytics.google.com '
                . 'https://www.googletagmanager.com '
                . 'https://cloudflareinsights.com '
                . 'https://static.cloudflareinsights.com '
                . 'https://cdn.jsdelivr.net '
                . 'https://cdnjs.cloudflare.com '
                . 'https://www.facebook.com/tr/',

            "frame-src 'self' "
                . 'https://www.googletagmanager.com '
                . 'https://www.youtube.com '
                . 'https://www.facebook.com',

            "object-src 'none'",
            "base-uri 'self'",
            "form-action 'self' https://www.facebook.com/tr/",
            "frame-ancestors 'self'",
        ];

        $response->headers->set(
            'Content-Security-Policy',
            implode('; ', $directives) . ';'
        );

        // Keep SAMEORIGIN consistent with frame-ancestors 'self'.
        // If no incoming framing is required, change both to DENY / 'none'.
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');

        return $response;
    }

    private function injectSri(Request $request, Response $response): void
    {
        $contentType = strtolower((string) $response->headers->get('Content-Type', ''));
        $mediaType = trim(explode(';', $contentType, 2)[0]);
        $encoding = strtolower(trim((string) $response->headers->get('Content-Encoding', '')));

        // Leave API/JSON, files, partial responses, compressed bodies and HEAD alone.
        if ($request->isMethod('HEAD')
            || $mediaType !== 'text/html'
            || ($encoding !== '' && $encoding !== 'identity')
            || $response->headers->has('Content-Disposition')
            || $response->headers->has('Content-Range')
            || $response->getStatusCode() === 206
        ) {
            return;
        }

        $html = $response->getContent();

        // A streamed/binary response returns false. Avoid wrapping HTML fragments
        // (e.g. HTMX/AJAX responses) in a full HTML document.
        if (!is_string($html) || !preg_match(
            '/\A(?:\xEF\xBB\xBF)?\s*(?:<!--.*?-->\s*)*(?:<!doctype\s+html\b|<html(?:\s|>))/is',
            $html
        )) {
            return;
        }

        // Laravel normally returns UTF-8. Do not rewrite a different charset.
        $charset = $response->getCharset();
        if (preg_match('/;\s*charset\s*=\s*"?([^;"\s]+)/i', $contentType, $matches)) {
            $charset = $matches[1];
        }
        if ($charset !== null && strcasecmp($charset, 'UTF-8') !== 0) {
            return;
        }
        if (!preg_match('//u', $html)) {
            return;
        }

        // PHP 8.4+ with ext-dom: use PHP's HTML5 parser.
        // Earlier PHP: composer require masterminds/html5 (requires ext-dom).
        $parser = null;
        if (class_exists(\Dom\HTMLDocument::class)) {
            $document = \Dom\HTMLDocument::createFromString($html, LIBXML_NOERROR, 'UTF-8');
        } else {
            if (!class_exists(\Masterminds\HTML5::class)) {
                throw new \RuntimeException('SRI injection requires ext-dom and PHP 8.4+ or masterminds/html5.');
            }
            $parser = new \Masterminds\HTML5();
            $document = $parser->loadHTML($html);
        }

        $changed = false;

        foreach ($document->getElementsByTagName('script') as $element) {
            if ($element->namespaceURI !== 'http://www.w3.org/1999/xhtml') {
                continue;
            }
            if ($this->applyIntegrity($element, 'src')) {
                $changed = true;
            }
        }

        foreach ($document->getElementsByTagName('link') as $element) {
            if ($element->namespaceURI !== 'http://www.w3.org/1999/xhtml') {
                continue;
            }
            $rel = preg_split('/[\x09\x0A\x0C\x0D\x20]+/', strtolower(trim((string) $element->getAttribute('rel'))), -1, PREG_SPLIT_NO_EMPTY);
            $as = strtolower(trim((string) $element->getAttribute('as')));

            // Stylesheets, module preloads and script/style preloads.
            if (in_array('stylesheet', $rel, true)
                || in_array('modulepreload', $rel, true)
                || (in_array('preload', $rel, true) && in_array($as, ['script', 'style'], true))
            ) {
                if ($this->applyIntegrity($element, 'href')) {
                    $changed = true;
                }
            }
        }

        if (!$changed) {
            return;
        }

        $response->setContent($parser === null
            ? $document->saveHtml()
            : $parser->saveHTML($document));

        // The body has changed; remove stale length, digests and cache validator.
        foreach (['Content-Length', 'ETag', 'Content-MD5', 'Digest', 'Content-Digest', 'Repr-Digest'] as $header) {
            $response->headers->remove($header);
        }
    }

    /**
     * Only exact, reviewed URLs are covered. Unknown URLs are not modified.
     * Supports the public, anonymous-CORS CDN assets in SRI_ASSETS.
     */
    private function applyIntegrity($element, string $attribute): bool
    {
        $url = trim((string) $element->getAttribute($attribute));
        $integrity = self::SRI_ASSETS[$url] ?? null;

        if ($integrity === null) {
            return false;
        }

        if ($element->getAttribute('integrity') === $integrity
            && $element->getAttribute('crossorigin') === 'anonymous') {
            return false;
        }

        // The reviewed map is authoritative for these public CDN URLs.
        $element->setAttribute('integrity', $integrity);
        $element->setAttribute('crossorigin', 'anonymous');

        return true;
    }
}
