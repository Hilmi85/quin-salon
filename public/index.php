<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Bila web root mengarah ke root proyek dan request datang lewat prefix /public/,
// alihkan ke URL bersih agar canonical dan routing tetap benar.
$qsRequestUri = $_SERVER['REQUEST_URI'] ?? '/';
$qsPath = parse_url($qsRequestUri, PHP_URL_PATH) ?: '/';
if (preg_match('#^/public(/|$)#', $qsPath)) {
    $qsTarget = substr($qsPath, strlen('/public'));
    if ($qsTarget === '' || $qsTarget === false || $qsTarget === '/index.php') {
        $qsTarget = '/';
    } elseif (str_starts_with($qsTarget, '/index.php/')) {
        $qsTarget = substr($qsTarget, strlen('/index.php'));
    }
    $qsQuery = parse_url($qsRequestUri, PHP_URL_QUERY);
    header('Location: '.$qsTarget.($qsQuery ? '?'.$qsQuery : ''), true, 301);
    exit;
}

// Determine if the application is in maintenance mode...
if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

// Register the Composer autoloader...
require __DIR__.'/../vendor/autoload.php';

// Bootstrap Laravel and handle the request...
/** @var Application $app */
$app = require_once __DIR__.'/../bootstrap/app.php';

$app->handleRequest(Request::capture());
