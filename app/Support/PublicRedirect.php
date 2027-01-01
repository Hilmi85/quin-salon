<?php

namespace App\Support;

class PublicRedirect
{
    /**
     * Hitung tujuan redirect aman untuk request yang masuk lewat prefix /public/.
     * Mengembalikan null bila request tidak perlu dialihkan.
     */
    public static function location(string $requestUri): ?string
    {
        $path = parse_url($requestUri, PHP_URL_PATH) ?: '/';

        if (! preg_match('#^/public(?:/|$)#', $path)) {
            return null;
        }

        $target = substr($path, strlen('/public'));

        if ($target === '' || $target === false || $target === '/index.php') {
            $target = '/';
        } elseif (str_starts_with($target, '/index.php/')) {
            $target = substr($target, strlen('/index.php'));
        }

        // Paksa tujuan selalu berupa path absolut satu garis miring agar input
        // seperti /public//evil.com atau /public/\evil.com tidak menjadi
        // protocol-relative redirect ke host lain.
        $target = '/'.ltrim((string) $target, '/\\');
        $target = str_replace(["\r", "\n"], '', $target);

        $query = parse_url($requestUri, PHP_URL_QUERY);
        $query = is_string($query) ? str_replace(["\r", "\n"], '', $query) : '';

        return $target.($query !== '' ? '?'.$query : '');
    }
}
