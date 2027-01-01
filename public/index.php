<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Bila web root mengarah ke root proyek dan request datang lewat prefix /public/,
// alihkan ke URL bersih agar canonical dan routing tetap benar.
require_once __DIR__.'/../app/Support/PublicRedirect.php';

$qsLocation = \App\Support\PublicRedirect::location($_SERVER['REQUEST_URI'] ?? '/');
if ($qsLocation !== null) {
    header('Location: '.$qsLocation, true, 301);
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
