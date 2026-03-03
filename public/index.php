<?php
declare(strict_types=1);

require __DIR__ . '/../src/bootstrap.php';

use App\Router;

$router = new Router();

$router->get('/health', function () {
    return ['status' => 'ok', 'service' => 'omniwe-api-starter'];
});

$router->get('/api/tasks', 'App\\Controllers\\TaskController@index');
$router->post('/api/tasks', 'App\\Controllers\\TaskController@store');
$router->patch('/api/tasks/(\d+)', 'App\\Controllers\\TaskController@update');
$router->delete('/api/tasks/(\d+)', 'App\\Controllers\\TaskController@destroy');

$router->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', $_SERVER['REQUEST_URI'] ?? '/');
