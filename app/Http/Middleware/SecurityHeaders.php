<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    /**
     * Tambahkan header keamanan standar pada setiap respons aplikasi.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('X-Frame-Options', 'DENY');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set(
            'Permissions-Policy',
            'browsing-topics=(), camera=(), display-capture=(), geolocation=(self), microphone=(), payment=(), usb=()'
        );
        $response->headers->set('Cross-Origin-Opener-Policy', 'same-origin');
        $response->headers->set('Cross-Origin-Resource-Policy', 'same-origin');
        $response->headers->set('X-Permitted-Cross-Domain-Policies', 'none');
        $response->headers->set('Content-Security-Policy', $this->contentSecurityPolicy($request));

        if ($request->is('admin') || $request->is('admin/*') || $request->is('login') || $request->is('forgot-password') || $request->is('reset-password/*')) {
            $response->headers->set('X-Robots-Tag', 'noindex, nofollow, noarchive');
        }

        if ($request->isSecure()) {
            $response->headers->set(
                'Strict-Transport-Security',
                'max-age=31536000; includeSubDomains'
            );
        }

        $response->headers->remove('X-Powered-By');
        if (! headers_sent()) {
            header_remove('X-Powered-By');
        }

        return $response;
    }

    private function contentSecurityPolicy(Request $request): string
    {
        // Semua script dan style kini dimuat dari origin sendiri. Handler inline
        // (onerror/onclick/onsubmit), blok <style>, dan atribut style sudah
        // dipindahkan ke berkas JS/CSS agar 'unsafe-inline' tidak diperlukan.
        // 'unsafe-eval' tetap dilarang karena tidak ada evaluasi string dinamis.
        $directives = [
            "default-src 'self'",
            "base-uri 'self'",
            "object-src 'none'",
            "frame-ancestors 'none'",
            "form-action 'self'",
            'img-src '.$this->imageSources(),
            "font-src 'self' data:",
            "style-src 'self'",
            "script-src 'self'",
            "script-src-attr 'none'",
            "connect-src 'self'",
            'frame-src https://www.google.com https://maps.google.com',
            "media-src 'self'",
            "manifest-src 'self'",
            "worker-src 'self' blob:",
        ];

        if ($request->isSecure()) {
            $directives[] = 'upgrade-insecure-requests';
        }

        return implode('; ', $directives);
    }

    /**
     * Sumber gambar yang diizinkan, termasuk origin publik penyimpanan R2/S3
     * (mis. https://images.quinsalon.my.id) agar gambar katalog dari bucket
     * tidak diblokir Content-Security-Policy.
     */
    private function imageSources(): string
    {
        $sources = [
            "'self'",
            'data:',
            'blob:',
            'https://www.google.com',
            'https://maps.google.com',
            'https://maps.gstatic.com',
            'https://*.ggpht.com',
        ];

        $configured = [
            config('filesystems.item_image_base_url'),
            config('filesystems.disks.s3.url'),
        ];

        foreach ($configured as $url) {
            $origin = self::origin($url);

            if ($origin !== null && ! in_array($origin, $sources, true)) {
                $sources[] = $origin;
            }
        }

        return implode(' ', $sources);
    }

    private static function origin(mixed $url): ?string
    {
        if (! is_string($url) || trim($url) === '') {
            return null;
        }

        $parts = parse_url(trim($url));

        if (! is_array($parts) || empty($parts['scheme']) || empty($parts['host'])) {
            return null;
        }

        $scheme = strtolower((string) $parts['scheme']);

        if (! in_array($scheme, ['http', 'https'], true)) {
            return null;
        }

        $origin = $scheme.'://'.strtolower((string) $parts['host']);

        if (! empty($parts['port'])) {
            $origin .= ':'.(int) $parts['port'];
        }

        return $origin;
    }
}
