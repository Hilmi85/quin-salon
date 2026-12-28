<?php

use App\Http\Middleware\EnforceCanonicalUrl;
use App\Http\Middleware\NormalizeQueryString;
use App\Http\Middleware\RoleMiddleware;
use App\Http\Middleware\SecurityHeaders;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Produksi berjalan langsung di LiteSpeed InfinityFree tanpa reverse
        // proxy. Hanya loopback yang dipercaya sebagai proxy agar header
        // X-Forwarded-* dari klien tidak dapat memalsukan IP/skema (mis.
        // untuk mem-bypass rate limit login).
        $middleware->trustProxies(
            at: ['127.0.0.1', '::1'],
            headers: Request::HEADER_X_FORWARDED_FOR
                | Request::HEADER_X_FORWARDED_PROTO
                | Request::HEADER_X_FORWARDED_PORT,
        );

        $middleware->web(prepend: [
            EnforceCanonicalUrl::class,
            NormalizeQueryString::class,
        ]);

        $middleware->append(SecurityHeaders::class);

        $middleware->authenticateSessions();
        $middleware->redirectGuestsTo(
            fn (): string => route('admin.login')
        );
        $middleware->redirectUsersTo(
            fn (): string => route('dashboard')
        );

        $middleware->alias([
            'role' => RoleMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->render(function (HttpExceptionInterface $exception, Request $request) {
            if ($exception->getStatusCode() !== 419) {
                return null;
            }

            $message = 'Sesi Anda telah berakhir atau berubah. Halaman telah dimuat ulang; silakan ulangi tindakan terakhir.';

            if ($request->expectsJson()) {
                return response()->json([
                    'message' => $message,
                    'code' => 'session_expired',
                    'reload_url' => url()->previous() ?: route('home'),
                ], 419);
            }

            if ($request->is('admin/*')) {
                return redirect()
                    ->route('admin.login')
                    ->with('session_expired', $message)
                    ->setStatusCode(303);
            }

            return redirect()
                ->back()
                ->withInput($request->except([
                    '_token',
                    '_method',
                    'password',
                    'password_confirmation',
                    'current_password',
                ]))
                ->with('session_expired', $message)
                ->setStatusCode(303);
        });
    })->create();
