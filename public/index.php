<?php
declare(strict_types=1);
require __DIR__ . '/../src/bootstrap.php';

use App\Router;

$router = new Router();

$router->get('/health', function () {
    return ['status' => 'ok', 'service' => 'omniwe-api-starter'];
});

$apiKey = $_SERVER['HTTP_X_API_KEY'] ?? null;
if ($apiKey !== 'demo123') {
    http_response_code(401);
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$router->get('/api/tasks', 'App\\Controllers\\TaskController@index');
$router->post('/api/tasks', 'App\\Controllers\\TaskController@store');
$router->patch('/api/tasks/(\d+)', 'App\\Controllers\\TaskController@update');
$router->delete('/api/tasks/(\d+)', 'App\\Controllers\\TaskController@destroy');
$router->get('/api/customers', 'App\\Controllers\\CustomerController@index');
$router->post('/api/customers', 'App\\Controllers\\CustomerController@store');
$router->get('/api/orders', 'App\\Controllers\\OrderController@index');
$router->post('/api/orders', 'App\\Controllers\\OrderController@store');
$router->patch('/api/orders/(\\d+)/status', 'App\\Controllers\\OrderController@updateStatus');

$router->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', $_SERVER['REQUEST_URI'] ?? '/');
