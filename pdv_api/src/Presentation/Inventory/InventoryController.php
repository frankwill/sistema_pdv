<?php

namespace PDV\Api\Presentation\Inventory;

use PDV\Api\Domain\Inventory\InventoryRepository;
use PDV\Api\Presentation\Http\Response\Response;
use Psr\Http\Server\RequestHandlerInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

class InventoryController implements RequestHandlerInterface
{
  public function __construct(private InventoryRepository $inventoryRepository) {}

  public function handle(ServerRequestInterface $request): ResponseInterface
  {
    $summary = $this->inventoryRepository->summary();
    return Response::json('Sumário do estoque encontrado', 200, $summary);
  }
}
