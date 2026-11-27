<?php

use PDV\Api\Presentation\Products\ProductsController;
use PDV\Api\Presentation\Routing\Route;
use PDV\Api\Presentation\Routing\Router;

require_once __DIR__ . '/../vendor/autoload.php';

Route::get('/products', ProductsController::class);

$response = Router::dispatch();

http_response_code($response->getStatusCode());

foreach ($response->getHeaders() as $name => $values) {
  foreach ($values as $value) {
    header(sprintf('%s: %s', $name, $value), false);
  }
}

echo $response->getBody();
