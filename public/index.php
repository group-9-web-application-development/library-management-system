<?php

define('APP_ROOT', dirname(__DIR__) . '/app');

$baseUrl = str_replace('\\', '/', dirname(dirname($_SERVER['SCRIPT_NAME'])));
$baseUrl = rtrim($baseUrl, '/');
define('BASE_URL', $baseUrl === '.' ? '' : $baseUrl);

session_start();

spl_autoload_register(function ($class) {
    $directories = ['core', 'controllers', 'models'];

    foreach ($directories as $directory) {
        $file = APP_ROOT . '/' . $directory . '/' . $class . '.php';

        if (is_file($file)) {
            require_once $file;
            return;
        }
    }
});

require_once APP_ROOT . '/core/helpers.php';
require_once APP_ROOT . '/core/Router.php';

$router = new Router();
$router->get('/', [HomeController::class, 'index']);
$router->get('/public/index.php', [HomeController::class, 'index']);
$router->get('/books', [BookController::class, 'index']);
$router->get('/books/detail', [BookController::class, 'detail']);

$router->get('/login', [AuthController::class, 'login']);
$router->get('/register', [AuthController::class, 'register']);
$router->post('/register', [AuthController::class, 'register']);
$router->post('/logout', [AuthController::class, 'logout']);

$router->get('/borrow/slip', [BorrowController::class, 'slip']);
$router->get('/profile', [ProfileController::class, 'index']);
$router->get('/profile/history', [ProfileController::class, 'history']);

$router->get('/admin', [AdminController::class, 'dashboard']);
$router->get('/admin/borrows', [AdminController::class, 'borrows']);
$router->get('/admin/books', [AdminController::class, 'books']);
$router->get('/admin/books/new', [AdminController::class, 'bookForm']);
$router->get('/admin/categories', [AdminController::class, 'categories']);
$router->get('/admin/members', [AdminController::class, 'members']);

$requestPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
if (BASE_URL !== '' && strpos($requestPath, BASE_URL) === 0) {
    $requestPath = substr($requestPath, strlen(BASE_URL));
}

$requestPath = '/' . trim($requestPath, '/');
if ($requestPath === '//') {
    $requestPath = '/';
}

$router->dispatch($_SERVER['REQUEST_METHOD'], $requestPath);
