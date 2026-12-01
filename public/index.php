<?php
declare(strict_types=1);

header('Content-Type: text/html; charset=UTF-8');

ini_set('session.use_strict_mode', '1');
ini_set('session.use_only_cookies', '1');
$isHttps = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'secure' => $isHttps,
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_start();

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Core/Csrf.php';
require_once __DIR__ . '/../app/Models/Ad.php';
require_once __DIR__ . '/../app/Models/Category.php';
require_once __DIR__ . '/../app/Models/User.php';
require_once __DIR__ . '/../app/Controllers/AdController.php';
require_once __DIR__ . '/../app/Controllers/AuthController.php';

$currentUser = $_SESSION['user'] ?? null;
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
$method = $_SERVER['REQUEST_METHOD'];

// Все формы, изменяющие состояние приложения, защищены CSRF-токеном.
if ($method === 'POST' && !Csrf::isValid($_POST['csrf_token'] ?? null)) {
    http_response_code(419);
    require __DIR__ . '/../app/Views/419.php';
    exit;
}

try {
    $database = Database::connection();
    $adController = new AdController(new Ad($database), new Category($database));
    $authController = new AuthController(new User($database));

    if ($path === '/' && $method === 'GET') {
        $adController->index();
    } elseif ($path === '/ad' && $method === 'GET') {
        $adController->show();
    } elseif ($path === '/create' && $method === 'GET') {
        $adController->create();
    } elseif ($path === '/create' && $method === 'POST') {
        $adController->store();
    } elseif ($path === '/my-ads' && $method === 'GET') {
        $adController->mine();
    } elseif ($path === '/edit' && $method === 'GET') {
        $adController->edit();
    } elseif ($path === '/edit' && $method === 'POST') {
        $adController->update();
    } elseif ($path === '/delete' && $method === 'POST') {
        $adController->delete();
    } elseif ($path === '/register' && $method === 'GET') {
        $authController->register();
    } elseif ($path === '/register' && $method === 'POST') {
        $authController->store();
    } elseif ($path === '/login' && $method === 'GET') {
        $authController->login();
    } elseif ($path === '/login' && $method === 'POST') {
        $authController->authenticate();
    } elseif ($path === '/logout' && $method === 'POST') {
        $authController->logout();
    } else {
        http_response_code(404);
        require __DIR__ . '/../app/Views/404.php';
    }
} catch (Throwable $exception) {
    error_log($exception->__toString());
    http_response_code(500);
    echo 'Произошла внутренняя ошибка. Попробуйте повторить запрос позже.';
}
