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
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set(
            'Permissions-Policy',
            'camera=(), microphone=(), payment=(), usb=(), geolocation=(self)'
        );
        $response->headers->set('Content-Security-Policy', $this->contentSecurityPolicy($request));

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
        // Script inline masih diperlukan oleh komponen panel dan halaman auth.
        // 'unsafe-eval' tidak lagi diizinkan karena tidak ada kode yang
        // mengevaluasi string secara dinamis (Alpine.js tidak digunakan).
        $scriptSrc = "script-src 'self' 'unsafe-inline'";

        return implode('; ', [
            "default-src 'self'",
            "base-uri 'self'",
            "object-src 'none'",
            "frame-ancestors 'self'",
            "form-action 'self'",
            'img-src '.$this->imageSources(),
            "font-src 'self' data: https://fonts.gstatic.com",
            "style-src 'self' 'unsafe-inline' https://fonts.googleapis.com",
            $scriptSrc,
            "connect-src 'self'",
            'frame-src https://www.google.com https://maps.google.com',
            "media-src 'self'",
            "worker-src 'self' blob:",
        ]);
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
