<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Determine if the application is in maintenance mode...
if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

// Register the Composer autoloader...
require __DIR__.'/../vendor/autoload.php';

// Bootstrap Laravel and handle the request...
/** @var Application $app */
$app = require_once __DIR__.'/../bootstrap/app.php';

// XAMPP commonly serves projects from /{folder-name}. Strip that folder
// prefix so Laravel routes stay clean and never need /public in the URL.
$basePath = '/'.basename(dirname(__DIR__));
$requestUri = $_SERVER['REQUEST_URI'] ?? '';
if ($requestUri === $basePath || str_starts_with($requestUri, $basePath.'/')) {
    $_SERVER['REQUEST_URI'] = substr($requestUri, strlen($basePath)) ?: '/';
}

$app->handleRequest(Request::capture());
