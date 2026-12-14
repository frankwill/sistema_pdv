<?php

namespace PDV\Api\Presentation\Inventory;

use PDV\Api\Domain\Inventory\InventoryRepository;
use PDV\Api\Presentation\Http\Response\Response;
use Psr\Http\Server\RequestHandlerInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

class InventoryRecentTransactionsController implements RequestHandlerInterface
{
  public function __construct(private InventoryRepository $inventoryRepository) {}

  public function handle(ServerRequestInterface $request): ResponseInterface
  {
    $recentTransactions = $this->inventoryRepository->recentTransactions();

    if(empty($recentTransactions)) {
      return Response::json('Nenhuma movimentação registrada', 404);
    }

    return Response::json('Vendas recentes encontradas', 200, $recentTransactions);
  }
}
