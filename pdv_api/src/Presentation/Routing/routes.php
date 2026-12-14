<?php

use PDV\Api\Application\Shoppings\CreateShopping;
use PDV\Api\Infrastructure\Clients\PdoClientsRepository;
use PDV\Api\Infrastructure\Dashboard\PdoDashboardRepository;
use PDV\Api\Infrastructure\Inventory\PdoInventoryRepository;
use PDV\Api\Infrastructure\Products\PdoProductsRepository;
use PDV\Api\Infrastructure\Shoppings\PdoShoppingsRepository;
use PDV\Api\Presentation\Clients\AddClientsController;
use PDV\Api\Presentation\Clients\ClientsController;
use PDV\Api\Presentation\Clients\DeleteClientsController;
use PDV\Api\Presentation\Clients\EditClientsController;
use PDV\Api\Presentation\Dashboard\DashboardController;
use PDV\Api\Presentation\Inventory\InventoryController;
use PDV\Api\Presentation\Inventory\AddMovementInventoryController;
use PDV\Api\Presentation\Inventory\InventoryProductsController;
use PDV\Api\Presentation\Inventory\InventoryRecentTransactionsController;
use PDV\Api\Presentation\Products\AddProductController;
use PDV\Api\Presentation\Products\DeleteProductController;
use PDV\Api\Presentation\Products\EditProductController;
use PDV\Api\Presentation\Products\ProductsController;
use PDV\Api\Presentation\Routing\Route;
use PDV\Api\Presentation\Shoppings\SalesController;
use PDV\Api\Presentation\Shoppings\ShoppingsController;

return function (PDO $pdo) {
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

  Route::delete(
    '/products',
    fn() => new DeleteProductController(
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

  Route::get(
    '/sales',
    fn() => new SalesController(
      new PdoShoppingsRepository($pdo)
    )
  );

  Route::get(
    '/clients',
    fn() => new ClientsController(
      new PdoClientsRepository($pdo)
    )
  );

  Route::post(
    '/clients',
    fn() => new AddClientsController(
      new PdoClientsRepository($pdo)
    )
  );

  Route::put(
    '/clients',
    fn () => new EditClientsController(
      new PdoClientsRepository($pdo)
    )
  );

  Route::delete(
    '/clients',
    fn () => new DeleteClientsController(
      new PdoClientsRepository($pdo)
    )
  );

  Route::get(
    '/inventory',
    fn () => new InventoryController(
      new PdoInventoryRepository($pdo)
    )
  );

  Route::get(
    '/inventoryProducts',
    fn () => new InventoryProductsController(
      new PdoInventoryRepository($pdo)
    )
  );

  Route::get(
    '/inventoryRecentTransactions',
    fn () => new InventoryRecentTransactionsController(
      new PdoInventoryRepository($pdo)
    )
  );

  Route::post(
    '/inventory',
    fn () => new AddMovementInventoryController(
      new PdoInventoryRepository($pdo)
    )
  );
};