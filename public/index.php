<?php
declare(strict_types=1);

header('Content-Type: text/html; charset=UTF-8');

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Models/Ad.php';
require_once __DIR__ . '/../app/Models/Category.php';
require_once __DIR__ . '/../app/Controllers/AdController.php';

$database = Database::connection();
$controller = new AdController(new Ad($database), new Category($database));
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
$method = $_SERVER['REQUEST_METHOD'];

if ($path === '/' && $method === 'GET') {
    $controller->index();
} elseif ($path === '/ad' && $method === 'GET') {
    $controller->show();
} elseif ($path === '/create' && $method === 'GET') {
    $controller->create();
} elseif ($path === '/create' && $method === 'POST') {
    $controller->store();
} else {
    http_response_code(404);
    require __DIR__ . '/../app/Views/404.php';
}
