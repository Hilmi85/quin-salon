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
            "img-src 'self' data: blob: https://www.google.com https://maps.google.com https://maps.gstatic.com https://*.ggpht.com",
            "font-src 'self' data: https://fonts.gstatic.com",
            "style-src 'self' 'unsafe-inline' https://fonts.googleapis.com",
            $scriptSrc,
            "connect-src 'self'",
            "frame-src https://www.google.com https://maps.google.com",
            "media-src 'self'",
            "worker-src 'self' blob:",
        ]);
    }
}
