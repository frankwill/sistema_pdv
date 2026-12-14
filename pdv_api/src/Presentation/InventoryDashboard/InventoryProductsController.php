<?php

namespace PDV\Api\Presentation\InventoryDashboard;

use PDV\Api\Domain\InventoryDashboard\InventoryDashboardRepository;
use PDV\Api\Presentation\Http\Response\Response;
use Psr\Http\Server\RequestHandlerInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

class InventoryProductsController implements RequestHandlerInterface
{
  public function __construct(private InventoryDashboardRepository $inventoryDashBoardRepository) {}

  public function handle(ServerRequestInterface $request): ResponseInterface
  {
    $productsInInventory = $this->inventoryDashBoardRepository->productsInInventory();

    if(empty($productsInInventory)) {
      return Response::json('Nenhum produto encontrado', 404);
    }
    return Response::json('Produtos encontrados', 200, $productsInInventory);
  }
}
