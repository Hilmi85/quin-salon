<?php

header_remove('X-Powered-By');

$publicPath = realpath(__DIR__.'/public');
$uri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '');
$requestedPath = realpath($publicPath.$uri);

// Tolak berkas titik (mis. .htaccess, .env) agar tidak tersaji oleh
// server pengembangan PHP.
if (
    $requestedPath !== false
    && str_starts_with(basename($requestedPath), '.')
) {
    http_response_code(404);
    header('Content-Type: text/plain; charset=UTF-8');
    echo 'Not Found';

    return true;
}

if (
    $uri !== '/'
    && $requestedPath !== false
    && str_starts_with(
        $requestedPath,
        $publicPath.DIRECTORY_SEPARATOR
    )
    && is_file($requestedPath)
) {
    $extension = strtolower(pathinfo($requestedPath, PATHINFO_EXTENSION));
    $immutableExtensions = ['avif', 'gif', 'jpeg', 'jpg', 'png', 'svg', 'webp', 'woff', 'woff2'];
    $versionedExtensions = ['css', 'js', 'txt', 'xml', 'ico'];

    if (
        in_array($extension, $immutableExtensions, true)
        || in_array($extension, $versionedExtensions, true)
    ) {
        if (isset($_SERVER['HTTP_RANGE'])) {
            return false;
        }

        header('X-Content-Type-Options: nosniff');
        header('X-Frame-Options: SAMEORIGIN');
        header('Referrer-Policy: strict-origin-when-cross-origin');
        header('Permissions-Policy: camera=(), microphone=(), payment=(), usb=(), geolocation=(self)');

        if (in_array($extension, $immutableExtensions, true)) {
            header('Cache-Control: public, max-age=31536000, immutable');
        } else {
            header('Cache-Control: public, max-age=604800');
        }

        $contentTypes = [
            'css' => 'text/css; charset=UTF-8',
            'js' => 'application/javascript; charset=UTF-8',
            'svg' => 'image/svg+xml',
        ];

        if (
            in_array($extension, ['css', 'js', 'svg'], true)
            && str_contains($_SERVER['HTTP_ACCEPT_ENCODING'] ?? '', 'gzip')
        ) {
            $contents = file_get_contents($requestedPath);
            $compressed = $contents === false ? false : gzencode($contents, 6);

            if ($compressed !== false) {
                header('Content-Type: '.($contentTypes[$extension] ?? 'application/octet-stream'));
                header('Content-Encoding: gzip');
                header('Vary: Accept-Encoding');
                header('Content-Length: '.strlen($compressed));

                if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'HEAD') {
                    echo $compressed;
                }

                return true;
            }
        }

        header('Content-Type: '.($contentTypes[$extension] ?? mime_content_type($requestedPath)));
        header('Content-Length: '.filesize($requestedPath));

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'HEAD') {
            readfile($requestedPath);
        }

        return true;
    }

    // Berkas dengan ekstensi lain (termasuk .php/.phtml di direktori unggahan)
    // tidak pernah disajikan atau dieksekusi langsung oleh server pengembangan.
    http_response_code(404);
    header('Content-Type: text/plain; charset=UTF-8');
    echo 'Not Found';

    return true;
}

// Kompresi HTML dinamis (setara mod_deflate Apache di produksi) agar server
// pengembangan tidak mengirim dokumen tanpa kompresi.
if (str_contains($_SERVER['HTTP_ACCEPT_ENCODING'] ?? '', 'gzip')) {
    ob_start(function (string $buffer): string {
        if ($buffer === '') {
            return $buffer;
        }

        $compressed = gzencode($buffer, 6);

        if ($compressed === false) {
            return $buffer;
        }

        header_remove('Content-Length');
        header('Content-Encoding: gzip');
        header('Vary: Accept-Encoding');

        return $compressed;
    });
}

require $publicPath.'/index.php';
