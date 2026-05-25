<?php

declare(strict_types=1);

session_start();
ini_set('display_errors', '1');
error_reporting(E_ALL);

use App\Controllers\AuthController;
use App\Controllers\BookController;
use App\Controllers\HealthController;
use App\Controllers\HomeController;
use App\Core\Router;

require_once dirname(__DIR__) . '/vendor/autoload.php';

if (php_sapi_name() === 'cli-server') {
    $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
    $file = __DIR__ . $path;

    if ($path !== '/' && is_file($file)) {
        return false;
    }
}

// Handle method spoofing (PUT, DELETE qua hidden _method)
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if ($method === 'POST' && isset($_POST['_method'])) {
    $spoofed = strtoupper($_POST['_method']);
    if (in_array($spoofed, ['PUT', 'PATCH', 'DELETE'], true)) {
        $method = $spoofed;
    }
}

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';

$router = new Router();

// Home
$router->get('/',        [HomeController::class, 'index']);
$router->get('/go-home', [HomeController::class, 'goHome']);

// Health
$router->get('/health', [HealthController::class, 'index']);

// Books
$router->get('/books',                [BookController::class, 'index']);
$router->get('/books/create',         [BookController::class, 'create']);
$router->get('/books/export',         [BookController::class, 'export']);
$router->post('/books',               [BookController::class, 'store']);
$router->get('/books/{id}',           [BookController::class, 'show']);
$router->get('/books/{id}/edit',      [BookController::class, 'edit']);
$router->put('/books/{id}',           [BookController::class, 'update']);
$router->delete('/books/{id}',        [BookController::class, 'destroy']);

// Auth
$router->get('/login',   [AuthController::class, 'login']);
$router->post('/login',  [AuthController::class, 'handleLogin']);
$router->get('/logout',  [AuthController::class, 'logout']);

$router->dispatch($method, $path);