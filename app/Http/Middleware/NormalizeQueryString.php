<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Menormalkan query string agar hanya berisi nilai skalar.
 *
 * Parameter berbentuk array (mis. ?search[]=x atau ?q[]=x) dibuang sebelum
 * mencapai controller/view sehingga tidak memicu "Array to string
 * conversion" atau TypeError htmlspecialchars (HTTP 500). Tidak ada fitur
 * aplikasi yang membutuhkan parameter query bertipe array.
 */
class NormalizeQueryString
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->isMethod('GET') || $request->isMethod('HEAD')) {
            $sanitized = [];

            foreach ($request->query->all() as $key => $value) {
                if (is_scalar($value) || $value === null) {
                    $sanitized[$key] = $value;
                }
            }

            if (count($sanitized) !== $request->query->count()) {
                $request->query->replace($sanitized);
            }
        }

        return $next($request);
    }
}
