<?php

namespace App\Support;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

final class AdminTable
{
    public const PER_PAGE_OPTIONS = [
        10,
        25,
        50,
        100,
    ];

    public static function perPage(
        Request $request,
        int $default = 10
    ): int {
        $perPageValue = $request->query(
            'per_page',
            $default
        );

        $perPage = is_scalar($perPageValue) ? (int) $perPageValue : $default;

        return in_array(
            $perPage,
            self::PER_PAGE_OPTIONS,
            true
        )
            ? $perPage
            : $default;
    }

    public static function search(
        Request $request
    ): ?string {
        $search = QueryString::string($request, 'search');

        return $search === ''
            ? null
            : $search;
    }

    public const RETURN_URL_SESSION_PREFIX = 'admin_table_return_urls.';

    /**
     * Simpan URL tabel terakhir (termasuk halaman, pencarian, dan filter)
     * sebagai cadangan bila parameter return_to hilang saat form dikirim.
     */
    public static function remember(Request $request, string $key): void
    {
        if (! $request->isMethod('GET')) {
            return;
        }

        $request->session()->put(
            self::RETURN_URL_SESSION_PREFIX.$key,
            $request->fullUrl()
        );
    }

    /**
     * URL kembali yang aman setelah aksi admin (tambah/ubah/hapus).
     *
     * Hanya menerima URL internal panel admin pada origin yang sama agar
     * parameter return_to tidak bisa dipakai untuk open redirect.
     */
    public static function returnUrl(Request $request, string $fallback, ?string $sessionKey = null): string
    {
        $candidates = [
            $request->input('return_to', old('return_to')),
        ];

        if ($sessionKey !== null) {
            $candidates[] = $request->session()->get(
                self::RETURN_URL_SESSION_PREFIX.$sessionKey
            );
        }

        foreach ($candidates as $target) {
            if (self::isValidReturnTarget($target, $request)) {
                return trim($target);
            }
        }

        return $fallback;
    }

    public static function redirect(
        Request $request,
        string $route,
        array $parameters = [],
        ?string $sessionKey = null
    ): RedirectResponse {
        return redirect()->to(
            self::returnUrl($request, route($route, $parameters), $sessionKey)
        );
    }

    private static function isValidReturnTarget(mixed $target, Request $request): bool
    {
        if (! is_string($target)) {
            return false;
        }

        $target = trim($target);

        if ($target === '' || strlen($target) > 2048) {
            return false;
        }

        // Tolak karakter kontrol dan backslash agar parsing URL tidak ambigu.
        if (preg_match('/[\x00-\x1F\x7F\\\\]/', $target) === 1) {
            return false;
        }

        $parts = parse_url($target);

        if ($parts === false) {
            return false;
        }

        $scheme = $parts['scheme'] ?? null;
        $host = $parts['host'] ?? null;

        if ($scheme !== null || $host !== null) {
            if (
                $scheme === null
                || $host === null
                || isset($parts['user'])
                || isset($parts['pass'])
                || strcasecmp($scheme, $request->getScheme()) !== 0
                || strcasecmp($host, $request->getHost()) !== 0
            ) {
                return false;
            }

            if (isset($parts['port']) && (int) $parts['port'] !== (int) $request->getPort()) {
                return false;
            }
        } elseif (! str_starts_with($target, '/') || str_starts_with($target, '//')) {
            return false;
        }

        $path = $parts['path'] ?? '';
        $adminPrefix = rtrim($request->getBasePath(), '/').'/admin';

        return $path === $adminPrefix || str_starts_with($path, $adminPrefix.'/');
    }
}
