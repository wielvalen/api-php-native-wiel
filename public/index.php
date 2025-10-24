<?php
spl_autoload_register(function($class) {
    // Ubah namespace jadi path file
    $classPath = str_replace('\\', '/', $class);

    // Tambahkan base directory (1 tingkat di atas /public)
    $file = __DIR__ . '/../' . $classPath . '.php';

    if (file_exists($file)) {
        require $file;
    } else {
        // Tambahan opsional untuk debug
        error_log("Autoload gagal: $file tidak ditemukan");
    }
});


$cfg = require __DIR__. '/../config/env.php';

use Src\Helpers\Response;
use Src\Middlewares\CorsMiddleware;

// ===== CORS preflight (OPTIONS) =====
CorsMiddleware::handle($cfg);
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;}

// ===== Routing dasar =====
$uri = strtok($_SERVER['REQUEST_URI'], '?');
$base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
$path = '/' . trim(str_replace($base, '', $uri), '/');
$method = $_SERVER['REQUEST_METHOD'];

// ===== Daftar Route =====
$routes = [
    ['GET', '/api/v1/health', 'Src\Controllers\HealthController@show'],
    ['POST', '/api/v1/auth/login', 'Src\Controllers\AuthController@login'],
    ['GET', '/api/v1/users', 'Src\Controllers\UserController@index'],
    ['GET', '/api/v1/users/{id}', 'Src\Controllers\UserController@show'],
    ['POST', '/api/v1/users', 'Src\Controllers\UserController@store'],
    ['PUT', '/api/v1/users/{id}', 'Src\Controllers\UserController@update'],
    ['DELETE', '/api/v1/users/{id}', 'Src\Controllers\UserController@destroy'],
    ['POST', '/api/v1/upload', 'Src\Controllers\UploadController@store'],
];

// ===== Fungsi untuk mencocokkan route =====
function matchRoute($routes, $method, $path) {
    foreach ($routes as $r) {
        [$m, $p, $h] = $r;
        if ($m !== $method) continue;

        $regex = preg_replace('#\{([^/]+)\}#', '([^/]+)', $p);
        if (preg_match('#^' . $regex . '$#', $path, $match)) {
            array_shift($match);
            return [$h, $match];
        }
    }
    return [null, null];
}

// ===== Jalankan routing =====
[$handler, $params] = matchRoute($routes, $method, $path);

if (!$handler) {
    Response::jsonError(404, 'Route not found');
}

[$class, $action] = explode('@', $handler);

if (!method_exists($class, $action)) {
    Response::jsonError(405, 'Method not allowed');
}

call_user_func_array([new $class($cfg), $action],$params);
