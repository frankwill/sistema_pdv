<?php

namespace PDV\Api\Presentation\Inventory;

use PDV\Api\Domain\Inventory\InventoryRepository;
use PDV\Api\Presentation\Http\Response\Response;
use Psr\Http\Server\RequestHandlerInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

class InventoryProductsController implements RequestHandlerInterface
{
  public function __construct(private InventoryRepository $inventoryRepository) {}

  public function handle(ServerRequestInterface $request): ResponseInterface
  {
    $productsInInventory = $this->inventoryRepository->productsInInventory();

    if(empty($productsInInventory)) {
      return Response::json('Nenhum produto encontrado', 404);
    }
    return Response::json('Produtos encontrados', 200, $productsInInventory);
  }
}
