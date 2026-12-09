<?php

use PDV\Api\Infrastructure\Dashboard\PdoDashboardRepository;
use PDV\Api\Infrastructure\Database\ConnectionCreator;
use PDV\Api\Infrastructure\Products\PdoProductsRepository;
use PDV\Api\Infrastructure\Shoppings\PdoShoppingsRepository;
use PDV\Api\Application\Shoppings\CreateShopping;
use PDV\Api\Presentation\Dashboard\DashboardController;
use PDV\Api\Presentation\Products\AddProductController;
use PDV\Api\Presentation\Products\EditProductController;
use PDV\Api\Presentation\Products\ProductsController;
use PDV\Api\Presentation\Shoppings\ShoppingsController;
use PDV\Api\Presentation\Routing\Route;
use PDV\Api\Presentation\Routing\Router;

require_once __DIR__ . '/../vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(dirname(__DIR__));
$dotenv->load();

$pdo = ConnectionCreator::createConnection();

Route::get(
  '/dashboard',
  fn() => new DashboardController(
    new PdoDashboardRepository($pdo)
  )
);

Route::get(
  '/products',
  fn() => new ProductsController(
    new PdoProductsRepository($pdo)
  )
);

Route::post(
  '/products',
  fn() => new AddProductController(
    new PdoProductsRepository($pdo)
  )
);

Route::put(
  '/products',
  fn() => new EditProductController(
    new PdoProductsRepository($pdo)
  )
);

Route::post(
  '/sell',
  fn() => new ShoppingsController(
    new CreateShopping(
      new PdoProductsRepository($pdo),
      new PdoShoppingsRepository($pdo)
    )
  )
);

$response = Router::dispatch();

http_response_code($response->getStatusCode());

foreach ($response->getHeaders() as $name => $values) {
  foreach ($values as $value) {
    header(sprintf('%s: %s', $name, $value), false);
  }
}

echo $response->getBody();
