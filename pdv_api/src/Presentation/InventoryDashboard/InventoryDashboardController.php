<?php

namespace PDV\Api\Presentation\InventoryDashboard;

use PDV\Api\Domain\InventoryDashboard\InventoryDashboardRepository;
use PDV\Api\Presentation\Http\Response\Response;
use Psr\Http\Server\RequestHandlerInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

class InventoryDashboardController implements RequestHandlerInterface
{
  public function __construct(private InventoryDashboardRepository $inventoryDashBoardRepository) {}

  public function handle(ServerRequestInterface $request): ResponseInterface
  {
    $summary = $this->inventoryDashBoardRepository->summary();
    return Response::json('Dashboard do estoque encontrado', 200, $summary);
  }
}
