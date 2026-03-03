<?php
declare(strict_types=1);

require __DIR__ . '/helpers.php';
require __DIR__ . '/Router.php';
require __DIR__ . '/Database.php';
require __DIR__ . '/Controllers/TaskController.php';
require __DIR__ . '/Controllers/CustomerController.php';
require __DIR__ . '/Controllers/OrderController.php';

use App\Database;

Database::init([
    'host' => getenv('DB_HOST') ?: '127.0.0.1',
    'name' => getenv('DB_NAME') ?: 'appdb',
    'user' => getenv('DB_USER') ?: 'appuser',
    'pass' => getenv('DB_PASS') ?: 'apppass',
]);
