<?php

use Illuminate\Http\Request;

if (PHP_MAJOR_VERSION !== 8 || PHP_MINOR_VERSION !== 5) {
    http_response_code(503);
    header('Content-Type: text/plain; charset=utf-8');
    exit('Quedo requiere PHP 8.5. Selecciona esa versión para este sitio en el alojamiento.');
}

$application = dirname(__DIR__).'/quedo';
require $application.'/vendor/autoload.php';

$app = require $application.'/bootstrap/app.php';
$app->usePublicPath(__DIR__);
$app->handleRequest(Request::capture());
