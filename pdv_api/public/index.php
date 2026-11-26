<?php

use PDV\Api\Presentation\Products\ProductsController;
use PDV\Api\Presentation\Routing\Route;
use PDV\Api\Presentation\Routing\Router;

require_once __DIR__ . '/../vendor/autoload.php';

header('Content-Type: application/json; charset=utf-8');

Route::get('/products', [ProductsController::class, 'handle']);

$response = Router::dispatch();
echo $response->getBody();